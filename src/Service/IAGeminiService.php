<?php

namespace App\Service;

use App\Entity\ArticleMagasin;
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

        // Créer le prompt pour l'IA
        $prompt = "Génère une liste de courses pour $nombrePersonnes personnes en utilisant les plats suivants : $plats.\n\n"
            . "Voici la liste des articles disponibles en magasin :\n"
            . json_encode($articlesDisponibles) . "\n\n"
            . "Ta tâche est de créer une liste de courses au format JSON en sélectionnant uniquement des articles de la liste ci-dessus. "
            . "Si un ingrédient nécessaire pour les plats n'est pas disponible, ajoute-le à la liste avec une description indiquant son absence et des suggestions d'alternatives si possible.\n\n"
            . "Format de sortie JSON attendu :\n"
            . "{\n"
            . "  \"liste_de_courses\": [\n"
            . "    {\n"
            . "      \"nom\": \"Nom de l'article\",\n"
            . "      \"id\": \"id de l'article\",\n"
            . "      \"quantite\": Quantité nécessaire (entier),\n"
            . "      \"description\": \"Description de la recette des alternatives(Optionnel) Description si l'article n'est pas disponible\"\n"
            . "    },\n"
            . "    // ... autres articles\n"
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
            return $generatedList;
        } catch (\Exception $e) {
            error_log('Erreur lors de la génération de la liste avec l\'IA : ' . $e->getMessage());
            return null;
        }
    }
}