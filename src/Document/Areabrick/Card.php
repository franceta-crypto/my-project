<?php

namespace App\Document\Areabrick;

use Pimcore\Extension\Document\Areabrick\AbstractTemplateAreabrick;

class Card extends AbstractTemplateAreabrick
{
    public function getName(): string
    {
        return 'Card';
    }

    public function getDescription(): string
    {
        return 'Costruisci la tua card';
    }

    public function getTemplate(): string
    {
        return 'areas/card/default.html.twig'; // Il template per il Brick
    }
}
?>