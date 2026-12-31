<?php

namespace App\Controller;

use App\Entity\Film;
use App\Entity\Review;
use App\Entity\User;
use App\Form\FilmType;
use App\Form\ReviewType;
use App\Repository\CategoryRepository;
use App\Repository\FilmRepository;
use App\Repository\ScreeningRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/film')]
final class FilmController extends AbstractController
{
    //Méthode index
    #[Route('', name: 'app_film_index', methods: ['GET'])]
    public function index(Request $request, FilmRepository $filmRepository, CategoryRepository $categoryRepository): Response
    {
        /* //Lit ?q=... l'URL; '' si absent. trim() enlève les espaces autour
        $q = trim($request->query->getString('q'));

        //Texte saisi -> recherche ; sinon -> tous les films
        if($q !== '') {
            $films = $filmRepository->searchByTitre($q);
        }else{
            $films = $filmRepository->findAll();
            //$film = $filmRepository->searchByPeriode(1990, 1999);
        } */

            $q = trim($request->query->getString('q'));
            $min = (int) $request->query->getString('annee_min'); 
            $max = (int) $request->query->getString('annee_max');
            $categoryId = (int) $request->query->getString('category');
            // all() renvoie un TABLEAU (vide si aucune case cochée)
            // array_map('intval', …) transforme chaque valeur en nombre : ['33', '32'] → [33, 32]
            $categoryIds = array_map('intval', $request->query->all('categories'));
            $director = trim($request->query->getString('director'));
            $sansReal = $request->query->getBoolean('sans_realisateur');  // case non cochée -> false
            $actor = trim($request->query->getString('actor'));
            $reviews = $request->query->getString('reviews');
            $sort = $request->query->getString('sort');
            $page = max(1, (int) $request->query->getString('page'));    // ?page=2 → 2 ; vide, 0 ou négatif → 1

            $films = $filmRepository->search($q, $min, $max, $categoryId, $categoryIds, $director, $sansReal, $actor, $reviews, $sort, $page); 
            
            $nbPages = (int) ceil(count($films) / FilmRepository::PAR_PAGE);      // count = le TOTAL trouvé arrondi vers le haut
            
            $totals = array_column($filmRepository->findSeatsTotals(), 'total', 'id');

            return $this->render('film/index.html.twig', [
            'films' => $films,
            'q' => $q,  
            'anneeMin' => $min,                  //renvoyé au template pour réafficher la valeur dans le champ 
            'anneeMax' => $max,                  //renvoyé au template pour À
            'categoryId' => $categoryId,
            'categories' => $categoryRepository->findBy([], ['name' => 'ASC']), //la liste, triée A->Z   
            'categoryIds' => $categoryIds, 
            'director' => $director,    
            'sansReal' => $sansReal,     
            'actor' => $actor,
            'reviews' => $reviews,
            'sort' => $sort,
            'page' => $page,
            'nbPages' => $nbPages,
            'totals' => $totals,
        ]);

    }

     //méthode classement 
    #[Route('/classement', name: 'app_film_classement', methods: ['GET'])]
    public function classement(Request $request, FilmRepository $filmRepository): Response
    {
        $noteMin = (int) $request->query->getString('note_min');

        return $this->render('film/classement.html.twig', [
            'films' => $filmRepository->findWithAverageRating($noteMin),
            'noteMin' => $noteMin,
        ]);
    }

    //Méthode show
    #[Route('/{id}', name: 'app_film_show', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function show(Request $request, Film $film, ScreeningRepository $screeningRepository, EntityManagerInterface $em): Response
    {
        //1-une critique vide, déjà reliée au film de la page
        $review = new Review();
        $review->setFilm($film);        //avant la validation (Review::$film a NotNull)

        $reviewForm = $this->createForm(ReviewType::class, $review);
        $reviewForm->handleRequest($request);

        if($reviewForm->isSubmitted()) {
            //2-la page est publique mais seul un connecté peut envoyer un avis
            if(!$this->getUser()) {
                throw $this->createAccessDeniedException('Connectez-vous pour donner votre avis.');
            }

            if($reviewForm->isValid()) {
                /** @var User $user */
                $user = $this->getUser();
                $review->setUser($user);      //l'auteur = l'utilisateur connecté

                $em->persist($review);
                $em->flush();

                $this->addFlash('success', 'Merci pour votre avis !');
                //3-on recharge la page : un F5 ne renverra pas le formulaire une 2e fois
                return $this->redirectToRoute('app_film_show', ['id' => $film->getId()], Response::HTTP_SEE_OTHER);
            }

        }

        return $this->render('film/show.html.twig', [
            'film' => $film,
            'screenings' => $screeningRepository->findUpcomingByFilm($film),  //le film de la page
            'reviewForm' => $reviewForm,         //le formulaire pour le template
        ]);
    }

    //Méthode Formulaire create
    #[IsGranted('ROLE_USER')]  //Seul un utilisateur connecté peut ajouter
    #[Route('/new', name: 'app_film_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $film = new Film();
        $form = $this->createForm(FilmType::class, $film); //créer le formulaire et le lier à l'objet vide
        $form->handleRequest($request);  //lire les données envoyés s'il y en a
         
        if($form->isSubmitted() && $form->isValid()) {
            $em->persist($film);
            $em->flush();

            $this->addFlash('success', 'Film ajouté !');

             return $this->redirectToRoute('app_film_index'); 
        }

        return $this->render('film/new.html.twig', [
            'form' => $form,
        ]);
    }

    //Méthode edit
    #[IsGranted('ROLE_USER')]
    #[Route('/{id}/edit', name: 'app_film_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(int $id, Request $request, EntityManagerInterface $em): Response
    {
        //On cherche le film existant(Film c'est l'entité => les données)
        $film = $em->getRepository(Film::class)->find($id);

        if(!$film) {
            throw $this->createNotFoundException('Aucun film trouvé !');
        }

        //On crée le formulaire lié à ce film (FilmType c'est le formulaire => les champs)
        $form = $this->createForm(FilmType::class, $film);
        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()) {
             //Pas de persist()
            $em->flush();

            $this->addFlash('success', 'Film modifié !');
            return $this->redirectToRoute('app_film_show', ['id'=>$film->getId()]);
        }

        return $this->render('film/edit.html.twig', [
            'form' => $form,
            'film' => $film,
        ]);

    }

    //méthode delete
    #[IsGranted('ROLE_USER')]
    #[Route('/{id}/delete', name: 'app_film_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(int $id, Request $request, EntityManagerInterface $em): Response
    {
        $film = $em->getRepository(Film::class)->find($id);

        if(!$film) {
            throw $this->createNotFoundException('Aucun film trouvé !');
        }

        if($this->isCsrfTokenValid('delete' . $film->getId(), $request->getPayload()->getString('_token'))) {
            $em->remove($film);   //préparer la suppression
            $em->flush();         //Delete en base

            $this->addFlash('success', 'Film supprimé !');
        }
        return $this->redirectToRoute('app_film_index');
    }

}