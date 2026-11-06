<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\AuthorFilter;
use App\Http\Resources\V1\UserResource;
use App\Models\User;

class AuthorsController extends APIController
{
    public function index(AuthorFilter $filters)
    {
        $authors = User::filter($filters);

        return UserResource::collection(
            $authors->paginate(15)
        );
    }

    public function show(User $author)
    {
        if ($this->include('books')) {
            return new UserResource($author->load('books'));
        }

        return new UserResource($author);
    }
}