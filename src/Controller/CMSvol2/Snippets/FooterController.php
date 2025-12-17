<?php

namespace App\Controller\CMSvol2\Snippets;

use Pimcore\Controller\FrontendController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class FooterController extends FrontendController
{
    /**
     */
    public function defaultAction(): Response
    {
        return $this->render('CMSvol2/Snippets/Footer/default.html.twig');
    }
}
?>