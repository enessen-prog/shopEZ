<?php

namespace App\Form;

use App\Entity\Article;
use App\Entity\Liste;
use App\Entity\utilisateur;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ListeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom')
            ->add('DateCreation', null, [
                'widget' => 'single_text',
            ])
            ->add('utilisateur_id', EntityType::class, [
                'class' => utilisateur::class,
                'choice_label' => 'id',
            ])
            ->add('article_id', EntityType::class, [
                'class' => Article::class,
                'choice_label' => 'id',
                'multiple' => true,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Liste::class,
        ]);
    }
}
