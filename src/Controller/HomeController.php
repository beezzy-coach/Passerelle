<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\AccommodationRequestRepository;
use App\Repository\BookingRepository;
use App\Repository\NewsRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(NewsRepository $news, BookingRepository $bookings, AccommodationRequestRepository $requests): Response
    {
        /** @var User $user */
        $user = $this->getUser();

        return $this->render('home/index.html.twig', [
            'news' => $news->latest(3),
            'bookings' => $bookings->upcomingFor($user),
            'myRequests' => $requests->findForRequester($user),
        ]);
    }
}
