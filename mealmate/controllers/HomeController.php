<?php

namespace Controllers;

use Repositories\CategoryRepository;
use Repositories\RecipeRepository;
use Services\RecipeService;

class HomeController extends BaseController
{
    private RecipeService $recipeService;

    public function __construct()
    {
        $this->recipeService = new RecipeService(new RecipeRepository(), new CategoryRepository());
    }

    public function index(): void
    {
        $filters = [
            'q'          => trim($_GET['q'] ?? ''),
            'category'   => (int)($_GET['category'] ?? 0),
            'difficulty' => $_GET['difficulty'] ?? '',
            'sort'       => $_GET['sort'] ?? 'newest',
            'page'       => max(1, (int)($_GET['page'] ?? 1)),
        ];

        $result = $this->recipeService->browse($filters);

        $picks = [];
        if ($filters['q'] === '' && $filters['category'] === 0
            && $filters['difficulty'] === '' && $result['page'] === 1) {
            $picks = $this->recipeService->topPicks(3);
        }

        $this->renderView('home', [
            'page_title' => 'Browse recipes',
            'q'          => $filters['q'],
            'category'   => $filters['category'],
            'difficulty' => $filters['difficulty'],
            'sort'       => $filters['sort'],
            'page'       => $result['page'],
            'totalPages' => $result['pages'],
            'totalCount' => $result['total'],
            'recipes'    => $result['rows'],
            'categories' => $this->recipeService->categoriesWithCounts(),
            'featured'   => $this->recipeService->featured(),
            'picks'      => $picks,
        ]);
    }
}
