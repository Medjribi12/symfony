<?php

namespace App\Form;

use App\Entity\ArchiveHistorique;
use App\Entity\Utilisateur;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ArchiveHistoriqueType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('ArchiveConstat', TextType::class, [
                'label' => 'Archive Constat',
                'required' => true,
            ])
            ->add('dateArchived', DateTimeType::class, [
                'label' => 'Date Archived',
                'required' => false,
                'widget' => 'single_text',
            ])
            ->add('reason', TextareaType::class, [
                'label' => 'Reason for Archive',
                'required' => false,
            ])
            ->add('UserId', EntityType::class, [
                'class' => Utilisateur::class,
                'choice_label' => fn(Utilisateur $user) => $user->getEmail(),
                'required' => true,
                'label' => 'Archived By',
                'query_builder' => function($repository) {
                    return $repository->createQueryBuilder('u')
                        ->orderBy('u.email', 'ASC');
                },
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ArchiveHistorique::class,
        ]);
    }
}
