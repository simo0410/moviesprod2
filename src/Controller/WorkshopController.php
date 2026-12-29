<?php

namespace App\Controller;

use App\Entity\User;
use App\Entity\Workshop;
use App\Form\WorkshopType;
use App\Repository\WorkshopRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Core\Role\Role;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/workshop')]
#[IsGranted('ROLE_USER')]
final class WorkshopController extends AbstractController
{

    #[Route(name: 'app_workshop_index', methods: ['GET'])]
    public function index(WorkshopRepository $workshopRepository): Response
    {
        return $this->render('workshop/index.html.twig', [
            'workshops' => $workshopRepository->findAll(),
        ]);
    }


    #[Route('/new', name: 'app_workshop_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $workshop = new Workshop();
        $form = $this->createForm(WorkshopType::class, $workshop);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($workshop);
            $entityManager->flush();

            return $this->redirectToRoute('app_workshop_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('workshop/new.html.twig', [
            'workshop' => $workshop,
            'form' => $form,
        ]);
    }

    //Méthode subscribe
    #[Route('/id{id}/subscribe', name: 'app_workshop_subscribe', methods: ['POST'])]
    public function subscribeToWorkshop(Request $request, Workshop $workshop, EntityManagerInterface $entityManager): Response
    {
        //1) le jeton CSRF : la demande vient-elle bien du bouton de notre page ?
        if (!$this->isCsrfTokenValid('subscribe' . $workshop->getId(), $request->getPayload()->getString('_token'))) {
            $this->addFlash('danger', 'Action refusée !');
            return $this->redirectToRoute('app_workshop_index');
        }

        /** @var User $user */
        $user = $this->getUser();              // l'utilisateur connecté

        // 2) l'atelier est-il complet ? (-1 = illimité, donc jamais complet)
        $complet = $workshop->getPlaces() !== -1
            && count($workshop->getUsers()) >= $workshop->getPlaces();

        // 3) les cas d'échec, puis le cas normal
        if ($user->getWorkshops()->contains($workshop)) {
            $this->addFlash('danger', 'Vous êtes déjà inscrit à cet atelier.');
        } elseif ($complet) {
            $this->addFlash('danger', 'Cet atelier est complet.');
        } else {
            $user->addWorkshop($workshop);                 // côté PROPRIÉTAIRE
            $entityManager->flush();                       // pas de persist : user et atelier existent déjà
            $this->addFlash('success', 'Inscription à « ' . $workshop->getTitle() . ' » réussie !');
        }

        return $this->redirectToRoute('app_workshop_index');
    }

    //Méthode unsubscribe
    #[Route('/{id}/unsubscribe', name: 'app_workshop_unsubscribe', methods: ['POST'])]
    public function unsubscribeFromWorkshop(Request $request, Workshop $workshop, EntityManagerInterface $entityManager): Response
    {
        if (!$this->isCsrfTokenValid('unsubscribe' . $workshop->getId(), $request->getPayload()->getString('_token'))) {
            $this->addFlash('danger', 'Action refusée.');
            return $this->redirectToRoute('app_workshop_index');
        }

        /** @var User $user */
        $user = $this->getUser();

        if ($user->getWorkshops()->contains($workshop)) {
            $user->removeWorkshop($workshop);              // supprime la ligne de user_workshop
            $entityManager->flush();
            $this->addFlash('success', 'Désinscription de « ' . $workshop->getTitle() . ' » réussie.');
        } else {
            $this->addFlash('danger', "Vous n'êtes pas inscrit à cet atelier.");
        }

        return $this->redirectToRoute('app_workshop_index');
    }


    #[Route('/{id}', name: 'app_workshop_show', methods: ['GET'])]
    public function show(Workshop $workshop): Response
    {
        return $this->render('workshop/show.html.twig', [
            'workshop' => $workshop,
        ]);
    }


    #[Route('/{id}/edit', name: 'app_workshop_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Workshop $workshop, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(WorkshopType::class, $workshop);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_workshop_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('workshop/edit.html.twig', [
            'workshop' => $workshop,
            'form' => $form,
        ]);
    }


    #[Route('/{id}', name: 'app_workshop_delete', methods: ['POST'])]
    public function delete(Request $request, Workshop $workshop, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $workshop->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($workshop);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_workshop_index', [], Response::HTTP_SEE_OTHER);
    }
}
