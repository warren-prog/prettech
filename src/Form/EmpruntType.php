<?php

namespace App\Form;

use App\Entity\Emprunt;
use App\Entity\Emprunteur;
use App\Entity\Materiel;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EmpruntType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        // Le texte affiché dans les listes vient de __toString() de Materiel et Emprunteur
        $builder
            ->add('materiel', EntityType::class, [
                'class' => Materiel::class,
                'label' => 'Matériel',
                'placeholder' => '-- Choisir un matériel --',
            ])
            ->add('emprunteur', EntityType::class, [
                'class' => Emprunteur::class,
                'label' => 'Emprunteur',
                'placeholder' => '-- Choisir un emprunteur --',
            ])
            ->add('dateEmprunt', DateType::class, [
                'label' => "Date d'emprunt",
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
            ])
            ->add('dateRetourPrevue', DateType::class, [
                'label' => 'Date de retour prévue',
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Emprunt::class,
        ]);
    }
}
