<?php

namespace Repositories;

use Database\Database;
use PDO;

class PlanRepository implements PlanRepositoryInterface
{
    public function forWeek(int $userId, string $weekStart): array
    {
        $query = "SELECT mp.id, mp.plan_date, mp.slot, r.id AS recipe_id, r.title
                  FROM meal_plans mp JOIN recipes r ON r.id = mp.recipe_id
                  WHERE mp.user_id = :uid
                    AND mp.plan_date BETWEEN :ws AND DATE_ADD(:ws2, INTERVAL 6 DAY)";
        $rows = Database::executeQuery($query, [':uid' => $userId, ':ws' => $weekStart, ':ws2' => $weekStart])
            ->fetchAll(PDO::FETCH_ASSOC);
        $plans = [];
        foreach ($rows as $p) {
            $plans[$p['plan_date']][$p['slot']] = $p;
        }
        return $plans;
    }

    public function upsert(int $userId, string $date, string $slot, int $recipeId): bool
    {
        $query = "INSERT INTO meal_plans (user_id, plan_date, slot, recipe_id)
                  VALUES (:uid, :date, :slot, :rid)
                  ON DUPLICATE KEY UPDATE recipe_id = VALUES(recipe_id)";
        $params = [':uid' => $userId, ':date' => $date, ':slot' => $slot, ':rid' => $recipeId];
        return Database::executeQuery($query, $params)->rowCount() >= 0;
    }

    public function remove(int $planId, int $userId): bool
    {
        $query = "DELETE FROM meal_plans WHERE id = :id AND user_id = :uid";
        return Database::executeQuery($query, [':id' => $planId, ':uid' => $userId])->rowCount() >= 0;
    }

    public function copyPreviousWeek(int $userId, string $weekStart): bool
    {
        $query = "INSERT INTO meal_plans (user_id, plan_date, slot, recipe_id)
                  SELECT user_id, DATE_ADD(plan_date, INTERVAL 7 DAY), slot, recipe_id
                  FROM meal_plans
                  WHERE user_id = :uid
                    AND plan_date BETWEEN :ps AND DATE_ADD(:ps2, INTERVAL 6 DAY)
                  ON DUPLICATE KEY UPDATE recipe_id = VALUES(recipe_id)";
        $prevStart = (new \DateTime($weekStart))->modify('-7 days')->format('Y-m-d');
        return Database::executeQuery($query, [':uid' => $userId, ':ps' => $prevStart, ':ps2' => $prevStart])
            ->rowCount() >= 0;
    }

    public function clearWeek(int $userId, string $weekStart): bool
    {
        $query = "DELETE FROM meal_plans
                  WHERE user_id = :uid
                    AND plan_date BETWEEN :ws AND DATE_ADD(:ws2, INTERVAL 6 DAY)";
        return Database::executeQuery($query, [':uid' => $userId, ':ws' => $weekStart, ':ws2' => $weekStart])
            ->rowCount() >= 0;
    }

    public function countForWeek(int $userId, string $weekStart): int
    {
        $query = "SELECT COUNT(*) FROM meal_plans
                  WHERE user_id = :uid
                    AND plan_date BETWEEN :ws AND DATE_ADD(:ws2, INTERVAL 6 DAY)";
        return (int)Database::executeQuery($query, [':uid' => $userId, ':ws' => $weekStart, ':ws2' => $weekStart])
            ->fetchColumn();
    }

    public function countForUser(int $userId): int
    {
        $query = "SELECT COUNT(*) FROM meal_plans WHERE user_id = :uid";
        return (int)Database::executeQuery($query, [':uid' => $userId])->fetchColumn();
    }
}
