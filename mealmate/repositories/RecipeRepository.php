<?php

namespace Repositories;

use Database\Database;
use Models\Recipe;
use PDO;

class RecipeRepository implements RecipeRepositoryInterface
{
    private const CARD_COLS = 'r.*, c.name AS category, u.username AS author,
        AVG(rt.stars) AS avg_rating, COUNT(rt.stars) AS rating_count';

    private const CARD_JOINS = 'FROM recipes r
        JOIN categories c ON c.id = r.category_id
        JOIN users u ON u.id = r.user_id
        LEFT JOIN ratings rt ON rt.recipe_id = r.id';

    public function insert(Recipe $recipe): int
    {
        $query = "INSERT INTO recipes
                  (user_id, category_id, title, description, image_path,
                   prep_minutes, cook_minutes, servings, difficulty)
                  VALUES (:user_id, :category_id, :title, :description, :image_path,
                          :prep, :cook, :servings, :difficulty)";
        Database::executeQuery($query, [
            ':user_id' => $recipe->getUserId(),
            ':category_id' => $recipe->getCategoryId(),
            ':title' => $recipe->getTitle(),
            ':description' => $recipe->getDescription(),
            ':image_path' => $recipe->getImagePath(),
            ':prep' => $recipe->getPrepMinutes(),
            ':cook' => $recipe->getCookMinutes(),
            ':servings' => $recipe->getServings(),
            ':difficulty' => $recipe->getDifficulty(),
        ]);
        return (int)Database::getConnection()->lastInsertId();
    }

    public function update(Recipe $recipe): bool
    {
        $query = "UPDATE recipes SET category_id = :category_id, title = :title,
                  description = :description, prep_minutes = :prep,
                  cook_minutes = :cook, servings = :servings, difficulty = :difficulty
                  WHERE id = :id";
        $params = [
            ':category_id' => $recipe->getCategoryId(),
            ':title' => $recipe->getTitle(),
            ':description' => $recipe->getDescription(),
            ':prep' => $recipe->getPrepMinutes(),
            ':cook' => $recipe->getCookMinutes(),
            ':servings' => $recipe->getServings(),
            ':difficulty' => $recipe->getDifficulty(),
            ':id' => $recipe->getId(),
        ];
        return Database::executeQuery($query, $params)->rowCount() >= 0;
    }

    public function delete(int $id): bool
    {
        return Database::executeQuery("DELETE FROM recipes WHERE id = :id", [':id' => $id])
            ->rowCount() > 0;
    }

    public function findById(int $id): ?Recipe
    {
        $query = "SELECT r.*, c.name AS category, u.username AS author, u.id AS author_id,
                  (SELECT AVG(stars) FROM ratings WHERE recipe_id = r.id) AS avg_rating,
                  (SELECT COUNT(*) FROM ratings WHERE recipe_id = r.id) AS rating_count
                  FROM recipes r
                  JOIN categories c ON c.id = r.category_id
                  JOIN users u ON u.id = r.user_id
                  WHERE r.id = :id";
        $row = Database::executeQuery($query, [':id' => $id])->fetch(PDO::FETCH_ASSOC);
        return $row ? Recipe::fromArray($row) : null;
    }

    public function exists(int $id): bool
    {
        return (bool)Database::executeQuery("SELECT 1 FROM recipes WHERE id = :id", [':id' => $id])
            ->fetchColumn();
    }

