<?php

namespace App\Repository;

use App\Entity\Voiture;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Voiture>
 */
class VoitureRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Voiture::class);
    }

    /**
     * Find all voitures ordered by marque
     * @return Voiture[] Returns an array of Voiture objects
     */
    public function findAllOrdered(): array
    {
        return $this->createQueryBuilder('v')
            ->orderBy('v.marque', 'ASC')
            ->addOrderBy('v.modele', 'ASC')
            ->getQuery()
            ->getResult()
        ;
    }

    /**
     * Find voiture by immatriculation
     */
    public function findByImmatriculation(string $immatriculation): ?Voiture
    {
        return $this->createQueryBuilder('v')
            ->andWhere('v.immatriculation = :immatriculation')
            ->setParameter('immatriculation', $immatriculation)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }

    /**
     * Find voitures by marque
     * @return Voiture[] Returns an array of Voiture objects
     */
    public function findByMarque(string $marque): array
    {
        return $this->createQueryBuilder('v')
            ->andWhere('v.marque = :marque')
            ->setParameter('marque', $marque)
            ->orderBy('v.modele', 'ASC')
            ->getQuery()
            ->getResult()
        ;
    }

    /**
     * Search voitures by marque or modele
     * @return Voiture[] Returns an array of Voiture objects
     */
    public function search(string $query): array
    {
        return $this->createQueryBuilder('v')
            ->andWhere('v.marque LIKE :query OR v.modele LIKE :query OR v.immatriculation LIKE :query')
            ->setParameter('query', '%' . $query . '%')
            ->orderBy('v.marque', 'ASC')
            ->getQuery()
            ->getResult()
        ;
    }
}
