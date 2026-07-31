<?php

namespace App\Form;

use App\Entity\Central\Rol;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\AbstractType;
use App\Repository\Central\RolRepository;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;

class FiltrosBusquedaUsuariosType extends AbstractType
{
    private $em;
    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
    }

    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $bd = $this->em;
        $roles = $bd->getRepository(Rol::class)->findRoles();
        $estados = ['Pendiente' => 1, 'Activo' => 3, 'Desactivado' => 2, 'Todo' => 0];
        $builder
            ->add('estado', ChoiceType::class, 
                [ 
                    'data' => 0,
                    'choices' => ['Estados' => $estados],
                    'choice_attr' => function($item)
                    {
                        $icono = '';
                        if($item === 0){$icono = 'fas fa-layer-group text-info';}
                        if($item === 2){$icono = 'fas fa-times-circle text-danger';}
                        if($item === 3){$icono = 'fas fa-check-circle text-success';}
                        if($item === 1){$icono = 'fas fa-exclamation-circle text-warning';}
                        return ['data-icon' => $icono];
                    }
                ]
            )
            ->add('rol', ChoiceType::class, 
                [ 
                    'data' => 0,
                    'choices' => ['Roles' => $roles],
                    'choice_attr' => function($item)
                    {
                        $icono = 'fa-solid fa-plus-circle text-success';
                        if($item === 0){$icono = 'fa-solid fa-layer-group text-info';}
                        return ['data-icon' => "$icono"];
                    }
                ]
            )
            ->add('page', HiddenType::class, ['required' => false])
        ;
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([]);
    }
}
