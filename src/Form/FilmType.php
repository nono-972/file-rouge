<?php

namespace App\Form;

use App\Entity\Acteur;
use App\Entity\Film;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class FilmType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('note')
            ->add('image')
            ->add('titre')
            ->add('description')
            ->add('DateDeSortie')
            ->add('PeriodeDeProduction')
            ->add('statut')
            ->add('acteurs', EntityType::class, [
                'class' => Acteur::class,
                'choice_label' => function(Acteur $acteur) {
                    return ucfirst($acteur->getNom()) . ' ' . ucfirst($acteur->getPrenom());
                },
                'multiple' => true,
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
