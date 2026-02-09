<?php

namespace App\Entity;

use App\Repository\RecetteRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: RecetteRepository::class)]
#[ORM\Table(name: 'recette')]
class Recette
{
    /* ───────────── ID ───────────── */
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /* ───────────── NOM ───────────── */
    #[ORM\Column(length: 150)]
    #[Assert\NotBlank(message: 'Le nom de la recette est obligatoire.')]
    #[Assert\Length(
        min: 2,
        max: 150,
        minMessage: 'Le nom doit contenir au moins {{ limit }} caractères.',
        maxMessage: 'Le nom ne peut pas dépasser {{ limit }} caractères.'
    )]
    #[Assert\Regex(
        pattern: '/^[a-zA-ZÀ-ÿ0-9 \-\'\.,:!]+$/',
        message: 'Le nom contient des caractères non autorisés.'
    )]
    private ?string $nom = null;

    /* ───────────── TYPE ───────────── */
    #[ORM\Column(length: 20)]
    #[Assert\NotBlank(message: 'Le type de plat est obligatoire.')]
    #[Assert\Choice(
        choices: ['entree', 'plat', 'dessert', 'boisson'],
        message: 'Type de plat invalide.'
    )]
    private ?string $type = null;

    /* ───────────── DIFFICULTÉ ───────────── */
    #[ORM\Column(length: 20)]
    #[Assert\NotBlank(message: 'La difficulté est obligatoire.')]
    #[Assert\Choice(
        choices: ['facile', 'moyen', 'difficile'],
        message: 'Niveau de difficulté invalide.'
    )]
    private ?string $difficulte = null;

    /* ───────────── TEMPS PRÉPARATION ───────────── */
    #[ORM\Column(type: Types::INTEGER)]
    #[Assert\NotNull(message: 'Le temps de préparation est obligatoire.')]
    #[Assert\Positive(message: 'Le temps doit être supérieur à 0.')]
    #[Assert\LessThanOrEqual(
        value: 1440,
        message: 'Le temps ne peut pas dépasser 24h ({{ compared_value }} min).'
    )]
    private ?int $tempsPreparation = null;

    /* ───────────── DESCRIPTION ───────────── */
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Assert\Length(
        max: 1000,
        maxMessage: 'La description ne peut pas dépasser {{ limit }} caractères.'
    )]
    private ?string $description = null;

    /* ───────────── IMAGE ───────────── */
    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Url(message: "L'URL de l'image n'est pas valide.")]
    #[Assert\Length(
        max: 255,
        maxMessage: "L'URL ne peut pas dépasser {{ limit }} caractères."
    )]
    private ?string $image = null;

    /* ───────────── ÉTAPES (JSON) ───────────── */
    #[ORM\Column(type: Types::JSON)]
    private array $etapes = [];

    /* ───────────── RELATION : RecetteIngredients ───────────── */
    /** @var Collection<int, RecetteIngredient> */
    #[ORM\OneToMany(
        mappedBy: 'recette',
        targetEntity: RecetteIngredient::class,
        cascade: ['persist', 'remove'],
        orphanRemoval: true
    )]
    private Collection $recetteIngredients;

    /* ═══════════ CONSTRUCTEUR ═══════════ */
    public function __construct()
    {
        $this->recetteIngredients = new ArrayCollection();
    }

    /* ═══════════ GETTERS / SETTERS ═══════════ */

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(?string $nom): static
    {
        $this->nom = $nom;
        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): static
    {
        $this->type = $type;
        return $this;
    }

    public function getDifficulte(): ?string
    {
        return $this->difficulte;
    }

    public function setDifficulte(?string $difficulte): static
    {
        $this->difficulte = $difficulte;
        return $this;
    }

    public function getTempsPreparation(): ?int
    {
        return $this->tempsPreparation;
    }

    public function setTempsPreparation(?int $tempsPreparation): static
    {
        $this->tempsPreparation = $tempsPreparation;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;
        return $this;
    }

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setImage(?string $image): static
    {
        $this->image = $image;
        return $this;
    }

    public function getEtapes(): array
    {
        return $this->etapes;
    }

    public function setEtapes(array $etapes): static
    {
        $this->etapes = $etapes;
        return $this;
    }

    /**
     * @return Collection<int, RecetteIngredient>
     */
    public function getRecetteIngredients(): Collection
    {
        return $this->recetteIngredients;
    }

    public function addRecetteIngredient(RecetteIngredient $ri): static
    {
        if (!$this->recetteIngredients->contains($ri)) {
            $this->recetteIngredients->add($ri);
            $ri->setRecette($this);
        }
        return $this;
    }

    public function removeRecetteIngredient(RecetteIngredient $ri): static
    {
        if ($this->recetteIngredients->removeElement($ri)) {
            if ($ri->getRecette() === $this) {
                $ri->setRecette(null);
            }
        }
        return $this;
    }

    /**
     * Vide tous les RecetteIngredients (utile pour la mise à jour)
     */
    public function clearRecetteIngredients(): static
    {
        $this->recetteIngredients->clear();
        return $this;
    }
}