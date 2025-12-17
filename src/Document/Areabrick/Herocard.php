<?php
namespace App\Document\Areabrick;

use Pimcore\Extension\Document\Areabrick\AbstractTemplateAreabrick;

class Herocard extends AbstractTemplateAreabrick
{
    public function getName(): string
    {
        return 'Herocard'; // Nome dell'area per il Brick
    }

    public function getDescription(): string
    {
        return 'Aggiungi la herocard alla homepage';
    }

    public function getTemplate(): string
    {
        return 'areas/herocard/default.html.twig'; // Il template per il Brick
    }
}
?>