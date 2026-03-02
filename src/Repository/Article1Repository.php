<?php

namespace App\Repository;

use App\Entity\Article1;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Article1>
 */
class Article1Repository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Article1::class);
    }

    /**
     * @return Article1[]
     */
    public function search(string $query, ?int $categoryId = null): array
    {
        $qb = $this->createQueryBuilder('a')
            ->where('a.name LIKE :q')
            ->setParameter('q', '%' . $query . '%')
            ->orderBy('a.id', 'DESC');

        if ($categoryId) {
            $qb->andWhere('a.category = :cat')
               ->setParameter('cat', $categoryId);
        }

        return $qb->getQuery()->getResult();
    }

    //    /**
    //     * @return Article1[] Returns an array of Article1 objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('a')
    //            ->andWhere('a.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('a.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Article1
    //    {
    //        return $this->createQueryBuilder('a')
    //            ->andWhere('a.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
