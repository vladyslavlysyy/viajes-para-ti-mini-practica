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

/**
 * ProviderType
 *
 * Form type para la entidad Provider.
 * Define los campos que se mostrarán en los formularios relacionados con proveedores
 * y la manera en que esos campos se transforman hacia/desde la entidad Provider.
 */
class ProviderType extends AbstractType
{
    /**
     * buildForm
     *
     * Añade los campos al formulario:
     * - name: nombre del proveedor (string)
     * - email: correo electrónico (campo de tipo email)
     * - phone: teléfono de contacto (opcional)
     * - type: tipo de proveedor (selección entre opciones)
     * - isActive: indicador si el proveedor está activo (checkbox)
     *
     * @param FormBuilderInterface $builder
     * @param array $options
     */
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

    /**
     * configureOptions
     *
     * Asocia este form type con la clase de datos Provider para que Symfony
     * transforme automáticamente los datos del formulario en la entidad.
     */
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Provider::class,
        ]);
    }
}
