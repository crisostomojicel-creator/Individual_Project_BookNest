<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Book;

class BookController extends Controller
{
    /**
     * GET /api/v1/books
     * Return all books.
     */
    public function index()
    {
        return Book::all();
    }
}