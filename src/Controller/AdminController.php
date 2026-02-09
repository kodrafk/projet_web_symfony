<?php

namespace App\Controller;

use App\Entity\Ingredient;
use App\Entity\Recette;
use App\Entity\RecetteIngredient;
use App\Repository\IngredientRepository;
use App\Repository\RecetteRepository;
use App\Repository\RecetteIngredientRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin', name: 'admin_')]
class AdminController extends AbstractController
{
    #[Route('', name: 'dashboard', methods: ['GET'])]
    public function dashboard(): Response
    {
        return $this->render('back/dashboard.html.twig');
    }

    /* ══════════════════════════════════════════
       INGRÉDIENTS - LISTE + RECHERCHE + TRI
       ══════════════════════════════════════════ */
    
    #[Route('/ingredients', name: 'ingredient_index', methods: ['GET'])]
    public function ingredients(
        Request $request,
        IngredientRepository $repo
    ): Response {
        $search = $request->query->get('q', '');
        $category = $request->query->get('category', '');
        $sort = $request->query->get('sort', 'nom');
        $order = $request->query->get('order', 'ASC');

        return $this->render('back/cuisine/ingredient/index.html.twig', [
            'ingredients' => $repo->searchAndSort(
                $search ?: null,
                $category ?: null,
                $sort,
                $order
            ),
            'stats' => $repo->getStatistics(),
            'currentSearch' => $search,
            'currentCategory' => $category,
            'currentSort' => $sort,
            'currentOrder' => $order,
        ]);
    }

    /* ══════════════════════════════════════════
       INGRÉDIENT - VOIR DÉTAILS (JSON)
       ══════════════════════════════════════════ */
    
    #[Route('/ingredients/{id}', name: 'ingredient_show', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function showIngredient(int $id, IngredientRepository $repo): Response
    {
        $ingredient = $repo->find($id);
        if (!$ingredient) {
            throw $this->createNotFoundException('Ingrédient introuvable.');
        }

        return $this->json([
            'id' => $ingredient->getId(),
            'nom' => $ingredient->getNom(),
            'categorie' => $ingredient->getCategorie(),
            'quantite' => $ingredient->getQuantite(),
            'unite' => $ingredient->getUnite(),
            'datePeremption' => $ingredient->getDatePeremption()?->format('Y-m-d'),
            'notes' => $ingredient->getNotes(),
            'image' => $ingredient->getImage(),
        ]);
    }

    /* ══════════════════════════════════════════
       INGRÉDIENT - AJOUTER
       ══════════════════════════════════════════ */
    
    #[Route('/ingredients/ajouter', name: 'ingredient_new', methods: ['POST'])]
    public function newIngredient(
        Request $request,
        EntityManagerInterface $em
    ): Response {
        $submittedToken = $request->request->get('_token');
        if (!$this->isCsrfTokenValid('ingredient_add', $submittedToken)) {
            $this->addFlash('error', '❌ Token CSRF invalide.');
            return $this->redirectToRoute('admin_ingredient_index');
        }

        try {
            $nom = trim($request->request->get('nom', ''));
            $categorie = $request->request->get('categorie', '');
            $quantite = $request->request->get('quantite', '');
            $unite = $request->request->get('unite', 'g');
            $datePeremption = $request->request->get('datePeremption', '');
            $notes = trim($request->request->get('notes', ''));
            $image = trim($request->request->get('image', ''));

            if (empty($nom)) {
                throw new \Exception('Le nom est obligatoire.');
            }
            if (empty($categorie)) {
                throw new \Exception('La catégorie est obligatoire.');
            }
            if ($quantite === '' || !is_numeric($quantite) || $quantite < 0) {
                throw new \Exception('La quantité doit être un nombre positif.');
            }

            $ingredient = new Ingredient();
            $ingredient->setNom($nom);
            $ingredient->setCategorie($categorie);
            $ingredient->setQuantite((float)$quantite);
            $ingredient->setUnite($unite);

            if (!empty($datePeremption)) {
                try {
                    $date = new \DateTime($datePeremption);
                    $ingredient->setDatePeremption($date);
                } catch (\Exception $e) {}
            }

            if (!empty($notes)) {
                $ingredient->setNotes($notes);
            }
            if (!empty($image)) {
                $ingredient->setImage($image);
            }

            $em->persist($ingredient);
            $em->flush();

            $this->addFlash('success', '✅ Ingrédient « ' . $ingredient->getNom() . ' » ajouté avec succès !');

        } catch (\Exception $e) {
            $this->addFlash('error', '❌ ' . $e->getMessage());
        }

        return $this->redirectToRoute('admin_ingredient_index');
    }

