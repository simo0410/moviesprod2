<?php

namespace App\Repository;

use App\Entity\Film;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\Tools\Pagination\Paginator;

/**
 * @extends ServiceEntityRepository<Film>
 */
class FilmRepository extends ServiceEntityRepository
{
    public const PAR_PAGE = 4;                          // nombre de films par page, à un seul endroit

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Film::class);
    }

    /**
     * Films dont le titre CONTIENT le texte recherché
     * @return Film[]
     */
    public function searchByTitre(string $q): array
    {
        return $this->createQueryBuilder('f')  //f="film"
        ->where('f.titre Like :q')              //condition sur la propriété titre ; :q = paramètre
        ->setParameter('q', '%' . $q . '%')    // remplit :q -> '%blade%' (protégé contre l'injection SQL)
        ->orderBy('f.titre', 'ASC')            //tri alphabetique
        ->getQuery()                           //transforme en vraie requête
        ->getResult();                         //l'exécute -> un tableau d'objets Film  
    }

    /**
     * Films dont le titre commence par le texte (ex. pour un index alphabétique A,B,C...)
     */

    public function searchByTitreDebut(string $q): array
    {
        return $this->createQueryBuilder('f')  //f="film"
        ->where('f.titre Like :q')              //condition sur la propriété titre ; :q = paramètre
        ->setParameter('q', $q . '%')          //$q.'%' -> commence par  A,B,C.
        ->orderBy('f.titre', 'ASC')            //tri alphabetique
        ->getQuery()                           //transforme en vraie requête
        ->getResult();                         //l'exécute -> un tableau d'objets Film  
    }

    /**
     * Films sortis entre deux années
     */

     public function searchByperiode(int $min, int $max): array
    {
        return $this->createQueryBuilder('f')  //f="film"
        ->where('f.annee BETWEEN :min AND :max')              //deux paramètres dans la même condition 
        ->setParameter('min', $min)                       //un setparameter PAR paramétre
        ->setParameter('max', $max)   
        ->orderBy('f.titre', 'ASC')                         //tri chronologique
        ->getQuery()                                         //transforme en vraie requête
        ->getResult();                                       //l'exécute -> un tableau d'objets Film  
    }

    /**
     * Recherche combinée : chaque filtre est Facultatif
     * on ajoute une condition seulement si le champ est rempli
     */
    public function search(string $q, int $min, int $max, int $categoryId, array $categoryIds, string $director, bool $sansRealisateur, string $actor, string $reviews, string $sort, int $page): Paginator
    {

        //on met le QueryBuilder dans une variable, pour pouvoir y ajouter des conditions
        $qb = $this->createQueryBuilder('f')
        ->leftJoin('f.director', 'd')                 // d = le réalisateur ; leftJoin garde les films SANS réalisateur             
        /* ->orderBy('f.titre', 'ASC') */;

        if ($q !== '') {                              //un titre est tapé
            $qb->andWhere('f.titre LIKE :q')
            ->setParameter('q', '%' . $q . '%');   
        }
        if($min > 0) {                                  // « de »  est remplie 
            $qb->andWhere('f.annee >= :min')
            ->setParameter('min', $min);
        }
        if($max > 0) {                                  // « À » est rempli
            $qb->andWhere('f.annee <= :max')
            ->setParameter('max', $max);
        }
        if($categoryId > 0 ) {                          //une categorie est choisie (0 = toutes)
            $qb->andWhere('f.category = :cat')          //filtre : seulement les films cette catégorie, avec un singulier($categoryId ), on fait = 
            ->setParameter('cat', $categoryId);         // :cat <- l'id choisi 
        }
        if(count($categoryIds) > 0) {                    // au moins une case cochée
            $qb->andWhere('f.category IN (:cats)')        // la catégorie fait partie de la liste; avec un pluriel(categoryIds), on fait IN, une boucle ou count()  
            ->setParameter('cats', $categoryIds);          // :cats ← [33, 32]  
        }

        if($director !== '') {                              // un nom ou prénom de réalisateur est tapé
            $qb->andWhere("CONCAT(d.firstname, ' ', d.lastname) LIKE :dir OR CONCAT(d.lastname, ' ', d.firstname) LIKE :dir")     //même si on inverse nom prenom ça s'affiche toujours 
                ->setParameter('dir', '%' . $director . '%');
        }
        if($sansRealisateur) {                              // la case « Réalisateur inconnu » est cochée
            $qb->andWhere('f.director IS NULL');              // pas de paramètre : rien à remplacer
        }

        if($actor !== ''){                                     // un nom ou prénom d'acteur est tapé                       
            $qb->join('f.actors', 'a')                        // a = un acteur du film ; jointure seulement si on filtre dessus
            ->andWhere("CONCAT(a.firstname, ' ', a.lastname) LIKE :act OR CONCAT(a.lastname, ' ', a.firstname) LIKE :act")                // CONCAT=>recherche le nom complet ; même si on inverse nom prenom ça s'affiche toujours 
            ->setParameter('act', '%' . $actor . '%')
            ->distinct();                                        //pour éviter les doublons relation ManyToMany
        }

        /* if($reviews === 'avec') {                              // au moins une critique
            $qb->join('f.reviews', 'r')                        // join strict : les films sans review disparaissent
            ->distinct();                                      // un film avec 2 reviews n'apparaît qu'une fois
        }elseif($reviews === 'sans'){                          // aucune critique
            $qb->leftJoin('f.reviews', 'r')                    // leftJoin : garde tous les films
            ->andWhere('r.id IS NULL');                         // ne garde que ceux où il n'y a pas de review 
        } */

       /*  version courte reviews */
        if($reviews === 'avec') {
            $qb->andWhere('f.reviews IS NOT EMPTY');     // au moins une critique, sans jointure
        }elseif($reviews === 'sans'){
            $qb->andWhere('f.reviews IS EMPTY');        // aucune critique
        }

        if($sort === 'annee_desc'){                     // plus récents d'abord
            $qb->orderBy('f.annee', 'DESC')
            ->addOrderBy('f.titre', 'ASC');             // même année → par titre
        }elseif($sort === 'annee_asc'){                  // plus anciens d'abord
            $qb->orderBy('f.annee', 'ASC')
            ->addOrderBy('f.titre', 'ASC');
        }else{                                            // '' ou valeur inconnue → tri par défaut
            $qb->orderBy('f.titre', 'ASC');
        } 
        
        $qb->setFirstResult(($page - 1) * self::PAR_PAGE)              // combien de films sauter
            ->setMaxResults(self::PAR_PAGE);                           // combien en prendre
        
        return new Paginator($qb->getQuery());                         // les films de la page + le total
       
        /* return $qb->getQuery()->getResult(); */            // aucun champ rempli -> tous les films    
    }

    public function findWithAverageRating(int $noteMin = 0): array                     // = 0 → facultatif : l'ancien appel marche toujours
    {
        /* return $this->createQueryBuilder('f') */
        $qb = $this->createQueryBuilder('f')
            ->select('f.id AS id, f.titre AS titre, COUNT(r.id) AS nbReviews, AVG(r.rating) AS moyenne, SUM(r.rating) AS total')
            ->leftJoin('f.reviews', 'r')     // garde les films sans critique
            ->groupBy('f.id, f.titre')        // une ligne par film
            ->orderBy('moyenne', 'DESC');        // on peut trier sur un alias du select
            /* ->getQuery()
            ->getResult(); */
        if($noteMin > 0) {                                        // une note minimale est choisie
            $qb->having('AVG(r.rating) >= :noteMin')              // filtre sur le calcul, APRÈS groupBy
            ->setParameter('noteMin', $noteMin);
        }  
        
        return $qb->getQuery()->getResult();
    }

     public function findSeatsTotals(): array
    {
        return $this->createQueryBuilder('f')
            ->select('f.id AS id, SUM(s.availableSeats) AS total')
            ->leftJoin('f.screenings', 's')    //les films sans séance restent (total Null)
            ->groupBy('f.id')
            ->getQuery()
            ->getResult()
        ;    
    }



//    /**
//     * @return Film[] Returns an array of Film objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('f')
//            ->andWhere('f.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('f.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Film
//    {
//        return $this->createQueryBuilder('f')
//            ->andWhere('f.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
