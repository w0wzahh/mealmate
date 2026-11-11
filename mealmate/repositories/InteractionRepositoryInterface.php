<?php

namespace Repositories;

interface InteractionRepositoryInterface
{
    public function upsertRating(int $userId, int $recipeId, int $stars): bool;
    public function myRating(int $userId, int $recipeId): ?int;
    public function ratingDistribution(int $recipeId): array;
    public function cookCount(int $recipeId): int;

    public function insertComment(int $recipeId, int $userId, string $body): bool;
    public function commentsOf(int $recipeId): array;
    public function commentOwner(int $commentId): ?int;
    public function deleteComment(int $commentId): bool;

    public function isFavorite(int $userId, int $recipeId): bool;
    public function addFavorite(int $userId, int $recipeId): bool;
    public function removeFavorite(int $userId, int $recipeId): bool;
    public function favoritesSavedCount(int $userId): int;
    public function favoritesReceivedCount(int $userId): int;

    public function isCooked(int $userId, int $recipeId): bool;
    public function addCook(int $userId, int $recipeId): bool;
    public function removeCook(int $userId, int $recipeId): bool;
    public function cookedCount(int $userId): int;

    public function findNote(int $userId, int $recipeId): ?array;
    public function upsertNote(int $userId, int $recipeId, string $note): bool;
    public function deleteNote(int $userId, int $recipeId): bool;

    public function commentsWritten(int $userId): int;
    public function avgRatingReceived(int $userId): ?float;
}
