<?php

namespace App\Repository;

use App\Entity\ListeArticle;
use App\Entity\Utilisateur;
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
    public function getTotalDepenses(Utilisateur $user): float
    {
        $result = $this->createQueryBuilder('la')
            ->join('la.liste_id', 'l')
            ->join('l.collaborateurListes', 'cl')
            ->join('la.liste_article_magasin', 'am')
            ->select('SUM(am.prix * la.quantite) as total')
            ->where('cl.colaborateur_id = :user')
            ->andWhere('la.achete = true')
            ->setParameter('user', $user)
            ->getQuery()
            ->getSingleScalarResult();

        return (float) ($result ?? 0);
    }
    public function getDepensesParCategorie(Utilisateur $user): array
    {
        return $this->createQueryBuilder('la')
            ->join('la.liste_id', 'l')
            ->join('l.collaborateurListes', 'cl')
            ->join('la.liste_article_magasin', 'am')
            ->join('am.article_id', 'a')
            ->join('a.categories', 'c')
            ->select('c.nom as categorie, SUM(am.prix * la.quantite) as total')
            ->where('cl.colaborateur_id = :user')
            ->andWhere('la.achete = true')
            ->setParameter('user', $user)
            ->groupBy('c.id')
            ->getQuery()
            ->getResult();
    }



    public function getArticleLePlusConsomme(Utilisateur $user): ?array
    {
        return $this->createQueryBuilder('la')
            ->join('la.liste_id', 'l')
            ->join('l.collaborateurListes', 'cl')
            ->join('la.liste_article_magasin', 'am')
            ->join('am.article_id', 'a')
            ->select('a.nom as article, SUM(la.quantite) as total_quantity')
            ->where('cl.colaborateur_id = :user')
            ->andWhere('la.achete = true')
            ->setParameter('user', $user)
            ->groupBy('a.id')
            ->orderBy('total_quantity', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }


    public function getMagasinLePlusDepensier(Utilisateur $user): ?array
    {
        return $this->createQueryBuilder('la')
            ->join('la.liste_id', 'l')
            ->join('l.collaborateurListes', 'cl')
            ->join('la.liste_article_magasin', 'am')
            ->join('am.magasin_id', 'm')
            ->select('m.nom as magasin, SUM(am.prix * la.quantite) as total')
            ->where('cl.colaborateur_id = :user')
            ->andWhere('la.achete = true')
            ->setParameter('user', $user)
            ->groupBy('m.id')
            ->orderBy('total', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }


    /**
     * Calcule la moyenne du coût des articles achetés pour l'utilisateur connecté.
     *
     * @param \App\Entity\Utilisateur $user L'utilisateur connecté.
     * @return float La moyenne du coût. Retourne 0 s'il n'y a aucun article acheté.
     */
    public function getAverageCost(Utilisateur $user): float
    {
        $result = $this->createQueryBuilder('la')
            ->join('la.liste_article_magasin', 'am')
            ->join('la.liste_id', 'l')
            ->join('l.collaborateurListes', 'cl')
            ->where('cl.colaborateur_id = :user')
            ->andWhere('la.achete = true')
            ->select('(SUM(am.prix * la.quantite) / SUM(la.quantite)) as avgCost')
            ->setParameter('user', $user)
            ->getQuery()
            ->getSingleScalarResult();

        return (float) ($result ?? 0);
    }


    /**
     * Récupère le coût minimal et le coût maximal parmi les articles achetés pour l'utilisateur connecté.
     *
     * @param \App\Entity\Utilisateur $user L'utilisateur connecté.
     * @return array|null Un tableau associatif avec les clés 'min' et 'max', ou null si aucun article n'est trouvé.
     */
    public function getMinMaxArticleCost(Utilisateur $user): ?array
    {
        // Récupérer le prix minimum et maximum d'un article acheté par l'utilisateur
        $result = $this->createQueryBuilder('la')
            ->join('la.liste_article_magasin', 'am')
            ->join('la.liste_id', 'l')
            ->join('l.collaborateurListes', 'cl')
            ->join('am.article_id', 'a')
            ->where('cl.colaborateur_id = :user')
            ->andWhere('la.achete = true')
            ->select('MIN(am.prix) as minCost, MAX(am.prix) as maxCost')
            ->setParameter('user', $user)
            ->getQuery()
            ->getSingleResult();

        if (!$result) {
            return null;
        }

        // Récupérer les noms des articles avec le prix minimum
        $minArticles = $this->createQueryBuilder('la')
            ->join('la.liste_article_magasin', 'am')
            ->join('am.article_id', 'a')
            ->join('la.liste_id', 'l')
            ->join('l.collaborateurListes', 'cl')
            ->where('cl.colaborateur_id = :user')
            ->andWhere('la.achete = true')
            ->andWhere('am.prix = :minCost')
            ->select('a.nom as name')
            ->setParameter('user', $user)
            ->setParameter('minCost', $result['minCost'])
            ->getQuery()
            ->getScalarResult();

        // Récupérer les noms des articles avec le prix maximum
        $maxArticles = $this->createQueryBuilder('la')
            ->join('la.liste_article_magasin', 'am')
            ->join('am.article_id', 'a')
            ->join('la.liste_id', 'l')
            ->join('l.collaborateurListes', 'cl')
            ->where('cl.colaborateur_id = :user')
            ->andWhere('la.achete = true')
            ->andWhere('am.prix = :maxCost')
            ->select('a.nom as name')
            ->setParameter('user', $user)
            ->setParameter('maxCost', $result['maxCost'])
            ->getQuery()
            ->getScalarResult();

        return [
            'min' => $result['minCost'],
            'minArticleNames' => array_column($minArticles, 'name'),
            'max' => $result['maxCost'],
            'maxArticleNames' => array_column($maxArticles, 'name')
        ];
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
