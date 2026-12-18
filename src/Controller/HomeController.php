<?php

namespace App\Controller;

use App\Repository\ActorRepository;
use App\Repository\FilmRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/home', name: 'app_home')]
    public function index(FilmRepository $filmRepository, ActorRepository $actorRepository): Response
    {
        $films = $filmRepository->findAll();
        $actors = $actorRepository->findAll();

        return $this->render('home/index.html.twig', [
            'films' => $films,
            'actors' => $actors,
        ]);
    }
}
