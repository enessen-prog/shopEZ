<?php

namespace App\Service;

use App\Entity\Article;
use App\Entity\ArticleMagasin;
use App\Entity\Categorie;
use App\Entity\Magasin;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class IAGeminiService
{
    private $client;
    private $apiKey;
    private $entityManager;

    public function __construct(HttpClientInterface $client, EntityManagerInterface $entityManager)
    {
        $this->client = $client;
        $this->apiKey = 'AIzaSyDeSLXqLWBA7_QcjwIia1W29dm5b5gUZD8'; // Remplacez par votre clé Gemini
        $this->entityManager = $entityManager;
    }

    public function generateShoppingList(string $plats, int $nombrePersonnes): ?array
    {
        $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=' . $this->apiKey;

        // Récupérer les articles disponibles
        $articlesMagasin = $this->entityManager->getRepository(ArticleMagasin::class)->findAll();
        $articlesDisponibles = [];
        foreach ($articlesMagasin as $articleMagasin) {
            $articlesDisponibles[] = [
                'nom' => $articleMagasin->getArticleId()->getNom(),
                'prix' => $articleMagasin->getPrix(),
                'id' => $articleMagasin->getId(),
            ];
        }
        $categorieRepository = $this->entityManager->getRepository(Categorie::class);
        $categories = $categorieRepository->findAll();
        $categoriesDisponibles = [];
        foreach ($categories as $categorie) {
            $categoriesDisponibles[] = [
                'id' => $categorie->getId(),
                'nom' => $categorie->getNom()
            ];
        }
        $magasinRepository = $this->entityManager->getRepository(Magasin::class);
        $magasins = $magasinRepository->findAll();
        $magasinsDisponibles = [];
        foreach ($magasins as $magasin) {
            $magasinsDisponibles[] = [
                'id' => $magasin->getId(),
                'nom' => $magasin->getNom()
            ];
        }

        // Créer le prompt pour l'IA
        $prompt = "Génère une liste de courses pour $nombrePersonnes personnes en utilisant les plats suivants : $plats.\n\n"
            . "Voici la liste des articles disponibles en magasin :\n" . json_encode($articlesDisponibles) . "\n\n"
            . "Voici la liste des catégories disponibles :\n" . json_encode($categoriesDisponibles) . "\n\n"
            . "Voici la liste des catégories disponibles :\n" . json_encode($magasinsDisponibles) . "\n\n"
            . "Ta tâche est de créer une liste de courses au format JSON en sélectionnant uniquement des articles présents dans la liste ci-dessus.\n\n"
            . "Pour chaque article disponible à acheter, le JSON doit comporter les clés suivantes :\n"
            . "  - \"nom\": le nom de l'article tel qu'il apparaît dans la liste des articles disponibles.\n"
            . "  - \"id\": l'identifiant de l'article tel qu'il apparaît dans la liste des articles disponibles.\n"
            . "  - \"quantite\": le nombre de paquets à acheter pour la recette (entier). Par exemple, si la recette nécessite 2.5kg de Gruyère et que l'article se vend en paquet de 1kg, alors \"quantite\" devra être 3.\n\n"
            . "Pour les articles qui ne sont pas disponibles, ajoute-les dans la section \"liste_de_courses_pas_disponible\". Pour chacun, le JSON doit comporter :\n"
            . "  - \"nom\": le nom de l'article avec son conditionnement tel qu'il est vendu en magasin (ex : \"Gruyère 1kg\").\n"
            . "  - \"quantite\": le nombre de paquets nécessaires pour la recette (entier).\n"
            . "  - \"prix\": le prix moyen de l'article en euros.\n"
            . "  - \"magasin\": le nom d'un magasin choisi aléatoirement parmi ceux fournis.\n"
            . "  - \"id_magasin\": l'identifiant du magasin choisi.\n"
            . "  - \"categorie\": le nom de la catégorie correspondante parmi celles transmises.\n\n"
            . "Après avoir listé les articles dans les sections \"liste_de_courses\" et \"liste_de_courses_pas_disponible\", ajoute une clé \"description\" à la fin du JSON. "
            . "Cette description doit expliquer en détail la recette du plat et indiquer, par exemple, \"Ajouter 2.5kg de Gruyère à vos pâtes\", en précisant comment utiliser tous les ingrédients de la liste.\n\n"
            . "Le JSON généré doit être strictement valide et respecter exactement le format suivant :\n"
            . "{\n"
            . "  \"description\": \"Description complète de la recette, expliquant comment utiliser tous les ingrédients (ex : 'Ajouter 2.5kg de Gruyère à vos pâtes').\"\n"            . "  \"liste_de_courses\": [\n"
            . "    {\n"
            . "      \"nom\": \"Nom de l'article\",\n"
            . "      \"id\": \"id de l'article\",\n"
            . "      \"quantite\": Quantité à acheter (entier)\n"
            . "    }\n"
            . "    // ... autres articles disponibles\n"
            . "  ],\n"
            . "  \"liste_de_courses_pas_disponible\": [\n"
            . "    {\n"
            . "      \"nom\": \"Nom de l'article avec conditionnement (ex : 'Gruyère 1kg')\",\n"
            . "      \"quantite\": Quantité à acheter (entier)\n"
            . "      \"prix\": \"prix moyen de l'article\",\n"
            . "      \"magasin\": \" nom magasin aléatoire parmis ce transmis\",\n"
            . "      \"id_magasin\": \" id du magasin choisi \",\n"
            . "      \"categorie\": \" nom catégorie correspondante parmis ce transmis\"\n"
            . "    }\n"
            . "    // ... autres articles non disponibles\n"
            . "  ]\n"
            . "}";

        $data = [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt]
                    ]
                ]
            ]
        ];

        try {
            $response = $this->client->request('POST', $url, [
                'json' => $data,
                'headers' => [
                    'Content-Type' => 'application/json'
                ]
            ]);

            $result = $response->toArray();

            // Vérifier la présence d'une erreur
            if (isset($result['error'])) {
                throw new \Exception('Erreur API Gemini : ' . $result['error']['message']);
            }

            // Extraire le contenu généré
            $text = $result['candidates'][0]['content']['parts'][0]['text'];
            $text = trim($text);
            $text = str_replace(["```json", "```"], "", $text);
            // Décoder le JSON
            $generatedList = json_decode($text, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new \Exception('Erreur de décodage JSON : ' . json_last_error_msg());
            }
            if (isset($generatedList['liste_de_courses_pas_disponible']) && is_array($generatedList['liste_de_courses_pas_disponible'])) {
                // Pour chaque article non disponible renvoyé par l'IA
                foreach ($generatedList['liste_de_courses_pas_disponible'] as $unavailableProduct) {
                    // Exemple d'un $unavailableProduct :
                    // [
                    //   'nom' => "Nom de l'article",
                    //   'id' => null,
                    //   'quantite' => 2,
                    //   'prix' => 3.50,
                    //   'magasin' => "Leclerc",
                    //   'categorie' => "Boissons"
                    // ]

                    // 1. Vérifier si l'article existe déjà en base (recherche par nom)
                    $articleRepo = $this->entityManager->getRepository(Article::class);
                    $existingArticle = $articleRepo->findOneBy(['nom' => $unavailableProduct['nom']]);



                    if (!$existingArticle) {

                        $key = 'AIzaSyDuuTSQzHd34hffMrLE2-gvrNlppIjF7VQ';
                        $cseId = 'b0569088fb5754290';
                        $query = urlencode($unavailableProduct['nom']);

                        $url = "https://www.googleapis.com/customsearch/v1?key=$key&cx=$cseId&q=$query&searchType=image&imgColorType=trans";
                        $response = file_get_contents($url);
                        $data = json_decode($response, true);
                        $imageUrl = $data['items'][0]['link']; // Récupère le lien de la première image

                        // Si l'article n'existe pas, on le crée
                        $newArticle = new Article();
                        $newArticle->setNom($unavailableProduct['nom']);
                        // Utiliser une image par défaut si besoin
                        $newArticle->setImageUrl($imageUrl);

                        // Ajouter la catégorie si elle est fournie
                        if (!empty($unavailableProduct['categorie'])) {
                            $categorie = $categorieRepository->findOneBy(['nom' => $unavailableProduct['categorie']]);
                            if ($categorie) {
                                $newArticle->addCategory($categorie);
                            }
                        }

                        $this->entityManager->persist($newArticle);
                        $this->entityManager->flush(); // On flush ici pour obtenir l'ID de l'article
                    } else {
                        $newArticle = $existingArticle;
                    }

                    // 2. Créer ou récupérer l'enregistrement dans ArticleMagasin pour cet article
                    // On cherche le magasin par son nom
                    $magasin = null;
                    if (!empty($unavailableProduct['magasin'])) {
                        $magasinRepo = $this->entityManager->getRepository(Magasin::class);
                        $magasin = $magasinRepo->findOneBy(['nom' => $unavailableProduct['magasin']]);
                    }

                    // Rechercher si un ArticleMagasin existe déjà pour cet article et ce magasin
                    $articleMagasinRepo = $this->entityManager->getRepository(ArticleMagasin::class);
                    $articleMagasin = $articleMagasinRepo->findOneBy([
                        'article_id' => $newArticle,
                        'magasin_id' => $magasin,
                    ]);

                    if (!$articleMagasin) {
                        $articleMagasin = new ArticleMagasin();
                        $articleMagasin->setArticleId($newArticle);
                        $articleMagasin->setMagasinId($magasin);
                        // Convertir le prix en chaîne (selon la configuration de l'entité)
                        $articleMagasin->setPrix((string)$unavailableProduct['prix']);
                        $this->entityManager->persist($articleMagasin);
                        $this->entityManager->flush(); // pour obtenir l'ID si nécessaire
                    }
                }

                // Final flush pour les articles non disponibles
                $this->entityManager->flush();
            }
            return $generatedList;
        } catch (\Exception $e) {
            error_log('Erreur lors de la génération de la liste avec l\'IA : ' . $e->getMessage());
            return null;
        }
    }
}