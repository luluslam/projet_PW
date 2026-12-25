<?php

namespace App\Repository;

use App\Entity\Coeur;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

use App\Entity\Profil;

/**
 * @extends ServiceEntityRepository<Coeur>
 */
class CoeurRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Coeur::class);
    }

    //    /**
//     * @return Coeur[] Returns an array of Coeur objects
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

    //    public function findOneBySomeField($value): ?Coeur
//    {
//        return $this->createQueryBuilder('c')
//            ->andWhere('c.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }



    /** @return Coeur[] */
    public function findMatchs(Profil $moi): array
    {
        return $this->createQueryBuilder('c')
            ->innerJoin(
                Coeur::class,
                'r',
                'WITH',
                'r.emetteur = c.destinataire AND r.destinataire = c.emetteur'
            )
            ->andWhere('c.emetteur = :moi')
            ->setParameter('moi', $moi)
            ->orderBy('c.dateEnvoi', 'DESC')
            ->getQuery()
            ->getResult();
    }

}
