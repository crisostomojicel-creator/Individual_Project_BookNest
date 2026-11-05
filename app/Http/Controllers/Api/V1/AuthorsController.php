<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\UserResource;
use App\Models\User;

class AuthorsController extends Controller
{
    /**
     * Display all users who have books.
     */
    public function index()
    {
        return UserResource::collection(
            User::has('books')->paginate(15)
        );
    }

    /**
     * Display a specific author.
     */
    public function show(User $author)
    {
        return new UserResource($author);
    }
}