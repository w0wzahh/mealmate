<?php

namespace Repositories;

use Models\User;

interface UserRepositoryInterface
{
    public function insert(User $user): bool;
    public function findAll(): array;
    public function findById(int $id): ?User;
    public function findByIdentifier(string $identifier): ?User;
    public function existsByUsernameOrEmail(string $username, string $email): bool;
    public function updateRole(int $id, string $role): bool;
    public function delete(int $id): bool;
}
