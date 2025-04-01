<?php

namespace App\Controller;

use App\Entity\ArticleMagasin;
use App\Entity\CollaborateurListe;
use App\Entity\Liste;
use App\Entity\ListeArticle;
use App\Form\AjoutArticleType;
use App\Form\ListeType;
use App\Repository\AmiRepository;
use App\Repository\ArticleMagasinRepository;
use App\Repository\CollaborateurListeRepository;
use App\Repository\ListeArticleRepository;
use App\Repository\ListeRepository;
use App\Repository\MagasinRepository;
use App\Repository\UtilisateurRepository;
use App\Service\GoogleMapsService;
use App\Service\IAGeminiService;
use App\Service\SupermarcheService;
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
    public function index(Request $request, ListeRepository $listeRepository, EntityManagerInterface $entityManager, ListeArticleRepository $listeArticleRepo, UtilisateurRepository $utilisateurRepository, CollaborateurListeRepository $collaborateurListeRepository, AmiRepository $amiRepository): Response
    {
        //user connecté
        $createur = $this->getUser();
        if (!$createur) {
            throw $this->createAccessDeniedException('Vous devez être connecté pour effectuer cette action.');
        }
        $liste = new Liste();

        $listes = $listeRepository->findAllByCollaborateur($createur);

        $form = $this->createForm(AjoutArticleType::class, $liste);
        $form->handleRequest($request);
        // Récupérer tous les utilisateurs pour les afficher dans le select
        $amis = $amiRepository->findAllFriendsOfCurrentUser($createur);

        // **1. Récupérer les statistiques via le Repository**

        $totalDepenses = $listeArticleRepo->getTotalDepenses($createur);
        $averageCost = $listeArticleRepo->getAverageCost($createur);
        $minMaxCost = $listeArticleRepo->getMinMaxArticleCost($createur);

        $depensesParCategorie = $listeArticleRepo->getDepensesParCategorie($createur);
        $articlePlusConsommeData = $listeArticleRepo->getArticleLePlusConsomme($createur);
        $magasinPlusDepensierData = $listeArticleRepo->getMagasinLePlusDepensier($createur);


        // $articlePlusConsommeData contient par ex. ['article' => 'Pain', 'occurrences' => 5]
        // $magasinPlusDepensierData contient par ex. ['magasin' => 'Carrefour', 'total' => 300]

        // On peut extraire les valeurs utiles ou les passer telles quelles à la vue
        $articleLePlusConsomme = $articlePlusConsommeData['article'] ?? null;
        $nbFoisArticle = $articlePlusConsommeData['total_quantity'] ?? 0;
        $magasinPlusDepenseNom = $magasinPlusDepensierData['magasin'] ?? null;
        $totalDepenseMagasin = $magasinPlusDepensierData['total'] ?? 0;

        if ($form->isSubmitted() && $form->isValid()) {
            // Persister la liste
            $entityManager->persist($liste);
            $entityManager->flush();

            // Récupérer les collaborateurs sélectionnés
            $collaborateurIds = $request->request->all('collaborateurs');

            $collaboration = new CollaborateurListe();
            $collaboration->setListeId($liste);
            $collaboration->setColaborateurId($createur);
            $collaboration->setRole('createur');
            $entityManager->persist($collaboration);

            foreach ($collaborateurIds as $collaborateurId) {

                if ($collaborateurId != $createur->getId()) {
                    $collaborateur = $utilisateurRepository->find($collaborateurId); // On récupère l'objet

                    if ($collaborateur) {
                        $collaboration = new CollaborateurListe();
                        $collaboration->setListeId($liste);  // On passe l'objet complet
                        $collaboration->setColaborateurId($collaborateur);  // On passe l'objet complet
                        $collaboration->setRole('collaborateur');
                        $entityManager->persist($collaboration);
                    }
                }
            }

            // Sauvegarder en base
            $entityManager->flush();


            // Redirection vers l'édition de la liste
            return $this->redirectToRoute('app_liste_edit', ['id' => $liste->getId()]);
        }

        $entityManager->flush();


        // Récupération des listes existantes, et traitement du formulaire d'ajout de liste...
        // (supposons que cela soit déjà implémenté)



        return $this->render('liste/index.html.twig', [
            'form' => $form->createView(),
            'listes' => $listes, // listes de courses existantes

            // nouvelles variables pour les statistiques :
            'averageCost'           => $averageCost,
            'minCost'               => $minMaxCost['min'] ?? 0,
            'maxCost'               => $minMaxCost['max'] ?? 0,
            'totalDepenses'         => $totalDepenses,
            'depensesParCategorie'  => $depensesParCategorie,
            'articleLePlusConsomme' => $articleLePlusConsomme,
            'nbFoisArticle'         => $nbFoisArticle,
            'magasinPlusDepenseNom' => $magasinPlusDepenseNom,
            'totalDepenseMagasin'   => $totalDepenseMagasin,

            'amis' => $amis //Listes des amis de l'utilisateur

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
    public function edit(Request $request, Liste $liste, EntityManagerInterface $entityManager,GoogleMapsService $googleMapsService,SupermarcheService $supermarcheService, ListeArticleRepository $listeArticleRepo): Response
    {

        $form = $this->createForm(ListeType::class, $liste);
        $form->handleRequest($request);
        $utilisateur = $this->getUser();

        $apiKey = $googleMapsService->getApiKey();

        $supermarches = $supermarcheService->getSupermarches();
        $listeArticles = $listeArticleRepo->findBy(['liste_id' => $liste->getId()]);

        $magasinsAvecArticles = [];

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

            return $this->redirectToRoute('app_liste_edit', ['id' => $liste->getId()]);        }

        foreach ($listeArticles as $listeArticle) {
            $magasin = $listeArticle->getListeArticleMagasin()->getMagasinId();
            $magasinsAvecArticles[$magasin->getNom()][] = [
                'nom' => $listeArticle->getListeArticleMagasin()->getArticleId()->getNom(),
                'quantite' => $listeArticle->getQuantite()
            ];
        }
        return $this->render('liste/edit.html.twig', [
            'liste' => $liste,
            'form' => $form->createView(),
            'google_maps_api_key' => $apiKey,
            'utilisateur' => $utilisateur,
            'supermarches' => $supermarches,
            'magasinsAvecArticles' => $magasinsAvecArticles,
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

        return $this->redirectToRoute('app_liste_edit', ['id' => $liste->getId()]);

    }




    #[Route('/{id}', name: 'app_liste_delete', methods: ['POST'])]
    public function delete(Request $request, Liste $liste, EntityManagerInterface $entityManager,CollaborateurListeRepository $collaborateurListeRepository,ListeArticleRepository $listeArticleRepository): Response
    {
        if ($this->isCsrfTokenValid('delete'.$liste->getId(), $request->request->get('_token'))) {

            // 1. Supprimer les collaborations liées
            $collaborations = $collaborateurListeRepository->findBy(['liste_id' => $liste]);
            foreach ($collaborations as $collaboration) {
                $entityManager->remove($collaboration);
            }

            // 2. Supprimer les articles liés à cette liste
            $articles = $listeArticleRepository->findBy(['liste_id' => $liste]);
            foreach ($articles as $article) {
                $entityManager->remove($article);
            }

            // 3. Supprimer la liste elle-même
            $entityManager->remove($liste);
            $entityManager->flush();

            $this->addFlash('success', 'La liste et ses éléments associés ont été supprimés avec succès.');
        }

        return $this->redirectToRoute('app_liste_index', [], Response::HTTP_SEE_OTHER);
    }
    #[Route('/ia/create', name: 'app_liste_ia_create', methods: ['POST'])]
    public function createWithIa(Request $request, EntityManagerInterface $entityManager, IAGeminiService $iaService,ArticleMagasinRepository $articleMagasinRepository,MagasinRepository $magasinRepository): Response
    {
        $nom = $request->request->get('nom');
        $nombrePersonnes = $request->request->get('nombre_personnes');
        $plats = $request->request->get('plats');

        // Créer la liste
        $liste = new Liste();
        $liste->setNom($nom);
        $liste->setDateCreation(new \DateTimeImmutable());

        // Appeler l'IA pour générer la liste d'articles
        $generatedList = $iaService->generateShoppingList($plats, $nombrePersonnes);
        if ($generatedList && isset($generatedList['liste_de_courses'])) {
            $liste->setDescription($generatedList['description']);

            $entityManager->persist($liste);
            $entityManager->flush();

            // Ajouter les articles générés
            foreach ($generatedList['liste_de_courses'] as $articleData) {
                $articleMagasin = $articleMagasinRepository->find($articleData['id']);
                $listeArticle = new ListeArticle();
                $listeArticle->setListeId($liste);
                $listeArticle->setQuantite($articleData['quantite']);
                $listeArticle->setListeArticleMagasin($articleMagasin);
                $liste->setDescription($articleData['description'] ?? null); // Gérer la description si elle existe
                $entityManager->persist($listeArticle);
            }
            if (isset($generatedList['liste_de_courses_pas_disponible']) && is_array($generatedList['liste_de_courses_pas_disponible'])) {
                foreach ($generatedList['liste_de_courses_pas_disponible'] as $articleData) {


                    // 1. Récupérer le magasin correspondant via son ID (celui renvoyé par l'IA)
                    $magasinId = $articleData['id_magasin'];
                    $magasin = $magasinRepository->find($magasinId);

                    // 2. Rechercher un ArticleMagasin existant pour cet article basé sur le prix et le magasin
                    $articleMagasin = $articleMagasinRepository->findOneBy([
                        'prix' => (string)$articleData['prix'],
                        'magasin_id' => $magasin,
                    ]);


                    // 3. Créer une nouvelle entrée ListeArticle pour ajouter cet article à la liste
                    $listeArticle = new ListeArticle();
                    $listeArticle->setListeId($liste);
                    $listeArticle->setListeArticleMagasin($articleMagasin);
                    $listeArticle->setQuantite($articleData['quantite']);
                    $entityManager->persist($listeArticle);
                }
                // Flusher toutes les suppressions/insertions des articles non disponibles
                $entityManager->flush();
            }

            // Ajouter le créateur comme collaborateur
            $createur = $this->getUser();
            $collaboration = new CollaborateurListe();
            $collaboration->setListeId($liste);
            $collaboration->setColaborateurId($createur);
            $collaboration->setRole('createur');
            $entityManager->persist($collaboration);

            $entityManager->flush();
            $this->addFlash('success', 'Liste créée avec succès grâce à l\'IA');
        }
            else {
            $this->addFlash('error', 'Erreur lors de la génération de la liste avec l\'IA');
        }

        return $this->redirectToRoute('app_liste_index');
    }



}
