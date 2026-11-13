<?php

namespace Services;

use Repositories\PlanRepositoryInterface;
use Repositories\ShoppingRepositoryInterface;

class ShoppingService
{
    private ShoppingRepositoryInterface $shopping;
    private PlanRepositoryInterface $plans;

    public function __construct(ShoppingRepositoryInterface $shopping, PlanRepositoryInterface $plans)
    {
        $this->shopping = $shopping;
        $this->plans = $plans;
    }

    public function listForWeek(int $userId, string $weekStart): array
    {
        return [
            'items'        => $this->shopping->aggregatedItems($userId, $weekStart),
            'checked'      => array_flip($this->shopping->checkedKeys($userId, $weekStart)),
            'custom_items' => $this->shopping->customItems($userId, $weekStart),
            'meal_count'   => $this->plans->countForWeek($userId, $weekStart),
        ];
    }

    public function addCustomItem(int $userId, string $weekStart, string $name): bool
    {
        $name = trim($name);
        if ($name === '' || mb_strlen($name) > 120) {
            return false;
        }
        return $this->shopping->addCustom($userId, $weekStart, $name);
    }

    public function deleteCustomItem(int $itemId, int $userId): bool
    {
        return $this->shopping->deleteCustom($itemId, $userId);
    }

    public function setChecked(int $userId, string $weekStart, string $key, bool $on): bool
    {
        if (str_starts_with($key, 'custom:')) {
            $itemId = (int)substr($key, 7);
            if (!$this->shopping->ownsCustom($itemId, $userId, $weekStart)) {
                return false;
            }
            return $this->shopping->setCustomChecked($itemId, $on);
        }
        return $on
            ? $this->shopping->setChecked($userId, $weekStart, $key)
            : $this->shopping->unsetChecked($userId, $weekStart, $key);
    }
}
