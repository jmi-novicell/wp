<?php

namespace App\View\Navigation;

class OnlyLinksWalker extends \Walker_Nav_Menu {
  // No abrir <ul>
  function start_lvl( &$output, $depth = 0, $args = null ) {}
  function end_lvl( &$output, $depth = 0, $args = null ) {}

  // No abrir <li>
  function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
    $atts = '';
    $class = 'hover:text-secondary-700 cursor-pointer';
    $atts .= ' class="' . esc_attr($class) . '"';
    $atts .= ' href="' . esc_url($item->url) . '"';
    $output .= '<a' . $atts . '>' . esc_html($item->title) . '</a>';
  }
  // No cerrar <li>
  function end_el( &$output, $item, $depth = 0, $args = null ) {}
}
