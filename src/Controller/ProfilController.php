<?php
namespace App\Controller;

use App\Form\UtilisateurType;
use App\Service\GoogleMapsService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;

class ProfilController extends AbstractController
{
    #[Route('/profil/modifier', name: 'app_profil_modifier')]
    public function modifierProfil(Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $passwordHasher,GoogleMapsService $googleMapsService): Response
    {
        $utilisateur = $this->getUser();

        $form = $this->createForm(UtilisateurType::class, $utilisateur);
        $form->handleRequest($request);

        $apiKey = $googleMapsService->getApiKey();

        if ($form->isSubmitted() && $form->isValid()) {
            $nouveauPassword = $form->get('password')->getData();

            if ($nouveauPassword) {
                $hashedPassword = $passwordHasher->hashPassword($utilisateur, $nouveauPassword);
                $utilisateur->setPassword($hashedPassword);
            }

            $em->persist($utilisateur);
            $em->flush();

            $this->addFlash('success', 'Votre profil a été modifié.');

            return $this->redirectToRoute('app_profil_modifier');
        }

        return $this->render('profil/modifierProfil.html.twig', [
            'form' => $form->createView(),
            'google_maps_api_key' => $apiKey,

        ]);
    }
}
