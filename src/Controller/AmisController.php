<?php

namespace App\Controller;

use App\Repository\AmiRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AmisController extends AbstractController
{
    #[Route('/amis', name: 'app_amis')]
    public function afficherAmis(AmiRepository $amiRepository): Response
    {
        $user = $this->getUser();
        $amis = $amiRepository->findBy(['id_demandeur' => $user, 'is_acceptee' => true]);
        $demandes = $amiRepository->findBy(['id_demandeur' => $user, 'is_acceptee' => false]);

        return $this->render('header.html.twig', [
            'amis' => $amis,
            'demandes' => $demandes,
        ]);
    }
}