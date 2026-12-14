<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;

class PreferencesType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('contrast', ChoiceType::class, [
                'label' => 'Contraste',
                'choices' => ['Normal' => 'normal', 'Renforcé (texte noir sur fond blanc, liens soulignés)' => 'high'],
                'expanded' => true,
            ])
            ->add('textSize', ChoiceType::class, [
                'label' => 'Taille du texte',
                'choices' => ['Normale' => 100, 'Grande (125 %)' => 125, 'Très grande (150 %)' => 150],
                'expanded' => true,
            ])
            ->add('reduceMotion', CheckboxType::class, [
                'label' => 'Réduire les animations',
                'required' => false,
            ])
            ->add('dyslexicFont', CheckboxType::class, [
                'label' => 'Police adaptée à la dyslexie',
                'required' => false,
                'help' => 'Bientôt disponible.',
            ]);
        // TODO: À implémenter par le développeur (PAS-022) — interligne et largeur de colonne de texte (critère WCAG 1.4.12)
    }
}
