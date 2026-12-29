<?php

namespace App\Controller;

use App\Repository\CategorieRepository;
use App\Repository\EmpruntRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(CategorieRepository $categorieRepository, EmpruntRepository $empruntRepository): Response
    {
        return $this->render('home/index.html.twig', [
            'statsCategories' => $categorieRepository->countMaterielsParCategorie(),
            'nbRetards' => count($empruntRepository->findEnRetard()),
        ]);
    }
}
