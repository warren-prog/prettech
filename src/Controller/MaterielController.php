<?php

namespace App\Controller;

use App\Entity\Materiel;
use App\Form\MaterielType;
use App\Repository\CategorieRepository;
use App\Repository\MaterielRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/materiels')]
final class MaterielController extends AbstractController
{
    #[Route('', name: 'materiel_index', methods: ['GET'])]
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

    #[Route('/nouveau', name: 'materiel_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $materiel = new Materiel();
        $form = $this->createForm(MaterielType::class, $materiel);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($materiel);
            $em->flush();

            $this->addFlash('success', 'Le matériel « '.$materiel->getNom().' » a été ajouté.');

            return $this->redirectToRoute('materiel_show', ['id' => $materiel->getId()]);
        }

        // si le formulaire est invalide, render() renvoie un code 422 et affiche les erreurs
        return $this->render('materiel/new.html.twig', [
            'form' => $form,
        ]);
    }

    // Symfony charge automatiquement le Materiel grâce à {id} (404 s'il n'existe pas)
    #[Route('/{id}', name: 'materiel_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Materiel $materiel): Response
    {
        return $this->render('materiel/show.html.twig', [
            'materiel' => $materiel,
        ]);
    }

    #[Route('/{id}/modifier', name: 'materiel_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(Request $request, Materiel $materiel, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(MaterielType::class, $materiel);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // pas besoin de persist() : Doctrine suit déjà cet objet
            $em->flush();

            $this->addFlash('success', 'Le matériel a été modifié.');

            return $this->redirectToRoute('materiel_show', ['id' => $materiel->getId()]);
        }

        return $this->render('materiel/edit.html.twig', [
            'materiel' => $materiel,
            'form' => $form,
        ]);
    }

    // Suppression : uniquement en POST, avec un jeton CSRF
    #[Route('/{id}/supprimer', name: 'materiel_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(Request $request, Materiel $materiel, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('delete'.$materiel->getId(), $request->getPayload()->getString('_token'))) {
            $this->addFlash('danger', 'Jeton de sécurité invalide, suppression annulée.');

            return $this->redirectToRoute('materiel_show', ['id' => $materiel->getId()]);
        }

        // Règle métier : un matériel qui possède des emprunts ne peut pas être supprimé
        if (!$materiel->getEmprunts()->isEmpty()) {
            $this->addFlash('warning', sprintf(
                'Impossible de supprimer « %s » : il possède %d emprunt(s) dans son historique. Passez-le plutôt « hors service ».',
                $materiel->getNom(),
                $materiel->getEmprunts()->count()
            ));

            return $this->redirectToRoute('materiel_show', ['id' => $materiel->getId()]);
        }

        $em->remove($materiel);
        $em->flush();

        $this->addFlash('success', 'Le matériel a été supprimé.');

        return $this->redirectToRoute('materiel_index');
    }
}
