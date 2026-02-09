<?php

namespace App\Repository;

use App\Entity\Recette;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Recette>
 *
 * @method Recette|null find($id, $lockMode = null, $lockVersion = null)
 * @method Recette|null findOneBy(array $criteria, array $orderBy = null)
 * @method Recette[]    findAll()
 * @method Recette[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class RecetteRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Recette::class);
    }

    /**
     * Recherche + filtre type + tri
     */
    public function searchAndSort(
        ?string $search = null,
        ?string $type = null,
        string $sort = 'nom',
        string $order = 'ASC',
    ): array {
        $qb = $this->createQueryBuilder('r');

        // ── Recherche par nom ou description ──
        if ($search) {
            $qb->andWhere('r.nom LIKE :search OR r.description LIKE :search')
               ->setParameter('search', '%' . $search . '%');
        }

        // ── Filtre par type ──
        if ($type) {
            $qb->andWhere('r.type = :type')
               ->setParameter('type', $type);
        }

        // ── Tri sécurisé ──
        $allowedSorts = ['nom', 'tempsPreparation', 'difficulte', 'type'];
        if (!in_array($sort, $allowedSorts)) {
            $sort = 'nom';
        }

        // Difficulté : tri logique (facile=1, moyen=2, difficile=3)
        if ($sort === 'difficulte') {
            $qb->addSelect("CASE 
                    WHEN r.difficulte = 'facile' THEN 1 
                    WHEN r.difficulte = 'moyen' THEN 2 
                    WHEN r.difficulte = 'difficile' THEN 3 
                    ELSE 0 END AS HIDDEN diffSort")
               ->orderBy('diffSort', strtoupper($order) === 'DESC' ? 'DESC' : 'ASC');
        } else {
            $qb->orderBy('r.' . $sort, strtoupper($order) === 'DESC' ? 'DESC' : 'ASC');
        }

        return $qb->getQuery()->getResult();
    }

    /**
     * Trouver une recette avec ses ingrédients (évite le lazy loading)
     */
    public function findWithIngredients(int $id): ?Recette
    {
        return $this->createQueryBuilder('r')
            ->leftJoin('r.recetteIngredients', 'ri')
            ->addSelect('ri')
            ->leftJoin('ri.ingredient', 'i')
            ->addSelect('i')
            ->where('r.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * Compter par type
     */
    public function countByType(): array
    {
        $results = $this->createQueryBuilder('r')
            ->select('r.type, COUNT(r.id) as total')
            ->groupBy('r.type')
            ->getQuery()
            ->getResult();

        $counts = [];
        foreach ($results as $row) {
            $counts[$row['type']] = (int) $row['total'];
        }
        return $counts;
    }

    /**
     * Statistiques globales
     */
    public function getStatistics(): array
    {
        $em = $this->getEntityManager();
        $conn = $em->getConnection();

        // Total recettes
        $total = (int) $conn->fetchOne('SELECT COUNT(*) FROM recette');

        // Par type
        $byType = $conn->fetchAllAssociative(
            'SELECT type, COUNT(*) as count FROM recette GROUP BY type'
        );
        $typeCounts = [
            'entree' => 0,
            'plat' => 0,
            'dessert' => 0,
            'boisson' => 0,
        ];
        foreach ($byType as $row) {
            $typeCounts[$row['type']] = (int) $row['count'];
        }

        // Par difficulté
        $byDiff = $conn->fetchAllAssociative(
            'SELECT difficulte, COUNT(*) as count FROM recette GROUP BY difficulte'
        );
        $diffCounts = [
            'facile' => 0,
            'moyen' => 0,
            'difficile' => 0,
        ];
        foreach ($byDiff as $row) {
            $diffCounts[$row['difficulte']] = (int) $row['count'];
        }

        // Temps moyen de préparation
        $avgTime = (int) $conn->fetchOne(
            'SELECT AVG(temps_preparation) FROM recette'
        );

        // Recettes rapides (≤ 30 min)
        $quick = (int) $conn->fetchOne(
            'SELECT COUNT(*) FROM recette WHERE temps_preparation <= 30'
        );

        // Recettes longues (> 60 min)
        $long = (int) $conn->fetchOne(
            'SELECT COUNT(*) FROM recette WHERE temps_preparation > 60'
        );

        // Top 5 recettes avec le plus d'ingrédients
        $topIngredients = $conn->fetchAllAssociative(
            'SELECT r.nom, COUNT(ri.id) as nb_ingredients 
             FROM recette r 
             LEFT JOIN recette_ingredient ri ON ri.recette_id = r.id 
             GROUP BY r.id 
             ORDER BY nb_ingredients DESC 
             LIMIT 5'
        );

        return [
            'total' => $total,
            'byType' => $typeCounts,
            'byDiff' => $diffCounts,
            'avgTime' => $avgTime,
            'quick' => $quick,
            'long' => $long,
            'topIngredients' => $topIngredients,
        ];
    }
}