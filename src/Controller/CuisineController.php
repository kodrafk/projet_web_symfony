<?php

namespace App\Controller;
use App\Repository\RecetteIngredientRepository;
use App\Entity\Ingredient;
use App\Entity\Recette;
use App\Entity\RecetteIngredient;
use App\Form\IngredientType;
use App\Form\RecetteType;
use App\Repository\IngredientRepository;
use App\Repository\RecetteRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class CuisineController extends AbstractController
{
    /* ══════════════════════════════════════════
       CUISINE — ACCUEIL
       ══════════════════════════════════════════ */

    #[Route('/cuisine', name: 'app_cuisine', methods: ['GET'])]
    public function index(): Response
    {
        return $this->render('front/cuisine/index.html.twig');
    }

    /* ══════════════════════════════════════════
       INGRÉDIENTS — LISTE
       ══════════════════════════════════════════ */

    #[Route('/cuisine/ingredients', name: 'app_cuisine_ingredients', methods: ['GET'])]
    public function ingredients(
        Request $request,
        IngredientRepository $repo,
        FormFactoryInterface $formFactory,
    ): Response {
        $search   = $request->query->get('q', '');
        $category = $request->query->get('category', '');
        $sort     = $request->query->get('sort', 'nom');
        $order    = $request->query->get('order', 'ASC');

        return $this->render('front/cuisine/ingredient.html.twig', [
            'ingredients'      => $repo->searchAndSort($search ?: null, $category ?: null, $sort, $order),
            'stats'            => $repo->getStatistics(),
            'ingredientForm'   => $this->createForm(IngredientType::class, new Ingredient()),
            'editForm'         => $formFactory->createNamed('edit_ingredient', IngredientType::class, new Ingredient()),
            'editIngredientId' => null,
            'showModal'        => false,
            'showEditModal'    => false,
            'currentSearch'    => $search,
            'currentCategory'  => $category,
            'currentSort'      => $sort,
            'currentOrder'     => $order,
        ]);
    }

    /* ── INGRÉDIENT — AJOUTER ── */
    #[Route('/cuisine/ingredients/ajouter', name: 'app_cuisine_ingredient_add', methods: ['POST'])]
    public function addIngredient(
        Request $request,
        EntityManagerInterface $em,
        IngredientRepository $repo,
        FormFactoryInterface $formFactory,
    ): Response {
        $ingredient = new Ingredient();
        $form = $this->createForm(IngredientType::class, $ingredient);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($ingredient);
            $em->flush();
            $this->addFlash('success', 'Ingrédient « ' . $ingredient->getNom() . ' » ajouté !');
            return $this->redirectToRoute('app_cuisine_ingredients');
        }

        return $this->render('front/cuisine/ingredient.html.twig', [
            'ingredients'      => $repo->findBy([], ['nom' => 'ASC']),
            'stats'            => $repo->getStatistics(),
            'ingredientForm'   => $form,
            'editForm'         => $formFactory->createNamed('edit_ingredient', IngredientType::class, new Ingredient()),
            'editIngredientId' => null,
            'showModal'        => true,
            'showEditModal'    => false,
            'currentSearch'    => '', 'currentCategory' => '', 'currentSort' => 'nom', 'currentOrder' => 'ASC',
        ]);
    }

    /* ── INGRÉDIENT — MODIFIER ── */
    #[Route('/cuisine/ingredients/{id}/modifier', name: 'app_cuisine_ingredient_edit', methods: ['POST'])]
    public function editIngredient(
        int $id, Request $request, EntityManagerInterface $em,
        IngredientRepository $repo, FormFactoryInterface $formFactory,
    ): Response {
        $ingredient = $repo->find($id);
        if (!$ingredient) { throw $this->createNotFoundException('Ingrédient introuvable.'); }

        $editForm = $formFactory->createNamed('edit_ingredient', IngredientType::class, $ingredient);
        $editForm->handleRequest($request);

        if ($editForm->isSubmitted() && $editForm->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Ingrédient « ' . $ingredient->getNom() . ' » modifié !');
            return $this->redirectToRoute('app_cuisine_ingredients');
        }

        return $this->render('front/cuisine/ingredient.html.twig', [
            'ingredients'      => $repo->findBy([], ['nom' => 'ASC']),
            'stats'            => $repo->getStatistics(),
            'ingredientForm'   => $this->createForm(IngredientType::class, new Ingredient()),
            'editForm'         => $editForm,
            'editIngredientId' => $id,
            'showModal'        => false,
            'showEditModal'    => true,
            'currentSearch'    => '', 'currentCategory' => '', 'currentSort' => 'nom', 'currentOrder' => 'ASC',
        ]);
    }

    /* ── INGRÉDIENT — SUPPRIMER ── */
