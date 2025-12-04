<?php

namespace App\Repository;

use App\Entity\ConstatImage;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ConstatImage>
 */
class ConstatImageRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ConstatImage::class);
    }

    /**
     * Find all images for a specific constat
     * @return ConstatImage[] Returns an array of ConstatImage objects
     */
    public function findByConstat(\App\Entity\Constat $constat): array
    {
        return $this->createQueryBuilder('ci')
            ->andWhere('ci.constat = :constat')
            ->setParameter('constat', $constat)
            ->orderBy('ci.id', 'ASC')
            ->getQuery()
            ->getResult()
        ;
    }

    /**
     * Count images for a constat
     */
    public function countByConstat(\App\Entity\Constat $constat): int
    {
        return $this->createQueryBuilder('ci')
            ->select('COUNT(ci.id)')
            ->andWhere('ci.constat = :constat')
            ->setParameter('constat', $constat)
            ->getQuery()
            ->getSingleScalarResult()
        ;
    }
}
