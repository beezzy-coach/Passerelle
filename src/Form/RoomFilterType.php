<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class RoomFilterType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('minCapacity', IntegerType::class, ['label' => 'Nombre de participants', 'required' => false, 'attr' => ['min' => 1]])
            ->add('wheelchairAccessible', CheckboxType::class, ['label' => 'Accessible en fauteuil', 'required' => false])
            ->add('hearingLoop', CheckboxType::class, ['label' => 'Boucle magnétique', 'required' => false])
            ->add('adjustableDesk', CheckboxType::class, ['label' => 'Table réglable en hauteur', 'required' => false])
            ->add('captionedVideo', CheckboxType::class, ['label' => 'Visio sous-titrée', 'required' => false]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['method' => 'GET', 'csrf_protection' => false]);
    }

    public function getBlockPrefix(): string
    {
        return '';
    }
}
