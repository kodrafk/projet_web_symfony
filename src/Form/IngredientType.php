<?php

namespace App\Form;

use App\Entity\Ingredient;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;  // ✅ AJOUTE CECI
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class IngredientType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            /* ── Nom ── */
            ->add('nom', TextType::class, [
                'label' => 'Nom *',
                'required' => false,
                'attr' => [
                    'placeholder' => 'Ex : Tomates cerises',
                ],
            ])
            /* ── Catégorie ── */
            ->add('categorie', ChoiceType::class, [
                'label' => 'Catégorie *',
                'required' => false,
                'placeholder' => 'Sélectionnez',
                'choices' => [
                    '🥬 Légumes' => 'legumes',
                    '🍎 Fruits' => 'fruits',
                    '🍖 Viandes & Poissons' => 'viandes_poissons',
                    '🥛 Produits laitiers' => 'prod_laitiers',
                    '🧂 Épicerie' => 'epicerie',
                    '🧊 Congelés' => 'congeles',
                    '🥤 Boissons' => 'boissons',
                    '🌶️ Condiments' => 'condiments',
                ],
            ])
            /* ── Quantité ── */
            ->add('quantite', TextType::class, [
                'label' => 'Quantité *',
                'required' => false,
                'attr' => [
                    'placeholder' => '0',
                ],
            ])
            /* ── Unité ── */
            ->add('unite', ChoiceType::class, [
                'label' => 'Unité',
                'required' => false,
                'choices' => [
                    'g' => 'g',
                    'kg' => 'kg',
                    'ml' => 'ml',
                    'l' => 'l',
                    'pièces' => 'pcs',
                ],
            ])
            /* ── Date de péremption ── ✅ CORRECTION ICI */
            ->add('datePeremption', DateType::class, [
                'label' => 'Date de péremption',
                'required' => false,
                'widget' => 'single_text',  // ✅ Utilise un input type="date" HTML5
                'html5' => true,             // ✅ Active le sélecteur de date natif
                'attr' => [
                    'min' => (new \DateTime())->format('Y-m-d'),  // ✅ Empêche les dates passées
                ],
            ])
            /* ── Notes ── */
            ->add('notes', TextareaType::class, [
                'label' => 'Notes',
                'required' => false,
                'attr' => [
                    'rows' => 3,
                    'placeholder' => 'Allergènes, emplacement, spécificités...',
                ],
            ])
            /* ── Image URL ── */
            ->add('image', TextType::class, [
                'label' => 'Image URL',
                'required' => false,
                'attr' => [
                    'placeholder' => 'https://exemple.com/image.jpg',
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Ingredient::class,
            'csrf_protection' => true,
            'attr' => ['novalidate' => 'novalidate'],
        ]);
    }
}