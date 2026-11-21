<?php

namespace Controllers;

use Repositories\CategoryRepository;
use Repositories\PlanRepository;
use Repositories\RecipeRepository;
use Services\PlanService;
use Services\RecipeService;

class PlannerController extends BaseController
{
    private PlanService $planService;
    private RecipeService $recipeService;

    public function __construct()
    {
        $recipes = new RecipeRepository();
        $this->planService = new PlanService(new PlanRepository(), $recipes);
        $this->recipeService = new RecipeService($recipes, new CategoryRepository());
    }

    public function index(): void
    {
        require_login();
        $user = current_user();
        $uid = (int)$user['id'];

        if ($this->isPost()) {
            csrf_check();
            $week = preg_match('/^\d{4}-\d{2}-\d{2}$/', $_POST['week'] ?? '')
                    ? $_POST['week'] : date('Y-m-d');

            switch ($_POST['action'] ?? '') {
                case 'add':
                    if ($this->planService->addMeal($uid,
                            $_POST['plan_date'] ?? '', $_POST['slot'] ?? '',
                            (int)($_POST['recipe_id'] ?? 0))) {
                        flash_set('ok', 'Added to the plan.');
                    }
                    break;
                case 'remove':
                    $this->planService->removeMeal((int)($_POST['plan_id'] ?? 0), $uid);
                    flash_set('ok', 'Meal removed.');
                    break;
                case 'copy_prev':
                    $this->planService->copyPreviousWeek($uid, $week);
                    flash_set('ok', 'Last week copied over.');
                    break;
                case 'clear':
                    $this->planService->clearWeek($uid, $week);
                    flash_set('ok', 'Week cleared.');
                    break;
            }
            redirect(url('planner?week=' . $week));
        }

        $week = $this->planService->weekFor($uid, $_GET['week'] ?? '');

        $this->renderView('planner', [
            'page_title'      => 'Meal planner',
            'week'            => $week,
            'recipe_options'  => $this->recipeService->planOptions(),
            'slots'           => PlanService::SLOTS,
        ]);
    }
}
