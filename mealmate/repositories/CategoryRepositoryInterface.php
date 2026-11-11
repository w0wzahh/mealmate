<?php

namespace Repositories;

use Models\Category;

interface CategoryRepositoryInterface
{
    public function insert(Category $category): bool;
    public function findAll(): array;
    public function findAllWithCounts(): array;
    public function update(Category $category): bool;
    public function delete(int $id): bool;
}
