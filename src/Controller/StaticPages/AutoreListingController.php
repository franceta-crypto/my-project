<?php

namespace App\Controller\StaticPages;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Pimcore\Model\DataObject\Autore;

class AutoreListingController extends AbstractController
{
    #[\Symfony\Component\Routing\Annotation\Route('/autori', name: 'autore_listing')]
    public function list(): Response
    {
        // Recupera tutti gli autori ordinati per nome
        $autori = new Autore\Listing();
        $autori->setOrderKey("nome");
        $autori->setOrder("asc");

        return $this->render('StaticPages/Listing/Autore/default.html.twig', [
            'autori' => $autori,
        ]);
    }

    // Metodo richiesto da Pimcore per usare questo controller su una pagina CMS
    public function defaultAction(): Response
    {
        $autori = new Autore\Listing();
        $autori->setOrderKey("nome");
        $autori->setOrder("asc");

        return $this->render('StaticPages/Listing/Autore/default.html.twig', [
            'autori' => $autori,
        ]);
    }
}
?>