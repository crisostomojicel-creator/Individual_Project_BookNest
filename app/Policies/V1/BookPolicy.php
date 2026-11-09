<?php

namespace App\Policies\V1;

use App\Models\Book;
use App\Models\User;

class BookPolicy
{
    /**
     * Managers can update any book.
     * Regular users can update only their own books.
     */
    public function update(User $user, Book $book): bool
    {
        if ($user->is_manager) {
            return true;
        }

        return $user->id === $book->user_id;
    }

    /**
     * Managers can delete any book.
     * Regular users can delete only their own books.
     */
    public function delete(User $user, Book $book): bool
    {
        if ($user->is_manager) {
            return true;
        }

        return $user->id === $book->user_id;
    }
}