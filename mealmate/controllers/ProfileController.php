<?php

namespace Controllers;

use Repositories\CategoryRepository;
use Repositories\InteractionRepository;
use Repositories\PlanRepository;
use Repositories\RecipeRepository;
use Services\InteractionService;
use Services\PlanService;
use Services\RecipeService;

class ProfileController extends BaseController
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

    public function index(): void
    {
        require_login();
        $user = current_user();
        $uid = (int)$user['id'];

        $stats = $this->interactionService->profileStats($uid);
        $stats['planned'] = $this->planService->countForUser($uid);

        $this->renderView('profile', [
            'page_title'  => 'My profile',
            'user'        => $user,
            'recipes'     => $this->recipeService->byUser($uid),
            'fav_recent'  => $this->recipeService->favoritesOf($uid, 4),
            'stats'       => $stats,
            'joined'      => $user['created_at'] ?? null,
        ]);
    }

    public function favorites(): void
    {
        require_login();
        $user = current_user();

        $this->renderView('favorites', [
            'page_title' => 'Saved recipes',
            'recipes'    => $this->recipeService->favoritesOf((int)$user['id']),
        ]);
    }
}