    /* ══════════════════════════════════════════
       INGRÉDIENT - MODIFIER
       ══════════════════════════════════════════ */
    
    #[Route('/ingredients/{id}/modifier', name: 'ingredient_edit', methods: ['POST'])]
    public function editIngredient(
        int $id,
        Request $request,
        EntityManagerInterface $em,
        IngredientRepository $repo
    ): Response {
        $ingredient = $repo->find($id);
        if (!$ingredient) {
            throw $this->createNotFoundException('Ingrédient introuvable.');
        }

        $submittedToken = $request->request->get('_token');
        if (!$this->isCsrfTokenValid('ingredient_edit', $submittedToken)) {
            $this->addFlash('error', '❌ Token CSRF invalide.');
            return $this->redirectToRoute('admin_ingredient_index');
        }

        try {
            $nom = trim($request->request->get('nom', ''));
            $categorie = $request->request->get('categorie', '');
            $quantite = $request->request->get('quantite', '');
            $unite = $request->request->get('unite', 'g');
            $datePeremption = $request->request->get('datePeremption', '');
            $notes = trim($request->request->get('notes', ''));
            $image = trim($request->request->get('image', ''));

            if (empty($nom)) {
                throw new \Exception('Le nom est obligatoire.');
            }
            if (empty($categorie)) {
                throw new \Exception('La catégorie est obligatoire.');
            }
            if ($quantite === '' || !is_numeric($quantite) || $quantite < 0) {
                throw new \Exception('La quantité doit être un nombre positif.');
            }

            $ingredient->setNom($nom);
            $ingredient->setCategorie($categorie);
            $ingredient->setQuantite((float)$quantite);
            $ingredient->setUnite($unite);

            if (!empty($datePeremption)) {
                try {
                    $date = new \DateTime($datePeremption);
                    $ingredient->setDatePeremption($date);
                } catch (\Exception $e) {
                    $ingredient->setDatePeremption(null);
                }
            } else {
                $ingredient->setDatePeremption(null);
            }

            $ingredient->setNotes(!empty($notes) ? $notes : null);
            $ingredient->setImage(!empty($image) ? $image : null);

            $em->flush();

            $this->addFlash('success', '✅ Ingrédient « ' . $ingredient->getNom() . ' » modifié avec succès !');

        } catch (\Exception $e) {
            $this->addFlash('error', '❌ ' . $e->getMessage());
        }

        return $this->redirectToRoute('admin_ingredient_index');
    }

    /* ══════════════════════════════════════════
       INGRÉDIENT - SUPPRIMER
       ══════════════════════════════════════════ */
    
