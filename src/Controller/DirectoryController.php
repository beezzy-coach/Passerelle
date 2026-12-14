<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/annuaire')]
class DirectoryController extends AbstractController
{
    #[Route('', name: 'app_directory')]
    public function index(Request $request, UserRepository $users): Response
    {
        $query = $request->query->getString('q');

        return $this->render('directory/index.html.twig', [
            'query' => $query,
            'people' => $users->search($query),
        ]);
    }

    // TODO: À implémenter par le développeur (PAS-027) — route /annuaire/organigramme : organigramme navigable au clavier

    #[Route('/{id}', name: 'app_directory_show', requirements: ['id' => '\d+'])]
    public function show(User $person, UserRepository $users): Response
    {
        return $this->render('directory/show.html.twig', [
            'person' => $person,
            'team' => $users->findBy(['manager' => $person], ['lastName' => 'ASC']),
        ]);
    }
}
