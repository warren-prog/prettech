<?php

namespace App\Entity;

use App\Repository\EmpruntRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: EmpruntRepository::class)]
class Emprunt
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    // Un emprunt concerne UN matériel ; un matériel a PLUSIEURS emprunts
    #[ORM\ManyToOne(inversedBy: 'emprunts')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'Choisissez un matériel.')]
    private ?Materiel $materiel = null;

    // Un emprunt concerne UN emprunteur ; un emprunteur a PLUSIEURS emprunts
    #[ORM\ManyToOne(inversedBy: 'emprunts')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'Choisissez un emprunteur.')]
    private ?Emprunteur $emprunteur = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    #[Assert\NotNull(message: "La date d'emprunt est obligatoire.")]
    private ?\DateTimeImmutable $dateEmprunt = null;

    // Règle métier : la date de retour prévue est postérieure à la date d'emprunt
    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    #[Assert\NotNull(message: 'La date de retour prévue est obligatoire.')]
    #[Assert\GreaterThan(propertyPath: 'dateEmprunt', message: "La date de retour prévue doit être après la date d'emprunt.")]
    private ?\DateTimeImmutable $dateRetourPrevue = null;

    // Reste NULL tant que le matériel n'est pas rendu
    #[ORM\Column(type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $dateRetour = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMateriel(): ?Materiel
    {
        return $this->materiel;
    }

    public function setMateriel(?Materiel $materiel): static
    {
        $this->materiel = $materiel;

        return $this;
    }

    public function getEmprunteur(): ?Emprunteur
    {
        return $this->emprunteur;
    }

    public function setEmprunteur(?Emprunteur $emprunteur): static
    {
        $this->emprunteur = $emprunteur;

        return $this;
    }

    public function getDateEmprunt(): ?\DateTimeImmutable
    {
        return $this->dateEmprunt;
    }

    public function setDateEmprunt(?\DateTimeImmutable $dateEmprunt): static
    {
        $this->dateEmprunt = $dateEmprunt;

        return $this;
    }

    public function getDateRetourPrevue(): ?\DateTimeImmutable
    {
        return $this->dateRetourPrevue;
    }

    public function setDateRetourPrevue(?\DateTimeImmutable $dateRetourPrevue): static
    {
        $this->dateRetourPrevue = $dateRetourPrevue;

        return $this;
    }

    public function getDateRetour(): ?\DateTimeImmutable
    {
        return $this->dateRetour;
    }

    public function setDateRetour(?\DateTimeImmutable $dateRetour): static
    {
        $this->dateRetour = $dateRetour;

        return $this;
    }

    public function isRendu(): bool
    {
        return $this->dateRetour !== null;
    }

    // Non rendu et date prévue dépassée
    public function isEnRetard(): bool
    {
        return !$this->isRendu() && $this->dateRetourPrevue < new \DateTimeImmutable('today');
    }
}
