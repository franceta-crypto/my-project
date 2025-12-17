<?php

namespace App\Controller\Locandine;


use Pimcore\Controller\FrontendController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class LocandineController extends FrontendController
{
    public function defaultAction(): Response
    {
        return $this->render('Locandine/default.html.twig');

    }
}
?>