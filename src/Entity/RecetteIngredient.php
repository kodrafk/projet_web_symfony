<?php

namespace App\Entity;

use App\Repository\RecetteIngredientRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: RecetteIngredientRepository::class)]
#[ORM\Table(name: 'recette_ingredient')]
class RecetteIngredient
{
    /* ───────────── ID ───────────── */
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /* ───────────── QUANTITÉ (pour la recette) ───────────── */
    #[ORM\Column(length: 50)]
    #[Assert\NotBlank(message: 'La quantité est obligatoire.')]
    #[Assert\Length(
        max: 50,
        maxMessage: 'La quantité ne peut pas dépasser {{ limit }} caractères.'
    )]
    private ?string $quantite = null;

    /* ───────────── RELATION → RECETTE ───────────── */
    #[ORM\ManyToOne(targetEntity: Recette::class, inversedBy: 'recetteIngredients')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    #[Assert\NotNull(message: 'La recette est obligatoire.')]
    private ?Recette $recette = null;

    /* ───────────── RELATION → INGREDIENT ───────────── */
    #[ORM\ManyToOne(targetEntity: Ingredient::class, inversedBy: 'recetteIngredients')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: "L'ingrédient est obligatoire.")]
    private ?Ingredient $ingredient = null;

    /* ═══════════ GETTERS / SETTERS ═══════════ */

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getQuantite(): ?string
    {
        return $this->quantite;
    }

    public function setQuantite(?string $quantite): static
    {
        $this->quantite = $quantite;
        return $this;
    }

    public function getRecette(): ?Recette
    {
        return $this->recette;
    }

    public function setRecette(?Recette $recette): static
    {
        $this->recette = $recette;
        return $this;
    }

    public function getIngredient(): ?Ingredient
    {
        return $this->ingredient;
    }

    public function setIngredient(?Ingredient $ingredient): static
    {
        $this->ingredient = $ingredient;
        return $this;
    }
}