<?php

namespace App\Form;

use App\Entity\Film;
use App\Entity\Screening;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ScreeningType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('startsAt', null, ['label' => 'Date et heure',
                'widget' => 'single_text'
            ])
            ->add('room', null, ['label' => 'Salle', 'empty_data' => ''])
            ->add('price', null, ['label' => 'Prix'])
            ->add('availableSeats', null, ['label' => "Places disponibles"])
            ->add('film', EntityType::class, [
                'class' => Film::class,
                'label' => 'Film',
                'choice_label' => 'titre',
                'placeholder' => '--Choisir un film--',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Screening::class,
        ]);
    }
}
