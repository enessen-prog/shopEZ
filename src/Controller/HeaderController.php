<?php

namespace App\Controller;

use App\Repository\AmiRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HeaderController extends AbstractController
{
    #[Route('/_header/amis', name: 'app_header_amis')]
    public function amis(AmiRepository $amiRepository): Response
    {
        $user = $this->getUser();

        if (!$user) {
            return new Response(); // ou tu peux aussi rediriger ou ne rien afficher
        }

        $amisEnvoyes = $amiRepository->findBy(['id_envoyeur' => $user, 'is_acceptee' => true]);
        $amisRecus = $amiRepository->findBy(['id_receveur' => $user, 'is_acceptee' => true]);
        $amis = array_merge($amisEnvoyes, $amisRecus);

        $demandes = $amiRepository->findBy(['id_receveur' => $user, 'is_acceptee' => false]);

        return $this->render('amis/amis.html.twig', [
            'amis' => $amis,
            'demandes' => $demandes,
        ]);
    }
}
