<?php

namespace App\Controller\CMSvol2\Snippets;

use Pimcore\Controller\FrontendController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HeaderController extends FrontendController
{
    /**
     */
    public function defaultAction(): Response
    {
        return $this->render('CMSvol2/Snippets/Header/default.html.twig');
    }
}
?>