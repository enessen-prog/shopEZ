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
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

class RegistrationController extends AbstractController
{
    #[Route('/register', name: 'app_register')]
    public function register(Request $request, UserPasswordHasherInterface $passwordHasher, EntityManagerInterface $entityManager): Response
    {
        $user = new Utilisateur();
        $form = $this->createForm(RegistrationFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Vérifie que l'email est unique
            $existingUser = $entityManager->getRepository(Utilisateur::class)->findOneBy(['email' => $user->getEmail()]);
            if ($existingUser) {
                $form->get('email')->addError(new FormError("Cet email est déjà utilisé."));
            } else {
                // Encode le mot de passe
                $user->setPassword(
                    $passwordHasher->hashPassword(
                        $user,
                        $form->get('plainPassword')->getData()
                    )
                );

                $user->setPseudo('temp_' . uniqid());

                // Sauvegarde temporairement l'utilisateur sans pseudo
                $entityManager->persist($user);
                $entityManager->flush();

                // Redirige vers la page de pseudo (en passant l'id)
                return $this->redirectToRoute('app_register_pseudo', [
                    'id' => $user->getId(),
                ]);
            }
        }

        return $this->render('registration/register.html.twig', [
            'registrationForm' => $form,
        ]);
    }


    #[Route('/register/pseudo/{id}', name: 'app_register_pseudo')]
    public function setPseudo(Utilisateur $user, Request $request, EntityManagerInterface $entityManager, Security $security): Response
    {
        $form = $this->createForm(PseudoFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $security->login($user);

            // Redirection vers l'accueil ou autre
            return $this->redirectToRoute('app_liste_index');
        }

        return $this->render('registration/pseudo.html.twig', [
            'form' => $form,
        ]);
    }
}
