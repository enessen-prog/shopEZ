<?php

namespace App\Repository;

use App\Entity\Utilisateur;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;

/**
 * @extends ServiceEntityRepository<Utilisateur>
 */
class UtilisateurRepository extends ServiceEntityRepository implements PasswordUpgraderInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Utilisateur::class);
    }

    /**
     * Used to upgrade (rehash) the user's password automatically over time.
     */
    public function upgradePassword(PasswordAuthenticatedUserInterface $user, string $newHashedPassword): void
    {
        if (!$user instanceof Utilisateur) {
            throw new UnsupportedUserException(sprintf('Instances of "%s" are not supported.', $user::class));
        }

        $user->setPassword($newHashedPassword);
        $this->getEntityManager()->persist($user);
        $this->getEntityManager()->flush();
    }

    /**
     * Récupère tous les utilisateurs sauf l'utilisateur actuellement connecté.
     *
     * Cette méthode utilise le QueryBuilder pour récupérer les utilisateurs en excluant
     * celui dont l'ID est spécifié en paramètre. Les résultats sont triés par pseudo.
     *
     * @param int $currentUserId ID de l'utilisateur connecté à exclure.
     * @return Utilisateur[] Tableau d'objets Utilisateur (sans l'utilisateur connecté).
     */
    public function findAllExceptCurrentUser(int $currentUserId): array
    {
        return $this->createQueryBuilder('u')
            ->select('u.id, u.pseudo') // Sélectionner uniquement l'ID et le pseudo
            ->where('u.id != :currentUserId') // Exclure l'utilisateur connecté
            ->setParameter('currentUserId', $currentUserId)
            ->orderBy('u.pseudo', 'ASC') // Tri par pseudo alphabétique
            ->getQuery()
            ->getResult();
    }

    //    /**
    //     * @return Utilisateur[] Returns an array of Utilisateur objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('u')
    //            ->andWhere('u.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('u.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Utilisateur
    //    {
    //        return $this->createQueryBuilder('u')
    //            ->andWhere('u.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
