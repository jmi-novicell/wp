<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;
use App\View\Navigation\FooterWalkerNavMenu;

class Footer extends Composer
{
    protected static $views = ['sections.footer'];

    public function with(): array
    {
        $fields = $this->get_menu_acf_fields();

        return [
            'footerMenuArgs' => $this->main_footer_navigation(),
            'footerFields'   => $fields,
        ];
    }

    protected function main_footer_navigation(): array
    {
        return [
            'theme_location' => 'footer_navigation',
            'container'      => false,
            'echo'           => false,
            'items_wrap'     => '<ul class="footer-nav grid grid-cols-2 md:grid-cols-4 gap-8">%3$s</ul>',
            'walker'         => new FooterWalkerNavMenu(),
        ];
    }

    protected function get_menu_acf_fields(): array
    {
        $menu = $this->resolveMenuByLocation('footer_navigation');
        if (!$menu) {
            return $this->emptyFooter();
        }

        $raw = function_exists('get_fields') ? (get_fields('term_' . $menu->term_id) ?: []) : [];

        // LOGO
        $normLogo = $this->normalizeImage($raw['logo'] ?? null);

        // REDES
        $normSocial = [];
        if (!empty($raw['redes_sociales']) && is_array($raw['redes_sociales'])) {
            foreach ($raw['redes_sociales'] as $item) {
                // soporta nombre_red_social/enlace_red_social o url/icono
                $url   = $item['enlace_red_social'] ?? $item['url'] ?? '';
                $label = $item['nombre_red_social'] ?? $item['label'] ?? '';
                $icon  = $this->normalizeImage($item['icono'] ?? $item['icon'] ?? null);

                if ($url) {
                    $normSocial[] = [
                        'url'   => esc_url_raw($url),
                        'label' => is_string($label) ? $label : '',
                        'icon'  => $icon, // null o ['url','alt']
                    ];
                }
            }
        }

        // ENLACES LEGALES
        $normLegal = [];
        if (!empty($raw['enlaces_legales']) && is_array($raw['enlaces_legales'])) {
            foreach ($raw['enlaces_legales'] as $row) {
                // Soporta varios formatos: url/titulo, enlace_a_pagina (URL/ID/objeto), link ACF, post object
                $linkField = $row['enlace_a_pagina'] ?? $row['url'] ?? ($row['link'] ?? null);
                $titleIn   = $row['titulo'] ?? $row['title'] ?? null;

                [$url, $title] = $this->resolveLink($linkField, $titleIn);
                if ($url) {
                    $normLegal[] = ['url' => $url, 'title' => $title];
                }
            }
        }

        return [
            'logo'              => $normLogo,
            'texto_descriptivo' => (string) ($raw['texto_descriptivo'] ?? ''),
            'redes_sociales'    => $normSocial,
            'copyright'         => (string) ($raw['copyright'] ?? ''),
            'enlaces_legales'   => $normLegal,
        ];
    }

    /** ----------------- Helpers ----------------- */

    protected function resolveMenuByLocation(string $location): ?\WP_Term
    {
        $locations = get_nav_menu_locations();
        $menu_id   = $locations[$location] ?? null;
        if (!$menu_id) return null;
        $menu = wp_get_nav_menu_object($menu_id);
        return $menu ?: null;
    }

    protected function emptyFooter(): array
    {
        return [
            'logo'              => null,
            'texto_descriptivo' => '',
            'redes_sociales'    => [],
            'copyright'         => '',
            'enlaces_legales'   => [],
        ];
    }

    /**
     * Acepta: array ACF (con url/alt), ID de adjunto, URL
     */
    protected function normalizeImage($value): ?array
    {
        if (is_array($value) && !empty($value['url'])) {
            return [
                'url' => $value['url'],
                'alt' => (string) ($value['alt'] ?? ''),
            ];
        }

        if (is_numeric($value)) {
            $src = wp_get_attachment_image_src((int) $value, 'full');
            if ($src) {
                $alt = get_post_meta((int) $value, '_wp_attachment_image_alt', true) ?: '';
                return ['url' => $src[0], 'alt' => $alt];
            }
        }

        if (is_string($value) && filter_var($value, FILTER_VALIDATE_URL)) {
            return ['url' => $value, 'alt' => ''];
        }

        return null;
    }

    /**
     * Devuelve [url, title]
     * Soporta: URL string | post ID | ACF Link array | WP_Post | Post Object ACF.
     * Si no hay título, intenta:
     *  - get_the_title si es interna
     *  - generar desde el path como fallback.
     */
    protected function resolveLink($linkField, $titleIn = null): array
    {
        $url = '';
        $title = is_string($titleIn) ? trim($titleIn) : '';

        // Caso ACF Link (array con 'url','title')
        if (is_array($linkField)) {
            if (!empty($linkField['url'])) {
                $url   = (string) $linkField['url'];
                $title = $title ?: (string) ($linkField['title'] ?? '');
            } elseif (!empty($linkField['ID'])) {
                $url   = get_permalink((int) $linkField['ID']);
                $title = $title ?: get_the_title((int) $linkField['ID']);
            }
        }
        // Caso ID numérico
        elseif (is_numeric($linkField)) {
            $url   = get_permalink((int) $linkField);
            $title = $title ?: get_the_title((int) $linkField);
        }
        // Caso WP_Post
        elseif (is_object($linkField) && isset($linkField->ID)) {
            $url   = get_permalink((int) $linkField->ID);
            $title = $title ?: get_the_title((int) $linkField->ID);
        }
        // Caso URL string
        elseif (is_string($linkField) && $linkField !== '') {
            $url = $linkField;
        }

        $url = $url ? esc_url_raw($url) : '';

        if ($url && $title === '') {
            $post_id = function_exists('url_to_postid') ? url_to_postid($url) : 0;
            if ($post_id) {
                $title = get_the_title($post_id) ?: '';
            }
        }

        if ($url && $title === '') {
            // Fallback desde el path
            $path  = parse_url($url, PHP_URL_PATH);
            $base  = $path ? trim(basename(rtrim($path, '/')), '-_/') : $url;
            $title = $base ? ucwords(str_replace(['-', '_'], ' ', $base)) : $url;
        }

        return [$url ?: '', $title];
    }
}
