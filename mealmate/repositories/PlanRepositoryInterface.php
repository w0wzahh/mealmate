<?php

namespace Repositories;

interface PlanRepositoryInterface
{
    public function forWeek(int $userId, string $weekStart): array;
    public function upsert(int $userId, string $date, string $slot, int $recipeId): bool;
    public function remove(int $planId, int $userId): bool;
    public function copyPreviousWeek(int $userId, string $weekStart): bool;
    public function clearWeek(int $userId, string $weekStart): bool;
    public function countForWeek(int $userId, string $weekStart): int;
    public function countForUser(int $userId): int;
}