#[Route('/cuisine/ingredients/{id}/supprimer', name: 'app_cuisine_ingredient_delete', methods: ['POST'])]
public function deleteIngredient(
    int $id, 
    Request $request, 
    EntityManagerInterface $em, 
    IngredientRepository $repo,
    RecetteIngredientRepository $recetteIngredientRepo  // ✅ AJOUT
): Response {
    $ingredient = $repo->find($id);
    if (!$ingredient) { throw $this->createNotFoundException('Ingrédient introuvable.'); }

    if ($this->isCsrfTokenValid('delete' . $id, $request->request->get('_token'))) {
        
        // ✅ VÉRIFICATION AVANT SUPPRESSION
        $nbRecettes = $recetteIngredientRepo->countRecettesUsingIngredient($id);
        
        if ($nbRecettes > 0) {
            $recettes = $recetteIngredientRepo->findRecettesUsingIngredient($id);
            $nomRecettes = array_map(fn($r) => $r['nom'], $recettes);
            
            $message = '❌ Impossible de supprimer « ' . $ingredient->getNom() . ' » : ';
            $message .= 'utilisé dans ' . $nbRecettes . ' recette(s).';
            
            if (!empty($nomRecettes)) {
                $message .= ' (' . implode(', ', $nomRecettes);
                if ($nbRecettes > 5) {
                    $message .= '...';
                }
                $message .= ')';
            }
            
            $this->addFlash('danger', $message);
            return $this->redirectToRoute('app_cuisine_ingredients');
        }
        
        // ✅ SUPPRESSION SEULEMENT SI PAS UTILISÉ
        $nom = $ingredient->getNom();
        $em->remove($ingredient);
        $em->flush();
        $this->addFlash('success', 'Ingrédient « ' . $nom . ' » supprimé !');
    } else {
        $this->addFlash('danger', 'Token CSRF invalide.');
    }

    return $this->redirectToRoute('app_cuisine_ingredients');
}

    /* ══════════════════════════════════════════
       RECETTES — LISTE + RECHERCHE
       ══════════════════════════════════════════ */

    #[Route('/cuisine/recettes', name: 'app_cuisine_recettes', methods: ['GET'])]
    public function recettes(Request $request, RecetteRepository $repo): Response
    {
        $search = $request->query->get('q', '');
        $type   = $request->query->get('type', '');
        $sort   = $request->query->get('sort', 'nom');
        $order  = $request->query->get('order', 'ASC');

        return $this->render('front/cuisine/recette.html.twig', [
            'recettes'      => $repo->searchAndSort($search ?: null, $type ?: null, $sort, $order),
            'recetteForm'   => $this->createForm(RecetteType::class, new Recette()),
            'showModal'     => false,
            'currentSearch' => $search,
            'currentType'   => $type,
            'currentSort'   => $sort,
            'currentOrder'  => $order,
        ]);
    }

    /* ══════════════════════════════════════════
       RECETTES — AJOUTER
       ══════════════════════════════════════════ */

    #[Route('/cuisine/recettes/ajouter', name: 'app_cuisine_recette_add', methods: ['POST'])]
    public function addRecette(
        Request $request, EntityManagerInterface $em,
        RecetteRepository $repo, IngredientRepository $ingredientRepo,
    ): Response {
        $recette = new Recette();
        $form = $this->createForm(RecetteType::class, $recette);
        $form->handleRequest($request);

        // Étapes
        $etapes = $this->extractEtapes($request);
        $etapeErrors = $this->validateEtapes($etapes);

        // Ingrédients
        $ingredientsData = [];
        $ingredientErrors = $this->extractAndValidateIngredients($request, $ingredientsData);

        $hasErrors = !$form->isValid() || count($etapeErrors) > 0 || count($ingredientErrors) > 0;

        if ($form->isSubmitted() && !$hasErrors) {
            $recette->setEtapes($etapes);
            $this->saveRecetteIngredients($recette, $ingredientsData, $ingredientRepo, $em);
            $em->persist($recette);
            $em->flush();
            $this->addFlash('success', 'Recette « ' . $recette->getNom() . ' » ajoutée !');
            return $this->redirectToRoute('app_cuisine_recettes');
        }

        foreach (array_merge($etapeErrors, $ingredientErrors) as $err) {
            $this->addFlash('danger', $err);
        }

        return $this->render('front/cuisine/recette.html.twig', [
            'recettes'      => $repo->searchAndSort(),
            'recetteForm'   => $form,
            'showModal'     => true,
            'currentSearch' => '', 'currentType' => '', 'currentSort' => 'nom', 'currentOrder' => 'ASC',
        ]);
    }

    /* ══════════════════════════════════════════
       RECETTES — MODIFIER (sans Symfony Form)
       ══════════════════════════════════════════ */

    #[Route('/cuisine/recettes/{id}/modifier', name: 'app_cuisine_recette_edit', methods: ['POST'])]
    public function editRecette(
        int $id,
        Request $request,
        EntityManagerInterface $em,
        RecetteRepository $repo,
        IngredientRepository $ingredientRepo,
        ValidatorInterface $validator,
    ): Response {
        $recette = $repo->findWithIngredients($id);
        if (!$recette) {
            throw $this->createNotFoundException('Recette introuvable.');
        }

        // ── Vérification CSRF ──
        if (!$this->isCsrfTokenValid('recette_edit' . $id, $request->request->get('_token'))) {
            $this->addFlash('danger', 'Token CSRF invalide.');
            return $this->redirectToRoute('app_cuisine_recettes');
        }

        // ── Récupérer les données du formulaire HTML ──
        $data = $request->request->all('recette');

        $recette->setNom(trim($data['nom'] ?? ''));
        $recette->setType($data['type'] ?? '');
        $recette->setDifficulte($data['difficulte'] ?? '');
        $recette->setTempsPreparation(
            isset($data['tempsPreparation']) && $data['tempsPreparation'] !== ''
                ? (int) $data['tempsPreparation']
                : null
        );
        $recette->setDescription(trim($data['description'] ?? '') ?: null);
        $recette->setImage(trim($data['image'] ?? '') ?: null);

        // ── Étapes ──
        $etapes = $this->extractEtapes($request);
        $etapeErrors = $this->validateEtapes($etapes);
        $recette->setEtapes($etapes);

        // ── Ingrédients ──
        $ingredientsData = [];
        $ingredientErrors = $this->extractAndValidateIngredients($request, $ingredientsData);

        // ── Valider l'entité Recette avec le Validator ──
        $violations = $validator->validate($recette);
        $entityErrors = [];
        foreach ($violations as $violation) {
            $entityErrors[] = $violation->getMessage();
        }

        // ── Tout bon ? ──
        $allErrors = array_merge($entityErrors, $etapeErrors, $ingredientErrors);

        if (count($allErrors) === 0) {
            // Vider les anciens ingrédients
            $recette->clearRecetteIngredients();
            $em->flush();

            // Sauvegarder les nouveaux
            $this->saveRecetteIngredients($recette, $ingredientsData, $ingredientRepo, $em);
            $em->flush();

            $this->addFlash('success', 'Recette « ' . $recette->getNom() . ' » modifiée avec succès !');
            return $this->redirectToRoute('app_cuisine_recettes');
        }

        // ── Erreurs ──
        foreach ($allErrors as $err) {
            $this->addFlash('danger', $err);
        }

        return $this->redirectToRoute('app_cuisine_recettes');
    }

    /* ══════════════════════════════════════════
       RECETTES — DÉTAIL
       ══════════════════════════════════════════ */

    #[Route('/cuisine/recettes/{id}', name: 'app_cuisine_recette_detail', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function recetteDetail(int $id, RecetteRepository $repo): Response
    {
        $recette = $repo->findWithIngredients($id);
        if (!$recette) {
            throw $this->createNotFoundException('Recette introuvable.');
        }

        return $this->render('front/cuisine/recette_detail.html.twig', [
            'recette' => $recette,
        ]);
    }

    /* ══════════════════════════════════════════
       RECETTES — SUPPRIMER
       ══════════════════════════════════════════ */

    #[Route('/cuisine/recettes/{id}/supprimer', name: 'app_cuisine_recette_delete', methods: ['POST'])]
    public function deleteRecette(
        int $id, Request $request, EntityManagerInterface $em, RecetteRepository $repo,
    ): Response {
        $recette = $repo->find($id);
        if (!$recette) {
            throw $this->createNotFoundException('Recette introuvable.');
        }

        if ($this->isCsrfTokenValid('delete_recette' . $id, $request->request->get('_token'))) {
            $nom = $recette->getNom();
            $em->remove($recette);
            $em->flush();
            $this->addFlash('success', 'Recette « ' . $nom . ' » supprimée !');
        } else {
            $this->addFlash('danger', 'Token CSRF invalide.');
        }

        return $this->redirectToRoute('app_cuisine_recettes');
    }

    /* ══════════════════════════════════════════
       RECETTES
       ══════════════════════════════════════════ */

    #[Route('/cuisine/recettes-page', name: 'app_cuisine_recettes_page', methods: ['GET'])]
    public function recettesPage(): Response
    {
        return $this->render('front/cuisine/recette.html.twig');
    }

    /* ══════════════════════════════════════════
       MÉTHODES PRIVÉES (réutilisables)
       ══════════════════════════════════════════ */

    /**
     * Extraire les étapes du formulaire
     */
    private function extractEtapes(Request $request): array
    {
        $etapesRaw = $request->request->all('etapes');
        $etapes = [];
        if (is_array($etapesRaw)) {
            foreach ($etapesRaw as $etape) {
                $etape = trim($etape);
                if ($etape !== '') {
                    $etapes[] = $etape;
                }
            }
        }
        return $etapes;
    }

    /**
     * Valider les étapes
     */
    private function validateEtapes(array $etapes): array
    {
        $errors = [];
        if (count($etapes) === 0) {
            $errors[] = 'Vous devez ajouter au moins une étape de préparation.';
        }
        foreach ($etapes as $i => $etape) {
            if (mb_strlen($etape) > 500) {
                $errors[] = 'Étape #' . ($i + 1) . ' : trop longue (max 500 caractères).';
            }
        }
        return $errors;
    }

    /**
     * Extraire et valider les ingrédients du formulaire
     */
    private function extractAndValidateIngredients(Request $request, array &$ingredientsData): array
    {
        $errors = [];
        $ingredientsRaw = $request->request->all('ingredients');

        if (is_array($ingredientsRaw)) {
            foreach ($ingredientsRaw as $index => $ingData) {
                $nom = trim($ingData['nom'] ?? '');
                $qty = trim($ingData['quantite'] ?? '');

                if ($nom !== '' || $qty !== '') {
                    if ($nom === '') {
                        $errors[] = 'Ingrédient #' . ($index + 1) . ' : le nom est obligatoire.';
                    }
                    if ($qty === '') {
                        $errors[] = 'Ingrédient #' . ($index + 1) . ' : la quantité est obligatoire.';
                    }
                    if (mb_strlen($nom) > 100) {
                        $errors[] = 'Ingrédient #' . ($index + 1) . ' : nom trop long (max 100).';
                    }
                    if (mb_strlen($qty) > 50) {
                        $errors[] = 'Ingrédient #' . ($index + 1) . ' : quantité trop longue (max 50).';
                    }
                    $ingredientsData[] = ['nom' => $nom, 'quantite' => $qty];
                }
            }
        }

        if (count($ingredientsData) === 0 && count($errors) === 0) {
            $errors[] = 'Vous devez ajouter au moins un ingrédient.';
        }

        return $errors;
    }

    /**
     * Sauvegarder les RecetteIngredient
     */
    private function saveRecetteIngredients(
        Recette $recette,
        array $ingredientsData,
        IngredientRepository $ingredientRepo,
        EntityManagerInterface $em,
    ): void {
        foreach ($ingredientsData as $ingData) {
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
    }
}