    #[Route('/ingredients/{id}/supprimer', name: 'ingredient_delete', methods: ['POST'])]
    public function deleteIngredient(
        int $id,
        Request $request,
        EntityManagerInterface $em,
        IngredientRepository $repo,
        RecetteIngredientRepository $recetteIngredientRepo
    ): Response {
        $ingredient = $repo->find($id);
        if (!$ingredient) {
            throw $this->createNotFoundException('Ingrédient introuvable.');
        }

        $submittedToken = $request->request->get('_token');
        if (!$this->isCsrfTokenValid('delete' . $id, $submittedToken)) {
            $this->addFlash('error', '❌ Token CSRF invalide.');
            return $this->redirectToRoute('admin_ingredient_index');
        }

        $nbRecettes = $recetteIngredientRepo->countRecettesUsingIngredient($id);
        
        if ($nbRecettes > 0) {
            $recettes = $recetteIngredientRepo->findRecettesUsingIngredient($id);
            $nomRecettes = array_map(fn($r) => $r['nom'], $recettes);
            
            $message = '❌ Impossible de supprimer « ' . $ingredient->getNom() . ' » : ';
            $message .= 'cet ingrédient est utilisé dans ' . $nbRecettes . ' recette(s).';
            
            if (!empty($nomRecettes)) {
                $message .= ' Exemples : ' . implode(', ', $nomRecettes);
                if ($nbRecettes > 5) {
                    $message .= '...';
                }
            }
            
            $this->addFlash('error', $message);
            return $this->redirectToRoute('admin_ingredient_index');
        }

        try {
            $nom = $ingredient->getNom();
            $em->remove($ingredient);
            $em->flush();
            $this->addFlash('success', '🗑️ Ingrédient « ' . $nom . ' » supprimé avec succès !');
        } catch (\Exception $e) {
            $this->addFlash('error', '❌ Erreur lors de la suppression : ' . $e->getMessage());
        }

        return $this->redirectToRoute('admin_ingredient_index');
    }

    /* ══════════════════════════════════════════
       RECETTES - LISTE + RECHERCHE + TRI
       ══════════════════════════════════════════ */

    #[Route('/recettes', name: 'recette_index', methods: ['GET'])]
    public function recettes(
        Request $request,
        RecetteRepository $repo
    ): Response {
        $search = $request->query->get('q', '');
        $type = $request->query->get('type', '');
        $sort = $request->query->get('sort', 'nom');
        $order = $request->query->get('order', 'ASC');

        return $this->render('back/cuisine/recette/index.html.twig', [
            'recettes' => $repo->searchAndSort(
                $search ?: null,
                $type ?: null,
                $sort,
                $order
            ),
            'stats' => $repo->getStatistics(),
            'currentSearch' => $search,
            'currentType' => $type,
            'currentSort' => $sort,
            'currentOrder' => $order,
        ]);
    }

    /* ══════════════════════════════════════════
       RECETTE - VOIR DÉTAILS (JSON)
       ══════════════════════════════════════════ */

    #[Route('/recettes/{id}', name: 'recette_show', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function showRecette(int $id, RecetteRepository $repo): Response
    {
        $recette = $repo->findWithIngredients($id);
        if (!$recette) {
            throw $this->createNotFoundException('Recette introuvable.');
        }

        $ingredients = [];
        foreach ($recette->getRecetteIngredients() as $ri) {
            $ingredients[] = [
                'nom' => $ri->getIngredient()->getNom(),
                'quantite' => $ri->getQuantite(),
            ];
        }

        return $this->json([
            'id' => $recette->getId(),
            'nom' => $recette->getNom(),
            'type' => $recette->getType(),
            'difficulte' => $recette->getDifficulte(),
            'tempsPreparation' => $recette->getTempsPreparation(),
            'description' => $recette->getDescription(),
            'image' => $recette->getImage(),
            'etapes' => $recette->getEtapes(),
            'ingredients' => $ingredients,
        ]);
    }

    /* ══════════════════════════════════════════
       RECETTE - AJOUTER
       ══════════════════════════════════════════ */

