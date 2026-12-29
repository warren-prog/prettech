<?php

namespace App\Repository;

use App\Entity\Categorie;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Categorie>
 */
class CategorieRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Categorie::class);
    }

    /**
     * Nombre de matériels par catégorie (LEFT JOIN pour garder les catégories vides).
     *
     * @return array<int, array{id: int, libelle: string, nbMateriels: int}>
     */
    public function countMaterielsParCategorie(): array
    {
        return $this->createQueryBuilder('c')
            ->select('c.id', 'c.libelle', 'COUNT(m.id) AS nbMateriels')
            ->leftJoin('c.materiels', 'm')
            ->groupBy('c.id')
            ->addGroupBy('c.libelle')
            ->orderBy('c.libelle', 'ASC')
            ->getQuery()
            ->getArrayResult();
    }
}