    public function ownerOf(int $id): ?array
    {
        $query = "SELECT user_id, image_path FROM recipes WHERE id = :id";
        $row = Database::executeQuery($query, [':id' => $id])->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function browse(array $filters): array
    {
        $where = [];
        $params = [];
        if (($filters['q'] ?? '') !== '') {
            $where[] = '(r.title LIKE ? OR r.description LIKE ?
                OR EXISTS (SELECT 1 FROM recipe_ingredients ri
                           JOIN ingredients i ON i.id = ri.ingredient_id
                           WHERE ri.recipe_id = r.id AND i.name LIKE ?))';
            $like = '%' . $filters['q'] . '%';
            array_push($params, $like, $like, $like);
        }
        if (($filters['category'] ?? 0) > 0) {
            $where[] = 'r.category_id = ?';
            $params[] = $filters['category'];
        }
        if (in_array($filters['difficulty'] ?? '', ['easy', 'medium', 'hard'], true)) {
            $where[] = 'r.difficulty = ?';
            $params[] = $filters['difficulty'];
        }
        $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $total = Database::getConnection()->prepare(
            "SELECT COUNT(DISTINCT r.id) FROM recipes r $whereSql"
        );
        $total->execute($params);
        $totalCount = (int)$total->fetchColumn();

        $orderBy = match ($filters['sort'] ?? 'newest') {
            'rating'   => 'IFNULL(AVG(rt.stars), -1) DESC',
            'quickest' => '(r.prep_minutes + r.cook_minutes) ASC',
            'oldest'   => 'r.created_at ASC',
            'popular'  => 'r.views DESC',
            default    => 'r.created_at DESC',
        };

        $perPage = RECIPES_PER_PAGE;
        $totalPages = max(1, (int)ceil($totalCount / $perPage));
        $page = min(max(1, (int)($filters['page'] ?? 1)), $totalPages);
        $offset = ($page - 1) * $perPage;

        $stmt = Database::getConnection()->prepare(
            'SELECT ' . self::CARD_COLS . ' ' . self::CARD_JOINS . "
             $whereSql GROUP BY r.id ORDER BY $orderBy
             LIMIT $perPage OFFSET $offset"
        );
        $stmt->execute($params);

        return [
            'rows' => $stmt->fetchAll(PDO::FETCH_ASSOC),
            'total' => $totalCount,
            'page' => $page,
            'pages' => $totalPages,
        ];
    }

