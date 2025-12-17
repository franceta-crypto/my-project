<?php

namespace App\Controller\Snippets;

use Pimcore\Controller\FrontendController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class SnippetTestController extends FrontendController
{
    public function defaultAction(): Response
    {
        return $this->render('Snippets/test.html.twig');
    }
}
?>