<?php

namespace Repositories;

use Database\Database;
use PDO;

class AdminRepository implements AdminRepositoryInterface
{
    public function tableCounts(): array
    {
        $counts = [];
        foreach (['users', 'recipes', 'comments', 'ratings', 'favorites', 'meal_plans'] as $t) {
            $counts[$t] = (int)Database::executeQuery("SELECT COUNT(*) FROM $t")->fetchColumn();
        }
        return $counts;
    }

    public function latestUsers(int $limit): array
    {
        $query = "SELECT username, email, role, created_at
                  FROM users ORDER BY created_at DESC LIMIT $limit";
        return Database::executeQuery($query)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function latestRecipes(int $limit): array
    {
        $query = "SELECT r.id, r.title, u.username, r.created_at
                  FROM recipes r JOIN users u ON u.id = r.user_id
                  ORDER BY r.created_at DESC LIMIT $limit";
        return Database::executeQuery($query)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function latestComments(int $limit): array
    {
        $query = "SELECT cm.id, cm.body, cm.created_at, u.username, r.id AS recipe_id, r.title
                  FROM comments cm
                  JOIN users u ON u.id = cm.user_id
                  JOIN recipes r ON r.id = cm.recipe_id
                  ORDER BY cm.created_at DESC
                  LIMIT $limit";
        return Database::executeQuery($query)->fetchAll(PDO::FETCH_ASSOC);
    }
}