    public function featured(): ?array
    {
        $query = 'SELECT ' . self::CARD_COLS . ' ' . self::CARD_JOINS . '
                  GROUP BY r.id
                  ORDER BY r.views DESC, COUNT(rt.stars) DESC, r.created_at DESC
                  LIMIT 1';
        $row = Database::executeQuery($query)->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function topPicks(int $limit): array
    {
        $query = "SELECT r.id, r.title, r.image_path, r.prep_minutes, r.cook_minutes,
                  r.difficulty, r.servings, r.description, c.name AS category,
                  u.username AS author, AVG(rt.stars) AS avg_rating
                  " . self::CARD_JOINS . "
                  JOIN ratings rt2 ON rt2.recipe_id = r.id
                  GROUP BY r.id
                  HAVING COUNT(rt2.stars) >= 2
                  ORDER BY avg_rating DESC
                  LIMIT $limit";
        return Database::executeQuery($query)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function related(int $categoryId, int $excludeId): array
    {
        $query = 'SELECT ' . self::CARD_COLS . ' ' . self::CARD_JOINS . '
                  WHERE r.category_id = :cat AND r.id <> :id
                  GROUP BY r.id
                  ORDER BY IFNULL(AVG(rt.stars), -1) DESC, RAND()
                  LIMIT 3';
        return Database::executeQuery($query, [':cat' => $categoryId, ':id' => $excludeId])
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findByUser(int $userId): array
    {
        $query = 'SELECT ' . self::CARD_COLS . ' ' . self::CARD_JOINS . '
                  WHERE r.user_id = :uid GROUP BY r.id ORDER BY r.created_at DESC';
        return Database::executeQuery($query, [':uid' => $userId])->fetchAll(PDO::FETCH_ASSOC);
    }

    public function favoritesOf(int $userId, ?int $limit = null): array
    {
        $lim = $limit !== null ? "LIMIT $limit" : '';
        $query = 'SELECT ' . self::CARD_COLS . ' ' . self::CARD_JOINS . '
                  JOIN favorites f ON f.recipe_id = r.id
                  WHERE f.user_id = :uid
                  GROUP BY r.id ORDER BY f.added_at DESC ' . $lim;
        return Database::executeQuery($query, [':uid' => $userId])->fetchAll(PDO::FETCH_ASSOC);
    }

    public function adminList(string $q): array
    {
        $where = '';
        $params = [];
        if ($q !== '') {
            $where = 'WHERE r.title LIKE ? OR u.username LIKE ?';
            $params = ['%' . $q . '%', '%' . $q . '%'];
        }
        $query = "SELECT r.id, r.title, u.username, c.name AS category, r.created_at,
                  (SELECT COUNT(*) FROM comments cm WHERE cm.recipe_id = r.id) AS comments,
                  (SELECT AVG(stars) FROM ratings rt WHERE rt.recipe_id = r.id) AS avg_rating
                  FROM recipes r
                  JOIN users u ON u.id = r.user_id
                  JOIN categories c ON c.id = r.category_id
                  $where
                  ORDER BY r.created_at DESC";
        return Database::executeQuery($query, $params)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function planOptions(): array
    {
        $query = "SELECT r.id, r.title, c.name AS category
                  FROM recipes r JOIN categories c ON c.id = r.category_id
                  ORDER BY r.title";
        return Database::executeQuery($query)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function randomId(): int
    {
        return (int)Database::executeQuery("SELECT id FROM recipes ORDER BY RAND() LIMIT 1")
            ->fetchColumn();
    }

    public function bumpViews(int $id): void
    {
        Database::executeQuery("UPDATE recipes SET views = views + 1 WHERE id = :id", [':id' => $id]);
    }

    public function setImage(int $id, string $path): bool
    {
        $query = "UPDATE recipes SET image_path = :path WHERE id = :id";
        return Database::executeQuery($query, [':path' => $path, ':id' => $id])->rowCount() >= 0;
    }

    public function ingredientsOf(int $recipeId): array
    {
        $query = "SELECT i.name, ri.quantity, ri.unit, ri.note
                  FROM recipe_ingredients ri JOIN ingredients i ON i.id = ri.ingredient_id
                  WHERE ri.recipe_id = :id ORDER BY i.name";
        return Database::executeQuery($query, [':id' => $recipeId])->fetchAll(PDO::FETCH_ASSOC);
    }

    public function stepsOf(int $recipeId): array
    {
        $query = "SELECT step_no, instruction FROM recipe_steps
                  WHERE recipe_id = :id ORDER BY step_no";
        return Database::executeQuery($query, [':id' => $recipeId])->fetchAll(PDO::FETCH_ASSOC);
    }

    public function replaceIngredients(int $recipeId, array $items): void
    {
        $pdo = Database::getConnection();
        $pdo->prepare("DELETE FROM recipe_ingredients WHERE recipe_id = ?")->execute([$recipeId]);
        $findIng = $pdo->prepare('SELECT id FROM ingredients WHERE name = ?');
        $makeIng = $pdo->prepare('INSERT INTO ingredients (name) VALUES (?)');
        $linkIng = $pdo->prepare(
            'INSERT INTO recipe_ingredients (recipe_id, ingredient_id, quantity, unit, note)
             VALUES (?, ?, ?, ?, ?)'
        );
        $seen = [];
        foreach ($items as $ing) {
            if (isset($seen[$ing['name']])) continue;
            $seen[$ing['name']] = true;
            $findIng->execute([$ing['name']]);
            $ingId = $findIng->fetchColumn();
            if (!$ingId) {
                $makeIng->execute([$ing['name']]);
                $ingId = (int)$pdo->lastInsertId();
            }
            $linkIng->execute([$recipeId, $ingId, $ing['quantity'], $ing['unit'], $ing['note']]);
        }
    }

    public function replaceSteps(int $recipeId, array $steps): void
    {
        $pdo = Database::getConnection();
        $pdo->prepare("DELETE FROM recipe_steps WHERE recipe_id = ?")->execute([$recipeId]);
        $mkStep = $pdo->prepare(
            'INSERT INTO recipe_steps (recipe_id, step_no, instruction) VALUES (?, ?, ?)'
        );
        foreach ($steps as $n => $text) {
            $mkStep->execute([$recipeId, $n + 1, $text]);
        }
    }
}
