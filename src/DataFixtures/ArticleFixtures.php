<?php

namespace App\DataFixtures;

use App\Entity\Article;
use App\Entity\Categorie;
use App\Entity\Magasin;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\ArticleMagasin;

class ArticleFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Clé API et ID du moteur de recherche
        $key = 'AIzaSyDuuTSQzHd34hffMrLE2-gvrNlppIjF7VQ';
        $cseId = 'b0569088fb5754290';
        $imageParDefaut = 'https://example.com/default.jpg';

        // Création des catégories
        $categoriesData = [
            'Alimentaire', 'Boissons', 'Hygiène', 'Électronique', 'Vêtements',
            'Maison', 'Boulangerie', 'Fruits & Légumes', 'Surgelés', 'Épicerie'
        ];
        $categories = [];

        foreach ($categoriesData as $catName) {
            $categorie = new Categorie();
            $categorie->setNom($catName);
            $manager->persist($categorie);
            $categories[$catName] = $categorie;
        }

        // Création des magasins
        $magasinsData = ['Carrefour', 'Lidl', 'Auchan', 'Leclerc', 'Intermarché', 'Monoprix'];
        $magasins = [];

        foreach ($magasinsData as $magasinName) {
            $magasin = new Magasin();
            $magasin->setNom($magasinName);
            $manager->persist($magasin);
            $magasins[$magasinName] = $magasin;
        }

        // Liste détaillée des articles
        $articlesData = [
            // Alimentaire (20 produits)
            ['nom' => 'Riz basmati Uncle Ben’s 1kg', 'prix' => 2.95, 'categorie' => 'Alimentaire', 'magasin' => 'Carrefour'],
            ['nom' => 'Pâtes Barilla Spaghetti 500g', 'prix' => 1.15, 'categorie' => 'Alimentaire', 'magasin' => 'Auchan'],
            ['nom' => 'Confiture Bonne Maman Fraise 370g', 'prix' => 2.90, 'categorie' => 'Alimentaire', 'magasin' => 'Leclerc'],
            ['nom' => 'Céréales Kellogg’s Corn Flakes 500g', 'prix' => 2.75, 'categorie' => 'Alimentaire', 'magasin' => 'Intermarché'],
            ['nom' => 'Huile d’olive Puget 1L', 'prix' => 7.50, 'categorie' => 'Alimentaire', 'magasin' => 'Lidl'],
            ['nom' => 'Nutella pot 750g', 'prix' => 4.80, 'categorie' => 'Alimentaire', 'magasin' => 'Monoprix'],
            ['nom' => 'Farine de blé Francine 1kg', 'prix' => 1.35, 'categorie' => 'Alimentaire', 'magasin' => 'Carrefour'],
            ['nom' => 'Chips Lays Classique 145g', 'prix' => 1.60, 'categorie' => 'Alimentaire', 'magasin' => 'Auchan'],
            ['nom' => 'Biscuits Petit Beurre LU 200g', 'prix' => 1.25, 'categorie' => 'Alimentaire', 'magasin' => 'Leclerc'],
            ['nom' => 'Thon au naturel Petit Navire 140g', 'prix' => 2.00, 'categorie' => 'Alimentaire', 'magasin' => 'Intermarché'],
            ['nom' => 'Sauce tomate Panzani 400g', 'prix' => 1.70, 'categorie' => 'Alimentaire', 'magasin' => 'Lidl'],
            ['nom' => 'Café Carte Noire moulu 250g', 'prix' => 3.20, 'categorie' => 'Alimentaire', 'magasin' => 'Monoprix'],
            ['nom' => 'Vinaigre balsamique Maille 500ml', 'prix' => 3.30, 'categorie' => 'Alimentaire', 'magasin' => 'Carrefour'],
            ['nom' => 'Compote de pommes Andros x4', 'prix' => 2.10, 'categorie' => 'Alimentaire', 'magasin' => 'Auchan'],
            ['nom' => 'Galettes de riz Bjorg 130g', 'prix' => 1.40, 'categorie' => 'Alimentaire', 'magasin' => 'Leclerc'],
            ['nom' => 'Soupes Liebig légumes variés 1L', 'prix' => 2.25, 'categorie' => 'Alimentaire', 'magasin' => 'Intermarché'],
            ['nom' => 'Sel fin La Baleine 500g', 'prix' => 0.90, 'categorie' => 'Alimentaire', 'magasin' => 'Lidl'],
            ['nom' => 'Poivre noir Ducros moulin', 'prix' => 2.70, 'categorie' => 'Alimentaire', 'magasin' => 'Monoprix'],
            ['nom' => 'Sucre Daddy poudre 1kg', 'prix' => 1.40, 'categorie' => 'Alimentaire', 'magasin' => 'Carrefour'],
            ['nom' => 'Lait demi-écrémé Lactel 1L', 'prix' => 1.10, 'categorie' => 'Alimentaire', 'magasin' => 'Auchan'],

            // Boissons (10 produits)
            ['nom' => 'Coca-Cola 1.5L', 'prix' => 1.70, 'categorie' => 'Boissons', 'magasin' => 'Leclerc'],
            ['nom' => 'Jus d’orange Tropicana 1L', 'prix' => 2.80, 'categorie' => 'Boissons', 'magasin' => 'Carrefour'],
            ['nom' => 'Eau Evian 6x1L', 'prix' => 3.10, 'categorie' => 'Boissons', 'magasin' => 'Auchan'],
            ['nom' => 'Bière Heineken 6x25cl', 'prix' => 5.30, 'categorie' => 'Boissons', 'magasin' => 'Monoprix'],
            ['nom' => 'Vin rouge Bordeaux AOC 75cl', 'prix' => 8.90, 'categorie' => 'Boissons', 'magasin' => 'Intermarché'],
            ['nom' => 'Limonade artisanale 1L', 'prix' => 2.20, 'categorie' => 'Boissons', 'magasin' => 'Lidl'],
            ['nom' => 'Red Bull Energy Drink 250ml', 'prix' => 1.50, 'categorie' => 'Boissons', 'magasin' => 'Carrefour'],
            ['nom' => 'Jus de pomme bio 1L', 'prix' => 2.90, 'categorie' => 'Boissons', 'magasin' => 'Auchan'],
            ['nom' => 'Sirop Teisseire Grenadine 75cl', 'prix' => 3.60, 'categorie' => 'Boissons', 'magasin' => 'Leclerc'],
            ['nom' => 'Thé glacé Lipton 1.5L', 'prix' => 1.80, 'categorie' => 'Boissons', 'magasin' => 'Intermarché'],

            // Hygiène (10 produits)
            ['nom' => 'Gel douche Nivea 500ml', 'prix' => 3.20, 'categorie' => 'Hygiène', 'magasin' => 'Auchan'],
            ['nom' => 'Shampoing Elseve 250ml', 'prix' => 2.50, 'categorie' => 'Hygiène', 'magasin' => 'Carrefour'],
            ['nom' => 'Dentifrice Signal 75ml', 'prix' => 1.85, 'categorie' => 'Hygiène', 'magasin' => 'Leclerc'],
            ['nom' => 'Brosse à dents Oral-B', 'prix' => 2.95, 'categorie' => 'Hygiène', 'magasin' => 'Monoprix'],
            ['nom' => 'Rasoir Gillette jetable (x4)', 'prix' => 4.50, 'categorie' => 'Hygiène', 'magasin' => 'Intermarché'],
            ['nom' => 'Déodorant Axe 150ml', 'prix' => 2.80, 'categorie' => 'Hygiène', 'magasin' => 'Lidl'],
            ['nom' => 'Savon Dove crème 100g', 'prix' => 1.50, 'categorie' => 'Hygiène', 'magasin' => 'Carrefour'],
            ['nom' => 'Lingettes démaquillantes Demak’Up (x25)', 'prix' => 3.90, 'categorie' => 'Hygiène', 'magasin' => 'Auchan'],
            ['nom' => 'Crème hydratante Nivea 100ml', 'prix' => 4.70, 'categorie' => 'Hygiène', 'magasin' => 'Monoprix'],
            ['nom' => 'Mousse à raser Gillette 200ml', 'prix' => 3.50, 'categorie' => 'Hygiène', 'magasin' => 'Intermarché'],

            // Électronique
            ['nom' => 'Casque Bluetooth Sony WH-1000XM4', 'image_url' => 'https://example.com/casque-sony.jpg', 'categorie' => 'Électronique', 'magasin' => 'Monoprix', 'prix' => 279.00],
            ['nom' => 'Smartphone Samsung Galaxy S23', 'image_url' => 'https://example.com/samsung-s23.jpg', 'categorie' => 'Électronique', 'magasin' => 'Carrefour', 'prix' => 799.00],
            ['nom' => 'TV 4K LG 55 pouces', 'image_url' => 'https://example.com/tv-lg.jpg', 'categorie' => 'Électronique', 'magasin' => 'Auchan', 'prix' => 599.00],

// Vêtements
            ['nom' => 'T-Shirt Nike Blanc Taille M', 'image_url' => 'https://example.com/tshirt-nike.jpg', 'categorie' => 'Vêtements', 'magasin' => 'Leclerc', 'prix' => 25.00],
            ['nom' => 'Jeans Levi’s 501 Taille 32', 'image_url' => 'https://example.com/jeans-levis.jpg', 'categorie' => 'Vêtements', 'magasin' => 'Monoprix', 'prix' => 89.00],
            ['nom' => 'Baskets Adidas Stan Smith', 'image_url' => 'https://example.com/baskets-adidas.jpg', 'categorie' => 'Vêtements', 'magasin' => 'Carrefour', 'prix' => 75.00],

// Maison
            ['nom' => 'Ampoule LED Philips E27 10W', 'image_url' => 'https://example.com/ampoule-led.jpg', 'categorie' => 'Maison', 'magasin' => 'Auchan', 'prix' => 7.50],
            ['nom' => 'Coffret couteaux de cuisine Tefal', 'image_url' => 'https://example.com/couteaux-tefal.jpg', 'categorie' => 'Maison', 'magasin' => 'Intermarché', 'prix' => 39.00],
            ['nom' => 'Plaid polaire IKEA 150x200cm', 'image_url' => 'https://example.com/plaid-ikea.jpg', 'categorie' => 'Maison', 'magasin' => 'Lidl', 'prix' => 15.00],

// Boulangerie
            ['nom' => 'Baguette tradition', 'image_url' => 'https://example.com/baguette.jpg', 'categorie' => 'Boulangerie', 'magasin' => 'Carrefour', 'prix' => 1.10],
            ['nom' => 'Croissant pur beurre', 'image_url' => 'https://example.com/croissant.jpg', 'categorie' => 'Boulangerie', 'magasin' => 'Leclerc', 'prix' => 0.95],

// Fruits & Légumes
            ['nom' => 'Pommes Golden 1kg', 'image_url' => 'https://example.com/pommes.jpg', 'categorie' => 'Fruits & Légumes', 'magasin' => 'Intermarché', 'prix' => 2.70],
            ['nom' => 'Tomates cerises 500g', 'image_url' => 'https://example.com/tomates.jpg', 'categorie' => 'Fruits & Légumes', 'magasin' => 'Auchan', 'prix' => 2.50],

// Surgelés
            ['nom' => 'Pizza 4 fromages Picard', 'image_url' => 'https://example.com/pizza.jpg', 'categorie' => 'Surgelés', 'magasin' => 'Lidl', 'prix' => 4.90],
            ['nom' => 'Glace Ben & Jerry’s Cookie Dough', 'image_url' => 'https://example.com/glace.jpg', 'categorie' => 'Surgelés', 'magasin' => 'Monoprix', 'prix' => 5.70],

        ];

        foreach ($articlesData as $data) {
            $article = new Article();
            $article->setNom($data['nom']);

            // Récupération de l'image via l'API Google
            try {
                $query = urlencode($data['nom']);
                $url = "https://www.googleapis.com/customsearch/v1?key=$key&cx=$cseId&q=$query&searchType=image&imgColorType=trans";
                $response = file_get_contents($url);
                $dataApi = json_decode($response, true);

                if (isset($dataApi['items'][0]['link'])) {
                    $imageUrl = $dataApi['items'][0]['link'];
                } else {
                    $imageUrl = $imageParDefaut;
                }
            } catch (\Exception $e) {
                // Si l'API échoue, utiliser l'image par défaut
                $imageUrl = $imageParDefaut;
            }

            $article->setImageUrl($imageUrl);
            $article->addCategory($categories[$data['categorie']]);

            $articleMagasin = new ArticleMagasin();
            $articleMagasin->setArticleId($article);
            $articleMagasin->setMagasinId($magasins[$data['magasin']]);
            $articleMagasin->setPrix($data['prix']);

            $manager->persist($article);
            $manager->persist($articleMagasin);
        }

        $manager->flush();
    }
}