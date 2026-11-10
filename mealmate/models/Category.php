<?php

namespace Models;

class Category
{
    private ?int $id;
    private string $name;

    public function __construct(?int $id, string $name)
    {
        $this->id = $id;
        $this->name = $name;
    }

    public static function fromArray(array $data): Category
    {
        return new Category(isset($data['id']) ? (int)$data['id'] : null, $data['name'] ?? '');
    }

    public function getId(): ?int { return $this->id; }
    public function getName(): string { return $this->name; }
}
