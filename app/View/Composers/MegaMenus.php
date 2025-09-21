<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;
use App\Services\MegaMenuBuilder;

class MegaMenus extends Composer
{
    protected static $views = [
        'sections.megamenus.*', // o donde vayas a pintarlos
        'partials.header',      // si los usas desde el header
    ];

    public function with(): array
    {
        $builder = new MegaMenuBuilder();

        return [
            'megaCompania' => $builder->getMenu('animales_compania_megamenu'),
            'megaVacuno'   => $builder->getMenu('vacuno_megamenu'),
            'megaPorcino'  => $builder->getMenu('porcino_megamenu'),
            'megaEquino'   => $builder->getMenu('equino_megamenu'),
        ];
    }
}
