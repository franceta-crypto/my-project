<?php
namespace App\Document\Areabrick;

use Pimcore\Extension\Document\Areabrick\AbstractTemplateAreabrick;

class Header extends AbstractTemplateAreabrick
{
    public function getName(): string
    {
        return 'header'; // Nome dell'area per il Brick
    }

    public function getDescription(): string
    {
        return 'Un singolo elemento del menu della header';
    }

    public function getTemplate(): string
    {
        return 'areas/header/default.html.twig'; // Il template per il Brick
    }
}
?>