<?php

namespace App\Controller\CMSvol2\StaticPages\Homepage;


use Pimcore\Controller\FrontendController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HomepageController extends FrontendController
{
    public function defaultAction(): Response
    {
        return $this->render('CMSvol2/StaticPages/Homepage/default.html.twig');

    }
}
?>