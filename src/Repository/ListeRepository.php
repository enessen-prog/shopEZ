<?php

namespace App\Repository;

use App\Entity\Liste;
use App\Entity\Utilisateur;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Liste>
 */
class ListeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Liste::class);
    }

        /**
         * @return Liste[] Returns an array of Liste objects
         */
        public function findByExampleField($value): array
        {
            return $this->createQueryBuilder('l')
                ->andWhere('l.exampleField = :val')
                ->setParameter('val', $value)
                ->orderBy('l.id', 'ASC')
                ->setMaxResults(10)
                ->getQuery()
                ->getResult()
            ;
        }

    /**
     * Récupère toutes les listes où l'utilisateur est collaborateur ou créateur.
     *
     * @param Utilisateur $user L'utilisateur connecté.
     * @return array Liste[] Un tableau contenant les listes associées à cet utilisateur.
     */
    public function findAllByCollaborateur(Utilisateur $user): array
    {
        return $this->createQueryBuilder('l') // 'l' = entité Liste
        ->join('l.collaborateurListes', 'cl') // 'cl' = jointure avec CollaborateurListe
        ->where('cl.colaborateur_id = :user')
            ->setParameter('user', $user)
            ->orderBy('l.date_creation', 'DESC')
            ->getQuery()
            ->getResult();
    }

        public function findOneBySomeField($value): ?Liste
        {
            return $this->createQueryBuilder('l')
                ->andWhere('l.exampleField = :val')
                ->setParameter('val', $value)
                ->getQuery()
                ->getOneOrNullResult()
            ;
        }
    public function findAllWithLimitedArticles(): array
    {
        return $this->createQueryBuilder('l')
            ->leftJoin('l.listeArticles', 'la')
            ->leftJoin('la.liste_article_magasin', 'a') // Jointure avec ArticleMagasin
            ->addSelect('la', 'a')
            ->orderBy('l.id', 'DESC') // Trie par ID décroissant (dernières listes en premier)
            ->getQuery()
            ->getResult();
    }
}
