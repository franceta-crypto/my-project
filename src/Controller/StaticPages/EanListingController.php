<?php

namespace App\Controller\StaticPages;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Pimcore\Model\DataObject\Temp; // Assicurati che ci sia l'importazione del namespace corretto

class EanListingController extends AbstractController
{
    // Route per visualizzare la lista degli EAN
    #[\Symfony\Component\Routing\Annotation\Route('/EAN', name: 'ean_listing')]
    public function list(): Response
    {
        // Recupera tutti gli oggetti Temp (EAN) ordinati per "ean"
        $eanListing = new Temp\Listing();  // Usa il namespace corretto per Temp\Listing
        $eanListing->setOrderKey("ean");   // Ordina per campo "ean"
        $eanListing->setOrder("asc");      // Ordinamento ascendente

        // Passa la variabile eanListing al template
        return $this->render('StaticPages/Listing/EAN/default.html.twig', [
            'eanListing' => $eanListing, // Passa gli oggetti al template
        ]);
    }

    // Metodo richiesto da Pimcore per usare questo controller su una pagina CMS
    public function defaultAction(): Response
    {
        // Anche qui, usa il namespace corretto per Temp\Listing
        $eanListing = new Temp\Listing();  // Usa il namespace corretto per Temp\Listing
        $eanListing->setOrderKey("ean");
        $eanListing->setOrder("asc");

        // Passa la variabile eanListing al template
        return $this->render('StaticPages/Listing/EAN/default.html.twig', [
            'eanListing' => $eanListing, // Passa gli oggetti al template
        ]);
    }
}
?>
