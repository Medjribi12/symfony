<?php

namespace App\Form;

use App\Entity\Utilisateur;
use App\Entity\Role;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class UtilisateurType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email', EmailType::class, [
                'label' => 'Email',
                'required' => true,
            ])
            ->add('nom', TextType::class, [
                'label' => 'Last Name',
                'required' => true,
            ])
            ->add('prenom', TextType::class, [
                'label' => 'First Name',
                'required' => true,
            ])
            ->add('dateNaissance', DateType::class, [
                'label' => 'Date of Birth',
                'widget' => 'single_text',
                'required' => false,
            ])
            ->add('region', TextType::class, [
                'label' => 'Region',
                'required' => true,
            ])
            ->add('image', TextType::class, [
                'label' => 'Image URL',
                'required' => false,
            ])
            ->add('cin', TextType::class, [
                'label' => 'National ID (CIN)',
                'required' => false,
            ])
            ->add('adresse', TextType::class, [
                'label' => 'Address',
                'required' => false,
            ])
            ->add('permisConduiteNumber', TextType::class, [
                'label' => 'Driver License Number',
                'required' => false,
            ])
            ->add('permisDeliveryDate', DateType::class, [
                'label' => 'Driver License Delivery Date',
                'widget' => 'single_text',
                'required' => false,
            ])
            ->add('insuranceCompany', TextType::class, [
                'label' => 'Insurance Company',
                'required' => false,
            ])
            ->add('insurancePolicyNumber', TextType::class, [
                'label' => 'Insurance Policy Number',
                'required' => false,
            ])
            ->add('insuranceCheckDate', DateType::class, [
                'label' => 'Insurance Check Date',
                'widget' => 'single_text',
                'required' => false,
            ])
            ->add('password', PasswordType::class, [
                'label' => 'Password',
                'required' => false,
                'mapped' => false,
                'attr' => ['placeholder' => 'Leave empty to keep current password'],
            ])
            ->add('isConstatDriver', CheckboxType::class, [
                'label' => 'Is Constat Driver (added from accident report form)',
                'required' => false,
            ])
            ->add('Role', EntityType::class, [
                'class' => Role::class,
                'choice_label' => fn(Role $role) => $role->getERole()?->value ?? 'N/A',
                'multiple' => true,
                'required' => false,
                'label' => 'Assign Roles',
                'query_builder' => function($repository) {
                    return $repository->createQueryBuilder('r')
                        ->orderBy('r.eRole', 'ASC');
                },
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Utilisateur::class,
        ]);
    }
}
