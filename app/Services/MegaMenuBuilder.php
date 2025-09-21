<?php

namespace App\Services;

class MegaMenuBuilder
{
    private string $cacheGroup = 'fatro_mega';
    private int $ttl = 300;    // 5 min
    private int $lockTtl = 20; // lock anti-stampede

    // DEBUG: activa/desactiva logs
    private bool $debug = true;

    // DEBUG helper
    private function dbg(string $tag, array $ctx = []): void
    {
        if (!$this->debug) return;
        \error_log('[mega]['.$tag.'] '.\wp_json_encode($ctx, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES));
    }

    public function getMenu(string $location): array
    {
        $key = $this->cacheKey($location);
        $this->dbg('cache_check', ['location' => $location, 'key' => $key]);

        // 1) ¿hay cache?
        $cached = \wp_cache_get($key, $this->cacheGroup);
        if (\is_array($cached)) {
            $this->dbg('cache_hit', ['location' => $location]);
            return $cached;
        }

        // 2) lock anti-stampede
        $lockKey = $key . ':lock';
        $gotLock = \wp_cache_add($lockKey, 1, $this->cacheGroup, $this->lockTtl);

        if ($gotLock) {
            $this->dbg('lock_acquired', ['location' => $location]);

            try {
                $data = $this->buildMenuData($location);
                $this->dbg('built', ['location' => $location, 'items' => \count($data['flat'] ?? [])]);
                $ttl  = empty($data['tree']) ? 60 : $this->ttl; // TTL corto si está vacío
                \wp_cache_set($key, $data, $this->cacheGroup, $ttl);
                $this->dbg('cache_set', ['location' => $location, 'ttl' => $ttl]);
                return $data;
            } finally {
                \wp_cache_delete($lockKey, $this->cacheGroup);
                $this->dbg('lock_released', ['location' => $location]);
            }
        }

        // 3) otro proceso construye; reintenta lectura
        $cached = \wp_cache_get($key, $this->cacheGroup);
        if (\is_array($cached)) {
            $this->dbg('cache_hit_after_wait', ['location' => $location]);
            return $cached;
        }

        // 4) último recurso: construye sin lock
        $this->dbg('build_without_lock', ['location' => $location]);
        $data = $this->buildMenuData($location);
        $ttl  = empty($data['tree']) ? 60 : $this->ttl;
        \wp_cache_set($key, $data, $this->cacheGroup, $ttl);
        $this->dbg('cache_set', ['location' => $location, 'ttl' => $ttl]);
        return $data;
    }

    private function cacheKey(string $location): string
    {
        $blog = \function_exists('get_current_blog_id') ? \get_current_blog_id() : 1;
        $lang = \function_exists('pll_current_language') ? \pll_current_language('slug') : '';
        if ($lang === '' && \function_exists('get_locale')) {
            $lang = \get_locale(); // fallback sin Polylang
        }
        $ver  = (int) \get_option($this->versionOptionName($location), 1);
        return \implode(':', ['mega', $blog, $lang, $location, 'v' . $ver]);
    }

    private function versionOptionName(string $location): string
    {
        return 'fatro_mega_ver_' . $location;
    }

    /** Subir versión (autoload=no en primera creación) */
    public function bumpVersion(string $location): void
    {
        $name = $this->versionOptionName($location);
        if (\get_option($name, null) === null) {
            \add_option($name, \time(), '', 'no'); // no autoload
        } else {
            \update_option($name, \time());
        }
        $this->dbg('bump_version', ['location' => $location]);
    }

