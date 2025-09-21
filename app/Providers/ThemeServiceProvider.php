<?php

namespace App\Providers;

use Roots\Acorn\Sage\SageServiceProvider;
use App\Services\MegaMenuBuilder;

class ThemeServiceProvider extends SageServiceProvider
{
    public function register()
    {
        parent::register();
    }

    public function boot()
    {
        parent::boot();

        // Solo Bud/ACF/menús. Nada de Vite aquí.
        $this->registerBlocks();
        $this->setupMenuCacheInvalidation();
    }

    /**
     * Registrar bloques ACF
     */
    protected function registerBlocks(): void
    {
        $blocks = [
            \App\Blocks\MyBlock::class,
            \App\Blocks\CommitentsBlock::class,
            \App\Blocks\FaqsBlock::class,
            \App\Blocks\HeroBlock::class,
            \App\Blocks\IconsBlock::class,
            \App\Blocks\NewsBlock::class,
            \App\Blocks\ProductsBlock::class,
            \App\Blocks\TrainingsBlock::class,
        ];

        foreach ($blocks as $block) {
            if (\class_exists($block)) {
                $this->blocks([$block]);
            }
        }
    }

    /**
     * Configurar invalidación de caché de menús
     */
    protected function setupMenuCacheInvalidation(): void
    {
        \add_action('wp_update_nav_menu', function ($menu_id) {
            $this->bumpByMenuId((int) $menu_id);
        }, 10, 1);

        \add_action('save_post_nav_menu_item', function ($post_id) {
            $menus = \wp_get_post_terms($post_id, 'nav_menu', ['fields' => 'ids']);
            if (\is_wp_error($menus) || empty($menus)) return;
            foreach ($menus as $menu_id) {
                $this->bumpByMenuId((int) $menu_id);
            }
        }, 10, 1);

        \add_action('acf/save_post', function ($post_id) {
            if (\is_string($post_id) && \str_starts_with($post_id, 'term_')) {
                $term_id = (int) \substr($post_id, 5);
                $this->bumpByMenuTermId($term_id);
            }
        }, 10, 1);

        \add_action('acf/save_post', function ($post_id) {
            if (\is_numeric($post_id) && \get_post_type((int)$post_id) === 'nav_menu_item') {
                $menus = \wp_get_post_terms((int)$post_id, 'nav_menu', ['fields' => 'ids']);
                if (!\is_wp_error($menus)) {
                    foreach ($menus as $menu_id) {
                        $this->bumpByMenuId((int)$menu_id);
                    }
                }
            }
        }, 10, 1);

        \add_action('update_option_theme_mods_' . \get_option('stylesheet'), function ($old, $new) {
            $oldLoc = $old['nav_menu_locations'] ?? [];
            $newLoc = $new['nav_menu_locations'] ?? [];
            if ($oldLoc === $newLoc) return;

            $builder = new \App\Services\MegaMenuBuilder();

            $allLocs = \array_unique(\array_merge(\array_keys($oldLoc), \array_keys($newLoc)));
            foreach ($allLocs as $loc) {
                if (($oldLoc[$loc] ?? null) !== ($newLoc[$loc] ?? null)) {
                    $builder->bumpVersion($loc);
                }
            }
        }, 10, 2);
    }

    private function bumpByMenuId(int $menu_id): void
    {
        $locations = \get_nav_menu_locations();
        if (empty($locations)) return;

        $builder = new MegaMenuBuilder();
        foreach ($locations as $loc => $id) {
            if ((int)$id === $menu_id) {
                $builder->bumpVersion($loc);
            }
        }
    }

    private function bumpByMenuTermId(int $term_id): void
    {
        $locations = \get_nav_menu_locations();
        if (empty($locations)) return;

        $builder = new MegaMenuBuilder();
        foreach ($locations as $loc => $id) {
            if ((int)$id === $term_id) {
                $builder->bumpVersion($loc);
            }
        }
    }

    // (Opcional) Precalienta la caché tras bump
    private function prewarmLocationsByMenuId(int $menu_id): void
    {
        $locations = \get_nav_menu_locations();
        if (empty($locations)) return;

        $builder = new MegaMenuBuilder();
        foreach ($locations as $loc => $id) {
            if ((int)$id === $menu_id) {
                $builder->getMenu($loc);
            }
        }
    }
}
