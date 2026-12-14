<?php

namespace App\Controller;

use App\Entity\Booking;
use App\Entity\Room;
use App\Entity\User;
use App\Form\BookingType;
use App\Form\RoomFilterType;
use App\Repository\BookingRepository;
use App\Repository\RoomRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/salles')]
class RoomController extends AbstractController
{
    #[Route('', name: 'app_rooms')]
    public function index(Request $request, RoomRepository $rooms): Response
    {
        $filter = $this->createForm(RoomFilterType::class);
        $filter->handleRequest($request);
        /** @var array<string, mixed> $data */
        $data = $filter->getData() ?? [];
        $criteria = array_filter([
            'wheelchairAccessible' => (bool) ($data['wheelchairAccessible'] ?? false),
            'hearingLoop' => (bool) ($data['hearingLoop'] ?? false),
            'adjustableDesk' => (bool) ($data['adjustableDesk'] ?? false),
            'captionedVideo' => (bool) ($data['captionedVideo'] ?? false),
        ]);

        return $this->render('room/index.html.twig', [
            'filter' => $filter,
            'rooms' => $rooms->findByAccessibility($criteria, (int) ($data['minCapacity'] ?? 1)),
        ]);
    }

    #[Route('/{id}', name: 'app_room_show', requirements: ['id' => '\d+'])]
    public function show(Room $room, Request $request, BookingRepository $bookings, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(BookingType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var array{date: \DateTimeImmutable, start: \DateTimeImmutable, end: \DateTimeImmutable, purpose: string} $d */
            $d = $form->getData();
            $start = $d['date']->setTime((int) $d['start']->format('H'), (int) $d['start']->format('i'));
            $end = $d['date']->setTime((int) $d['end']->format('H'), (int) $d['end']->format('i'));

            if ($end <= $start) {
                $this->addFlash('error', 'L\'heure de fin doit être après l\'heure de début.');
            } elseif ($bookings->overlaps($room, $start, $end)) {
                $this->addFlash('error', 'La salle est déjà réservée sur ce créneau.');
            } else {
                /** @var User $user */
                $user = $this->getUser();
                $em->persist(new Booking($room, $user, $start, $end, $d['purpose']));
                $em->flush();
                $this->addFlash('success', sprintf('Salle %s réservée le %s de %s à %s.', $room->getName(), $start->format('d/m/Y'), $start->format('H:i'), $end->format('H:i')));

                return $this->redirectToRoute('app_room_show', ['id' => $room->getId()]);
            }
        }

        return $this->render('room/show.html.twig', [
            'room' => $room,
            'form' => $form,
            'bookings' => $bookings->upcomingForRoom($room),
        ]);
    }
}
