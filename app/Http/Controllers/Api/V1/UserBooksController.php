<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\BookFilter;
use App\Http\Resources\V1\BookResource;
use App\Models\Book;
use App\Models\User;

use App\Http\Requests\Api\V1\ReplaceBookRequest;
use App\Http\Requests\Api\V1\StoreBookRequest;
use App\Http\Requests\Api\V1\UpdateBookRequest;

class UserBooksController extends APIController
{
    /**
     * GET /api/v1/users/{user}/books
     */
    public function index(User $user, BookFilter $filters)
    {
        return BookResource::collection(
            Book::where('user_id', $user->id)
                ->filter($filters)
                ->paginate()
        );
    }

    /**
     * POST /api/v1/users/{user}/books
     */
    public function store(StoreBookRequest $request, User $user)
    {
        if ($this->isAble('store', Book::class)) {

            return new BookResource(
                Book::create($request->mappedAttributes())
            );
        }

        return $this->notAuthorized(
            'You are not authorized to create that resource.'
        );
    }

    /**
     * PUT /api/v1/users/{user}/books/{book}
     */
    public function replace(
        ReplaceBookRequest $request,
        User $user,
        Book $book
    ) {
        if ($this->isAble('replace', $book)) {

            $book->update($request->mappedAttributes());

            return new BookResource($book);
        }

        return $this->notAuthorized(
            'You are not authorized to replace that resource.'
        );
    }

    /**
     * PATCH /api/v1/users/{user}/books/{book}
     */
    public function update(
        UpdateBookRequest $request,
        User $user,
        Book $book
    ) {
        if ($this->isAble('update', $book)) {

            $book->update($request->mappedAttributes());

            return new BookResource($book);
        }

        return $this->notAuthorized(
            'You are not authorized to update that resource.'
        );
    }

    /**
     * DELETE /api/v1/users/{user}/books/{book}
     */
    public function destroy(User $user, Book $book)
    {
        if ($this->isAble('delete', $book)) {

            $book->delete();

            return $this->ok('Book successfully deleted.');
        }

        return $this->notAuthorized(
            'You are not authorized to delete that resource.'
        );
    }
}
