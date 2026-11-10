<?php

namespace Models;

use DateTime;

class MealPlan
{
    private ?int $id;
    private int $userId;
    private DateTime $planDate;
    private string $slot;
    private int $recipeId;
    private ?string $recipeTitle;

    public function __construct(?int $id, int $userId, DateTime $planDate, string $slot, int $recipeId)
    {
        $this->id = $id;
        $this->userId = $userId;
        $this->planDate = $planDate;
        $this->slot = $slot;
        $this->recipeId = $recipeId;
    }

    public static function fromArray(array $data): MealPlan
    {
        $plan = new MealPlan(
            isset($data['id']) ? (int)$data['id'] : null,
            (int)($data['user_id'] ?? 0),
            new DateTime($data['plan_date'] ?? 'today'),
            $data['slot'] ?? 'lunch',
            (int)($data['recipe_id'] ?? 0)
        );
        $plan->recipeTitle = $data['title'] ?? null;
        return $plan;
    }

    public function getId(): ?int { return $this->id; }
    public function getUserId(): int { return $this->userId; }
    public function getPlanDate(): DateTime { return $this->planDate; }
    public function getSlot(): string { return $this->slot; }
    public function getRecipeId(): int { return $this->recipeId; }
    public function getRecipeTitle(): ?string { return $this->recipeTitle; }
}
