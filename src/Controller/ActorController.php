<?php

namespace App\Controller;

use App\Entity\Actor;
use App\Entity\Film;
use App\Form\ActorType;
use App\Repository\ActorRepository;
use App\Repository\FilmRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/actor')]
final class ActorController extends AbstractController
{
    #[Route(name: 'app_actor_index', methods: ['GET'])]
    public function index(Request $request, ActorRepository $actorRepository, FilmRepository $filmRepository): Response
    {
        $search = $request->query->get('q');
        $films = [];

        if($search) {
            $films = $actorRepository->findByFilmTitle($search);
            $actors = $actorRepository->searchByName($search);
        }else{
            $actors = $actorRepository-> findAll();
        }
        return $this->render('actor/index.html.twig', [
            'actors' => $actors,
            'search' => $search,
            'films' => $films,
        ]);
    }
    #[IsGranted('ROLE_USER')]
    #[Route('/new', name: 'app_actor_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $actor = new Actor();
        $form = $this->createForm(ActorType::class, $actor);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($actor);
            $entityManager->flush();

            $this->addFlash('success', 'Acteur ajouté !');

            return $this->redirectToRoute('app_actor_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('actor/new.html.twig', [
            'actor' => $actor,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_actor_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Actor $actor): Response
    {
        return $this->render('actor/show.html.twig', [
            'actor' => $actor,
        ]);
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/{id}/edit', name: 'app_actor_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(Request $request, Actor $actor, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ActorType::class, $actor);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Acteur modifié !');

            return $this->redirectToRoute('app_actor_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('actor/edit.html.twig', [
            'actor' => $actor,
            'form' => $form,
        ]);
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/{id}', name: 'app_actor_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(Request $request, Actor $actor, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$actor->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($actor);
            $entityManager->flush();

            $this->addFlash('success', 'Acteur supprimé !');
        }

        return $this->redirectToRoute('app_actor_index', [], Response::HTTP_SEE_OTHER);
    }
}
