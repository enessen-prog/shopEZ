<?php

namespace App\Controller;

use App\Entity\Liste;
use App\Entity\ListeArticle;
use App\Form\AjoutArticleType;
use App\Form\ListeType;
use App\Repository\ListeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/liste')]
final class ListeController extends AbstractController
{
    #[Route(name: 'app_liste_index', methods: ['GET', 'POST'])]
    public function index(Request $request, ListeRepository $listeRepository, EntityManagerInterface $entityManager): Response
    {
        $liste = new Liste();
        $form = $this->createForm(AjoutArticleType::class, $liste);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($liste);
            $entityManager->flush();

            return $this->redirectToRoute('app_liste_edit', ['id' => $liste->getId()]);
        }

        return $this->render('liste/index.html.twig', [
            'form' => $form->createView(),
            'listes' => $listeRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_liste_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $liste = new Liste();
        $form = $this->createForm(ListeType::class, $liste);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($liste);
            $entityManager->flush();

            return $this->redirectToRoute('app_liste_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('liste/new.html.twig', [
            'liste' => $liste,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_liste_show', methods: ['GET'])]
    public function show(Liste $liste): Response
    {
        return $this->render('liste/show.html.twig', [
            'liste' => $liste,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_liste_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Liste $liste, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ListeType::class, $liste);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // 🔹 Récupérer les articles sélectionnés
            $articlesSelectionnes = $form->get('listeArticles')->getData();

            // 🔹 Vider les articles actuels pour éviter les doublons
            foreach ($liste->getListeArticles() as $listeArticle) {
                $entityManager->remove($listeArticle);
            }

            // 🔹 Ajouter les nouveaux articles sélectionnés avec la quantité et l'état acheté
            foreach ($articlesSelectionnes as $articleMagasin) {

                // Créer une nouvelle entité ListeArticle pour chaque article
                $listeArticle = new ListeArticle();
                $listeArticle->setListeId($liste); // Associer la liste
                $listeArticle->setListeArticleMagasin($articleMagasin); // Associer l'article
                $entityManager->persist($listeArticle);
            }

            $entityManager->flush();

            return $this->redirectToRoute('app_liste_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('liste/edit.html.twig', [
            'liste' => $liste,
            'form' => $form->createView(),
        ]);
    }
    #[Route('/{id}/update', name: 'app_liste_update', methods: ['POST'])]
    public function update(Request $request, Liste $liste, EntityManagerInterface $entityManager): Response
    {
        // Vérification du token CSRF
        if (!$this->isCsrfTokenValid('edit_list', $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Invalid CSRF token');
        }

        // Récupérer les articles du formulaire
        $articlesData = $request->request->all()['articles'] ?? [];

        // Mise à jour des articles existants (sans les supprimer)
        foreach ($liste->getListeArticles() as $listeArticle) {
            $articleId = $listeArticle->getId();

            if (isset($articlesData[$articleId])) {
                $articleData = $articlesData[$articleId];

                // Mettre à jour la quantité
                $listeArticle->setQuantite((int)$articleData['quantite']);

                // Mettre à jour le statut "acheté"
                $listeArticle->setAchete(isset($articleData['achete']));
            }
        }

        $entityManager->flush();

        $this->addFlash('success', 'Liste mise à jour avec succès');

        return $this->redirectToRoute('app_liste_index');
    }




    #[Route('/{id}', name: 'app_liste_delete', methods: ['POST'])]
    public function delete(Request $request, Liste $liste, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$liste->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($liste);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_liste_index', [], Response::HTTP_SEE_OTHER);
    }



}
