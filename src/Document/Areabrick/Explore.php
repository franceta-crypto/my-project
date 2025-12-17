<?php
namespace App\Document\Areabrick;

use Pimcore\Extension\Document\Areabrick\AbstractTemplateAreabrick;

class Explore extends AbstractTemplateAreabrick
{
    public function getName(): string
    {
        return 'explore'; // Nome dell'area per il Brick
    }

    public function getDescription(): string
    {
        return 'Aggiungi la explore card';
    }

    public function getTemplate(): string
    {
        return 'areas/explore/default.html.twig'; // Il template per il Brick
    }
}
?>