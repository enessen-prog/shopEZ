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
        $builder
            ->add('nom') ; // Ajouter seulement le champ "nom" de la liste

    // Ajouter les articles seulement si l'option 'include_articles' est true
        $builder
            ->add('nom') // Ajouter seulement le champ "nom" de la liste
            ->add('listeArticles', EntityType::class, [
                'class' => ArticleMagasin::class, // ✅ Correction ici
                'choice_label' => function (ArticleMagasin $articleMagasin) { // ✅ Correction ici
                    return $articleMagasin->getArticleId()->getNom() . ' - ' . $articleMagasin->getPrix() . '€';
                },
                'multiple' => true, // Permet la sélection multiple
                'expanded' => true, // Affichage sous forme de cases à cocher
                'label' => 'Sélectionnez des articles',
                'mapped' => false, // On gère manuellement dans le contrôleur
            ])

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
