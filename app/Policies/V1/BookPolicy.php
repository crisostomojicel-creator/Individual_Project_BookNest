<?php

namespace App\Policies\V1;

use App\Models\Book;
use App\Models\User;

class BookPolicy
{
    public function store(User $user): bool
    {
        return $user->is_manager || $user->tokenCan('create-own');
    }

    public function replace(User $user, Book $book): bool
    {
        if ($user->is_manager) {
            return true;
        }

        return (int) $user->id === (int) $book->user_id;
    }

    public function update(User $user, Book $book): bool
    {
        if ($user->is_manager) {
            return true;
        }

        return (int) $user->id === (int) $book->user_id;
    }

    public function delete(User $user, Book $book): bool
    {
        if ($user->is_manager) {
            return true;
        }

        return (int) $user->id === (int) $book->user_id;
    }
}
