<?php

namespace App\Entity;

use App\Repository\MaterielRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: MaterielRepository::class)]
class Materiel
{
    // Les trois états possibles d'un matériel
    public const ETAT_EN_SERVICE = 'en_service';
    public const ETAT_EN_REPARATION = 'en_reparation';
    public const ETAT_HORS_SERVICE = 'hors_service';

    public const ETATS = [
        'En service' => self::ETAT_EN_SERVICE,
        'En réparation' => self::ETAT_EN_REPARATION,
        'Hors service' => self::ETAT_HORS_SERVICE,
    ];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 20)]
    #[Assert\NotBlank(message: 'La référence est obligatoire.')]
    #[Assert\Length(max: 20)]
    private ?string $reference = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'Le nom est obligatoire.')]
    #[Assert\Length(max: 100)]
    private ?string $nom = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $dateAchat = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    #[Assert\Positive(message: 'La valeur doit être positive.')]
    private ?string $valeur = null;

    #[ORM\Column(length: 20)]
    #[Assert\NotBlank]
    #[Assert\Choice(choices: self::ETATS, message: 'État invalide.')]
    private ?string $etat = self::ETAT_EN_SERVICE;

    // Côté propriétaire : la clé étrangère categorie_id est dans la table materiel
    #[ORM\ManyToOne(inversedBy: 'materiels')]
    private ?Categorie $categorie = null;

    /**
     * @var Collection<int, Emprunt>
     */
    #[ORM\OneToMany(targetEntity: Emprunt::class, mappedBy: 'materiel')]
    #[ORM\OrderBy(['dateEmprunt' => 'DESC'])]
    private Collection $emprunts;

    public function __construct()
    {
        $this->emprunts = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getReference(): ?string
    {
        return $this->reference;
    }

    public function setReference(string $reference): static
    {
        $this->reference = $reference;

        return $this;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getDateAchat(): ?\DateTimeImmutable
    {
        return $this->dateAchat;
    }

    public function setDateAchat(?\DateTimeImmutable $dateAchat): static
    {
        $this->dateAchat = $dateAchat;

        return $this;
    }

    public function getValeur(): ?string
    {
        return $this->valeur;
    }

    public function setValeur(?string $valeur): static
    {
        $this->valeur = $valeur;

        return $this;
    }

    public function getEtat(): ?string
    {
        return $this->etat;
    }

    public function setEtat(string $etat): static
    {
        $this->etat = $etat;

        return $this;
    }

    public function getCategorie(): ?Categorie
    {
        return $this->categorie;
    }

    public function setCategorie(?Categorie $categorie): static
    {
        $this->categorie = $categorie;

        return $this;
    }

    /**
     * @return Collection<int, Emprunt>
     */
    public function getEmprunts(): Collection
    {
        return $this->emprunts;
    }

    // Vrai si un emprunt est en cours (pas encore de date de retour)
    public function isEmprunte(): bool
    {
        foreach ($this->emprunts as $emprunt) {
            if (!$emprunt->isRendu()) {
                return true;
            }
        }

        return false;
    }

    // Règle métier : seul un matériel en service et non emprunté peut être prêté
    public function isDisponible(): bool
    {
        return $this->etat === self::ETAT_EN_SERVICE && !$this->isEmprunte();
    }

    public function __toString(): string
    {
        return $this->reference.' - '.$this->nom;
    }
}
