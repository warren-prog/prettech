<?php

namespace App\Repository;

use App\Entity\Categorie;
use App\Entity\Materiel;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Materiel>
 */
class MaterielRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Materiel::class);
    }

    /**
     * Filtres combinables : chaque filtre n'est ajouté que s'il est rempli.
     *
     * @return Materiel[]
     */
    public function findByFiltres(?Categorie $categorie, ?string $etat, ?string $motCle): array
    {
        $qb = $this->createQueryBuilder('m')
            ->addSelect('c')
            ->leftJoin('m.categorie', 'c')
            ->orderBy('m.reference', 'ASC');

        if ($categorie !== null) {
            $qb->andWhere('m.categorie = :categorie')
                ->setParameter('categorie', $categorie);
        }

        if ($etat !== null && $etat !== '') {
            $qb->andWhere('m.etat = :etat')
                ->setParameter('etat', $etat);
        }

        if ($motCle !== null && trim($motCle) !== '') {
            // le mot-clé est cherché dans la référence, le nom et la description
            $qb->andWhere('m.reference LIKE :motCle OR m.nom LIKE :motCle OR m.description LIKE :motCle')
                ->setParameter('motCle', '%'.trim($motCle).'%');
        }

        return $qb->getQuery()->getResult();
    }
}
