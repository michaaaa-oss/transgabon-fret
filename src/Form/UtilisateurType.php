<?php

namespace App\Form;

use App\Entity\Utilisateur;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class UtilisateurType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, ['empty_data' => '', 'constraints' => [new Assert\NotBlank()]])
            ->add('email', EmailType::class, ['empty_data' => '', 'constraints' => [new Assert\NotBlank(), new Assert\Email()]])
            ->add('role', ChoiceType::class, [
                'mapped' => false,
                'label' => 'Rôle',
                'choices' => ['Administrateur' => 'ROLE_ADMIN', 'Agent' => 'ROLE_AGENT', 'Client' => 'ROLE_CLIENT'],
            ])
            ->add('motDePasse', PasswordType::class, [
                'mapped' => false,
                'label' => 'Mot de passe (8 caractères minimum)',
                'required' => $options['creation'],
                'constraints' => $options['creation']
                    ? [new Assert\NotBlank(), new Assert\Length(min: 8)]
                    : [new Assert\Length(min: 8)],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Utilisateur::class,
            'creation' => true,
            'constraints' => [new UniqueEntity(fields: ['email'], message: 'Cet e-mail existe déjà.')],
        ]);
    }
}