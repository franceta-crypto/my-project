<?php

namespace App\Document\Areabrick;

use Pimcore\Extension\Document\Areabrick\AbstractTemplateAreabrick;

class Landscape extends AbstractTemplateAreabrick
{
    public function getName(): string
    {
        return 'Landscape';
    }

    public function getDescription(): string
    {
        return 'Costruisci la tua card orizzontale';
    }

    public function getTemplate(): string
    {
        return 'areas/landscape/default.html.twig'; // Il template per il Brick
    }
}
?>