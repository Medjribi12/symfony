<?php

namespace App\Repository;

use App\Entity\Role;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Role>
 */
class RoleRepository extends ServiceEntityRepository
{

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Role::class);
    }

    /**
     * Find all roles ordered by eRole
     * @return Role[] Returns an array of Role objects
     */
    public function findAllOrdered(): array
    {
        return $this->createQueryBuilder('r')
            ->orderBy('r.eRole', 'ASC')
            ->getQuery()
            ->getResult()
        ;
    }

    /**
     * Find role by RoleType enum value
     */
    public function findByRoleType(\App\Enum\RoleType $roleType): ?Role
    {
        return $this->createQueryBuilder('r')
            ->andWhere('r.eRole = :roleType')
            ->setParameter('roleType', $roleType)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }

    /**
     * Find roles by utilisateur
     * @return Role[] Returns an array of Role objects
     */
    public function findByUtilisateur(\App\Entity\Utilisateur $utilisateur): array
    {
        return $this->createQueryBuilder('r')
            ->innerJoin('r.utilisateurs', 'u')
            ->andWhere('u.id = :userId')
            ->setParameter('userId', $utilisateur->getId())
            ->getQuery()
            ->getResult()
        ;
    }
}
