<?php

use Roots\Acorn\Application;

/*
|--------------------------------------------------------------------------
| Register The Auto Loader
|--------------------------------------------------------------------------
|
| Composer provides a convenient, automatically generated class loader for
| our theme. We will simply require it into the script here so that we
| don't have to worry about manually loading any of our classes later on.
|
*/

if (! file_exists($composer = __DIR__.'/vendor/autoload.php')) {
    wp_die(__('Error locating autoloader. Please run <code>composer install</code>.', 'sage'));
}

require $composer;

/*
|--------------------------------------------------------------------------
| Register The Bootloader
|--------------------------------------------------------------------------
|
| The first thing we will do is schedule a new Acorn application container
| to boot when WordPress is finished loading the theme. The application
| serves as the "glue" for all the components of Laravel and is
| the IoC container for the system binding all of the various parts.
|
*/

Application::configure()
    ->withProviders([
        App\Providers\ThemeServiceProvider::class,
    ])
    ->boot();

/*
|--------------------------------------------------------------------------
| Register Sage Theme Files
|--------------------------------------------------------------------------
|
| Out of the box, Sage ships with categorically named theme files
| containing common functionality and setup to be bootstrapped with your
| theme. Simply add (or remove) files from the array below to change what
| is registered alongside Sage.
|
*/

collect(['setup', 'filters'])
    ->each(function ($file) {
        if (! locate_template($file = "app/{$file}.php", true, true)) {
            wp_die(
                /* translators: %s is replaced with the relative file path */
                sprintf(__('Error locating <code>%s</code> for inclusion.', 'sage'), $file)
            );
        }
    });

add_filter( 'allowed_block_types_all', function( $allowed_block_types, $context ) {
    // Definir los bloques que quieres permitir
    $allowed_blocks = [
        'core/paragraph',
        'core/image',
        'acf/my-block',
        'acf/hero-block',
        'acf/icons-block',
        'acf/trainings-block',
        'acf/news-block',
        'acf/commitments-block',
        'acf/products-block',
        'acf/technical-block',
        'acf/twins-block',
        'acf/consulting-block',
        'acf/tools-block',
        'acf/faqs-block',
    ];

    // Puedes limitarlo según tipo de post o dejarlo global
    if (
        isset($context->post) && in_array($context->post->post_type, ['post', 'page', 'product']) // <-- añade CPTs si hace falta
    ) {
        return $allowed_blocks;
    }

    // Para todo lo demás (por ejemplo, site editor), devuelve solo estos bloques también:
    return $allowed_blocks;
}, 10, 2 );

add_action('init', function() {
    // Desregistrar bloques de WooCommerce si están registrados
    if ( class_exists('\Automattic\WooCommerce\Blocks\Package') ) {
        remove_action( 'init', [ \Automattic\WooCommerce\Blocks\Package::container()->get( \Automattic\WooCommerce\Blocks\BlockTypesController::class ), 'register_block_types' ] );
    }
}, 100 );

add_action('enqueue_block_editor_assets', function () {
    global $wp_blocks;

    echo '<script>console.log("Bloques registrados:", ' . json_encode(array_keys( WP_Block_Type_Registry::get_instance()->get_all_registered() )) . ');</script>';
});

add_action( 'admin_init', 'disable_autosave' );
function disable_autosave() {
    wp_deregister_script( 'autosave' );
}