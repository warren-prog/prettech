<?php

namespace App\Controller;

use App\Repository\EmpruntRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/emprunts')]
final class EmpruntController extends AbstractController
{
    #[Route('/retards', name: 'emprunt_retards')]
    public function retards(EmpruntRepository $empruntRepository): Response
    {
        return $this->render('emprunt/retards.html.twig', [
            'emprunts' => $empruntRepository->findEnRetard(),
        ]);
    }
}
