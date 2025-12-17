<?php

namespace App\Controller\Snippets;

use Pimcore\Controller\FrontendController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CardController extends FrontendController
{
    public function defaultAction(): Response
    {
        return $this->render('Snippets/Card/default.html.twig');
    }
}
?>