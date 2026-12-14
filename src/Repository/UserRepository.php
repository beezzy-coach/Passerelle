<?php

namespace App\Repository;

use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<User> */
class UserRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    /**
     * Recherche dans l'annuaire par nom, prénom ou intitulé de poste.
     *
     * @return list<User>
     */
    public function search(?string $query, int $limit = 50): array
    {
        $qb = $this->createQueryBuilder('u')
            ->leftJoin('u.department', 'd')->addSelect('d')
            ->orderBy('u.lastName')->addOrderBy('u.firstName')
            ->setMaxResults($limit);
        if (null !== $query && '' !== trim($query)) {
            $qb->andWhere('LOWER(u.firstName) LIKE :q OR LOWER(u.lastName) LIKE :q OR LOWER(u.jobTitle) LIKE :q')
                ->setParameter('q', '%'.mb_strtolower(trim($query)).'%');
        }
        // TODO: À implémenter par le développeur (PAS-016) — filtre par service et recherche sans accents

        return $qb->getQuery()->getResult();
    }
}
