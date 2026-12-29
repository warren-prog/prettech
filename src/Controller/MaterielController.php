<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/materiels')]
final class MaterielController extends AbstractController
{
    #[Route('', name: 'materiel_index')]
    public function index(): Response
    {
        return $this->render('materiel/index.html.twig', [
            'materiels' => $this->getMaterielsFictifs(),
        ]);
    }

    // requirements : {id} doit être un nombre, sinon la route ne correspond pas
    #[Route('/{id}', name: 'materiel_show', requirements: ['id' => '\d+'])]
    public function show(int $id): Response
    {
        $materiels = $this->getMaterielsFictifs();

        if (!isset($materiels[$id])) {
            throw $this->createNotFoundException('Matériel introuvable.');
        }

        return $this->render('materiel/show.html.twig', [
            'materiel' => $materiels[$id],
        ]);
    }

    /**
     * Données fictives en attendant la base de données (jalon 3).
     * La clé du tableau sert d'identifiant.
     */
    private function getMaterielsFictifs(): array
    {
        return [
            1 => ['id' => 1, 'reference' => 'PC-001', 'nom' => 'Dell Latitude 5440', 'categorie' => 'Ordinateur portable', 'etat' => 'en_service', 'valeur' => 950.00, 'dateAchat' => '2024-09-02', 'description' => 'i5, 16 Go RAM, SSD 512 Go'],
            2 => ['id' => 2, 'reference' => 'PC-002', 'nom' => 'MacBook Air M2', 'categorie' => 'Ordinateur portable', 'etat' => 'en_reparation', 'valeur' => 1199.00, 'dateAchat' => '2023-10-15', 'description' => 'Écran à changer'],
            3 => ['id' => 3, 'reference' => 'CAM-001', 'nom' => 'Canon EOS M50', 'categorie' => 'Caméra', 'etat' => 'en_service', 'valeur' => 650.00, 'dateAchat' => '2022-03-10', 'description' => 'Avec objectif 15-45 mm'],
            4 => ['id' => 4, 'reference' => 'VP-001', 'nom' => 'Epson EB-W51', 'categorie' => 'Vidéoprojecteur', 'etat' => 'hors_service', 'valeur' => 480.00, 'dateAchat' => '2020-01-20', 'description' => 'Lampe grillée'],
            5 => ['id' => 5, 'reference' => 'NET-001', 'nom' => 'Kit Cisco (switch + câbles)', 'categorie' => 'Kit réseau', 'etat' => 'en_service', 'valeur' => 320.00, 'dateAchat' => '2025-02-05', 'description' => 'Switch 8 ports, 10 câbles RJ45'],
        ];
    }
}
