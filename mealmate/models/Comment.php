<?php

namespace Models;

use DateTime;

class Comment
{
    private ?int $id;
    private int $recipeId;
    private int $userId;
    private string $body;
    private ?DateTime $createdAt;
    private ?string $username;

    public function __construct(?int $id, int $recipeId, int $userId, string $body, ?DateTime $createdAt = null)
    {
        $this->id = $id;
        $this->recipeId = $recipeId;
        $this->userId = $userId;
        $this->body = $body;
        $this->createdAt = $createdAt;
    }

    public static function fromArray(array $data): Comment
    {
        $comment = new Comment(
            isset($data['id']) ? (int)$data['id'] : null,
            (int)($data['recipe_id'] ?? 0),
            (int)($data['user_id'] ?? 0),
            $data['body'] ?? '',
            isset($data['created_at']) ? new DateTime($data['created_at']) : null
        );
        $comment->username = $data['username'] ?? null;
        return $comment;
    }

    public function getId(): ?int { return $this->id; }
    public function getRecipeId(): int { return $this->recipeId; }
    public function getUserId(): int { return $this->userId; }
    public function getBody(): string { return $this->body; }
    public function getCreatedAt(): ?DateTime { return $this->createdAt; }
    public function getUsername(): ?string { return $this->username; }
}
