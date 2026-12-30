<?php

namespace App\Controller;
use App\Entity\User;
use App\Entity\Film;
use App\Entity\Review;
use App\Form\ReviewType;
use App\Repository\ReviewRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/review')]
final class ReviewController extends AbstractController
{
    #[Route(name: 'app_review_index', methods: ['GET'])]
    public function index(ReviewRepository $reviewRepository): Response
    {
        return $this->render('review/index.html.twig', [
            'reviews' => $reviewRepository->findAll(),
        ]);
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/new', name: 'app_review_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $review = new Review();
        $filmId = $request->query->getInt('film'); 
        if($filmId > 0) {
            $film = $em->getRepository(Film::class)->find($filmId);
            if($film){
                $review->setFilm($film);
            }
        }
        $form = $this->createForm(ReviewType::class, $review);
        $form->handleRequest($request);

       

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var User $user */
            $user = $this->getUser();
            $review->setUser($user);          // l'auteur = l'utilisateur connecté   
            $em->persist($review);
            $em->flush();

            $this->addFlash('success', 'Critique ajoutée !');

            return $this->redirectToRoute('app_film_show', ['id'=> $review->getFilm()->getId()], Response::HTTP_SEE_OTHER);
        }

        return $this->render('review/new.html.twig', [
            'review' => $review,
            'form' => $form,
        ]);
    }

    //Méthode mine: les critiques de l'utilisateur connecté
    #[IsGranted('ROLE_USER')]
    #[Route('/mine', name: 'app_review_mine', methods: ['GET'])]
    public function mine(ReviewRepository $reviewRepository): Response
    {
        return $this->render('review/mine.html.twig',[
        'reviews' => $reviewRepository->findBy(
            ['user' => $this->getUser()],   //condition: l'auteur = l'utilisateur connecté
            ['createdAt' => 'DESC']         //tri : la plus récente d'abord
        ),
        ]);
    }

    #[Route('/{id}', name: 'app_review_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Review $review): Response
    {
        return $this->render('review/show.html.twig', [
            'review' => $review,
        ]);
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/{id}/edit', name: 'app_review_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(Request $request, Review $review, EntityManagerInterface $entityManager): Response
    {
        if ($review->getUser() !== $this->getUser()) {        // 1) le droit en premier, si ce n'est le même auteur => accés refusé
             throw $this->createAccessDeniedException('Vous ne pouvez modifier que vos propres critiques !');
        }
        
        $form = $this->createForm(ReviewType::class, $review);          // 2) ensuite le formulaire
        $form->handleRequest($request);

        

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Critique modifiée !');

            return $this->redirectToRoute('app_review_mine', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('review/edit.html.twig', [
            'review' => $review,
            'form' => $form,
        ]);
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/{id}', name: 'app_review_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(Request $request, Review $review, EntityManagerInterface $entityManager): Response
    {
         if ($review->getUser() !== $this->getUser()) {                                                       // le droit d'abord: si ce n'est le même auteur => accés refusé
             throw $this->createAccessDeniedException('Vous ne pouvez supprimer que vos propres critiques !');    
        }

        if ($this->isCsrfTokenValid('delete'.$review->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($review);                                                                     // aprés on supprime
            $entityManager->flush();

            $this->addFlash('success', 'Critique supprimée !');
        }

        return $this->redirectToRoute('app_review_mine', [], Response::HTTP_SEE_OTHER);
    }
}
