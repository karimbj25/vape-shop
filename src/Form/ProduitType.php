<?php

namespace App\Form;

use App\Entity\Categorie;
use App\Entity\Produit;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ProduitType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'label' => 'Nom du produit',
            ])
            ->add('description', TextType::class, [
                'label'    => 'Description',
                'required' => false,
            ])
            ->add('prix', MoneyType::class, [
                'label'    => 'Prix (TND)',
                'currency' => 'TND',
            ])
            ->add('stock', IntegerType::class, [
                'label' => 'Stock disponible',
            ])
            ->add('image', TextType::class, [
                'label'    => 'Nom du fichier image (ex: image1.jpg)',
                'required' => false,
            ])
            ->add('nicotine', ChoiceType::class, [
                'label'       => 'Teneur en nicotine',
                'required'    => false,
                'placeholder' => 'Sélectionner',
                'choices'     => [
                    '0 mg'  => '0mg',
                    '3 mg'  => '3mg',
                    '6 mg'  => '6mg',
                    '12 mg' => '12mg',
                ],
            ])
            ->add('categorie', EntityType::class, [
                'class'        => Categorie::class,
                'choice_label' => 'nom',
                'label'        => 'Catégorie',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Produit::class,
        ]);
    }
}
