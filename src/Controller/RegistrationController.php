<?php

namespace App\Controller;

use App\Entity\Utilisateur;
use App\Form\PseudoFormType;
use App\Form\RegistrationFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

class RegistrationController extends AbstractController
{
    #[Route('/register', name: 'app_register')]
    public function register(Request $request, UserPasswordHasherInterface $passwordHasher, SessionInterface $session): Response
    {
        $user = new Utilisateur();
        $form = $this->createForm(RegistrationFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Vérifie que l'email est unique
            // Tu peux aussi ajouter une contrainte UniqueEntity pour ça
            $email = $form->get('email')->getData();
            $plainPassword = $form->get('plainPassword')->getData();

            // Stocker en session temporairement
            $session->set('register_email', $email);
            $session->set('register_password', $plainPassword);

            return $this->redirectToRoute('app_register_pseudo');
        }

        return $this->render('registration/register.html.twig', [
            'registrationForm' => $form,
        ]);
    }


    #[Route('/register/pseudo', name: 'app_register_pseudo')]
    public function setPseudo(Request $request, EntityManagerInterface $entityManager, Security $security, UserPasswordHasherInterface $passwordHasher): Response
    {
        $session = $request->getSession();
        $email = $session->get('register_email');
        $plainPassword = $session->get('register_password');

        // Si l'email ou mot de passe n'existent pas en session, rediriger
        if (!$email || !$plainPassword) {
            return $this->redirectToRoute('app_register');
        }

        $user = new Utilisateur();
        $form = $this->createForm(PseudoFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user->setEmail($email);
            $user->setPassword($passwordHasher->hashPassword($user, $plainPassword)); // ✅ Utilisation correcte
            $user->setRoles(['ROLE_USER']);

            $entityManager->persist($user);
            $entityManager->flush();

            // Nettoyage session
            $session->remove('register_email');
            $session->remove('register_password');

            // Connexion automatique
            $security->login($user);

            return $this->redirectToRoute('app_liste_index');
        }

        return $this->render('registration/pseudo.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
