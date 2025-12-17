<?php
namespace App\Document\Areabrick;

use Pimcore\Extension\Document\Areabrick\AbstractTemplateAreabrick;

class Hero extends AbstractTemplateAreabrick
{
    public function getName(): string
    {
        return 'hero'; // Nome dell'area per il Brick
    }

    public function getDescription(): string
    {
        return 'Aggiungi la hero alla homepage';
    }

    public function getTemplate(): string
    {
        return 'areas/hero/default.html.twig'; // Il template per il Brick
    }
}
?>