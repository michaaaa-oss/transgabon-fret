<?php

namespace App\Form;

use App\Entity\Agence;
use App\Entity\Client;
use App\Entity\Expedition;
use App\Entity\Tarif;
use App\Entity\Vehicule;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class ExpeditionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $obligatoire = [new Assert\NotNull(message: 'Ce champ est obligatoire.')];

        $builder
            ->add('client', EntityType::class, ['class' => Client::class, 'choice_label' => 'nom', 'placeholder' => 'Choisir', 'constraints' => $obligatoire])
            ->add('agence', EntityType::class, ['class' => Agence::class, 'choice_label' => 'nom', 'placeholder' => 'Choisir', 'constraints' => $obligatoire])
            ->add('tarif', EntityType::class, ['class' => Tarif::class, 'choice_label' => 'destination', 'label' => 'Destination', 'placeholder' => 'Choisir', 'constraints' => $obligatoire])
            ->add('poidsKg', IntegerType::class, ['label' => 'Poids (kg)', 'empty_data' => '0', 'constraints' => [new Assert\Positive(message: 'Le poids doit être positif.')]])
            ->add('vehicule', EntityType::class, ['class' => Vehicule::class, 'choice_label' => 'immatriculation', 'label' => 'Véhicule', 'required' => false, 'placeholder' => 'Plus tard']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Expedition::class]);
    }
}