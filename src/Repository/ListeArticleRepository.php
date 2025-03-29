<?php

namespace App\Repository;

use App\Entity\ListeArticle;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ListeArticle>
 */
class ListeArticleRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ListeArticle::class);
    }

    /**
     * @return ListeArticle[] Returns an array of ListeArticle objects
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

    public function findOneBySomeField($value): ?ListeArticle
    {
        return $this->createQueryBuilder('l')
            ->andWhere('l.exampleField = :val')
            ->setParameter('val', $value)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }
    public function getTotalDepenses(): float
    {
        // Somme de tous les prix des articles dans les listes
        return $this->createQueryBuilder('la')
            ->join('la.liste_article_magasin', 'am')               // jointure vers ArticleMagasin
            ->select('SUM(am.prix) as total')                      // sélection de la somme des prix
            ->getQuery()
            ->getSingleScalarResult();                            // renvoie la somme totale
    }

    public function getDepensesParCategorie(): array
    {
        // Répartition des dépenses par catégorie d'article
        return $this->createQueryBuilder('la')
            ->join('la.liste_article_magasin', 'am')
            ->join('am.article_id', 'a')                          // jointure vers Article
            ->join('a.categories', 'c')                           // jointure vers Categorie (ManyToMany)
            ->select('c.nom as categorie, SUM(am.prix) as total') // catégorie et somme des prix
            ->groupBy('c.id')                                     // groupement par catégorie
            ->getQuery()
            ->getResult();                                        // renvoie un tableau [categorie, total] pour chaque catégorie
    }

    public function getArticleLePlusConsomme(): ?array
    {
        // Article le plus présent dans les listes (avec le nombre d'occurrences)
        return $this->createQueryBuilder('la')
            ->join('la.liste_article_magasin', 'am')
            ->join('am.article_id', 'a')
            ->select('a.nom as article, SUM(la.quantite) as total_quantity')
            ->groupBy('a.id')
            ->orderBy('total_quantity', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function getMagasinLePlusDepensier(): ?array
    {
        // Magasin où l'on a le plus dépensé (avec le total dépensé)
        return $this->createQueryBuilder('la')
            ->join('la.liste_article_magasin', 'am')
            ->join('am.magasin_id', 'm')
            ->select('m.nom as magasin, SUM(am.prix) as total')
            ->groupBy('m.id')
            ->orderBy('total', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

    // (Facultatif) Méthode supplémentaire pour dépenses par magasin (tous magasins)
    public function getDepensesParMagasin(): array
    {
        return $this->createQueryBuilder('la')
            ->join('la.liste_article_magasin', 'am')
            ->join('am.magasin_id', 'm')
            ->select('m.nom as magasin, SUM(am.prix) as total')
            ->groupBy('m.id')
            ->getQuery()
            ->getResult();
    }
}
