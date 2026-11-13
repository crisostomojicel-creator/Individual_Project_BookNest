<?php

namespace App\Policies\V1;

use App\Models\Book;
use App\Models\User;

class BookPolicy
{
    public function store(User $user): bool
    {
        return true;
    }

    public function replace(User $user, Book $book): bool
    {
        return $user->is_manager
            || (int) $user->id === (int) $book->user_id;
    }

    public function update(User $user, Book $book): bool
    {
        return $user->is_manager
            || (int) $user->id === (int) $book->user_id;
    }

    public function delete(User $user, Book $book): bool
    {
        return $user->is_manager
            || (int) $user->id === (int) $book->user_id;
    }
}
