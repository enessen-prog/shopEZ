<?php

namespace App\Repository;

use App\Entity\Ami;
use App\Entity\Utilisateur;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Ami>
 */
class AmiRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Ami::class);
    }

    public function save(Ami $ami, bool $flush = false): void
    {
        $this->getEntityManager()->persist($ami);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * Récupère tous les amis de l'utilisateur connecté.
     *
     * Un ami est défini comme un enregistrement dans la table Ami où l'utilisateur apparaît
     * soit comme l'envoyeur, soit comme le receveur, et où la demande a été acceptée (is_acceptee = true).
     * La méthode retourne un tableau d'objets Utilisateur correspondant aux amis.
     *
     * @param Utilisateur $user L'utilisateur connecté.
     * @return Utilisateur[] Tableau d'objets Utilisateur représentant les amis.
     */
    public function findAllFriendsOfCurrentUser(Utilisateur $user): array
    {
        // Récupérer tous les enregistrements Ami où l'utilisateur est impliqué et la demande est acceptée
        $qb = $this->createQueryBuilder('a')
            ->where('(a.id_receveur = :user OR a.id_envoyeur = :user)')
            ->andWhere('a.is_acceptee = true')
            ->setParameter('user', $user);

        $amis = $qb->getQuery()->getResult();

        $friends = [];
        // Parcourir chaque enregistrement pour extraire l'autre utilisateur
        foreach ($amis as $ami) {
            // Si l'utilisateur connecté est le receveur, l'ami est l'envoyeur, sinon l'ami est le receveur.
            if ($ami->getIdReceveur() === $user) {
                $friends[] = $ami->getIdEnvoyeur();
            } else {
                $friends[] = $ami->getIdReceveur();
            }
        }
        return $friends;
    }
    //    /**
    //     * @return Ami[] Returns an array of Ami objects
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

    //    public function findOneBySomeField($value): ?Ami
    //    {
    //        return $this->createQueryBuilder('a')
    //            ->andWhere('a.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
