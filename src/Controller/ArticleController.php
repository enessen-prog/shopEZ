<?php

namespace App\Controller;

use App\Entity\Article;
use App\Entity\ArticleMagasin;
use App\Entity\Magasin;
use App\Form\ArticleType;
use App\Repository\ArticleRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\String\Slugger\SluggerInterface;
use Symfony\Component\HttpFoundation\File\Exception\FileException;

#[Route('/article')]
final class ArticleController extends AbstractController
{
    #[Route('/new', name: 'app_article_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, SluggerInterface $slugger): Response
    {
        $article = new Article();
        // Créer un ArticleMagasin vide par défaut
        $articleMagasin = new ArticleMagasin();
        $articleMagasin->setArticleId($article);
        $article->addArticleMagasin($articleMagasin);

        $form = $this->createForm(ArticleType::class, $article);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Gestion de l'image
            $imageFile = $form->get('image_url')->getData();
            if ($imageFile) {
                $originalFilename = pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename.'-'.uniqid().'.'.$imageFile->guessExtension();

                try {
                    $imageFile->move(
                        $this->getParameter('images_directory'),
                        $newFilename
                    );

                    // Copier le fichier dans le dossier assets/images
                    copy(
                        $this->getParameter('images_directory').'/'.$newFilename,
                        $this->getParameter('kernel.project_dir').'/public/assets/images/'.$newFilename
                    );
                } catch (FileException $e) {
                    // Gérer l'exception en cas d'erreur lors du téléchargement
                    $this->addFlash('error', 'Une erreur est survenue lors du téléchargement de l\'image.');
                }

                $article->setImageUrl('assets/images/'.$newFilename);
            }

            // Vérifier les ArticleMagasin vides (sans magasin sélectionné)
            foreach ($article->getArticleMagasins() as $am) {
                if ($am->getMagasinId() === null) {
                    $article->removeArticleMagasin($am);
                }
            }
            foreach ($article->getArticleMagasins() as $articleMagasin) {
                $entityManager->persist($articleMagasin);
            }

            // Sauvegarder l'article et ses relations
            $entityManager->persist($article);
            $entityManager->flush();

            return $this->redirectToRoute('app_article_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('article/new.html.twig', [
            'article' => $article,
            'form' => $form->createView(),
        ]);
    }



    #[Route('/{id}/edit', name: 'app_article_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Article $article, EntityManagerInterface $entityManager, SluggerInterface $slugger): Response
    {
        $originalArticleMagasins = new ArrayCollection();
        foreach ($article->getArticleMagasins() as $articleMagasin) {
            $originalArticleMagasins->add($articleMagasin);
        }

        $form = $this->createForm(ArticleType::class, $article);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $imageFile = $form->get('image_url')->getData();
            if ($imageFile) {
                $originalFilename = pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename.'-'.uniqid().'.'.$imageFile->guessExtension();

                try {
                    $imageFile->move(
                        $this->getParameter('images_directory'),
                        $newFilename
                    );

                    copy(
                        $this->getParameter('images_directory').'/'.$newFilename,
                        $this->getParameter('kernel.project_dir').'/public/assets/images/'.$newFilename
                    );
                } catch (FileException $e) {
                    // Gérer l'erreur si le téléchargement échoue
                }

                $article->setImageUrl('assets/images/'.$newFilename);
            }

            // Gestion des magasins et prix
            foreach ($originalArticleMagasins as $articleMagasin) {
                if (!$article->getArticleMagasins()->contains($articleMagasin)) {
                    $articleMagasin->setArticleId(null); // Sécurise la suppression
                    $entityManager->remove($articleMagasin);
                }
            }

            foreach ($article->getArticleMagasins() as $articleMagasin) {
                $prix = $request->request->get('prix_' . $articleMagasin->getId());
                if ($prix !== null) {
                    $articleMagasin->setPrix($prix);
                    $entityManager->persist($articleMagasin);
                }
            }

            $entityManager->flush();

            return $this->redirectToRoute('app_article_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('article/edit.html.twig', [
            'article' => $article,
            'form' => $form,
        ]);
    }


    #[Route('/article', name: 'app_article_index', methods: ['GET'])]
    public function index(Request $request, ArticleRepository $articleRepository): Response
    {
        $search = $request->query->get('search');
        $articles = $search ? $articleRepository->findBy(['nom' => $search]) : $articleRepository->findAll();

        return $this->render('article/index.html.twig', [
            'articles' => $articles,
            'search' => $search,
        ]);
    }

    #[Route('/{id}', name: 'app_article_delete', methods: ['POST'])]
    public function delete(Request $request, Article $article, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$article->getId(), $request->get('_token'))) {
            $entityManager->remove($article);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_article_index', [], Response::HTTP_SEE_OTHER);
    }
}