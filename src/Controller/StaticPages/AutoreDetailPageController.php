<?php

namespace App\Controller\StaticPages;

use Pimcore\Model\DataObject\Autore;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AutoreDetailPageController extends AbstractController
{
    // Route per visualizzare un autore basato sullo slug
    #[Route('/autore/{slug}', name: 'autore_detail')]
    public function showBySlug(string $slug): Response
    {
        // Costruisce il path dell'oggetto basato sullo slug
        $path = '/Autori/' . $slug;

        // Recupera l'oggetto Autore usando il path
        $autore = Autore::getByPath($path);

        // Se l'autore non esiste, mostra errore 404
        if (!$autore instanceof Autore) {
            throw $this->createNotFoundException("Autore non trovato per slug: " . $slug);
        }

        // Renderizza il template e passa l'autore e i libri associati
        return $this->render('StaticPages/DetailPage/Autore/default.html.twig', [
            'autore' => $autore,
            'libri' => $autore->getLibri(), // reverse relation
        ]);
    }

    // Metodo defaultAction richiesto da Pimcore se associato a un documento CMS
    public function defaultAction(): Response
    {
        return new Response('Questa è la defaultAction per AutoreDetailPageController');
    }
}
?>
