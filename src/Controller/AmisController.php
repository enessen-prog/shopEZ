<?php

namespace App\Controller;

use App\Entity\Ami;
use App\Repository\AmiRepository;
use App\Repository\UtilisateurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AmisController extends AbstractController
{
    #[Route('/amis', name: 'app_amis')]
    public function afficherAmis(AmiRepository $amiRepository): Response
    {
        $user = $this->getUser();

        // ✅ Demandes que j’ai reçues (en attente)
        $demandesRecues = $amiRepository->findBy([
            'id_receveur' => $user,
            'is_acceptee' => false
        ]);

        // ✅ Amis validés (2 sens)
        $amisEnvoyes = $amiRepository->findBy(['id_envoyeur' => $user, 'is_acceptee' => true]);
        $amisRecus = $amiRepository->findBy(['id_receveur' => $user, 'is_acceptee' => true]);
        $amis = array_merge($amisEnvoyes, $amisRecus);

        return $this->render('amis/amis.html.twig', [
            'amis' => $amis,
            'demandes' => $demandesRecues, // ⚠️ pas les demandes envoyées !
        ]);
    }


    #[Route('/amis/add', name: 'app_amis_add', methods: ['POST'])]
    public function ajouterAmi(Request $request, UtilisateurRepository $utilisateurRepository, AmiRepository $amiRepository): RedirectResponse
    {
        $pseudo = $request->request->get('pseudo');
        $redirectUrl = $request->request->get('redirectTo', $this->generateUrl('app_liste_index'));

        $user = $this->getUser();
        $utilisateur = $utilisateurRepository->findOneBy(['pseudo' => $pseudo]);

        if ($utilisateur) {
            $ami = new Ami();
            $ami->setIdEnvoyeur($user);
            $ami->setIdReceveur($utilisateur);
            $ami->setIsAcceptee(false);

            $amiRepository->save($ami, true);
            $this->addFlash('success', 'Demande d\'ami envoyée avec succès.');
        } else {
            $this->addFlash('error', 'Utilisateur non trouvé.');
        }

        return new RedirectResponse($redirectUrl);
    }

    #[Route('/amis/accepter/{id}', name: 'app_amis_accepter', methods: ['POST'])]
    public function accepterAmi(Ami $ami, AmiRepository $amiRepository): Response
    {
        $user = $this->getUser();

        // Vérifie que c’est bien l’utilisateur connecté qui a reçu la demande
        if ($ami->getIdReceveur() !== $user) {
            $this->addFlash('error', 'Action non autorisée.');
            return $this->redirectToRoute('app_liste_index');
        }

        $ami->setIsAcceptee(true);
        $amiRepository->save($ami, true);

        $this->addFlash('success', 'Demande d\'ami acceptée !');

        return $this->redirectToRoute('app_liste_index');
    }

}