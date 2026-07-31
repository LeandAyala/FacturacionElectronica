<?php

namespace App\Form;

use Doctrine\ORM\EntityRepository;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;

class FiltrosBusquedaSolicitudVinculacionEmpresasType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $desde = $options['desde'];
        $hasta = $options['hasta'];
        $estados = ['Sin aprobar' => 1, 'Aprobado' => 3, 'Rechazado' => 2];
        $builder
            ->add('desde', DateType::class, ['widget' => 'single_text', 'label' => 'Desde', 'data' => $desde])
            ->add('hasta', DateType::class, ['widget' => 'single_text', 'label' => 'Hasta', 'data' => $hasta])
            ->add('estado', ChoiceType::class, 
                [ 
                    'data' => 1,
                    'choices' => $estados,
                    'choice_attr' => function($item)
                    {
                        $icono = '';
                        if($item === 2){$icono = 'fas fa-times-circle text-danger';}
                        if($item === 3){$icono = 'fas fa-check-circle text-success';}
                        if($item === 1){$icono = 'fas fa-exclamation-circle text-warning';}
                        return ['data-icon' => $icono];
                    }
                ]
            )
            ->add('page', HiddenType::class, ['required' => false])
        ;
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults(
        [
            'desde' => null,
            'hasta' => null,
        ]);
    }
}
