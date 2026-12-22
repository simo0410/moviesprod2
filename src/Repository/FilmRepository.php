<?php

namespace App\Repository;

use App\Entity\Film;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Film>
 */
class FilmRepository extends ServiceEntityRepository
{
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
    public function search(string $q, int $min, int $max, int $categoryId, array $categoryIds): array
    {

        //on met le QueryBuilder dans une variable, pour pouvoir y ajouter des conditions
        $qb = $this->createQueryBuilder('f')
        ->orderBy('f.titre', 'ASC');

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
            $qb->andWhere('f.category = :cat')          //filtre : seulement les films cette catégorie 
            ->setParameter('cat', $categoryId);         // :cat <- l'id choisi 
        }
        if(count($categoryIds) > 0) {                    // au moins une case cochée
            $qb->andWhere('f.category IN (:cats)')        // la catégorie fait partie de la liste  
            ->setParameter('cats', $categoryIds);          // :cats ← [33, 32]  
        }

        return $qb->getQuery()->getResult();            // aucun champ rempli -> tous les films    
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
