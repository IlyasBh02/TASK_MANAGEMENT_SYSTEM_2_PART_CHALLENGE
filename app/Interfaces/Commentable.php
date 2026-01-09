<?php

namespace App\Interfaces;

interface Commentable
{
    public function addComment(int $userId, string $comment): void;

    public function getComments(): array;

    public function removeComment(int $commentId): void;
}
