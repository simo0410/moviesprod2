<?php

namespace App\Form;

use App\Entity\Film;
use App\Entity\Review;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;


class ReviewType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            /* ->add('author', null, ['label' => 'Auteur', 'empty_data' => '',]) */
            ->add('content', null, ['label' => 'Votre avis', 'empty_data' => '',])
            ->add('rating', ChoiceType::class, [
                'label' => 'Note',
                'choices' => [
                    '1 ★' => 1,
                    '2 ★' => 2,
                    '3 ★' => 3,
                    '4 ★' => 4,
                    '5 ★' => 5,
                ],
                 'expanded' => true, 
            ])
            /* ->add('createdAt', null, [ //pour ne pas afficher une date dans le passé
                'widget' => 'single_text'
            ]) */
            /* ->add('film', EntityType::class, [
                'class' => Film::class,
                'choice_label' => 'titre',
                'placeholder' => '--Choisir un film--',
                'label' => 'Film',
            ]) */
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Review::class,
        ]);
    }
}
