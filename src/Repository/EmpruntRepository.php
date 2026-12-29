<?php

namespace App\Repository;

use App\Entity\Emprunt;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Emprunt>
 */
class EmpruntRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Emprunt::class);
    }

    /**
     * Emprunts non rendus dont la date de retour prévue est dépassée.
     *
     * @return Emprunt[]
     */
    public function findEnRetard(): array
    {
        return $this->createQueryBuilder('e')
            ->addSelect('m', 'p')
            ->join('e.materiel', 'm')
            ->join('e.emprunteur', 'p')
            ->where('e.dateRetour IS NULL')
            ->andWhere('e.dateRetourPrevue < :aujourdhui')
            ->setParameter('aujourdhui', new \DateTimeImmutable('today'))
            ->orderBy('e.dateRetourPrevue', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Emprunts pas encore rendus, du retour prévu le plus proche au plus lointain.
     *
     * @return Emprunt[]
     */
    public function findEnCours(): array
    {
        return $this->createQueryBuilder('e')
            ->addSelect('m', 'p')
            ->join('e.materiel', 'm')
            ->join('e.emprunteur', 'p')
            ->where('e.dateRetour IS NULL')
            ->orderBy('e.dateRetourPrevue', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Derniers emprunts rendus.
     *
     * @return Emprunt[]
     */
    public function findRendus(int $limite = 20): array
    {
        return $this->createQueryBuilder('e')
            ->addSelect('m', 'p')
            ->join('e.materiel', 'm')
            ->join('e.emprunteur', 'p')
            ->where('e.dateRetour IS NOT NULL')
            ->orderBy('e.dateRetour', 'DESC')
            ->setMaxResults($limite)
            ->getQuery()
            ->getResult();
    }
}
