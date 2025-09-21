<?php

namespace App\View\Composers;


use Roots\Acorn\View\Composer;
use App\Services\MegaMenuBuilder;
use App\View\Navigation\OnlyLinksWalker;

class Header extends Composer
{
    protected static $views = ['sections.header'];

    public function with(): array
    {
        $builder = new MegaMenuBuilder(); // <-- INSTANCIA AQUÍ

        return [
            'preNavArgs'     => $this->pre_navigation_args(),
            'primaryNavArgs' => $this->primary_navigation_args(),
            'megaCompania'   => $builder->getMenu('animales_compania_megamenu'),
            'megaVacuno'     => $builder->getMenu('vacuno_megamenu'),
            'megaPorcino'    => $builder->getMenu('porcino_megamenu'),
            'megaEquino'     => $builder->getMenu('equino_megamenu'),
        ];
    }

    protected function pre_navigation_args(): array
    {
        return [
            'theme_location' => 'pre_navigation',
            'container'      => false,
            'echo'           => false,
            'items_wrap'     => '<nav class="flex items-center gap-4 text-gray-600 text-sm font-medium">%3$s</nav>',
            'walker'         => new OnlyLinksWalker(),
        ];
    }

    protected function primary_navigation_args(): array
    {
        return [
            'theme_location' => 'primary_navigation',
            'container'      => false,
            'echo'           => false,
            'items_wrap'     => '<ul class="nav flex flex-wrap gap-6">%3$s</ul>',
            'menu_class'     => 'nav',
        ];
    }
}
