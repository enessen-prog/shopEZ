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
            ['nom' => 'Riz basmati Uncle Ben’s 1kg', 'image_url' => 'https://ch.bensoriginal.com/sites/g/files/fnmzdf536/files/migrate-product-files/avddbteezob3gupgrdip.png', 'prix' => 2.95, 'categorie' => 'Alimentaire', 'magasin' => 'Carrefour'],
            ['nom' => 'Pâtes Barilla Spaghetti 500g', 'image_url' => 'https://images.ctfassets.net/ozmf1rdheomv/23hMCEA1i4csMzKuukjeOP/90d24a578bcf4e884d4799d3b061f2bd/Spaghetti_500_1-removebg-preview.png?w=1600&h=1600&fm=webp&q=50', 'prix' => 1.15, 'categorie' => 'Alimentaire', 'magasin' => 'Auchan'],
            ['nom' => 'Confiture Bonne Maman Fraise 370g', 'image_url' => 'https://www.bonnemaman.ch/uploads/styles/thehub_high/catalogues_product_image/03045320002546_C1C1_s01.png', 'prix' => 2.90, 'categorie' => 'Alimentaire', 'magasin' => 'Leclerc'],
            ['nom' => 'Céréales Kellogg’s Corn Flakes 500g', 'image_url' => 'https://www.coursesu.com/dw/image/v2/BBQX_PRD/on/demandware.static/-/Sites-digitalu-master-catalog/default/dw3a46408a/3159470000120_H1N1_1835203_S10.png?sw=388&sh=388&sm=fit', 'prix' => 2.75, 'categorie' => 'Alimentaire', 'magasin' => 'Intermarché'],
            ['nom' => 'Huile d’olive Puget 1L', 'image_url' => 'https://www.coursesu.com/dw/image/v2/BBQX_PRD/on/demandware.static/-/Sites-digitalu-master-catalog/default/dw49936984/3178050000749_A1N1_890316_S13.png?sw=388&sh=388&sm=fit', 'prix' => 7.50, 'categorie' => 'Alimentaire', 'magasin' => 'Lidl'],
            ['nom' => 'Nutella pot 750g', 'image_url' => 'https://www.ferrerofoodservice.com/fr/sites/ferrerofoodservice20_fr/files/styles/width_375/public/2023-04/750g_740x740.png?t=1742910556', 'prix' => 4.80, 'categorie' => 'Alimentaire', 'magasin' => 'Monoprix'],
            ['nom' => 'Farine de blé Francine 1kg', 'image_url' => 'https://ciss-imagearticle.s3.fr-par.scw.cloud/10157/148476/big_3_2712022.png', 'prix' => 1.35, 'categorie' => 'Alimentaire', 'magasin' => 'Carrefour'],
            ['nom' => 'Chips Lays Classique 145g', 'image_url' => 'https://www.stokhall.com/pub/media/catalog/product/cache/aab78668ac61325a02edad2fa73a5bf1/l/a/lay_s_nature_sel-350gx12_centrale_ethnique.png', 'prix' => 1.60, 'categorie' => 'Alimentaire', 'magasin' => 'Auchan'],
            ['nom' => 'Biscuits Petit Beurre LU 200g', 'image_url' => 'https://ciss-imagearticle.s3.fr-par.scw.cloud/1359224/148878/big_1_23032426.png', 'prix' => 1.25, 'categorie' => 'Alimentaire', 'magasin' => 'Leclerc'],
            ['nom' => 'Thon au naturel Petit Navire 140g', 'image_url' => 'https://media.cdnws.com/_i/311030/fb%7B630%7D-9073/584/73/01.png', 'prix' => 2.00, 'categorie' => 'Alimentaire', 'magasin' => 'Intermarché'],
            ['nom' => 'Sauce tomate Panzani 400g', 'image_url' => 'https://backend.panzani.fr/app/uploads/2023/09/2303118-pan-etiquette-basilic-400g-805394-2d-face-hd.png', 'prix' => 1.70, 'categorie' => 'Alimentaire', 'magasin' => 'Lidl'],
            ['nom' => 'Café Carte Noire moulu 250g', 'image_url' => 'https://www.coursesu.com/dw/image/v2/BBQX_PRD/on/demandware.static/-/Sites-digitalu-master-catalog/default/dw87f09a38/8000070200289_A1L1_31097_S12.png?sw=388&sh=388&sm=fit', 'prix' => 3.20, 'categorie' => 'Alimentaire', 'magasin' => 'Monoprix'],
            ['nom' => 'Vinaigre balsamique Maille 500ml', 'image_url' => 'https://ciss-imagearticle.s3.fr-par.scw.cloud/897142/153270/big_1_21223856.png', 'prix' => 3.30, 'categorie' => 'Alimentaire', 'magasin' => 'Carrefour'],
            ['nom' => 'Compote de pommes Andros x4', 'image_url' => 'https://www.andros.fr/wp-content/uploads/2023/04/dessert-fruitier-pomme-allegee-x4-andros.png', 'prix' => 2.10, 'categorie' => 'Alimentaire', 'magasin' => 'Auchan'],
            ['nom' => 'Galettes de riz Bjorg 130g', 'image_url' => 'https://www.bjorg.fr/wp-content/uploads/2020/09/galette-riz-complet-1-652x677.png?x53141', 'prix' => 1.40, 'categorie' => 'Alimentaire', 'magasin' => 'Leclerc'],
            ['nom' => 'Soupes Liebig légumes variés 1L', 'image_url' => 'https://m.media-amazon.com/images/I/517dMtKghsS.jpg', 'prix' => 2.25, 'categorie' => 'Alimentaire', 'magasin' => 'Intermarché'],
            ['nom' => 'Sel fin La Baleine 500g', 'image_url' => 'https://www.labaleine.fr/wp-content/uploads/2022/09/LaBaleine_BV-500-2.png', 'prix' => 0.90, 'categorie' => 'Alimentaire', 'magasin' => 'Lidl'],
            ['nom' => 'Poivre noir Ducros moulin', 'image_url' => 'https://m.media-amazon.com/images/I/713FcWNDFmL.jpg', 'prix' => 2.70, 'categorie' => 'Alimentaire', 'magasin' => 'Monoprix'],
            ['nom' => 'Sucre Daddy poudre 1kg', 'image_url' => 'https://courses.monoprix.fr/images-v3/0c44253f-c4a3-4340-9d37-d41e42b9d14a/e72783f1-eb87-4d9c-9e8c-6f925037f968/500x500.jpg', 'prix' => 1.40, 'categorie' => 'Alimentaire', 'magasin' => 'Carrefour'],
            ['nom' => 'Lait demi-écrémé Lactel 1L', 'image_url' => 'https://fridg-front.s3.amazonaws.com/media/CACHE/images/products/lait-uht-demi-ecreme-lactel-1-l-/5be835a4e00d33178f534fce20be9ee7.jpg', 'prix' => 1.10, 'categorie' => 'Alimentaire', 'magasin' => 'Auchan'],

            // Boissons (10 produits)
            ['nom' => 'Coca-Cola 1.5L', 'image_url' => 'https://halalfs.com/41-large_default/coca-cola-9-x-15-litre.jpg', 'prix' => 1.70, 'categorie' => 'Boissons', 'magasin' => 'Leclerc'],
            ['nom' => 'Jus d’orange Tropicana 1L', 'image_url' => 'https://www.lcvtraiteur.fr/wp-content/uploads/2022/03/TPP-ORANGE-SANS-PULPE-1L-1-scaled.jpg', 'prix' => 2.80, 'categorie' => 'Boissons', 'magasin' => 'Carrefour'],
            ['nom' => 'Eau Evian 6x1L', 'image_url' => 'https://media.carrefour.fr/medias/34dec008a29149c3a9f29d2f86c8627d/p_540x540/03068320011707_H1N1_s27.png', 'prix' => 3.10, 'categorie' => 'Boissons', 'magasin' => 'Auchan'],
            ['nom' => 'Bière Heineken 6x25cl', 'image_url' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTH6Uo0HfR4YnmiCm5MEkCBhocyahbRRpj1cA&s', 'prix' => 5.30, 'categorie' => 'Boissons', 'magasin' => 'Monoprix'],
            ['nom' => 'Vin rouge Bordeaux AOC 75cl', 'image_url' => 'https://www.boite-a-bio.fr/images/Image/Le-Bordeaux-AOC-Rouge.png', 'prix' => 8.90, 'categorie' => 'Boissons', 'magasin' => 'Intermarché'],
            ['nom' => 'Limonade artisanale 1L', 'image_url' => 'https://cdn.mcommerce.franprix.fr/pim-product-images/2826805_0_M1_S1', 'prix' => 2.20, 'categorie' => 'Boissons', 'magasin' => 'Lidl'],
            ['nom' => 'Red Bull Energy Drink 250ml', 'image_url' => 'https://m.media-amazon.com/images/I/51Bp30CR3IL.jpg', 'prix' => 1.50, 'categorie' => 'Boissons', 'magasin' => 'Carrefour'],
            ['nom' => 'Jus de pomme bio 1L', 'image_url' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSyqwMyMn5MZVl5EQ2sHW-daj9Ad9Nv3sJvIA&s', 'prix' => 2.90, 'categorie' => 'Boissons', 'magasin' => 'Auchan'],
            ['nom' => 'Sirop Teisseire Grenadine 75cl', 'image_url' => 'https://m.media-amazon.com/images/I/61eqDNRKB1L.jpg', 'prix' => 3.60, 'categorie' => 'Boissons', 'magasin' => 'Leclerc'],
            ['nom' => 'Thé glacé Lipton 1.5L', 'image_url' => 'https://m.media-amazon.com/images/I/71+ASeewvPS.jpg', 'prix' => 1.80, 'categorie' => 'Boissons', 'magasin' => 'Intermarché'],

            // Hygiène (10 produits)
            ['nom' => 'Gel douche Nivea 500ml', 'image_url' => 'https://www.maison-et-beaute.fr/22567-large_default/nivea-men-gel-douche-3en1-peau-sensible-sensitive-500ml.jpg', 'prix' => 3.20, 'categorie' => 'Hygiène', 'magasin' => 'Auchan'],
            ['nom' => 'Shampoing Elseve 250ml', 'image_url' => 'https://m.media-amazon.com/images/I/81mO8jcUqBL.jpg', 'prix' => 2.50, 'categorie' => 'Hygiène', 'magasin' => 'Carrefour'],
            ['nom' => 'Dentifrice Signal 75ml', 'image_url' => 'https://media.carrefour.fr/medias/f386f6df61194951bf1da037c1106e04/p_540x540/03014230002076_H1N1_s04.png', 'prix' => 1.85, 'categorie' => 'Hygiène', 'magasin' => 'Leclerc'],
            ['nom' => 'Brosse à dents Oral-B', 'image_url' => 'https://m.media-amazon.com/images/I/81GMofBJegL.jpg', 'prix' => 2.95, 'categorie' => 'Hygiène', 'magasin' => 'Monoprix'],
            ['nom' => 'Rasoir Gillette jetable (x4)', 'image_url' => 'https://www.drivezeclerc.re/st-benoit/87560-thickbox_default/gillette-blue3-smooth-rasoirs-jetables-x4-pour-homme.jpg', 'prix' => 4.50, 'categorie' => 'Hygiène', 'magasin' => 'Intermarché'],
            ['nom' => 'Déodorant Axe 150ml', 'image_url' => 'https://of.nice-cdn.com/upload/image/product/large/default/16337_e3f34a3a.1024x1024.jpg', 'prix' => 2.80, 'categorie' => 'Hygiène', 'magasin' => 'Lidl'],
            ['nom' => 'Savon Dove crème 100g', 'image_url' => 'https://www.my-podologie.com/cdn/shop/files/66835.png', 'prix' => 1.50, 'categorie' => 'Hygiène', 'magasin' => 'Carrefour'],
            ['nom' => 'Lingettes démaquillantes Demak’Up (x25)', 'image_url' => 'https://img-images.essity.com/images-c6/866/515866/optimized-PNG_3_by_2_Aspect_Ratio/demak-up-cocoon-single-pack-25-beauty-care-wipes-7322540711493-48533709-region-south-west.png?w=1200&h=800&imPolicy=dynamic', 'prix' => 3.90, 'categorie' => 'Hygiène', 'magasin' => 'Auchan'],
            ['nom' => 'Crème hydratante Nivea 100ml', 'image_url' => 'https://m.media-amazon.com/images/I/51dyg0loPgL.jpg', 'prix' => 4.70, 'categorie' => 'Hygiène', 'magasin' => 'Monoprix'],
            ['nom' => 'Mousse à raser Gillette 200ml', 'image_url' => 'https://of.nice-cdn.com/upload/image/product/large/default/15478_99495a97.1024x1024.jpg', 'prix' => 3.50, 'categorie' => 'Hygiène', 'magasin' => 'Intermarché'],

            // Électronique
            ['nom' => 'Casque Bluetooth Sony WH-1000XM4', 'image_url' => 'https://m.media-amazon.com/images/I/71A9daPY+DL._AC_UF1000,1000_QL80_.jpg', 'categorie' => 'Électronique', 'magasin' => 'Monoprix', 'prix' => 279.00],
            ['nom' => 'Smartphone Samsung Galaxy S23', 'image_url' => 'https://www.cdiscount.com/pdt2/9/8/1/1/700x700/sam8806094724981/rw/samsung-galaxy-s23-128go-lavande.jpg', 'categorie' => 'Électronique', 'magasin' => 'Carrefour', 'prix' => 799.00],
            ['nom' => 'TV 4K LG 55 pouces', 'image_url' => 'https://m.media-amazon.com/images/I/71mW+oOYgyL.jpg', 'categorie' => 'Électronique', 'magasin' => 'Auchan', 'prix' => 599.00],

        // Vêtements
            ['nom' => 'T-Shirt Nike Blanc Taille M', 'image_url' => 'https://www.courir.com/dw/image/v2/BCCL_PRD/on/demandware.static/-/Sites-master-catalog-courir/default/dw88f906a0/images/hi-res/001456562_105.png?sw=1000&sh=1000&sm=fit', 'categorie' => 'Vêtements', 'magasin' => 'Leclerc', 'prix' => 25.00],
            ['nom' => 'Jeans Levi’s 501 Taille 32', 'image_url' => 'https://www.careofcarl.fr/bilder/artiklar/zoom/27054011r_4.jpg?m=1720183216', 'categorie' => 'Vêtements', 'magasin' => 'Monoprix', 'prix' => 89.00],
            ['nom' => 'Baskets Adidas Stan Smith', 'image_url' => 'https://assets.adidas.com/images/w_600,f_auto,q_auto/f6bfb2c064a64c498e57af1700593332_9366/Chaussure_Stan_Smith_Lux_Blanc_HQ6785_HM1.jpg', 'categorie' => 'Vêtements', 'magasin' => 'Carrefour', 'prix' => 75.00],

        // Maison
            ['nom' => 'Ampoule LED Philips E27 10W', 'image_url' => 'https://cdn.webshopapp.com/shops/334245/files/466185262/philips-ampoule-led-a-filament-e27-blanc-chaud-300.jpg', 'categorie' => 'Maison', 'magasin' => 'Auchan', 'prix' => 7.50],
            ['nom' => 'Coffret couteaux de cuisine Tefal', 'image_url' => 'https://m.media-amazon.com/images/I/61GVAyDxiML._AC_UF1000,1000_QL80_.jpg', 'categorie' => 'Maison', 'magasin' => 'Intermarché', 'prix' => 39.00],
            ['nom' => 'Plaid polaire IKEA 150x200cm', 'image_url' => 'https://www.ikea.com/fr/fr/images/products/slangramal-plaid-gris-clair__1292267_pe935016_s5.jpg?f=s', 'categorie' => 'Maison', 'magasin' => 'Lidl', 'prix' => 15.00],

            // Boulangerie
            ['nom' => 'Baguette tradition', 'image_url' => 'https://www.maspatule.com/blog/wp-content/uploads/2020/03/IMG_MISE_EN_AVT_pain-1440x1128.jpg', 'categorie' => 'Boulangerie', 'magasin' => 'Carrefour', 'prix' => 1.10],
            ['nom' => 'Croissant pur beurre', 'image_url' => 'https://assets.afcdn.com/recipe/20131024/24713_w1024h576c1cx2747cy1872.jpg', 'categorie' => 'Boulangerie', 'magasin' => 'Leclerc', 'prix' => 0.95],

            // Fruits & Légumes
            ['nom' => 'Pommes Golden 1kg', 'image_url' => 'https://media.carrefour.fr/medias/3f947e00929a383daac8d5ea93ae19ee/p_540x540/3276556199803-photosite-20150617-162522-0.jpg', 'categorie' => 'Fruits & Légumes', 'magasin' => 'Intermarché', 'prix' => 2.70],
            ['nom' => 'Tomates cerises 500g', 'image_url' => 'https://images.openfoodfacts.org/images/products/359/094/100/0957/front_fr.11.full.jpg', 'categorie' => 'Fruits & Légumes', 'magasin' => 'Auchan', 'prix' => 2.50],

            // Surgelés
            ['nom' => 'Pizza 4 fromages Picard', 'image_url' => 'https://tb-static.uber.com/prod/image-proc/processed_images/c46253e7196cd3b9b376509f3f03f4f4/957777de4e8d7439bef56daddbfae227.jpeg', 'categorie' => 'Surgelés', 'magasin' => 'Lidl', 'prix' => 4.90],
            ['nom' => 'Glace Ben & Jerry’s Cookie Dough', 'image_url' => 'https://m.media-amazon.com/images/I/81uEftvlqWL.jpg', 'categorie' => 'Surgelés', 'magasin' => 'Monoprix', 'prix' => 5.70],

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