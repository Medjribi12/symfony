<?php

namespace App\Repository;

use App\Entity\ArchiveHistorique;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ArchiveHistorique>
 */
class ArchiveHistoriqueRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ArchiveHistorique::class);
    }

    /**
     * Find all archives ordered by date (newest first)
     * @return ArchiveHistorique[] Returns an array of ArchiveHistorique objects
     */
    public function findAllOrdered(): array
    {
        return $this->createQueryBuilder('a')
            ->orderBy('a.dateArchived', 'DESC')
            ->getQuery()
            ->getResult()
        ;
    }

    /**
     * Find archives by utilisateur
     * @return ArchiveHistorique[] Returns an array of ArchiveHistorique objects
     */
    public function findByUtilisateur(\App\Entity\Utilisateur $utilisateur): array
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.UserId = :userId')
            ->setParameter('userId', $utilisateur)
            ->orderBy('a.dateArchived', 'DESC')
            ->getQuery()
            ->getResult()
        ;
    }

    /**
     * Search archives by constat name
     * @return ArchiveHistorique[] Returns an array of ArchiveHistorique objects
     */
    public function searchByConstat(string $query): array
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.ArchiveConstat LIKE :query')
            ->setParameter('query', '%' . $query . '%')
            ->orderBy('a.dateArchived', 'DESC')
            ->getQuery()
            ->getResult()
        ;
    }
}
