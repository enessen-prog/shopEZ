<?php

namespace App\Form;

use App\Entity\Article;
use App\Entity\ArticleMagasin;
use App\Entity\Liste;
use App\Entity\ListeArticle;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ListeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $liste = $options['data']; // Récupérer la liste actuelle
        $articlesSelectionnes = $liste->getListeArticles()->map(fn($la) => $la->getListeArticleMagasin())->toArray(); // Extraire les articles déjà dans la liste

        $builder
            ->add('nom') // Champ pour le nom de la liste
            ->add('listeArticles', EntityType::class, [
                'class' => ArticleMagasin::class,
                'choice_label' => function (ArticleMagasin $articleMagasin) {
                    return $articleMagasin->getArticleId()->getNom() . ' - ' . $articleMagasin->getPrix() . '€';
                },
                'multiple' => true, // Sélection multiple
                'expanded' => true, // Cases à cocher
                'label' => 'Sélectionnez des articles',
                'mapped' => false, // Géré manuellement dans le contrôleur
                'data' => $articlesSelectionnes, // ✅ Pré-sélectionner les articles de la liste
            ]);
    ;
}

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Liste::class,
            'include_articles' => true, // Ajoute l'option include_articles avec une valeur par défaut

        ]);
    }
}
