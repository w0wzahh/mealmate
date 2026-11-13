<?php

namespace Services;

use Repositories\InteractionRepositoryInterface;
use Repositories\RecipeRepositoryInterface;

class InteractionService
{
    private InteractionRepositoryInterface $interactions;
    private RecipeRepositoryInterface $recipes;

    public function __construct(InteractionRepositoryInterface $interactions,
                                RecipeRepositoryInterface $recipes)
    {
        $this->interactions = $interactions;
        $this->recipes = $recipes;
    }

    public function rate(int $userId, int $recipeId, int $stars): bool
    {
        if ($stars < 1 || $stars > 5 || !$this->recipes->exists($recipeId)) {
            return false;
        }
        return $this->interactions->upsertRating($userId, $recipeId, $stars);
    }

    public function addComment(int $userId, int $recipeId, string $body): bool
    {
        $body = trim($body);
        if ($body === '' || mb_strlen($body) > 2000 || !$this->recipes->exists($recipeId)) {
            return false;
        }
        return $this->interactions->insertComment($recipeId, $userId, $body);
    }

    public function deleteComment(int $commentId, array $user): bool
    {
        $owner = $this->interactions->commentOwner($commentId);
        if ($owner === null) {
            return false;
        }
        if ($owner !== (int)$user['id'] && ($user['role'] ?? '') !== 'admin') {
            return false;
        }
        return $this->interactions->deleteComment($commentId);
    }

    public function toggleFavorite(int $userId, int $recipeId): ?bool
    {
        if (!$this->recipes->exists($recipeId)) {
            return null;
        }
        if ($this->interactions->isFavorite($userId, $recipeId)) {
            $this->interactions->removeFavorite($userId, $recipeId);
            return false;
        }
        $this->interactions->addFavorite($userId, $recipeId);
        return true;
    }

    public function toggleCooked(int $userId, int $recipeId): ?bool
    {
        if (!$this->recipes->exists($recipeId)) {
            return null;
        }
        if ($this->interactions->isCooked($userId, $recipeId)) {
            $this->interactions->removeCook($userId, $recipeId);
            return false;
        }
        $this->interactions->addCook($userId, $recipeId);
        return true;
    }

    public function saveNote(int $userId, int $recipeId, string $note): string
    {
        $note = trim($note);
        if (mb_strlen($note) > 3000) {
            return 'too_long';
        }
        if ($note === '') {
            $this->interactions->deleteNote($userId, $recipeId);
            return 'cleared';
        }
        $this->interactions->upsertNote($userId, $recipeId, $note);
        return 'saved';
    }

    public function detailFor(int $recipeId, ?int $userId): array
    {
        $dist = $this->interactions->ratingDistribution($recipeId);
        $out = [
            'comments'   => $this->interactions->commentsOf($recipeId),
            'cook_count' => $this->interactions->cookCount($recipeId),
            'dist'       => $dist,
            'rating_total' => array_sum($dist),
            'my_rating'  => null,
            'is_fav'     => false,
            'is_cooked'  => false,
            'note'       => '',
            'note_updated' => null,
        ];
        if ($userId) {
            $out['my_rating'] = $this->interactions->myRating($userId, $recipeId);
            $out['is_fav'] = $this->interactions->isFavorite($userId, $recipeId);
            $out['is_cooked'] = $this->interactions->isCooked($userId, $recipeId);
            $noteRow = $this->interactions->findNote($userId, $recipeId);
            $out['note'] = $noteRow['note'] ?? '';
            $out['note_updated'] = $noteRow['updated_at'] ?? null;
        }
        return $out;
    }

    public function commentsOf(int $recipeId): array
    {
        return $this->interactions->commentsOf($recipeId);
    }

    public function profileStats(int $userId): array
    {
        return [
            'fav_saved'    => $this->interactions->favoritesSavedCount($userId),
            'fav_received' => $this->interactions->favoritesReceivedCount($userId),
            'comments'     => $this->interactions->commentsWritten($userId),
            'cooked'       => $this->interactions->cookedCount($userId),
            'avg_received' => $this->interactions->avgRatingReceived($userId),
        ];
    }
}
