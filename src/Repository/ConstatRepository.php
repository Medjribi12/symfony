<?php

namespace App\Repository;

use App\Entity\Constat;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Constat>
 */
class ConstatRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Constat::class);
    }

    /**
     * Find all constats ordered by date (newest first)
     * @return Constat[] Returns an array of Constat objects
     */
    public function findAllOrdered(): array
    {
        return $this->createQueryBuilder('c')
            ->orderBy('c.DateAccident', 'DESC')
            ->getQuery()
            ->getResult()
        ;
    }

    /**
     * Find constats by status
     * @return Constat[] Returns an array of Constat objects
     */
    public function findByStatus(\App\Enum\StatusType $status): array
    {
        return $this->createQueryBuilder('c')
            ->andWhere('c.status = :status')
            ->setParameter('status', $status)
            ->orderBy('c.DateAccident', 'DESC')
            ->getQuery()
            ->getResult()
        ;
    }

    /**
     * Find constats by utilisateur
     * @return Constat[] Returns an array of Constat objects
     */
    public function findByUtilisateur(\App\Entity\Utilisateur $utilisateur): array
    {
        return $this->createQueryBuilder('c')
            ->innerJoin('c.Utilisateurs', 'u')
            ->andWhere('u.id = :userId')
            ->setParameter('userId', $utilisateur->getId())
            ->orderBy('c.DateAccident', 'DESC')
            ->getQuery()
            ->getResult()
        ;
    }

    /**
     * Search constats by location
     * @return Constat[] Returns an array of Constat objects
     */
    public function searchByLocation(string $location): array
    {
        return $this->createQueryBuilder('c')
            ->andWhere('c.LieuAccident LIKE :location')
            ->setParameter('location', '%' . $location . '%')
            ->orderBy('c.DateAccident', 'DESC')
            ->getQuery()
            ->getResult()
        ;
    }
}
