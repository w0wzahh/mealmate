<?php

namespace Services;

use Repositories\AdminRepositoryInterface;
use Repositories\InteractionRepositoryInterface;

class AdminService
{
    private AdminRepositoryInterface $admin;
    private InteractionRepositoryInterface $interactions;

    public function __construct(AdminRepositoryInterface $admin,
                                InteractionRepositoryInterface $interactions)
    {
        $this->admin = $admin;
        $this->interactions = $interactions;
    }

    public function dashboard(): array
    {
        return [
            'counts'   => $this->admin->tableCounts(),
            'users'    => $this->admin->latestUsers(5),
            'recipes'  => $this->admin->latestRecipes(5),
        ];
    }

    public function latestComments(int $limit = 100): array
    {
        return $this->admin->latestComments($limit);
    }

    public function deleteComment(int $id): bool
    {
        return $this->interactions->deleteComment($id);
    }
}
