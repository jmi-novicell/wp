<?php

namespace App\View\Navigation;

class FooterWalkerNavMenu extends \Walker_Nav_Menu
{
    public function start_lvl( &$output, $depth = 0, $args = null )
    {
        $indent  = str_repeat("\t", $depth);
        $output .= "\n{$indent}<ul class=\"footer-col__list space-y-2\">\n";
    }

    public function end_lvl( &$output, $depth = 0, $args = null )
    {
        $indent  = str_repeat("\t", $depth);
        $output .= "{$indent}</ul>\n";
    }

    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 )
    {
        $indent       = $depth ? str_repeat("\t", $depth) : '';
        $classes      = empty($item->classes) ? [] : (array) $item->classes;
        $has_children = in_array('menu-item-has-children', $classes, true);

        $li_classes = $classes;
        if ($depth === 0) {
            $li_classes[] = 'footer-col space-y-3';
            if ($col = get_post_meta($item->ID, '_menu_item_column_class', true)) {
                $li_classes[] = $col;
            }
        } else {
            $li_classes[] = 'footer-col__item';
        }
        $li_class_attr = trim(implode(' ', array_filter(array_unique($li_classes))));

        $attributes  = '';
        $attributes .= !empty($item->attr_title) ? ' title="'  . esc_attr($item->attr_title) . '"' : '';
        $attributes .= !empty($item->target)     ? ' target="' . esc_attr($item->target)     . '"' : '';
        $attributes .= !empty($item->xfn)        ? ' rel="'    . esc_attr($item->xfn)        . '"' : '';
        $attributes .= !empty($item->url)        ? ' href="'   . esc_url($item->url)         . '"' : '';

        $base_link_class = $depth === 0
            ? 'footer-col__title-link inline-flex items-center'
            : 'footer-col__link text-sm text-gray-500 hover:text-gray-900 dark:text-gray-300 dark:hover:text-white transition-colors';
        $link_meta  = get_post_meta($item->ID, '_menu_item_link_class', true);
        $a_classes  = trim($base_link_class . ' ' . ($link_meta ?: ''));
        $attributes .= ' class="' . esc_attr($a_classes) . '"';

        $title = apply_filters('the_title', $item->title, $item->ID);

        if ($depth === 0) {
            $output .= "{$indent}<li id=\"menu-item-{$item->ID}\" class=\"{$li_class_attr}\">";
            $title_classes = 'footer-col__title text-sm font-semibold text-gray-900 dark:text-white';
            if ($has_children) {
                $output .= '<h3 class="' . esc_attr($title_classes) . '">' . esc_html($title) . '</h3>';
            } else {
                $output .= '<h3 class="' . esc_attr($title_classes) . '"><a' . $attributes . '>' . esc_html($title) . '</a></h3>';
            }
        } else {
            $output .= "{$indent}<li id=\"menu-item-{$item->ID}\" class=\"{$li_class_attr}\">";
            $output .= '<a' . $attributes . '>' . esc_html($title) . '</a>';
        }
    }

    public function end_el( &$output, $item, $depth = 0, $args = null )
    {
        $output .= "</li>\n";
    }
}
