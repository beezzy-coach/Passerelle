<?php

namespace App\Repository;

use App\Entity\Room;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<Room> */
class RoomRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Room::class);
    }

    /**
     * Salles correspondant aux critères d'accessibilité demandés.
     *
     * @param array<string, bool> $criteria ex. ['wheelchairAccessible' => true]
     *
     * @return list<Room>
     */
    public function findByAccessibility(array $criteria, int $minCapacity = 1): array
    {
        $qb = $this->createQueryBuilder('r')
            ->andWhere('r.capacity >= :min')->setParameter('min', $minCapacity)
            ->orderBy('r.floor')->addOrderBy('r.name');
        // TODO: À implémenter par le développeur (PAS-012) — appliquer $criteria (fauteuil, boucle magnétique,
        // table réglable, visio sous-titrée) ; aujourd'hui les cases du formulaire n'ont aucun effet.

        return $qb->getQuery()->getResult();
    }
}
