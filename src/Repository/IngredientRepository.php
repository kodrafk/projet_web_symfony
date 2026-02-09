<?php

namespace App\Repository;

use App\Entity\Ingredient;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class IngredientRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Ingredient::class);
    }

    /**
     * Recherche + filtre catégorie + tri
     */
    public function searchAndSort(
        ?string $search = null,
        ?string $category = null,
        string $sort = 'nom',
        string $order = 'ASC',
    ): array {
        $qb = $this->createQueryBuilder('i');

        // ── Recherche par nom ──
        if ($search) {
            $qb->andWhere('i.nom LIKE :search')
               ->setParameter('search', '%' . $search . '%');
        }

        // ── Filtre par catégorie ──
        if ($category) {
            $qb->andWhere('i.categorie = :category')
               ->setParameter('category', $category);
        }

        // ── Tri sécurisé ──
        $allowedSorts = ['nom', 'quantite', 'datePeremption', 'categorie'];
        if (!in_array($sort, $allowedSorts)) {
            $sort = 'nom';
        }
        $order = strtoupper($order) === 'DESC' ? 'DESC' : 'ASC';

        $qb->orderBy('i.' . $sort, $order);

        return $qb->getQuery()->getResult();
    }

    /**
     * Statistiques globales
     */
    public function getStatistics(): array
    {
        $conn = $this->getEntityManager()->getConnection();

        // Total
        $total = (int) $conn->fetchOne('SELECT COUNT(*) FROM ingredient');

        // Expirés (date passée)
        $expired = (int) $conn->fetchOne(
            'SELECT COUNT(*) FROM ingredient WHERE date_peremption IS NOT NULL AND date_peremption < CURDATE()'
        );

        // Proches péremption (dans les 3 prochains jours)
        $expiring = (int) $conn->fetchOne(
            'SELECT COUNT(*) FROM ingredient 
             WHERE date_peremption IS NOT NULL 
             AND date_peremption >= CURDATE() 
             AND date_peremption <= DATE_ADD(CURDATE(), INTERVAL 3 DAY)'
        );

        // En rupture (quantité = 0)
        $outOfStock = (int) $conn->fetchOne(
            'SELECT COUNT(*) FROM ingredient WHERE quantite = 0'
        );

        // Stock faible (quantité entre 1 et 5, unité pcs OU entre 1 et 100g)
        $lowStock = (int) $conn->fetchOne(
            "SELECT COUNT(*) FROM ingredient 
             WHERE (unite = 'pcs' AND quantite > 0 AND quantite <= 3)
             OR (unite IN ('g','ml') AND quantite > 0 AND quantite <= 100)
             OR (unite IN ('kg','l') AND quantite > 0 AND quantite <= 0.5)"
        );

        // Nombre de catégories distinctes utilisées
        $categories = (int) $conn->fetchOne(
            'SELECT COUNT(DISTINCT categorie) FROM ingredient'
        );

        // OK (ni expiré, ni proche péremption, ni rupture)
        $healthy = $total - $expired - $expiring - $outOfStock;
        if ($healthy < 0) $healthy = 0;

        return [
            'total'      => $total,
            'expired'    => $expired,
            'expiring'   => $expiring,
            'outOfStock' => $outOfStock,
            'lowStock'   => $lowStock,
            'categories' => $categories,
            'healthy'    => $healthy,
        ];
    }
}