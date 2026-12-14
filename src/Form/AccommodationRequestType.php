<?php

namespace App\Form;

use App\Entity\AccommodationRequest;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints as Assert;

class AccommodationRequestType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('category', ChoiceType::class, [
                'label' => 'Type d\'aménagement',
                'choices' => array_flip(AccommodationRequest::CATEGORIES),
                'expanded' => true,
                'constraints' => [new Assert\NotBlank(message: 'Choisissez un type d\'aménagement.')],
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Votre besoin',
                'help' => 'Décrivez ce qui vous gênerait au quotidien et ce qui vous aiderait. Vous n\'avez pas à indiquer votre diagnostic.',
                'attr' => ['rows' => 6],
                'constraints' => [
                    new Assert\NotBlank(message: 'Décrivez votre besoin.'),
                    new Assert\Length(min: 20, minMessage: 'Ajoutez quelques détails (20 caractères au moins).'),
                ],
            ]);
    }
}
