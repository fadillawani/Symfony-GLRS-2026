<?php

namespace App\Form;

use App\Entity\Demande;
use App\Entity\Enum\Prestation;
use App\Entity\Enum\Specialite;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class DemandeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('specialite', ChoiceType::class, [
                'choices' => Specialite::cases(),
                'choice_label' => fn (Specialite $s) => $s->name,
                'choice_value' => fn (?Specialite $s) => $s?->value,
                'label' => 'Spécialité'
            ])

            ->add('prestation', ChoiceType::class, [
                'choices' => Prestation::cases(),
                'choice_label' => fn (Prestation $p) => $p->name,
                'choice_value' => fn (?Prestation $p) => $p?->value,
                'label' => 'Prestation'
            ])

            ->add('date', DateType::class, [
                'widget' => 'single_text',
                'label' => 'Date du rendez-vous'
            ])

            ->add('motif', TextareaType::class, [
                'label' => 'Motif de la demande'
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Demande::class,
        ]);
    }
}
