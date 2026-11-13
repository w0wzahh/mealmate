<?php

namespace Services;

use DateTime;
use Repositories\PlanRepositoryInterface;
use Repositories\RecipeRepositoryInterface;

class PlanService
{
    public const SLOTS = ['breakfast' => 'Breakfast', 'lunch' => 'Lunch', 'dinner' => 'Dinner'];

    private PlanRepositoryInterface $plans;
    private RecipeRepositoryInterface $recipes;

    public function __construct(PlanRepositoryInterface $plans, RecipeRepositoryInterface $recipes)
    {
        $this->plans = $plans;
        $this->recipes = $recipes;
    }

    public function mondayOf(string $base): DateTime
    {
        $date = preg_match('/^\d{4}-\d{2}-\d{2}$/', $base) ? $base : date('Y-m-d');
        $monday = new DateTime($date);
        $monday->modify('monday this week');
        return $monday;
    }

    public function weekFor(int $userId, string $base): array
    {
        $monday = $this->mondayOf($base);
        $days = [];
        for ($i = 0; $i < 7; $i++) {
            $d = clone $monday;
            $d->modify("+$i day");
            $days[] = $d;
        }
        $weekIso = $monday->format('Y-m-d');
        return [
            'monday'   => $monday,
            'days'     => $days,
            'week_iso' => $weekIso,
            'prev'     => (clone $monday)->modify('-7 days')->format('Y-m-d'),
            'next'     => (clone $monday)->modify('+7 days')->format('Y-m-d'),
            'is_current' => $weekIso === (new DateTime('monday this week'))->format('Y-m-d'),
            'plans'    => $this->plans->forWeek($userId, $weekIso),
        ];
    }

    public function addMeal(int $userId, string $date, string $slot, int $recipeId): bool
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)
            || !array_key_exists($slot, self::SLOTS)
            || !$this->recipes->exists($recipeId)) {
            return false;
        }
        return $this->plans->upsert($userId, $date, $slot, $recipeId);
    }

    public function removeMeal(int $planId, int $userId): bool
    {
        return $this->plans->remove($planId, $userId);
    }

    public function copyPreviousWeek(int $userId, string $weekStart): bool
    {
        return $this->plans->copyPreviousWeek($userId, $weekStart);
    }

    public function clearWeek(int $userId, string $weekStart): bool
    {
        return $this->plans->clearWeek($userId, $weekStart);
    }

    public function countForUser(int $userId): int
    {
        return $this->plans->countForUser($userId);
    }
}
