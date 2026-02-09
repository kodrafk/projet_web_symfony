<?php

namespace App\Repository;

use App\Entity\RecetteIngredient;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class RecetteIngredientRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, RecetteIngredient::class);
    }

    /**
     * Compte le nombre de recettes utilisant un ingrédient donné
     */
    public function countRecettesUsingIngredient(int $ingredientId): int
    {
        return (int) $this->createQueryBuilder('ri')
            ->select('COUNT(DISTINCT ri.recette)')
            ->where('ri.ingredient = :ingredientId')
            ->setParameter('ingredientId', $ingredientId)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Récupère les noms des recettes utilisant un ingrédient
     */
    public function findRecettesUsingIngredient(int $ingredientId): array
    {
        return $this->createQueryBuilder('ri')
            ->select('r.nom')
            ->join('ri.recette', 'r')
            ->where('ri.ingredient = :ingredientId')
            ->setParameter('ingredientId', $ingredientId)
            ->setMaxResults(5)
            ->getQuery()
            ->getResult();
    }
}