<?php

namespace Services;

use Database\Database;
use Models\Recipe;
use Repositories\CategoryRepositoryInterface;
use Repositories\RecipeRepositoryInterface;
use Throwable;

class RecipeService
{
    private RecipeRepositoryInterface $recipes;
    private CategoryRepositoryInterface $categories;

    public function __construct(RecipeRepositoryInterface $recipes, CategoryRepositoryInterface $categories)
    {
        $this->recipes = $recipes;
        $this->categories = $categories;
    }

    public function browse(array $filters): array
    {
        return $this->recipes->browse($filters);
    }

    public function categoriesWithCounts(): array
    {
        return $this->categories->findAllWithCounts();
    }

    public function categories(): array
    {
        return $this->categories->findAll();
    }

    public function featured(): ?array
    {
        return $this->recipes->featured();
    }

    public function topPicks(int $limit = 3): array
    {
        return $this->recipes->topPicks($limit);
    }

    public function find(int $id): ?Recipe
    {
        return $this->recipes->findById($id);
    }

    public function ingredientsOf(int $id): array
    {
        return $this->recipes->ingredientsOf($id);
    }

    public function stepsOf(int $id): array
    {
        return $this->recipes->stepsOf($id);
    }

    public function related(Recipe $recipe): array
    {
        return $this->recipes->related((int)$recipe->getCategoryId(), (int)$recipe->getId());
    }

    public function byUser(int $userId): array
    {
        return $this->recipes->findByUser($userId);
    }

    public function favoritesOf(int $userId, ?int $limit = null): array
    {
        return $this->recipes->favoritesOf($userId, $limit);
    }

    public function adminList(string $q): array
    {
        return $this->recipes->adminList($q);
    }

    public function planOptions(): array
    {
        return $this->recipes->planOptions();
    }

    public function exists(int $id): bool
    {
        return $this->recipes->exists($id);
    }

    public function ownerOf(int $id): ?array
    {
        return $this->recipes->ownerOf($id);
    }

    public function randomId(): int
    {
        return $this->recipes->randomId();
    }

    public function recordView(Recipe $recipe): void
    {
        $id = (int)$recipe->getId();
        if (empty($_SESSION['viewed'][$id])) {
            $_SESSION['viewed'][$id] = true;
            $this->recipes->bumpViews($id);
        }
    }

    public function ingredientNames(): array
    {
        $rows = Database::executeQuery('SELECT name FROM ingredients ORDER BY name')
            ->fetchAll(\PDO::FETCH_COLUMN);
        return $rows ?: [];
    }

