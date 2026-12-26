<?php

namespace App\Form;

use App\Entity\Actor;
use App\Entity\Category;
use App\Entity\Director;
use App\Entity\Film;
use App\Entity\Studio;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class FilmType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('titre', null,[
                'empty_data' => '',
            ])
            ->add('description', null, [
                'label' => 'Description',
                'required' => false,
            ])
            ->add('annee', null, [
                'label' => 'Année',
            ])
            ->add('poster', null, [
                'label' => 'Affiche (nom du fichier)',
                'required' => false,
            ])
            ->add('category', EntityType::class, [
                'class' => Category::class,
                'label' => 'Catégorie',
                'choice_label' => 'name',
                'placeholder' => '--Choisir une catégorie--',
            ])
            ->add('director', EntityType::class, [
                'class' => Director::class,
                'label' => 'Réalisateur',
                'choice_label' => fn (Director $director) => $director->getFirstname() . ' ' . $director->getLastname(),
                'placeholder' => 'Réalisateur inconnu',
                'required' => false,
            ])
            ->add('actors', EntityType::class, [
                'class' => Actor::class,
                'label' => 'Acteurs',
                'choice_label' => fn (Actor $actor) => $actor->getFirstname() . ' ' . $actor->getLastname(),
                'multiple' => true,
                'expanded' => true,
            ])
            ->add('studio', EntityType::class, [
                'class' => Studio::class,
                'label' => 'Studio',
                'choice_label' => 'name',
                'placeholder' => '--Choisir un studio--',
                'required' => false,
            ])

        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Film::class,
        ]);
    }
}
