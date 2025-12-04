<?php

namespace App\Repository;

use App\Entity\Notification;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Notification>
 */
class NotificationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Notification::class);
    }

    /**
     * Find all notifications ordered by newest first
     * @return Notification[] Returns an array of Notification objects
     */
    public function findAllOrdered(): array
    {
        return $this->createQueryBuilder('n')
            ->orderBy('n.id', 'DESC')
            ->getQuery()
            ->getResult()
        ;
    }

    /**
     * Find notifications for a specific utilisateur
     * @return Notification[] Returns an array of Notification objects
     */
    public function findForUtilisateur(\App\Entity\Utilisateur $utilisateur): array
    {
        return $this->createQueryBuilder('n')
            ->andWhere('n.destinataire = :destinataire')
            ->setParameter('destinataire', $utilisateur)
            ->orderBy('n.id', 'DESC')
            ->getQuery()
            ->getResult()
        ;
    }

    /**
     * Search notifications by message content
     * @return Notification[] Returns an array of Notification objects
     */
    public function searchByMessage(string $query): array
    {
        return $this->createQueryBuilder('n')
            ->andWhere('n.message LIKE :query')
            ->setParameter('query', '%' . $query . '%')
            ->orderBy('n.id', 'DESC')
            ->getQuery()
            ->getResult()
        ;
    }
}
