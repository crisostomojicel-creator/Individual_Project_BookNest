<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\BookFilter;
use App\Http\Resources\V1\BookResource;
use App\Models\Book;
use App\Models\User;

class UserBooksController extends APIController
{
    public function index(User $user, BookFilter $filters)
    {
        return BookResource::collection(
            Book::where('user_id', $user->id)
                ->filter($filters)
                ->paginate()
        );
    }
}
