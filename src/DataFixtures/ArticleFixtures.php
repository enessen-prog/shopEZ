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
            // Alimentaire
            ['nom' => 'Pain de mie complet', 'image_url' => 'https://example.com/pain-mie.jpg', 'categorie' => 'Alimentaire', 'magasin' => 'Carrefour'],
            ['nom' => 'Riz Basmati 1kg', 'image_url' => 'https://example.com/riz-basmati.jpg', 'categorie' => 'Alimentaire', 'magasin' => 'Auchan'],
            ['nom' => 'Pâtes Barilla Penne 500g', 'image_url' => 'https://example.com/pates-penne.jpg', 'categorie' => 'Alimentaire', 'magasin' => 'Leclerc'],

            // Boissons
            ['nom' => 'Coca-Cola 1.5L', 'image_url' => 'https://example.com/coca-cola.jpg', 'categorie' => 'Boissons', 'magasin' => 'Lidl'],
            ['nom' => 'Jus d’orange Tropicana 1L', 'image_url' => 'https://example.com/jus-orange.jpg', 'categorie' => 'Boissons', 'magasin' => 'Intermarché'],
            ['nom' => 'Eau minérale Evian 6x1L', 'image_url' => 'https://example.com/evian.jpg', 'categorie' => 'Boissons', 'magasin' => 'Monoprix'],

            // Hygiène
            ['nom' => 'Shampooing Garnier Fructis 250ml', 'image_url' => 'https://example.com/shampooing.jpg', 'categorie' => 'Hygiène', 'magasin' => 'Carrefour'],
            ['nom' => 'Gel douche Nivea 500ml', 'image_url' => 'https://example.com/gel-douche.jpg', 'categorie' => 'Hygiène', 'magasin' => 'Auchan'],
            ['nom' => 'Dentifrice Colgate Max White', 'image_url' => 'https://example.com/dentifrice.jpg', 'categorie' => 'Hygiène', 'magasin' => 'Leclerc'],

            // Électronique
            ['nom' => 'Casque Bluetooth Sony WH-1000XM4', 'image_url' => 'https://example.com/casque-sony.jpg', 'categorie' => 'Électronique', 'magasin' => 'Monoprix'],
            ['nom' => 'Smartphone Samsung Galaxy S23', 'image_url' => 'https://example.com/samsung-s23.jpg', 'categorie' => 'Électronique', 'magasin' => 'Carrefour'],
            ['nom' => 'TV 4K LG 55 pouces', 'image_url' => 'https://example.com/tv-lg.jpg', 'categorie' => 'Électronique', 'magasin' => 'Auchan'],

            // Vêtements
            ['nom' => 'T-Shirt Nike Blanc Taille M', 'image_url' => 'https://example.com/tshirt-nike.jpg', 'categorie' => 'Vêtements', 'magasin' => 'Leclerc'],
            ['nom' => 'Jeans Levi’s 501 Taille 32', 'image_url' => 'https://example.com/jeans-levis.jpg', 'categorie' => 'Vêtements', 'magasin' => 'Monoprix'],
            ['nom' => 'Baskets Adidas Stan Smith', 'image_url' => 'https://example.com/baskets-adidas.jpg', 'categorie' => 'Vêtements', 'magasin' => 'Carrefour'],

            // Maison
            ['nom' => 'Ampoule LED Philips E27 10W', 'image_url' => 'https://example.com/ampoule-led.jpg', 'categorie' => 'Maison', 'magasin' => 'Auchan'],
            ['nom' => 'Coffret couteaux de cuisine Tefal', 'image_url' => 'https://example.com/couteaux-tefal.jpg', 'categorie' => 'Maison', 'magasin' => 'Intermarché'],
            ['nom' => 'Plaid polaire IKEA 150x200cm', 'image_url' => 'https://example.com/plaid-ikea.jpg', 'categorie' => 'Maison', 'magasin' => 'Lidl'],

            // Boulangerie
            ['nom' => 'Baguette tradition', 'image_url' => 'https://example.com/baguette.jpg', 'categorie' => 'Boulangerie', 'magasin' => 'Carrefour'],
            ['nom' => 'Croissant pur beurre', 'image_url' => 'https://example.com/croissant.jpg', 'categorie' => 'Boulangerie', 'magasin' => 'Leclerc'],

            // Fruits & Légumes
            ['nom' => 'Pommes Golden 1kg', 'image_url' => 'https://example.com/pommes.jpg', 'categorie' => 'Fruits & Légumes', 'magasin' => 'Intermarché'],
            ['nom' => 'Tomates cerises 500g', 'image_url' => 'https://example.com/tomates.jpg', 'categorie' => 'Fruits & Légumes', 'magasin' => 'Auchan'],

            // Surgelés
            ['nom' => 'Pizza 4 fromages Picard', 'image_url' => 'https://example.com/pizza.jpg', 'categorie' => 'Surgelés', 'magasin' => 'Lidl'],
            ['nom' => 'Glace Ben & Jerry’s Cookie Dough', 'image_url' => 'https://example.com/glace.jpg', 'categorie' => 'Surgelés', 'magasin' => 'Monoprix'],
        ];

        foreach ($articlesData as $data) {
            $article = new Article();
            $article->setNom($data['nom']);
            $article->setImageUrl($data['image_url']);
            $article->addCategory($categories[$data['categorie']]);

            $articleMagasin = new ArticleMagasin();
            $articleMagasin->setArticleId($article);
            $articleMagasin->setMagasinId($magasins[$data['magasin']]);
            $articleMagasin->setPrix('0.00'); // Vous pouvez définir un prix par défaut ou le récupérer des données

            $manager->persist($article);
            $manager->persist($articleMagasin);
        }

        $manager->flush();
    }
}