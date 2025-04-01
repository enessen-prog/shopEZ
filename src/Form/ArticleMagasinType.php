<?php
namespace App\Form;

use App\Entity\ArticleMagasin;
use App\Entity\Magasin;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ArticleMagasinType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('magasin_id', EntityType::class, [
                'class' => Magasin::class,
                'choice_label' => 'nom',
                'label' => 'Magasin',
                'placeholder' => 'Sélectionner un magasin', // ✅ Ajoute un texte par défaut

            ])
            ->add('prix', TextType::class, [
                'label' => 'Prix',
                'attr' => ['placeholder' => 'Entrez le prix'], // ✅ Ajoute un placeholder

            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ArticleMagasin::class,
        ]);
    }
}
