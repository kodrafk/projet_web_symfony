<?php

namespace App\Form;

use App\Entity\Recette;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class RecetteType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            /* ── Nom ── */
            ->add('nom', TextType::class, [
                'label'    => 'Nom de la recette *',
                'required' => false,
                'attr'     => [
                    'placeholder' => 'Ex : Salade César revisitée',
                    'class'       => 'recette-form-control',
                ],
            ])

            /* ── Type de plat ── */
            ->add('type', ChoiceType::class, [
                'label'       => 'Type de plat *',
                'required'    => false,
                'placeholder' => 'Sélectionnez',
                'choices'     => [
                    '🥗 Entrée'         => 'entree',
                    '🍽️ Plat principal' => 'plat',
                    '🍰 Dessert'        => 'dessert',
                    '🥤 Boisson'        => 'boisson',
                ],
                'attr' => ['class' => 'recette-form-control'],
            ])

            /* ── Difficulté ── */
            ->add('difficulte', ChoiceType::class, [
                'label'       => 'Difficulté *',
                'required'    => false,
                'placeholder' => 'Sélectionnez',
                'choices'     => [
                    '⭐ Facile'       => 'facile',
                    '⭐⭐ Moyen'     => 'moyen',
                    '⭐⭐⭐ Difficile' => 'difficile',
                ],
                'attr' => ['class' => 'recette-form-control'],
            ])

            /* ── Temps de préparation ── */
            ->add('tempsPreparation', IntegerType::class, [
                'label'    => 'Temps de préparation (min) *',
                'required' => false,
                'attr'     => [
                    'placeholder' => 'Ex : 30',
                    'min'         => 1,
                    'class'       => 'recette-form-control',
                ],
            ])

            /* ── Description ── */
            ->add('description', TextareaType::class, [
                'label'    => 'Description',
                'required' => false,
                'attr'     => [
                    'placeholder' => 'Décrivez brièvement votre recette...',
                    'rows'        => 3,
                    'class'       => 'recette-form-control',
                ],
            ])

            /* ── Image URL ── */
            ->add('image', UrlType::class, [
                'label'    => 'Image URL',
                'required' => false,
                'attr'     => [
                    'placeholder' => 'https://exemple.com/photo.jpg',
                    'class'       => 'recette-form-control',
                ],
            ]);

        /*
         * ⚠️ Les champs "etapes" et "ingredients" ne sont PAS dans le formulaire.
         * Ils sont gérés dynamiquement en HTML et traités manuellement
         * dans le contrôleur.
         */
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class'         => Recette::class,
            'validation_groups'  => ['Default'],
        ]);
    }
}