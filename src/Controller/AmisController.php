<?php

namespace App\Controller;

use App\Repository\AmiRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RedirectResponse;
use App\Repository\UtilisateurRepository;
use App\Entity\Ami;
class AmisController extends AbstractController
{
    #[Route('/amis', name: 'app_amis')]
    public function afficherAmis(AmiRepository $amiRepository): Response
    {
        $user = $this->getUser();
        $amisEnvoyes = $amiRepository->findBy(['id_envoyeur' => $user, 'is_acceptee' => true]);
        $amisRecus = $amiRepository->findBy(['id_receveur' => $user, 'is_acceptee' => true]);

        $amis = array_merge($amisEnvoyes, $amisRecus);


        $demandes = $amiRepository->findBy(['id_envoyeur' => $user, 'is_acceptee' => false]);

        return $this->render('header.html.twig', [
            'amis' => $amis,
            'demandes' => $demandes,
        ]);
    }
    #[Route('/amis/add', name: 'app_amis_add', methods: ['POST'])]
    public function ajouterAmi(Request $request, UtilisateurRepository $utilisateurRepository, AmiRepository $amiRepository): RedirectResponse
    {
        $pseudo = $request->request->get('pseudo');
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

        return $this->redirectToRoute('app_liste_index');
    }
}