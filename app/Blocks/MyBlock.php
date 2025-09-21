<?php
// app/Blocks/MyBlock.php

namespace App\Blocks;

use Log1x\AcfComposer\Block;
use StoutLogic\AcfBuilder\FieldsBuilder;

class MyBlock extends Block
{
    /**
     * El nombre del bloque (aparece en el editor de WordPress).
     *
     * @var string
     */
    public $name = 'My Block';

    /**
     * Descripción del bloque.
     *
     * @var string
     */
    public $description = 'Un bloque personalizado con ACF Composer.';

    /**
     * Categoría donde aparecerá el bloque.
     *
     * @var string
     */
    public $category = 'custom';

    /**
     * Icono del bloque (Dashicons).
     *
     * @var string
     */
    public $icon = 'admin-comments';

    /**
     * Palabras clave del bloque.
     *
     * @var array
     */
    public $keywords = ['acf', 'bloque', 'personalizado'];

    /**
     * Características soportadas.
     *
     * @var array
     */
    public $supports = [
        'align' => false,
        'anchor' => true,
        'mode' => true,
    ];

    /**
     * Modo inicial del bloque.
     *
     * @var string
     */
    public $mode = 'edit';

    /**
     * Campos disponibles para la vista.
     *
     * @return array
     */
    public function with()
    {
        return [
            'title' => get_field('titulo_del_bloque'),
            'content' => get_field('contenido_del_bloque'),
        ];
    }

    /**
     * Definición de campos ACF con acf-builder.
     *
     * @return \StoutLogic\AcfBuilder\FieldsBuilder
     */
    public function fields()
    {
        $block = new FieldsBuilder('my_block');
        return $block;
    }
}
