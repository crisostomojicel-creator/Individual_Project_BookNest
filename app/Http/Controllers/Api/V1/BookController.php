<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\BookFilter;
use App\Http\Requests\Api\V1\StoreBookRequest;
use App\Http\Requests\Api\V1\ReplaceBookRequest;
use App\Http\Requests\Api\V1\UpdateBookRequest;
use App\Http\Resources\V1\BookResource;
use App\Models\Book;

class BookController extends APIController
{
    public function index(BookFilter $filters)
    {
        $books = Book::filter($filters);

        if ($this->include('owner')) {
            $books->with('owner');
        }

        return BookResource::collection(
            $books->paginate(15)
        );
    }

    public function show(Book $book)
    {
        if ($this->include('owner')) {
            return new BookResource($book->load('owner'));
        }

        return new BookResource($book);
    }

    /**
     * Only managers can create books.
     */
    public function store(StoreBookRequest $request)
    {
        if (!$this->tokenCan('create')) {
            return $this->notAuthorized(
                'Only managers can create books.'
            );
        }

        $book = Book::create(
            $request->mappedAttributes()
        );

        return new BookResource($book);
    }

    /**
     * Managers can delete any book; users can delete their own.
     */
    public function destroy(Book $book)
    {
        if (
            !$this->tokenCan('delete') &&
            (
                !$this->tokenCan('delete-own') ||
                !$this->isAble('delete', $book)
            )
        ) {
            return $this->notAuthorized(
                'You are not authorized to delete this book.'
            );
        }

        $book->delete();

        return $this->ok('Book successfully deleted');
    }

    /**
     * PUT replaces the entire book.
     */
    public function replace(
        ReplaceBookRequest $request,
        Book $book
    ) {
        if (
            !$this->tokenCan('update') &&
            (
                !$this->tokenCan('update-own') ||
                !$this->isAble('update', $book)
            )
        ) {
            return $this->notAuthorized(
                'You are not authorized to update this book.'
            );
        }

        $book->update(
            $request->mappedAttributes()
        );

        return new BookResource($book);
    }

    /**
     * PATCH updates submitted fields.
     */
    public function update(
        UpdateBookRequest $request,
        Book $book
    ) {
        if (
            !$this->tokenCan('update') &&
            (
                !$this->tokenCan('update-own') ||
                !$this->isAble('update', $book)
            )
        ) {
            return $this->notAuthorized(
                'You are not authorized to update this book.'
            );
        }

        $book->update(
            $request->mappedAttributes()
        );

        return new BookResource($book);
    }
}