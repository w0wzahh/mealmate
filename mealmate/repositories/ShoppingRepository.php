<?php

namespace Repositories;

use Database\Database;
use PDO;

class ShoppingRepository implements ShoppingRepositoryInterface
{
    public function aggregatedItems(int $userId, string $weekStart): array
    {
        $query = "SELECT i.name, ri.unit, SUM(ri.quantity) AS total_qty,
                  GROUP_CONCAT(DISTINCT r.title ORDER BY r.title SEPARATOR ', ') AS used_in
                  FROM meal_plans mp
                  JOIN recipes r              ON r.id = mp.recipe_id
                  JOIN recipe_ingredients ri  ON ri.recipe_id = r.id
                  JOIN ingredients i          ON i.id = ri.ingredient_id
                  WHERE mp.user_id = :uid
                    AND mp.plan_date BETWEEN :ws AND DATE_ADD(:ws2, INTERVAL 6 DAY)
                  GROUP BY i.name, ri.unit
                  ORDER BY i.name, ri.unit";
        return Database::executeQuery($query, [':uid' => $userId, ':ws' => $weekStart, ':ws2' => $weekStart])
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function checkedKeys(int $userId, string $weekStart): array
    {
        $query = "SELECT item_key FROM shopping_checks
                  WHERE user_id = :uid AND week_start = :ws";
        return Database::executeQuery($query, [':uid' => $userId, ':ws' => $weekStart])
            ->fetchAll(PDO::FETCH_COLUMN);
    }

    public function setChecked(int $userId, string $weekStart, string $key): bool
    {
        $query = "INSERT IGNORE INTO shopping_checks (user_id, week_start, item_key)
                  VALUES (:uid, :ws, :key)";
        return Database::executeQuery($query, [':uid' => $userId, ':ws' => $weekStart, ':key' => $key])
            ->rowCount() >= 0;
    }

    public function unsetChecked(int $userId, string $weekStart, string $key): bool
    {
        $query = "DELETE FROM shopping_checks
                  WHERE user_id = :uid AND week_start = :ws AND item_key = :key";
        return Database::executeQuery($query, [':uid' => $userId, ':ws' => $weekStart, ':key' => $key])
            ->rowCount() >= 0;
    }

    public function customItems(int $userId, string $weekStart): array
    {
        $query = "SELECT id, name, checked FROM shopping_items
                  WHERE user_id = :uid AND week_start = :ws ORDER BY created_at, id";
        return Database::executeQuery($query, [':uid' => $userId, ':ws' => $weekStart])
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addCustom(int $userId, string $weekStart, string $name): bool
    {
        $query = "INSERT INTO shopping_items (user_id, week_start, name)
                  VALUES (:uid, :ws, :name)";
        return Database::executeQuery($query, [':uid' => $userId, ':ws' => $weekStart, ':name' => $name])
            ->rowCount() > 0;
    }

    public function deleteCustom(int $itemId, int $userId): bool
    {
        $query = "DELETE FROM shopping_items WHERE id = :id AND user_id = :uid";
        return Database::executeQuery($query, [':id' => $itemId, ':uid' => $userId])->rowCount() >= 0;
    }

    public function ownsCustom(int $itemId, int $userId, string $weekStart): bool
    {
        $query = "SELECT 1 FROM shopping_items
                  WHERE id = :id AND user_id = :uid AND week_start = :ws";
        return (bool)Database::executeQuery($query, [':id' => $itemId, ':uid' => $userId, ':ws' => $weekStart])
            ->fetchColumn();
    }

    public function setCustomChecked(int $itemId, bool $checked): bool
    {
        $query = "UPDATE shopping_items SET checked = :c WHERE id = :id";
        return Database::executeQuery($query, [':c' => $checked ? 1 : 0, ':id' => $itemId])->rowCount() >= 0;
    }
}