    /** ===== Construcción del mega ===== */
    private function buildMenuData(string $location): array
    {
        $menu = $this->resolveMenuByLocation($location);
        if (!$menu) {
            $this->dbg('no_menu_for_location', ['location' => $location]);
            return $this->emptyMenu();
        }

        $termFields = \function_exists('get_fields') ? (\get_fields('term_' . $menu->term_id) ?: []) : [];

        // Globales (ACF del término)
        $globals = [
            'footer_megamenu'           => (string)($termFields['footer_megamenu'] ?? ''),
            'numero_de_items_a_mostrar' => (int)($termFields['numero_de_items_a_mostrar'] ?? 3),
        ];

        $items = \wp_get_nav_menu_items($menu->term_id, ['update_post_term_cache' => false]) ?: [];

        $enriched = \array_map(function ($item) use ($globals) {
            $acf = [];
            if (\function_exists('get_fields')) {
                // Lectura correcta para nav_menu_item (post meta del propio ID)
                $acf = \get_fields($item->ID) ?: [];

                // Fallback defensivo: si por alguna rareza viniera vacío, probamos el prefijo antiguo
                if (empty($acf)) {
                    $acf = \get_fields('nav_menu_item_' . $item->ID) ?: [];
                }
            }

            $cfg = [
                'objeto_de_publicacion'       => $acf['objeto_de_publicacion'] ?? null, // select
                'objeto_de_especialidad'      => $this->normalizeRelation($acf['objeto_de_especialidad'] ?? null), // term IDs
                'numero_de_items_a_mostrar'   => isset($acf['numero_de_items_a_mostrar']) ? (int)$acf['numero_de_items_a_mostrar'] : null,
                'contenido_personalizado'     => (bool)($acf['contenido_personalizado'] ?? false),
                'contenido_fecha_publicacion' => (bool)($acf['contenido_fecha_publicacion'] ?? false),
            ];

            $isRoot = ((int)$item->menu_item_parent === 0);
            $limit  = (int)($cfg['numero_de_items_a_mostrar'] ?? $globals['numero_de_items_a_mostrar'] ?? 3);

            $dynamic = [];
            $hasType = !empty($cfg['objeto_de_publicacion']);
            if ($isRoot && $cfg['contenido_fecha_publicacion'] && $hasType) {
                $dynamic = $this->resolveItemDynamic($cfg, $limit);
            } elseif ($isRoot && $cfg['contenido_fecha_publicacion'] && !$hasType) {
                $this->dbg('dyn_skip_no_type', ['item_id' => (int)$item->ID, 'title' => $item->title]);
            }

            // DEBUG: ver ACF crudo del item
            $this->dbg('acf_item', [
                'item_id' => (int) $item->ID,
                'title'   => $item->title,
                'acf'     => $acf,
            ]);

            return (object)[
                'ID'               => (int)$item->ID,
                'menu_item_parent' => (int)$item->menu_item_parent,
                'title'            => $item->title,
                'url'              => \esc_url_raw($item->url),
                'target'           => $item->target ?: '',
                'classes'          => \is_array($item->classes) ? $item->classes : [],
                'object'           => $item->object,
                'object_id'        => (int)$item->object_id,
                'type'             => $item->type,
                'config'           => $cfg,
                'dynamic'          => $dynamic,
            ];
        }, $items);

        // DEBUG: dump de cada raíz y su config
        foreach ($enriched as $it) {
            if ((int)$it->menu_item_parent === 0) {
                $this->dbg('root_item', [
                    'title'  => $it->title,
                    'cfg'    => $it->config,
                    'hasDyn' => !empty($it->dynamic),
                ]);
            }
        }

        $tree = $this->buildTree($enriched);

        $hot = $this->buildHotFromRepeater(
            \is_array($termFields['contenido_caliente'] ?? null) ? $termFields['contenido_caliente'] : [],
            (int)($termFields['numero_de_items_a_mostrar'] ?? 3)
        );

        return [
            'term' => [
                'id'     => $menu->term_id,
                'name'   => $menu->name,
                'slug'   => $menu->slug,
                'fields' => $globals,
            ],
            'tree' => $tree,
            'flat' => $enriched,
            'hot'  => $hot,
        ];
    }

    /** ===== Helpers ===== */

    protected function resolveMenuByLocation(string $location): ?\WP_Term
    {
        $locations = \get_nav_menu_locations();
        $menu_id   = $locations[$location] ?? null;
        if (!$menu_id) {
            return null;
        }
        $menu = \wp_get_nav_menu_object($menu_id);
        return $menu ?: null;
    }

    protected function buildTree(array $items): array
    {
        $byId = [];
        foreach ($items as $it) {
            $it->children   = [];
            $byId[$it->ID] = $it;
        }
        $root = [];
        foreach ($byId as $it) {
            if ($it->menu_item_parent && isset($byId[$it->menu_item_parent])) {
                $byId[$it->menu_item_parent]->children[] = $it;
            } else {
                $root[] = $it;
            }
        }
        return $root;
    }

