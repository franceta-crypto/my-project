<?php

namespace App\Controller\StaticPages;

use Pimcore\Model\DataObject\Temp;
use Pimcore\Model\DataObject\Autore\Listing as AutoreListing;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class EanDetailPageController extends AbstractController
{
    #[Route('/EAN/{slug}', name: 'temp_show_by_slug')]
    public function showBySlug(string $slug): Response
    {
        $path = '/EAN/' . $slug;
        $temp = Temp::getByPath($path);

        if (!$temp instanceof Temp) {
            throw $this->createNotFoundException("Oggetto Temp non trovato.");
        }

        $autoreNome = $temp->getAutore();
        $autore = null;

        $autori = new AutoreListing();
        foreach ($autori as $a) {
            if (trim($a->getNome()) === trim($autoreNome)) {
                $autore = $a;
                break;
            }
        }

        return $this->render('StaticPages/DetailPage/EAN/default.html.twig', [
            'temp' => $temp,
            'autore' => $autore,
        ]);
    }

    public function defaultAction(): Response
    {
        return new Response('Default action della pagina EAN.');
    }
}
?>