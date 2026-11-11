<?php

namespace Repositories;

use Database\Database;
use Models\User;
use PDO;

class UserRepository implements UserRepositoryInterface
{
    public function insert(User $user): bool
    {
        $query = "INSERT INTO users (username, email, password_hash, role)
                  VALUES (:username, :email, :password_hash, :role)";
        $params = [
            ':username' => $user->getUsername(),
            ':email' => $user->getEmail(),
            ':password_hash' => $user->getPasswordHash(),
            ':role' => $user->getRole(),
        ];
        return Database::executeQuery($query, $params)->rowCount() > 0;
    }

    public function findAll(): array
    {
        $query = "SELECT u.*, (SELECT COUNT(*) FROM recipes r WHERE r.user_id = u.id) AS recipe_count
                  FROM users u ORDER BY u.created_at DESC";
        return Database::executeQuery($query)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): ?User
    {
        $query = "SELECT id, username, email, role, password_hash, created_at
                  FROM users WHERE id = :id";
        $row = Database::executeQuery($query, [':id' => $id])->fetch(PDO::FETCH_ASSOC);
        return $row ? User::fromArray($row) : null;
    }

    public function findByIdentifier(string $identifier): ?User
    {
        $query = "SELECT id, username, email, role, password_hash, created_at
                  FROM users WHERE username = :u OR email = :e";
        $row = Database::executeQuery($query, [':u' => $identifier, ':e' => $identifier])
            ->fetch(PDO::FETCH_ASSOC);
        return $row ? User::fromArray($row) : null;
    }

    public function existsByUsernameOrEmail(string $username, string $email): bool
    {
        $query = "SELECT COUNT(*) FROM users WHERE username = :username OR email = :email";
        return (int)Database::executeQuery($query, [':username' => $username, ':email' => $email])
            ->fetchColumn() > 0;
    }

    public function updateRole(int $id, string $role): bool
    {
        $query = "UPDATE users SET role = :role WHERE id = :id";
        return Database::executeQuery($query, [':role' => $role, ':id' => $id])->rowCount() >= 0;
    }

    public function delete(int $id): bool
    {
        $query = "DELETE FROM users WHERE id = :id";
        return Database::executeQuery($query, [':id' => $id])->rowCount() > 0;
    }
}