    protected function emptyMenu(): array
    {
        return [
            'term' => ['id' => 0, 'name' => '', 'slug' => '', 'fields' => []],
            'tree' => [],
            'flat' => [],
        ];
    }

    protected function normalizeRelation($value): array
    {
        if (!$value) return [];
        if (\is_object($value) && isset($value->ID)) return [(int)$value->ID];
        if (\is_numeric($value)) return [(int)$value];
        if (\is_array($value)) {
            $out = [];
            foreach ($value as $v) {
                if (\is_object($v) && isset($v->ID))       $out[] = (int)$v->ID;
                elseif (\is_numeric($v))                   $out[] = (int)$v;
                elseif (\is_array($v) && isset($v['ID']))  $out[] = (int)$v['ID'];
            }
            return $out;
        }
        return [];
    }

    protected function buildHotFromRepeater(array $rows, int $limit): array
    {
        if (!$rows) return [];

        $cards = [];
        foreach ($rows as $r) {
            $titleOverride = \trim((string)($r['texto_personalizado'] ?? ''));
            $subtitle      = \trim((string)($r['subtitulo_personalizado'] ?? ''));
            $buttonUrl     = \is_string($r['boton'] ?? null) ? \esc_url_raw($r['boton']) : '';
            $rel           = $r['item'] ?? null;

            $posts = [];
            if (\is_object($rel) && isset($rel->ID)) {
                $posts = [$rel];
            } elseif (\is_array($rel)) {
                foreach ($rel as $p) {
                    if (\is_object($p) && isset($p->ID)) $posts[] = $p;
                }
            }
            if (!$posts) continue;

            $pid       = (int)$posts[0]->ID;
            $autoTitle = \get_the_title($pid) ?: 'Sin título';
            $url       = \get_permalink($pid) ?: '';

            $cards[] = [
                'title'       => $titleOverride !== '' ? $titleOverride : $autoTitle,
                'subtitle'    => $subtitle,
                'url'         => $url,
                'button_url'  => $buttonUrl,
                'button_text' => $buttonUrl ? 'Ver más' : '',
                'post_id'     => $pid,
            ];

            if ($limit > 0 && \count($cards) >= $limit) break;
        }

        return $cards;
    }

    protected function resolveItemDynamic(array $cfg, int $limit): array
    {
        $postType = $this->mapObjetoPublicacionToPostType($cfg['objeto_de_publicacion'] ?? null);
        if (!$postType) return [];

        $taxQuery = [];
        $esp = $cfg['objeto_de_especialidad'] ?? []; // term IDs
        if (!empty($esp)) {
            $taxQuery[] = [
                'taxonomy' => 'especialidad',
                'field'    => 'term_id',
                'terms'    => (array)$esp,
            ];
        }

        $args = [
            'post_type'           => $postType,
            'post_status'         => 'publish',
            'posts_per_page'      => $limit,
            'no_found_rows'       => true,
            'ignore_sticky_posts' => true,
            'orderby'             => 'date',
            'order'               => 'DESC',
        ];
        if (!empty($taxQuery)) {
            $args['tax_query'] = $taxQuery;
        }

        // DEBUG: args antes de la query
        $this->dbg('dyn_args', [
            'postType' => $postType,
            'limit'    => $limit,
            'taxQuery' => $taxQuery,
        ]);

        $q = new \WP_Query($args);
        $out = [];
        while ($q->have_posts()) {
            $q->the_post();
            $out[] = [
                'url'   => \get_permalink(),
                'title' => \get_the_title(),
                'date'  => \get_the_date('Y-m-d'),
            ];
        }
        \wp_reset_postdata();

        // DEBUG: resultado y SQL
        $this->dbg('dyn_result', [
            'found' => \count($out),
            'sql'   => $q->request,
        ]);

        return $out;
    }

    protected function mapObjetoPublicacionToPostType($val): ?string
    {
        if (!$val) return null;
        return [
            'post'              => 'post',       // Noticias
            'contenido-tecnico' => 'saber-mas',  // Ajusta si tu CPT real es otro
            'formacion'         => 'formacion',
            'herramienta'       => 'herramienta',
            'iniciativa'        => 'iniciativa',
            'vetsics'           => 'vetsics',
            'product'           => 'product',
        ][$val] ?? null;
    }
}