    public function saveFromPost(array $post, array $files, ?int $editId, int $userId): array
    {
        $data = [
            'title'        => trim($post['title'] ?? ''),
            'description'  => trim($post['description'] ?? ''),
            'category_id'  => (int)($post['category_id'] ?? 0),
            'prep_minutes' => max(0, min(1440, (int)($post['prep_minutes'] ?? 0))),
            'cook_minutes' => max(0, min(1440, (int)($post['cook_minutes'] ?? 0))),
            'servings'     => max(1, min(50, (int)($post['servings'] ?? 1))),
            'difficulty'   => in_array($post['difficulty'] ?? '', ['easy', 'medium', 'hard'], true)
                              ? $post['difficulty'] : 'easy',
        ];

        $ingredients = $this->parseIngredients($post);
        $steps = $this->parseSteps($post);
        $categoryIds = array_map('intval', array_column($this->categories(), 'id'));

        $errors = [];
        if (mb_strlen($data['title']) < 3 || mb_strlen($data['title']) > 140) {
            $errors[] = 'Titles need to be 3 to 140 characters.';
        }
        if ($data['description'] === '') {
            $errors[] = 'Description is required.';
        }
        if (!in_array($data['category_id'], $categoryIds, true)) {
            $errors[] = 'Please choose a category.';
        }
        if (!$ingredients) {
            $errors[] = 'Add at least one ingredient.';
        }
        if (!$steps) {
            $errors[] = 'Add at least one step.';
        }

        $newImage = null;
        if (!empty($files['image']['name'])) {
            [$newImage, $uploadError] = $this->validateImage($files['image'], $userId);
            if ($uploadError !== null) {
                $errors[] = $uploadError;
            }
        }

        if ($errors) {
            return ['errors' => $errors, 'data' => $data, 'ingredients' => $ingredients,
                    'steps' => $steps, 'id' => $editId];
        }

        $oldImage = $editId ? ($this->recipes->ownerOf($editId)['image_path'] ?? null) : null;

        $pdo = Database::getConnection();
        $pdo->beginTransaction();
        try {
            $recipe = new Recipe(
                $editId, $userId, $data['category_id'], $data['title'],
                $data['description'], null, $data['prep_minutes'],
                $data['cook_minutes'], $data['servings'], $data['difficulty']
            );
            if ($editId) {
                $this->recipes->update($recipe);
                $id = $editId;
                if ($newImage) {
                    $this->recipes->setImage($id, $newImage);
                }
            } else {
                $id = $this->recipes->insert($recipe);
                if ($newImage) {
                    $this->recipes->setImage($id, $newImage);
                }
            }
            $this->recipes->replaceIngredients($id, $ingredients);
            $this->recipes->replaceSteps($id, $steps);
            $pdo->commit();
        } catch (Throwable $t) {
            $pdo->rollBack();
            throw $t;
        }

        if ($newImage && isset($files['image']['tmp_name'])) {
            move_uploaded_file($files['image']['tmp_name'],
                UPLOAD_DIR . DIRECTORY_SEPARATOR . $newImage);
            if ($oldImage && !str_starts_with($oldImage, 'seed_')) {
                $file = UPLOAD_DIR . DIRECTORY_SEPARATOR . basename($oldImage);
                if (is_file($file)) {
                    unlink($file);
                }
            }
        }

        return ['errors' => [], 'id' => $id];
    }

    public function delete(int $id, array $user): bool
    {
        $owner = $this->recipes->ownerOf($id);
        if (!$owner) {
            return false;
        }
        if ((int)$owner['user_id'] !== (int)$user['id'] && ($user['role'] ?? '') !== 'admin') {
            return false;
        }
        $this->recipes->delete($id);
        if (!empty($owner['image_path']) && !str_starts_with($owner['image_path'], 'seed_')) {
            $file = UPLOAD_DIR . DIRECTORY_SEPARATOR . basename($owner['image_path']);
            if (is_file($file)) {
                unlink($file);
            }
        }
        return true;
    }

    private function parseIngredients(array $post): array
    {
        $qtys  = $post['ing_qty']  ?? [];
        $units = $post['ing_unit'] ?? [];
        $names = $post['ing_name'] ?? [];
        $notes = $post['ing_note'] ?? [];
        $out = [];
        foreach ($names as $i => $name) {
            $name = trim(mb_strtolower((string)$name));
            if ($name === '') {
                continue;
            }
            $qty = trim((string)($qtys[$i] ?? ''));
            $out[] = [
                'name'     => mb_substr($name, 0, 80),
                'quantity' => ($qty !== '' && is_numeric($qty)) ? (float)$qty : null,
                'unit'     => mb_substr(trim((string)($units[$i] ?? '')), 0, 20) ?: null,
                'note'     => mb_substr(trim((string)($notes[$i] ?? '')), 0, 60) ?: null,
            ];
        }
        return $out;
    }

    private function parseSteps(array $post): array
    {
        $out = [];
        foreach (($post['step'] ?? []) as $s) {
            $s = trim((string)$s);
            if ($s !== '') {
                $out[] = $s;
            }
        }
        return $out;
    }

    private function validateImage(array $file, int $userId): array
    {
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png',
                    'image/webp' => 'webp', 'image/gif' => 'gif'];
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return [null, 'Image upload failed.'];
        }
        if ($file['size'] > MAX_UPLOAD_BYTES) {
            return [null, 'Image must be under 3 MB.'];
        }
        $mime = mime_content_type($file['tmp_name']);
        if (!isset($allowed[$mime])) {
            return [null, 'Only JPG, PNG, WebP or GIF images are allowed.'];
        }
        $name = 'r' . $userId . '_' . bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
        return [$name, null];
    }
}
