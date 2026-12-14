<?php

namespace App\Repository;

use App\Entity\AccommodationRequest;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Entity\User;

/** @extends ServiceEntityRepository<AccommodationRequest> */
class AccommodationRequestRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, AccommodationRequest::class);
    }

    /** @return list<AccommodationRequest> */
    public function findForRequester(User $user): array
    {
        return $this->findBy(['requester' => $user], ['createdAt' => 'DESC']);
    }

    /**
     * File de traitement : demandes ouvertes, les plus anciennes d'abord.
     *
     * @param list<string> $statuses
     *
     * @return list<AccommodationRequest>
     */
    public function findByStatuses(array $statuses): array
    {
        return $this->createQueryBuilder('a')
            ->join('a.requester', 'u')->addSelect('u')
            ->andWhere('a.status IN (:s)')->setParameter('s', $statuses)
            ->orderBy('a.createdAt')
            ->getQuery()->getResult();
    }
}
