<?php

namespace App\Form;

use App\Entity\Notification;
use App\Entity\Utilisateur;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class NotificationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('message', TextareaType::class, [
                'label' => 'Message',
                'required' => true,
            ])
            ->add('type', TextType::class, [
                'label' => 'Notification Type',
                'required' => false,
            ])
            ->add('dateCreated', DateTimeType::class, [
                'label' => 'Created Date',
                'required' => false,
                'widget' => 'single_text',
            ])
            ->add('isRead', CheckboxType::class, [
                'label' => 'Mark as Read',
                'required' => false,
            ])
            ->add('destinataire', EntityType::class, [
                'class' => Utilisateur::class,
                'choice_label' => fn(Utilisateur $user) => $user->getEmail(),
                'required' => true,
                'label' => 'Send to User',
                'query_builder' => function($repository) {
                    return $repository->createQueryBuilder('u')
                        ->orderBy('u.email', 'ASC');
                },
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Notification::class,
        ]);
    }
}
