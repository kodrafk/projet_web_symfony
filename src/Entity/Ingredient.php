<?php

namespace App\Entity;

use App\Repository\IngredientRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: IngredientRepository::class)]
#[ORM\Table(name: 'ingredient')]
class Ingredient
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'Le nom est obligatoire.')]
    #[Assert\Length(
        min: 2,
        max: 100,
        minMessage: 'Le nom doit contenir au moins {{ limit }} caractères.',
        maxMessage: 'Le nom ne peut pas dépasser {{ limit }} caractères.'
    )]
    #[Assert\Regex(
        pattern: '/^[a-zA-ZÀ-ÿ0-9 \-\'\.]+$/',
        message: 'Le nom contient des caractères non autorisés.'
    )]
    private ?string $nom = null;

    #[ORM\Column(length: 50)]
    #[Assert\NotBlank(message: 'La catégorie est obligatoire.')]
    #[Assert\Choice(
        choices: ['legumes','fruits','viandes_poissons','prod_laitiers','epicerie','congeles','boissons','condiments'],
        message: 'Catégorie invalide.'
    )]
    private ?string $categorie = null;

    #[ORM\Column(type: Types::FLOAT)]
    #[Assert\NotNull(message: 'La quantité est obligatoire.')]
    #[Assert\Positive(message: 'La quantité doit être supérieure à 0.')]
    #[Assert\LessThanOrEqual(value: 99999, message: 'La quantité ne peut pas dépasser {{ compared_value }}.')]
    private ?float $quantite = null;

    #[ORM\Column(length: 10)]
    #[Assert\NotBlank(message: "L'unité est obligatoire.")]
    #[Assert\Choice(choices: ['g','kg','ml','l','pcs'], message: 'Unité invalide.')]
    private ?string $unite = 'g';

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    #[Assert\GreaterThanOrEqual(value: 'today', message: 'La date de péremption ne peut pas être dans le passé.')]
    private ?\DateTimeInterface $datePeremption = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Assert\Length(max: 500, maxMessage: 'Les notes ne peuvent pas dépasser {{ limit }} caractères.')]
    private ?string $notes = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Url(message: "L'URL de l'image n'est pas valide.")]
    #[Assert\Length(max: 255, maxMessage: "L'URL ne peut pas dépasser {{ limit }} caractères.")]
    private ?string $image = null;

    /* ───────────── RELATION : utilisé dans recettes ───────────── */
    /** @var Collection<int, RecetteIngredient> */
    #[ORM\OneToMany(mappedBy: 'ingredient', targetEntity: RecetteIngredient::class)]
    private Collection $recetteIngredients;

    /* ═══════════ CONSTRUCTEUR ═══════════ */
    public function __construct()
    {
        $this->recetteIngredients = new ArrayCollection();
    }

    /* ═══════════ GETTERS / SETTERS ═══════════ */

    public function getId(): ?int { return $this->id; }

    public function getNom(): ?string { return $this->nom; }
    public function setNom(?string $nom): static { $this->nom = $nom; return $this; }

    public function getCategorie(): ?string { return $this->categorie; }
    public function setCategorie(?string $categorie): static { $this->categorie = $categorie; return $this; }

    public function getQuantite(): ?float { return $this->quantite; }
    public function setQuantite(?float $quantite): static { $this->quantite = $quantite; return $this; }

    public function getUnite(): ?string { return $this->unite; }
    public function setUnite(?string $unite): static { $this->unite = $unite; return $this; }

    public function getDatePeremption(): ?\DateTimeInterface { return $this->datePeremption; }
    public function setDatePeremption(?\DateTimeInterface $datePeremption): static { $this->datePeremption = $datePeremption; return $this; }

    public function getNotes(): ?string { return $this->notes; }
    public function setNotes(?string $notes): static { $this->notes = $notes; return $this; }

    public function getImage(): ?string { return $this->image; }
    public function setImage(?string $image): static { $this->image = $image; return $this; }

    /** @return Collection<int, RecetteIngredient> */
    public function getRecetteIngredients(): Collection { return $this->recetteIngredients; }
}