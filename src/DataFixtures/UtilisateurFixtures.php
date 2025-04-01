<?php

namespace App\DataFixtures;

use App\Entity\Utilisateur;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UtilisateurFixtures extends Fixture
{
    private $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        $usersData = [
            ['pseudo' => 'Admin', 'email' => 'minh@ad.fr', 'password' => 'AdminShopez69'],
            ['pseudo' => 'MurielleRobuchon', 'email' => 'murielle@robuchon.fr', 'password' => '123456789'],
            ['pseudo' => 'Ernestin', 'email' => 'ernestin@testin.fr', 'password' => '123456789'],
            ['pseudo' => 'Stephane', 'email' => 'stephane@robuchon.fr', 'password' => '123456789'],
        ];

        foreach ($usersData as $key => $userData) {
            $user = new Utilisateur();
            $user->setPseudo($userData['pseudo']);
            $user->setEmail($userData['email']);
            $user->setPassword($this->passwordHasher->hashPassword($user, $userData['password']));
            $manager->persist($user);
            $this->addReference('user_' . $key, $user);
        }

        $manager->flush();
    }
}