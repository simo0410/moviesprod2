<?php

namespace App\Controller;

use App\Entity\Film;
use App\Entity\Screening;
use App\Form\ScreeningType;
use App\Repository\ScreeningRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/screening')]
final class ScreeningController extends AbstractController
{
    #[Route(name: 'app_screening_index', methods: ['GET'])]
    public function index(ScreeningRepository $screeningRepository): Response
    {
       
        return $this->render('screening/index.html.twig', [
            
            'screenings' => $screeningRepository->findUpcoming(),
        ]);
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/new', name: 'app_screening_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $screening = new Screening();
        $form = $this->createForm(ScreeningType::class, $screening);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($screening);
            $entityManager->flush();

            $this->addFlash('success', 'Séance ajoutée !');

            return $this->redirectToRoute('app_screening_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('screening/new.html.twig', [
            'screening' => $screening,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_screening_show', methods: ['GET'])]
    public function show(Screening $screening): Response
    {
        

        return $this->render('screening/show.html.twig', [
            'screening' => $screening,
            
        
        ]);
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/{id}/edit', name: 'app_screening_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Screening $screening, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ScreeningType::class, $screening);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Séance modifiée !');

            return $this->redirectToRoute('app_screening_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('screening/edit.html.twig', [
            'screening' => $screening,
            'form' => $form,
        ]);
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/{id}', name: 'app_screening_delete', methods: ['POST'])]
    public function delete(Request $request, Screening $screening, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$screening->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($screening);
            $entityManager->flush();

            $this->addFlash('success', 'Séance supprimée !');
        }

        return $this->redirectToRoute('app_screening_index', [], Response::HTTP_SEE_OTHER);
    }
}
