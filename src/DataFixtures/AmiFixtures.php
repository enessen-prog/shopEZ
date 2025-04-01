<?php

namespace App\DataFixtures;

use App\Entity\Ami;
use App\Entity\Utilisateur;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;

class AmiFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $ernestin = $this->getReference('user_2', Utilisateur::class);
        $murielle = $this->getReference('user_1', Utilisateur::class);
        $stephane = $this->getReference('user_3', Utilisateur::class);

        // Amitié entre Ernestin et Murielle
        $amitieMuriErnest = new Ami();
        $amitieMuriErnest->setIdEnvoyeur($ernestin);    // Ernestin est l'envoyeur
        $amitieMuriErnest->setIdReceveur($murielle);    // Murielle est le receveur
        $amitieMuriErnest->setIsAcceptee(true);         // Statut accepté
        $manager->persist($amitieMuriErnest);

        // Amitié entre Ernestin et Stephane
        $amitieStephErnest = new Ami();
        $amitieStephErnest->setIdEnvoyeur($ernestin);   // Ernestin est l'envoyeur
        $amitieStephErnest->setIdReceveur($stephane);   // Stephane est le receveur
        $amitieStephErnest->setIsAcceptee(true);        // Statut accepté
        $manager->persist($amitieStephErnest);

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            UtilisateurFixtures::class,
        ];
    }
}