<?php

namespace App\Form;

use App\Entity\Constat;
use App\Entity\Utilisateur;
use App\Entity\Voiture;
use App\Enum\CircumstancesType;
use App\Enum\StatusType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ConstatType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('Nom', TextType::class, [
                'label' => 'First Name',
                'required' => true,
            ])
            ->add('Prenom', TextType::class, [
                'label' => 'Last Name',
                'required' => true,
            ])
            ->add('DateAccident', TextType::class, [
                'label' => 'Accident Date',
                'required' => true,
            ])
            ->add('LieuAccident', TextType::class, [
                'label' => 'Accident Location',
                'required' => true,
            ])
            ->add('pathAccident', TextType::class, [
                'label' => 'Path/Coordinates of Accident',
                'required' => false,
            ])
            ->add('Description', TextareaType::class, [
                'label' => 'Description',
                'required' => false,
            ])
            ->add('Temoins', TextType::class, [
                'label' => 'Witnesses',
                'required' => false,
            ])
            ->add('Rapport', TextareaType::class, [
                'label' => 'Report',
                'required' => false,
            ])
            ->add('status', ChoiceType::class, [
                'choices' => array_combine(
                    array_map(fn(StatusType $case) => $case->value, StatusType::cases()),
                    StatusType::cases()
                ),
                'choice_label' => fn(?StatusType $case) => $case ? ucfirst($case->value) : '',
                'choice_value' => fn(?StatusType $case) => $case?->value ?? '',
                'placeholder' => 'Select a status',
                'required' => true,
                'label' => 'Status',
            ])
            ->add('voiture', EntityType::class, [
                'class' => Voiture::class,
                'choice_label' => fn(Voiture $v) => $v->getMarque() . ' ' . $v->getModele() . ' (' . $v->getImmatriculation() . ')',
                'required' => false,
                'label' => 'Vehicle',
                'placeholder' => 'Select a vehicle',
                'query_builder' => function($repository) {
                    return $repository->createQueryBuilder('v')
                        ->orderBy('v.marque', 'ASC')
                        ->addOrderBy('v.modele', 'ASC');
                },
            ])
            ->add('constatImages', CollectionType::class, [
                'entry_type' => ConstatImageType::class,
                'entry_options' => ['label' => false],
                'label' => 'Add Pictures',
                'by_reference' => false,
                'allow_add' => true,
                'allow_delete' => true,
            ])
            ->add('Utilisateurs', EntityType::class, [
                'class' => Utilisateur::class,
                'choice_label' => fn(Utilisateur $user) => $user->getEmail(),
                'multiple' => true,
                'required' => false,
                'label' => 'Assign Users',
                'query_builder' => function($repository) {
                    return $repository->createQueryBuilder('u')
                        ->orderBy('u.email', 'ASC');
                },
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Constat::class,
        ]);
    }
}
