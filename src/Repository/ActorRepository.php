<?php

namespace App\Repository;

use App\Entity\Actor;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Actor>
 */
class ActorRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Actor::class);
    }

//    /**
//     * @return Actor[] Returns an array of Actor objects
//     */
   public function serachByName(string $keyword): array
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.lastname LIKE :val OR a.firstname LIKE :val')
            ->setParameter('val', '%' . $keyword . '%')
            ->orderBy('a.lastname', 'ASC')
           // ->setMaxResults(10)
            ->getQuery()
            ->getResult()
        ;
    }

    public function findByMovieTitle(string $movieTitle): array
    {
        return $this->createQueryBuilder('a')
            ->innerjoin('a.movies', 'm')
            ->andWhere('m.title LIKE :val')
            ->setParameter('val', '%' . $movieTitle . '%')
            ->orderBy('m.title', 'ASC')
            ->getQuery()
            ->getResult()
        ;       
    }

//    public function findOneBySomeField($value): ?Actor
//    {
//        return $this->createQueryBuilder('a')
//            ->andWhere('a.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
