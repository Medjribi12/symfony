<?php

namespace App\Form;

use App\Entity\Role;
use App\Entity\Utilisateur;
use App\Enum\RoleType as RT;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class RoleType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('eRole', ChoiceType::class, [
                'choices' => array_combine(
                    array_map(fn(RT $case) => $case->value, RT::cases()),
                    RT::cases()
                ),
                'placeholder' => 'Select a role',
                'choice_label' => fn(?RT $case) => $case?->value ?? '',
                'choice_value' => fn(?RT $case) => $case?->value ?? '',
                'required' => true,
                'label' => 'Role Type',
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'required' => false,
            ])
            ->add('utilisateurs', EntityType::class, [
                'class' => Utilisateur::class,
                'choice_label' => fn(Utilisateur $user) => $user->getEmail(),
                'multiple' => true,
                'required' => false,
                'label' => 'Assign Users to this Role',
                'query_builder' => function($repository) {
                    return $repository->createQueryBuilder('u')
                        ->orderBy('u.email', 'ASC');
                },
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Role::class,
        ]);
    }
}
