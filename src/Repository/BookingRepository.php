<?php

namespace App\Repository;

use App\Entity\Booking;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Entity\Room;
use App\Entity\User;

/** @extends ServiceEntityRepository<Booking> */
class BookingRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Booking::class);
    }

    /** @return list<Booking> */
    public function upcomingFor(User $user, int $limit = 5): array
    {
        return $this->createQueryBuilder('b')
            ->join('b.room', 'r')->addSelect('r')
            ->andWhere('b.bookedBy = :u')->setParameter('u', $user)
            ->andWhere('b.endAt >= :now')->setParameter('now', new \DateTimeImmutable())
            ->orderBy('b.startAt')
            ->setMaxResults($limit)
            ->getQuery()->getResult();
    }

    /** @return list<Booking> réservations de la salle à partir d'aujourd'hui */
    public function upcomingForRoom(Room $room): array
    {
        return $this->createQueryBuilder('b')
            ->andWhere('b.room = :r')->setParameter('r', $room)
            ->andWhere('b.endAt >= :today')->setParameter('today', new \DateTimeImmutable('today'))
            ->orderBy('b.startAt')
            ->getQuery()->getResult();
    }

    /** true si un créneau chevauche une réservation existante de la salle. */
    public function overlaps(Room $room, \DateTimeImmutable $start, \DateTimeImmutable $end): bool
    {
        // TODO: À implémenter par le développeur (PAS-013) — détecter les chevauchements de créneaux
        return false;
    }
}
