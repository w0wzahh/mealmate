<?php

namespace Models;

use DateTime;

class User
{
    private ?int $id;
    private string $username;
    private string $email;
    private string $role;
    private ?string $passwordHash;
    private ?DateTime $createdAt;

    public function __construct(?int $id, string $username, string $email, string $role = 'user', ?string $passwordHash = null, ?DateTime $createdAt = null)
    {
        $this->id = $id;
        $this->username = $username;
        $this->email = $email;
        $this->role = $role;
        $this->passwordHash = $passwordHash;
        $this->createdAt = $createdAt;
    }

    public static function fromArray(array $data): User
    {
        return new User(
            isset($data['id']) ? (int)$data['id'] : null,
            $data['username'] ?? '',
            $data['email'] ?? '',
            $data['role'] ?? 'user',
            $data['password_hash'] ?? null,
            isset($data['created_at']) ? new DateTime($data['created_at']) : null
        );
    }

    public function getId(): ?int { return $this->id; }
    public function getUsername(): string { return $this->username; }
    public function getEmail(): string { return $this->email; }
    public function getRole(): string { return $this->role; }
    public function getPasswordHash(): ?string { return $this->passwordHash; }
    public function getCreatedAt(): ?DateTime { return $this->createdAt; }
}
