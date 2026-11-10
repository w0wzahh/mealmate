<?php

namespace Models;

class ShoppingItem
{
    private ?int $id;
    private int $userId;
    private string $weekStart;
    private string $name;
    private bool $checked;

    public function __construct(?int $id, int $userId, string $weekStart, string $name, bool $checked = false)
    {
        $this->id = $id;
        $this->userId = $userId;
        $this->weekStart = $weekStart;
        $this->name = $name;
        $this->checked = $checked;
    }

    public static function fromArray(array $data): ShoppingItem
    {
        return new ShoppingItem(
            isset($data['id']) ? (int)$data['id'] : null,
            (int)($data['user_id'] ?? 0),
            $data['week_start'] ?? '',
            $data['name'] ?? '',
            (bool)($data['checked'] ?? false)
        );
    }

    public function getId(): ?int { return $this->id; }
    public function getUserId(): int { return $this->userId; }
    public function getWeekStart(): string { return $this->weekStart; }
    public function getName(): string { return $this->name; }
    public function isChecked(): bool { return $this->checked; }
}