    #[Route('/recettes/ajouter', name: 'recette_new', methods: ['POST'])]
    public function newRecette(
        Request $request,
        EntityManagerInterface $em,
        IngredientRepository $ingredientRepo
    ): Response {
        $submittedToken = $request->request->get('_token');
        if (!$this->isCsrfTokenValid('recette_add', $submittedToken)) {
            $this->addFlash('error', '❌ Token CSRF invalide.');
            return $this->redirectToRoute('admin_recette_index');
        }

        try {
            $nom = trim($request->request->get('nom', ''));
            $type = $request->request->get('type', '');
            $difficulte = $request->request->get('difficulte', '');
            $tempsPreparation = $request->request->get('tempsPreparation', '');
            $description = trim($request->request->get('description', ''));
            $image = trim($request->request->get('image', ''));

            if (empty($nom)) {
                throw new \Exception('Le nom est obligatoire.');
            }
            if (empty($type)) {
                throw new \Exception('Le type est obligatoire.');
            }
            if (empty($difficulte)) {
                throw new \Exception('La difficulté est obligatoire.');
            }
            if ($tempsPreparation === '' || !is_numeric($tempsPreparation) || $tempsPreparation <= 0) {
                throw new \Exception('Le temps de préparation doit être un nombre positif.');
            }

            $etapes = $request->request->all('etapes');
            $etapes = array_filter(array_map('trim', $etapes));
            if (empty($etapes)) {
                throw new \Exception('Vous devez ajouter au moins une étape.');
            }

            $ingredientsData = $request->request->all('ingredients');
            $validIngredients = [];
            foreach ($ingredientsData as $ingData) {
                $nomIng = trim($ingData['nom'] ?? '');
                $qtyIng = trim($ingData['quantite'] ?? '');
                if (!empty($nomIng) && !empty($qtyIng)) {
                    $validIngredients[] = ['nom' => $nomIng, 'quantite' => $qtyIng];
                }
            }
            if (empty($validIngredients)) {
                throw new \Exception('Vous devez ajouter au moins un ingrédient.');
            }

            $recette = new Recette();
            $recette->setNom($nom);
            $recette->setType($type);
            $recette->setDifficulte($difficulte);
            $recette->setTempsPreparation((int)$tempsPreparation);
            $recette->setDescription(!empty($description) ? $description : null);
            $recette->setImage(!empty($image) ? $image : null);
            $recette->setEtapes($etapes);

            foreach ($validIngredients as $ingData) {
                $ingredient = $ingredientRepo->findOneBy(['nom' => $ingData['nom']]);
                if (!$ingredient) {
                    $ingredient = new Ingredient();
                    $ingredient->setNom($ingData['nom']);
                    $ingredient->setCategorie('epicerie');
                    $ingredient->setQuantite(0);
                    $ingredient->setUnite('g');
                    $em->persist($ingredient);
                }

                $ri = new RecetteIngredient();
                $ri->setRecette($recette);
                $ri->setIngredient($ingredient);
                $ri->setQuantite($ingData['quantite']);
                $recette->addRecetteIngredient($ri);
            }

            $em->persist($recette);
            $em->flush();

            $this->addFlash('success', '✅ Recette « ' . $recette->getNom() . ' » ajoutée avec succès !');

        } catch (\Exception $e) {
            $this->addFlash('error', '❌ ' . $e->getMessage());
        }

        return $this->redirectToRoute('admin_recette_index');
    }

    /* ══════════════════════════════════════════
       RECETTE - MODIFIER
       ══════════════════════════════════════════ */

