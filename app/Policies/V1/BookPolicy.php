<?php

namespace App\Policies\V1;

use App\Models\Book;
use App\Models\User;

class BookPolicy
{
    /**
     * Only the owner may update the book.
     */
    public function update(User $user, Book $book): bool
    {
        return $user->id === $book->user_id;
    }
}