<?php

namespace App\Controller;

use Pimcore\Controller\FrontendController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Request;
use App\Model\DataObject\CarouselSlider;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class CarouselController extends FrontendController
{
    #[Route('/carousel/{id}', name: 'carousel_show')]
    public function show(Request $request, $id): Response
    {
        $carousel = CarouselSlider::getById($id);
        if (!$carousel) {
            throw new NotFoundHttpException("Carousel not found");
        }

        return $this->render('carousel/show.html.twig', [
            'carousel' => $carousel
        ]);
    }
    public function defaultAction(): Response
    {
        // In questo caso, ritorna la stessa homepage con l'header
        return $this->render('areas/carousel/default.html.twig');
    }
}
?>