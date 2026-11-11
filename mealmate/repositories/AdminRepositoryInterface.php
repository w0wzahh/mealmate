<?php

namespace Repositories;

interface AdminRepositoryInterface
{
    public function tableCounts(): array;
    public function latestUsers(int $limit): array;
    public function latestRecipes(int $limit): array;
    public function latestComments(int $limit): array;
}
