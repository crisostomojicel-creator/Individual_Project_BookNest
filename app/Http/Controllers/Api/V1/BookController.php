<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\BookResource;
use App\Models\Book;

class BookController extends Controller
{
    /**
     * GET /api/v1/books
     * Returns a paginated list of books (15 per page).
     */
    public function index()
    {
        return BookResource::collection(Book::paginate(15));
    }

    /**
     * GET /api/v1/books/{book}
     * Returns one book.
     */
    public function show(Book $book)
    {
        return new BookResource($book);
    }
}