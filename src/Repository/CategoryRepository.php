<?php

namespace App\Repository;

use App\Entity\Category;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Category>
 */
class CategoryRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Category::class);
    }

    /**
     * Toutes les catégories, avec leur nombre de films
     */
    public function findAllWithFilmCount(): array
    {
        return $this->createQueryBuilder('c')
            ->select('c.id AS id, c.name AS name, COUNT(f.id) AS nbFilms')     // on choisit les colonnes
            ->leftJoin('c.films', 'f')                                         // leftJoin : garde les catégories sans film, si on met join ils disparaissent
            ->groupBy('c.id, c.name')                                          // une ligne par catégorie
            ->orderBy('c.name', 'ASC')
            ->getQuery()
            ->getResult();
    } 
    
   





//    /**
//     * @return Category[] Returns an array of Category objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('c')
//            ->andWhere('c.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('c.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Category
//    {
//        return $this->createQueryBuilder('c')
//            ->andWhere('c.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
