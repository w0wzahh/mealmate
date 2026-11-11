<?php

namespace Repositories;

use Database\Database;
use PDO;

class InteractionRepository implements InteractionRepositoryInterface
{
    public function upsertRating(int $userId, int $recipeId, int $stars): bool
    {
        $query = "INSERT INTO ratings (user_id, recipe_id, stars)
                  VALUES (:uid, :rid, :stars)
                  ON DUPLICATE KEY UPDATE stars = VALUES(stars)";
        return Database::executeQuery($query, [':uid' => $userId, ':rid' => $recipeId, ':stars' => $stars])
            ->rowCount() >= 0;
    }

    public function myRating(int $userId, int $recipeId): ?int
    {
        $query = "SELECT stars FROM ratings WHERE user_id = :uid AND recipe_id = :rid";
        $v = Database::executeQuery($query, [':uid' => $userId, ':rid' => $recipeId])->fetchColumn();
        return $v !== false ? (int)$v : null;
    }

    public function ratingDistribution(int $recipeId): array
    {
        $dist = array_fill(1, 5, 0);
        $query = "SELECT stars, COUNT(*) FROM ratings WHERE recipe_id = :rid GROUP BY stars";
        foreach (Database::executeQuery($query, [':rid' => $recipeId])->fetchAll(PDO::FETCH_KEY_PAIR) as $stars => $n) {
            $dist[(int)$stars] = (int)$n;
        }
        return $dist;
    }

    public function cookCount(int $recipeId): int
    {
        $query = "SELECT COUNT(*) FROM cooks WHERE recipe_id = :rid";
        return (int)Database::executeQuery($query, [':rid' => $recipeId])->fetchColumn();
    }

    public function insertComment(int $recipeId, int $userId, string $body): bool
    {
        $query = "INSERT INTO comments (recipe_id, user_id, body) VALUES (:rid, :uid, :body)";
        return Database::executeQuery($query, [':rid' => $recipeId, ':uid' => $userId, ':body' => $body])
            ->rowCount() > 0;
    }

    public function commentsOf(int $recipeId): array
    {
        $query = "SELECT cm.id, cm.body, cm.created_at, u.username, u.id AS user_id
                  FROM comments cm JOIN users u ON u.id = cm.user_id
                  WHERE cm.recipe_id = :rid ORDER BY cm.created_at DESC";
        return Database::executeQuery($query, [':rid' => $recipeId])->fetchAll(PDO::FETCH_ASSOC);
    }

    public function commentOwner(int $commentId): ?int
    {
        $query = "SELECT user_id FROM comments WHERE id = :id";
        $v = Database::executeQuery($query, [':id' => $commentId])->fetchColumn();
        return $v !== false ? (int)$v : null;
    }

    public function deleteComment(int $commentId): bool
    {
        return Database::executeQuery("DELETE FROM comments WHERE id = :id", [':id' => $commentId])
            ->rowCount() > 0;
    }

    public function isFavorite(int $userId, int $recipeId): bool
    {
        $query = "SELECT 1 FROM favorites WHERE user_id = :uid AND recipe_id = :rid";
        return (bool)Database::executeQuery($query, [':uid' => $userId, ':rid' => $recipeId])->fetchColumn();
    }

    public function addFavorite(int $userId, int $recipeId): bool
    {
        $query = "INSERT INTO favorites (user_id, recipe_id) VALUES (:uid, :rid)";
        return Database::executeQuery($query, [':uid' => $userId, ':rid' => $recipeId])->rowCount() > 0;
    }

    public function removeFavorite(int $userId, int $recipeId): bool
    {
        $query = "DELETE FROM favorites WHERE user_id = :uid AND recipe_id = :rid";
        return Database::executeQuery($query, [':uid' => $userId, ':rid' => $recipeId])->rowCount() > 0;
    }

    public function favoritesSavedCount(int $userId): int
    {
        $query = "SELECT COUNT(*) FROM favorites WHERE user_id = :uid";
        return (int)Database::executeQuery($query, [':uid' => $userId])->fetchColumn();
    }

    public function favoritesReceivedCount(int $userId): int
    {
        $query = "SELECT COUNT(*) FROM favorites f
                  JOIN recipes r ON r.id = f.recipe_id WHERE r.user_id = :uid";
        return (int)Database::executeQuery($query, [':uid' => $userId])->fetchColumn();
    }

    public function isCooked(int $userId, int $recipeId): bool
    {
        $query = "SELECT 1 FROM cooks WHERE user_id = :uid AND recipe_id = :rid";
        return (bool)Database::executeQuery($query, [':uid' => $userId, ':rid' => $recipeId])->fetchColumn();
    }

    public function addCook(int $userId, int $recipeId): bool
    {
        $query = "INSERT INTO cooks (user_id, recipe_id) VALUES (:uid, :rid)";
        return Database::executeQuery($query, [':uid' => $userId, ':rid' => $recipeId])->rowCount() > 0;
    }

    public function removeCook(int $userId, int $recipeId): bool
    {
        $query = "DELETE FROM cooks WHERE user_id = :uid AND recipe_id = :rid";
        return Database::executeQuery($query, [':uid' => $userId, ':rid' => $recipeId])->rowCount() > 0;
    }

    public function cookedCount(int $userId): int
    {
        $query = "SELECT COUNT(*) FROM cooks WHERE user_id = :uid";
        return (int)Database::executeQuery($query, [':uid' => $userId])->fetchColumn();
    }

    public function findNote(int $userId, int $recipeId): ?array
    {
        $query = "SELECT note, updated_at FROM recipe_notes WHERE user_id = :uid AND recipe_id = :rid";
        $row = Database::executeQuery($query, [':uid' => $userId, ':rid' => $recipeId])->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function upsertNote(int $userId, int $recipeId, string $note): bool
    {
        $query = "INSERT INTO recipe_notes (user_id, recipe_id, note)
                  VALUES (:uid, :rid, :note)
                  ON DUPLICATE KEY UPDATE note = VALUES(note), updated_at = CURRENT_TIMESTAMP";
        return Database::executeQuery($query, [':uid' => $userId, ':rid' => $recipeId, ':note' => $note])
            ->rowCount() >= 0;
    }

    public function deleteNote(int $userId, int $recipeId): bool
    {
        $query = "DELETE FROM recipe_notes WHERE user_id = :uid AND recipe_id = :rid";
        return Database::executeQuery($query, [':uid' => $userId, ':rid' => $recipeId])->rowCount() >= 0;
    }

    public function commentsWritten(int $userId): int
    {
        $query = "SELECT COUNT(*) FROM comments WHERE user_id = :uid";
        return (int)Database::executeQuery($query, [':uid' => $userId])->fetchColumn();
    }

    public function avgRatingReceived(int $userId): ?float
    {
        $query = "SELECT AVG(rt.stars) FROM ratings rt
                  JOIN recipes r ON r.id = rt.recipe_id WHERE r.user_id = :uid";
        $v = Database::executeQuery($query, [':uid' => $userId])->fetchColumn();
        return $v !== false && $v !== null ? (float)$v : null;
    }
}
