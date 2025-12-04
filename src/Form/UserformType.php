<?php

namespace App\Form;

use App\Entity\Users;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class UserformType extends AbstractType
{
    private const INPUT_STYLE = "form-control";
    private const LABEL_STYLE = "form-label mt-3 fw-bold text-dark";
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType:: class,[
                'label' => 'Nombre:',
                'required'=> true,  
                'label_attr'=>[
                    'class' => self:: LABEL_STYLE,
                ],
                'attr'=>[
                    'class' => self:: INPUT_STYLE,
                    'id'=>'user_form_name',
                    'placeholder' => 'Escribe tu Nombre aqui'
                ]  
            ])
            ->add('email', TextType:: class,[
                'label' => 'Correo',
                'required'=> true,  
                'label_attr'=>[
                    'class' => self:: LABEL_STYLE,
                ],
                'attr'=>[
                    'class' => self:: INPUT_STYLE,
                    'id'=>'user_form_email',
                    'placeholder' => 'Escribe tu Correo aqui'
                ]  
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Users::class,
        ]);
    }
}
