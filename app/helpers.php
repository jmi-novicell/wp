<?php

if (! function_exists('svg_icon')) {
    /**
     * Renderiza un icono SVG desde el sprite.
     *
     * @param  string  $name   El ID del icono en el sprite
     * @param  string  $class  Clases CSS adicionales
     * @param  array   $attrs  Otros atributos html (['aria-hidden' => 'true'])
     * @return string
     */
    function svg_icon($name, $class = '', $attrs = [])
    {
        $basePath = get_template_directory_uri() . '/public/build/resources/svg/icons.svg';
        $attributes = '';
        foreach ($attrs as $key => $value) {
            $attributes .= ' ' . $key . '="' . esc_attr($value) . '"';
        }

        return <<<HTML
<svg class="icon icon-{$name} {$class}"{$attributes}>
  <use xlink:href="{$basePath}#{$name}"></use>
</svg>
HTML;
    }
}

use Illuminate\Support\Facades\Blade;

// Directiva @svg('icono', 'clase', ['attr' => 'valor'])
Blade::directive('svg', function ($expression) {
    return "<?php echo svg_icon($expression); ?>";
});
