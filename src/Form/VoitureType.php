<?php

namespace App\Form;

use App\Entity\Voiture;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class VoitureType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('marque', TextType::class, [
                'label' => 'Brand',
                'required' => true,
            ])
            ->add('modele', TextType::class, [
                'label' => 'Model',
                'required' => true,
            ])
            ->add('couleur', TextType::class, [
                'label' => 'Color',
                'required' => true,
            ])
            ->add('immatriculation', TextType::class, [
                'label' => 'License Plate',
                'required' => true,
            ])
            ->add('numeroMoteur', TextType::class, [
                'label' => 'Engine Number',
                'required' => false,
            ])
            ->add('numeroChassis', TextType::class, [
                'label' => 'Chassis Number',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Voiture::class,
        ]);
    }
}