    #[Route('/recettes/{id}/modifier', name: 'recette_edit', methods: ['POST'])]
    public function editRecette(
        int $id,
        Request $request,
        EntityManagerInterface $em,
        RecetteRepository $repo,
        IngredientRepository $ingredientRepo
    ): Response {
        $recette = $repo->find($id);
        if (!$recette) {
            throw $this->createNotFoundException('Recette introuvable.');
        }

        $submittedToken = $request->request->get('_token');
        if (!$this->isCsrfTokenValid('recette_edit', $submittedToken)) {
            $this->addFlash('error', '❌ Token CSRF invalide.');
            return $this->redirectToRoute('admin_recette_index');
        }

        try {
            $nom = trim($request->request->get('nom', ''));
            $type = $request->request->get('type', '');
            $difficulte = $request->request->get('difficulte', '');
            $tempsPreparation = $request->request->get('tempsPreparation', '');
            $description = trim($request->request->get('description', ''));
            $image = trim($request->request->get('image', ''));

            if (empty($nom)) {
                throw new \Exception('Le nom est obligatoire.');
            }
            if (empty($type)) {
                throw new \Exception('Le type est obligatoire.');
            }
            if (empty($difficulte)) {
                throw new \Exception('La difficulté est obligatoire.');
            }
            if ($tempsPreparation === '' || !is_numeric($tempsPreparation) || $tempsPreparation <= 0) {
                throw new \Exception('Le temps de préparation doit être un nombre positif.');
            }

            $etapes = $request->request->all('etapes');
            $etapes = array_filter(array_map('trim', $etapes));
            if (empty($etapes)) {
                throw new \Exception('Vous devez ajouter au moins une étape.');
            }

            $ingredientsData = $request->request->all('ingredients');
            $validIngredients = [];
            foreach ($ingredientsData as $ingData) {
                $nomIng = trim($ingData['nom'] ?? '');
                $qtyIng = trim($ingData['quantite'] ?? '');
                if (!empty($nomIng) && !empty($qtyIng)) {
                    $validIngredients[] = ['nom' => $nomIng, 'quantite' => $qtyIng];
                }
            }
            if (empty($validIngredients)) {
                throw new \Exception('Vous devez ajouter au moins un ingrédient.');
            }

            $recette->setNom($nom);
            $recette->setType($type);
            $recette->setDifficulte($difficulte);
            $recette->setTempsPreparation((int)$tempsPreparation);
            $recette->setDescription(!empty($description) ? $description : null);
            $recette->setImage(!empty($image) ? $image : null);
            $recette->setEtapes($etapes);

            $recette->clearRecetteIngredients();
            $em->flush();

            foreach ($validIngredients as $ingData) {
                $ingredient = $ingredientRepo->findOneBy(['nom' => $ingData['nom']]);
                if (!$ingredient) {
                    $ingredient = new Ingredient();
                    $ingredient->setNom($ingData['nom']);
                    $ingredient->setCategorie('epicerie');
                    $ingredient->setQuantite(0);
                    $ingredient->setUnite('g');
                    $em->persist($ingredient);
                }

                $ri = new RecetteIngredient();
                $ri->setRecette($recette);
                $ri->setIngredient($ingredient);
                $ri->setQuantite($ingData['quantite']);
                $recette->addRecetteIngredient($ri);
            }

            $em->flush();

            $this->addFlash('success', '✅ Recette « ' . $recette->getNom() . ' » modifiée avec succès !');

        } catch (\Exception $e) {
            $this->addFlash('error', '❌ ' . $e->getMessage());
        }

        return $this->redirectToRoute('admin_recette_index');
    }

    /* ══════════════════════════════════════════
       RECETTE - SUPPRIMER
       ══════════════════════════════════════════ */

    #[Route('/recettes/{id}/supprimer', name: 'recette_delete', methods: ['POST'])]
    public function deleteRecette(
        int $id,
        Request $request,
        EntityManagerInterface $em,
        RecetteRepository $repo
    ): Response {
        $recette = $repo->find($id);
        if (!$recette) {
            throw $this->createNotFoundException('Recette introuvable.');
        }

        $submittedToken = $request->request->get('_token');
        if ($this->isCsrfTokenValid('delete' . $id, $submittedToken)) {
            $nom = $recette->getNom();
            $em->remove($recette);
            $em->flush();
            $this->addFlash('success', '🗑️ Recette « ' . $nom . ' » supprimée avec succès !');
        } else {
            $this->addFlash('error', '❌ Token CSRF invalide.');
        }

        return $this->redirectToRoute('admin_recette_index');
    }
}