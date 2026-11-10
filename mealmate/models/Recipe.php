<?php

namespace Models;

use DateTime;

class Recipe
{
    private ?int $id;
    private ?int $userId;
    private ?int $categoryId;
    private string $title;
    private string $description;
    private ?string $imagePath;
    private int $prepMinutes;
    private int $cookMinutes;
    private int $servings;
    private string $difficulty;
    private int $views;
    private ?DateTime $createdAt;
    private ?string $author;
    private ?string $category;
    private ?float $avgRating;
    private ?int $ratingCount;

    public function __construct(?int $id = null, ?int $userId = null, ?int $categoryId = null,
        string $title = '', string $description = '', ?string $imagePath = null,
        int $prepMinutes = 0, int $cookMinutes = 0, int $servings = 2,
        string $difficulty = 'easy', int $views = 0, ?DateTime $createdAt = null)
    {
        $this->id = $id;
        $this->userId = $userId;
        $this->categoryId = $categoryId;
        $this->title = $title;
        $this->description = $description;
        $this->imagePath = $imagePath;
        $this->prepMinutes = $prepMinutes;
        $this->cookMinutes = $cookMinutes;
        $this->servings = $servings;
        $this->difficulty = $difficulty;
        $this->views = $views;
        $this->createdAt = $createdAt;
    }

    public static function fromArray(array $data): Recipe
    {
        $recipe = new Recipe(
            isset($data['id']) ? (int)$data['id'] : null,
            isset($data['user_id']) ? (int)$data['user_id'] : null,
            isset($data['category_id']) ? (int)$data['category_id'] : null,
            $data['title'] ?? '',
            $data['description'] ?? '',
            $data['image_path'] ?? null,
            (int)($data['prep_minutes'] ?? 0),
            (int)($data['cook_minutes'] ?? 0),
            (int)($data['servings'] ?? 2),
            $data['difficulty'] ?? 'easy',
            (int)($data['views'] ?? 0),
            isset($data['created_at']) ? new DateTime($data['created_at']) : null
        );
        $recipe->author = $data['author'] ?? $data['username'] ?? null;
        $recipe->category = $data['category'] ?? null;
        $recipe->avgRating = isset($data['avg_rating']) ? (float)$data['avg_rating'] : null;
        $recipe->ratingCount = isset($data['rating_count']) ? (int)$data['rating_count'] : null;
        return $recipe;
    }

    public function getId(): ?int { return $this->id; }
    public function getUserId(): ?int { return $this->userId; }
    public function getCategoryId(): ?int { return $this->categoryId; }
    public function getTitle(): string { return $this->title; }
    public function getDescription(): string { return $this->description; }
    public function getImagePath(): ?string { return $this->imagePath; }
    public function getPrepMinutes(): int { return $this->prepMinutes; }
    public function getCookMinutes(): int { return $this->cookMinutes; }
    public function getTotalMinutes(): int { return $this->prepMinutes + $this->cookMinutes; }
    public function getServings(): int { return $this->servings; }
    public function getDifficulty(): string { return $this->difficulty; }
    public function getViews(): int { return $this->views; }
    public function getCreatedAt(): ?DateTime { return $this->createdAt; }
    public function getAuthor(): ?string { return $this->author; }
    public function getCategory(): ?string { return $this->category; }
    public function getAvgRating(): ?float { return $this->avgRating; }
    public function getRatingCount(): ?int { return $this->ratingCount; }
}
