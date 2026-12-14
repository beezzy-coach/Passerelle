<?php

namespace App\Controller;

use App\Entity\News;
use App\Repository\NewsRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/actualites')]
class NewsController extends AbstractController
{
    #[Route('', name: 'app_news')]
    public function index(NewsRepository $news): Response
    {
        return $this->render('news/index.html.twig', ['news' => $news->latest(40)]);
    }

    #[Route('/{id}', name: 'app_news_show', requirements: ['id' => '\d+'])]
    public function show(News $item): Response
    {
        return $this->render('news/show.html.twig', ['item' => $item]);
    }
}
