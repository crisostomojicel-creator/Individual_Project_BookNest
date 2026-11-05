<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\V1\BookResource;
use App\Models\Book;

class BookController extends APIController
{
    public function index()
    {
        if ($this->include('owner')) {
            return BookResource::collection(
                Book::with('owner')->paginate(15)
            );
        }

        return BookResource::collection(Book::paginate(15));
    }

    public function show(Book $book)
    {
        if ($this->include('owner')) {
            return new BookResource($book->load('owner'));
        }

        return new BookResource($book);
    }
}