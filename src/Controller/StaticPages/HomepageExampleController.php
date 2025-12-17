<?php

namespace App\Controller\StaticPages;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HomepageExampleController extends AbstractController
{
    // Route per la homepage
    #[Route('/', name: 'home_page_example')]
    public function index(): Response
    {
        // Renderizza la pagina con l'header
        return $this->render('StaticPages/HomePage/example.html.twig');
    }

    // Metodo richiesto da Pimcore per usare questo controller su una pagina CMS
    public function defaultAction(): Response
    {
        // In questo caso, ritorna la stessa homepage con l'header
        return $this->render('StaticPages/HomePage/example.html.twig');
    }
}
?>
