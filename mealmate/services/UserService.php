<?php

namespace Services;

use Repositories\UserRepositoryInterface;

class UserService
{
    private UserRepositoryInterface $users;

    public function __construct(UserRepositoryInterface $users)
    {
        $this->users = $users;
    }

    public function allUsers(): array
    {
        return $this->users->findAll();
    }

    public function setRole(int $id, string $role): bool
    {
        return $this->users->updateRole($id, $role === 'admin' ? 'admin' : 'user');
    }

    public function deleteUser(int $id): bool
    {
        return $this->users->delete($id);
    }
}
