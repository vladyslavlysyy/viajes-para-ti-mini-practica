<?php

namespace App\Form;

use App\Entity\Provider;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;

class ProviderType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Nombre del proveedor'
            ])
            ->add('email', EmailType::class, [
                'label' => 'Correo electronico'
            ])
            ->add('phone', TextType::class, [
                'label' => 'Telefono de contacto',
                'required' => false,
            ])
            ->add('type', ChoiceType::class, [
                'label' => 'Tipo de proveedor',
                'choices'  => [
                    'Hotel' => 'Hotel',
                    'Crucero' => 'Crucero',
                    'Estación de esqui' => 'Estación de esqui',
                    'Parque tematico' => 'Parque tematico',
                ],
            ])
            ->add('isActive', CheckboxType::class, [
                'label'    => 'Esta activo?',
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Provider::class,
        ]);
    }
}
