<?php

namespace Repositories;

use Models\Recipe;

interface RecipeRepositoryInterface
{
    public function insert(Recipe $recipe): int;
    public function update(Recipe $recipe): bool;
    public function delete(int $id): bool;
    public function findById(int $id): ?Recipe;
    public function exists(int $id): bool;
    public function ownerOf(int $id): ?array;
    public function browse(array $filters): array;
    public function featured(): ?array;
    public function topPicks(int $limit): array;
    public function related(int $categoryId, int $excludeId): array;
    public function findByUser(int $userId): array;
    public function favoritesOf(int $userId, ?int $limit = null): array;
    public function adminList(string $q): array;
    public function planOptions(): array;
    public function randomId(): int;
    public function bumpViews(int $id): void;
    public function setImage(int $id, string $path): bool;
    public function ingredientsOf(int $recipeId): array;
    public function stepsOf(int $recipeId): array;
    public function replaceIngredients(int $recipeId, array $items): void;
    public function replaceSteps(int $recipeId, array $steps): void;
}
