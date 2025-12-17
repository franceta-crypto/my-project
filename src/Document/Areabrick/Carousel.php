<?php
namespace App\Document\Areabrick;

use Pimcore\Extension\Document\Areabrick\AbstractTemplateAreabrick;

class Carousel extends AbstractTemplateAreabrick
{
    public function getName(): string
    {
        return 'carousel'; // Nome dell'area per il Brick
    }

    public function getDescription(): string
    {
        return 'Carosello';
    }

    public function getTemplate(): string
    {
        return 'areas/carousel/default.html.twig'; // Il template per il Brick
    }
}
?>