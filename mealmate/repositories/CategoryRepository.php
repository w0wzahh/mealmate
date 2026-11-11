<?php

namespace Repositories;

use Database\Database;
use Models\Category;
use PDO;

class CategoryRepository implements CategoryRepositoryInterface
{
    public function insert(Category $category): bool
    {
        $query = "INSERT INTO categories (name) VALUES (:name)";
        return Database::executeQuery($query, [':name' => $category->getName()])->rowCount() > 0;
    }

    public function findAll(): array
    {
        $query = "SELECT id, name FROM categories ORDER BY name";
        return Database::executeQuery($query)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findAllWithCounts(): array
    {
        $query = "SELECT c.*, (SELECT COUNT(*) FROM recipes r WHERE r.category_id = c.id) AS recipe_count
                  FROM categories c ORDER BY c.name";
        return Database::executeQuery($query)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function update(Category $category): bool
    {
        $query = "UPDATE categories SET name = :name WHERE id = :id";
        $params = [':name' => $category->getName(), ':id' => $category->getId()];
        return Database::executeQuery($query, $params)->rowCount() > 0;
    }

    public function delete(int $id): bool
    {
        $query = "DELETE FROM categories WHERE id = :id";
        return Database::executeQuery($query, [':id' => $id])->rowCount() > 0;
    }
}
