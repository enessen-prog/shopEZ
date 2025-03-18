<?php

namespace App\Form;

use App\Entity\Article;
use App\Entity\Liste;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ListeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom') ;// Ajouter seulement le champ "nom" de la liste

    // Ajouter les articles seulement si l'option 'include_articles' est true
    if ($options['include_articles'] ?? true) {
        $builder->add('listeArticles', EntityType::class, [
            'class' => Article::class,
            'choice_label' => 'nom', // Afficher le nom des articles
            'multiple' => true, // Permet la sélection multiple
            'expanded' => true, // Affichage sous forme de cases à cocher
            'label' => 'Sélectionnez des articles',
        ]);
    }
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
