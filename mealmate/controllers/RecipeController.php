<?php

namespace Controllers;

use Repositories\CategoryRepository;
use Repositories\InteractionRepository;
use Repositories\PlanRepository;
use Repositories\RecipeRepository;
use Services\InteractionService;
use Services\PlanService;
use Services\RecipeService;

class RecipeController extends BaseController
{
    private RecipeService $recipeService;
    private InteractionService $interactionService;
    private PlanService $planService;

    public function __construct()
    {
        $recipes = new RecipeRepository();
        $this->recipeService = new RecipeService($recipes, new CategoryRepository());
        $this->interactionService = new InteractionService(new InteractionRepository(), $recipes);
        $this->planService = new PlanService(new PlanRepository(), $recipes);
    }

    public function show(int $id = 0): void
    {
        $id = $id ?: (int)($_GET['id'] ?? $_POST['id'] ?? 0);
        $user = current_user();

        if ($this->isPost()) {
            csrf_check();
            require_login();
            $this->handleAction($id, $user);
            redirect(url('recipe/' . $id));
        }

        $recipe = $this->recipeService->find($id);
        if (!$recipe) {
            http_response_code(404);
            $this->renderView('not-found', ['page_title' => 'Not found']);
            return;
        }

        $this->recipeService->recordView($recipe);
        $detail = $this->interactionService->detailFor($id, $user['id'] ?? null);
        $canEdit = $user && ((int)$recipe->getUserId() === (int)$user['id'] || is_admin());

        $this->renderView('recipe', [
            'page_title'   => $recipe->getTitle(),
            'recipe'       => $recipe,
            'ingredients'  => $this->recipeService->ingredientsOf($id),
            'steps'        => $this->recipeService->stepsOf($id),
            'related'      => $this->recipeService->related($recipe),
            'can_edit'     => $canEdit,
            'user'         => $user,
        ] + $detail);
    }

    public function random(): void
    {
        redirect(url('recipe/' . $this->recipeService->randomId()));
    }

    public function create(): void
    {
        require_login();
        $this->form(null);
    }

    public function edit(int $id = 0): void
    {
        require_login();
        $this->form($id ?: (int)($_GET['id'] ?? 0));
    }

    private function form(?int $editId): void
    {
        $user = current_user();
        $recipe = [
            'title' => '', 'description' => '', 'category_id' => 0,
            'prep_minutes' => 10, 'cook_minutes' => 15, 'servings' => 2,
            'difficulty' => 'easy', 'image_path' => null,
        ];
        $ingredients = [];
        $steps = [];
        $errors = [];

        if ($editId) {
            $existing = $this->recipeService->find($editId);
            if (!$existing) {
                http_response_code(404);
                $this->renderView('not-found', ['page_title' => 'Not found']);
                return;
            }
            if ((int)$existing->getUserId() !== (int)$user['id'] && !is_admin()) {
                http_response_code(403);
                exit('You can only edit your own recipes.');
            }
            $recipe = [
                'title'        => $existing->getTitle(),
                'description'  => $existing->getDescription(),
                'category_id'  => $existing->getCategoryId(),
                'prep_minutes' => $existing->getPrepMinutes(),
                'cook_minutes' => $existing->getCookMinutes(),
                'servings'     => $existing->getServings(),
                'difficulty'   => $existing->getDifficulty(),
                'image_path'   => $existing->getImagePath(),
            ];
            $ingredients = $this->recipeService->ingredientsOf($editId);
            $steps = array_column($this->recipeService->stepsOf($editId), 'instruction');
        }

        if ($this->isPost()) {
            csrf_check();
            $result = $this->recipeService->saveFromPost($_POST, $_FILES, $editId, (int)$user['id']);
            if (!$result['errors']) {
                flash_set($editId ? 'ok' : 'party',
                    $editId ? 'Recipe updated.' : 'Recipe posted, it\'s live.');
                redirect(url('recipe/' . $result['id']));
            }
            $errors = $result['errors'];
            $recipe = $result['data'] + ['image_path' => $recipe['image_path']];
            $ingredients = $result['ingredients'];
            $steps = $result['steps'];
        }

        $this->renderView('recipe-form', [
            'page_title'   => $editId ? 'Edit recipe' : 'New recipe',
            'edit_id'      => $editId,
            'recipe'       => $recipe,
            'ingredients'  => $ingredients,
            'steps'        => $steps,
            'errors'       => $errors,
            'categories'   => $this->recipeService->categories(),
            'ing_names'    => $this->recipeService->ingredientNames(),
        ]);
    }

    private function handleAction(int $id, array $user): void
    {
        switch ($_POST['action'] ?? '') {
            case 'rate':
                $stars = (int)($_POST['stars'] ?? 0);
                if ($this->interactionService->rate((int)$user['id'], $id, $stars)) {
                    flash_set('ok', 'Rating saved.');
                }
                break;
            case 'comment':
                if ($this->interactionService->addComment((int)$user['id'], $id, $_POST['body'] ?? '')) {
                    flash_set('ok', 'Comment posted.');
                }
                break;
            case 'plan':
                $ok = $this->planService->addMeal(
                    (int)$user['id'], $_POST['plan_date'] ?? '',
                    $_POST['slot'] ?? '', $id);
                if ($ok) {
                    flash_set('ok', 'Added to the plan.');
                }
                break;
            case 'cook':
                $cooked = $this->interactionService->toggleCooked((int)$user['id'], $id);
                if ($cooked !== null) {
                    flash_set('ok', $cooked ? 'Marked as cooked. Nice!' : 'Removed from your cooked list.');
                }
                break;
            case 'note':
                $state = $this->interactionService->saveNote((int)$user['id'], $id,
                    (string)($_POST['note'] ?? ''));
                if ($state === 'too_long') {
                    flash_set('err', 'Keep notes under 3,000 characters.');
                } else {
                    flash_set('ok', $state === 'cleared' ? 'Note cleared.' : 'Note saved. Only you can see it.');
                }
                break;
        }
    }

    public function delete(): void
    {
        if (!$this->isPost()) {
            redirect(url(''));
        }
        csrf_check();
        require_login();
        $user = current_user();
        if ($this->recipeService->delete((int)($_POST['id'] ?? 0), $user)) {
            flash_set('ok', 'Recipe deleted.');
        }
        redirect(url(''));
    }

    public function toggleFavorite(): void
    {
        if (!$this->isPost()) {
            redirect(url(''));
        }
        csrf_check();
        require_login();
        $user = current_user();
        $recipeId = (int)($_POST['recipe_id'] ?? 0);
        $back = (string)($_POST['back'] ?? '');
        if (str_contains($back, '://') || str_starts_with($back, '//') || $back === '') {
            $back = url('recipe/' . $recipeId);
        }
        $saved = $this->interactionService->toggleFavorite((int)$user['id'], $recipeId);
        if ($saved !== null) {
            flash_set('ok', $saved ? 'Saved.' : 'Removed from saved.');
        }
        redirect($back);
    }

    public function deleteComment(): void
    {
        if (!$this->isPost()) {
            redirect(url(''));
        }
        csrf_check();
        require_login();
        $user = current_user();
        $recipeId = (int)($_POST['recipe_id'] ?? 0);
        if ($this->interactionService->deleteComment((int)($_POST['id'] ?? 0), $user)) {
            flash_set('ok', 'Comment deleted.');
        }
        redirect(url('recipe/' . $recipeId));
    }
}
