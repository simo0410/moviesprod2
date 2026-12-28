<?php

namespace App\Repository;

use App\Entity\Film;
use App\Entity\Screening;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Screening>
 */
class ScreeningRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Screening::class);
    }

    /**
    * @return Screening[] Returns an array of Screening objects
    */

    public function findUpcomingByFilm(Film $film): array
    {
        return $this->createQueryBuilder('s')
            ->andWhere('s.film = :film')
            ->andWhere('s.startsAt >= :now')
            ->setParameter('film', $film)
            ->setParameter('now', new \DateTimeImmutable())
            ->orderBy('s.startsAt', 'ASC')    //de la plus proche à la plus lointaine,('DESC')=> la plus lointaine d'abord
            ->getQuery()
            ->getResult()
        ;    
    }

    public function findUpcoming(): array
    {
        return $this->createQueryBuilder('s')
            ->andWhere('s.startsAt >= :now')
            ->setParameter('now', new \DateTimeImmutable())
            ->orderBy('s.startsAt', 'ASC')    //de la plus proche à la plus lointaine,('DESC')=> la plus lointaine d'abord
            ->getQuery()
            ->getResult()
        ;     
    }

   

//    /**
//     * @return Screening[] Returns an array of Screening objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('s')
//            ->andWhere('s.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('s.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Screening
//    {
//        return $this->createQueryBuilder('s')
//            ->andWhere('s.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
