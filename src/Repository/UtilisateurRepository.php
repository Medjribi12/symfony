<?php

namespace App\Repository;

use App\Entity\Utilisateur;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;

/**
 * @extends ServiceEntityRepository<Utilisateur>
 */
class UtilisateurRepository extends ServiceEntityRepository implements PasswordUpgraderInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Utilisateur::class);
    }

    /**
     * Used to upgrade (rehash) the user's password automatically over time.
     */
    public function upgradePassword(PasswordAuthenticatedUserInterface $user, string $newHashedPassword): void
    {
        if (!$user instanceof Utilisateur) {
            throw new UnsupportedUserException(sprintf('Instances of "%s" are not supported.', $user::class));
        }

        $user->setPassword($newHashedPassword);
        $this->getEntityManager()->persist($user);
        $this->getEntityManager()->flush();
    }

    /**
     * Find all utilisateurs ordered by email
     * @return Utilisateur[] Returns an array of Utilisateur objects
     */
    public function findAllOrdered(): array
    {
        return $this->createQueryBuilder('u')
            ->orderBy('u.email', 'ASC')
            ->getQuery()
            ->getResult()
        ;
    }

    /**
     * Find utilisateurs by region
     * @return Utilisateur[] Returns an array of Utilisateur objects
     */
    public function findByRegion(string $region): array
    {
        return $this->createQueryBuilder('u')
            ->andWhere('u.region = :region')
            ->setParameter('region', $region)
            ->orderBy('u.email', 'ASC')
            ->getQuery()
            ->getResult()
        ;
    }

    /**
     * Find utilisateurs by role
     * @return Utilisateur[] Returns an array of Utilisateur objects
     */
    public function findByRole(\App\Entity\Role $role): array
    {
        return $this->createQueryBuilder('u')
            ->innerJoin('u.Role', 'r')
            ->andWhere('r.id = :roleId')
            ->setParameter('roleId', $role->getId())
            ->orderBy('u.email', 'ASC')
            ->getQuery()
            ->getResult()
        ;
    }

    /**
     * Search utilisateurs by email
     * @return Utilisateur[] Returns an array of Utilisateur objects
     */
    public function searchByEmail(string $email): array
    {
        return $this->createQueryBuilder('u')
            ->andWhere('u.email LIKE :email')
            ->setParameter('email', '%' . $email . '%')
            ->orderBy('u.email', 'ASC')
            ->getQuery()
            ->getResult()
        ;
    }
}
