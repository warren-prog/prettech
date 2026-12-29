<?php

namespace App\Controller;

use App\Entity\Materiel;
use App\Repository\CategorieRepository;
use App\Repository\MaterielRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/materiels')]
final class MaterielController extends AbstractController
{
    #[Route('', name: 'materiel_index')]
    public function index(Request $request, MaterielRepository $materielRepository, CategorieRepository $categorieRepository): Response
    {
        // Lecture des filtres dans l'URL : /materiels?categorie=1&etat=en_service&q=dell
        $categorieId = $request->query->getInt('categorie');
        $etat = $request->query->getString('etat');
        $motCle = $request->query->getString('q');

        $categorie = $categorieId > 0 ? $categorieRepository->find($categorieId) : null;

        return $this->render('materiel/index.html.twig', [
            'materiels' => $materielRepository->findByFiltres($categorie, $etat, $motCle),
            'categories' => $categorieRepository->findBy([], ['libelle' => 'ASC']),
            'etats' => Materiel::ETATS,
            'filtres' => ['categorie' => $categorieId, 'etat' => $etat, 'q' => $motCle],
        ]);
    }

    // Symfony charge automatiquement le Materiel grâce à {id} (404 s'il n'existe pas)
    #[Route('/{id}', name: 'materiel_show', requirements: ['id' => '\d+'])]
    public function show(Materiel $materiel): Response
    {
        return $this->render('materiel/show.html.twig', [
            'materiel' => $materiel,
        ]);
    }
}
