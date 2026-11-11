<?php

namespace Repositories;

interface ShoppingRepositoryInterface
{
    public function aggregatedItems(int $userId, string $weekStart): array;
    public function checkedKeys(int $userId, string $weekStart): array;
    public function setChecked(int $userId, string $weekStart, string $key): bool;
    public function unsetChecked(int $userId, string $weekStart, string $key): bool;
    public function customItems(int $userId, string $weekStart): array;
    public function addCustom(int $userId, string $weekStart, string $name): bool;
    public function deleteCustom(int $itemId, int $userId): bool;
    public function ownsCustom(int $itemId, int $userId, string $weekStart): bool;
    public function setCustomChecked(int $itemId, bool $checked): bool;
}
