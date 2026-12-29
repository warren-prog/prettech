<?php

namespace App\Controller;

use App\Entity\Emprunt;
use App\Entity\Materiel;
use App\Form\EmpruntType;
use App\Repository\EmpruntRepository;
use App\Repository\MaterielRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/emprunts')]
final class EmpruntController extends AbstractController
{
    #[Route('', name: 'emprunt_index', methods: ['GET'])]
    public function index(EmpruntRepository $empruntRepository): Response
    {
        return $this->render('emprunt/index.html.twig', [
            'enCours' => $empruntRepository->findEnCours(),
            'rendus' => $empruntRepository->findRendus(),
        ]);
    }

    #[Route('/retards', name: 'emprunt_retards', methods: ['GET'])]
    public function retards(EmpruntRepository $empruntRepository): Response
    {
        return $this->render('emprunt/retards.html.twig', [
            'emprunts' => $empruntRepository->findEnRetard(),
        ]);
    }

    #[Route('/nouveau', name: 'emprunt_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em, MaterielRepository $materielRepository): Response
    {
        $emprunt = new Emprunt();
        // valeurs proposées par défaut : aujourd'hui, retour dans 7 jours
        $emprunt->setDateEmprunt(new \DateTimeImmutable('today'));
        $emprunt->setDateRetourPrevue(new \DateTimeImmutable('today +7 days'));

        // /emprunts/nouveau?materiel=3 : matériel présélectionné depuis sa fiche
        $materielId = $request->query->getInt('materiel');
        if ($materielId > 0) {
            $emprunt->setMateriel($materielRepository->find($materielId));
        }

        $form = $this->createForm(EmpruntType::class, $emprunt);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            $this->verifierDisponibilite($emprunt->getMateriel(), $form->get('materiel'));
        }

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($emprunt);
            $em->flush();

            $this->addFlash('success', sprintf(
                'Emprunt enregistré : %s prêté à %s jusqu\'au %s.',
                $emprunt->getMateriel()->getNom(),
                $emprunt->getEmprunteur(),
                $emprunt->getDateRetourPrevue()->format('d/m/Y')
            ));

            return $this->redirectToRoute('emprunt_index');
        }

        return $this->render('emprunt/new.html.twig', [
            'form' => $form,
        ]);
    }

    // Déclarer le retour : uniquement en POST, avec un jeton CSRF
    #[Route('/{id}/retour', name: 'emprunt_retour', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function retour(Request $request, Emprunt $emprunt, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('retour'.$emprunt->getId(), $request->getPayload()->getString('_token'))) {
            $this->addFlash('danger', 'Jeton de sécurité invalide, retour non enregistré.');

            return $this->redirectToRoute('emprunt_index');
        }

        if ($emprunt->isRendu()) {
            $this->addFlash('warning', 'Ce matériel a déjà été rendu le '.$emprunt->getDateRetour()->format('d/m/Y').'.');

            return $this->redirectToRoute('emprunt_index');
        }

        $emprunt->setDateRetour(new \DateTimeImmutable('today'));
        $em->flush();

        $this->addFlash('success', sprintf('Retour de « %s » enregistré.', $emprunt->getMateriel()->getNom()));

        return $this->redirectToRoute('emprunt_index');
    }

    /**
     * Règles métier : on ne prête pas un matériel déjà emprunté,
     * ni un matériel en réparation ou hors service.
     */
    private function verifierDisponibilite(?Materiel $materiel, FormInterface $champ): void
    {
        if ($materiel === null) {
            return;
        }

        if ($materiel->isEmprunte()) {
            $champ->addError(new FormError('Ce matériel est déjà emprunté et n\'a pas encore été rendu.'));
        } elseif ($materiel->getEtat() !== Materiel::ETAT_EN_SERVICE) {
            $champ->addError(new FormError('Ce matériel est en réparation ou hors service : il ne peut pas être emprunté.'));
        }
    }
}
