<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\V1\UserResource;
use App\Models\User;

class AuthorsController extends APIController
{
    /**
     * Display all users who have books.
     */
    public function index()
    {
        if ($this->include('books')) {
            return UserResource::collection(
                User::has('books')
                    ->with('books')
                    ->paginate(15)
            );
        }

        return UserResource::collection(
            User::has('books')->paginate(15)
        );
    }

    /**
     * Display a specific author.
     */
    public function show(User $author)
    {
        if ($this->include('books')) {
            return new UserResource($author->load('books'));
        }

        return new UserResource($author);
    }
}