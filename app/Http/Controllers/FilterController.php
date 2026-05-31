<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Type;

class FilterController extends Controller
{
    public function __invoke(): mixed
    {
        return view("books");
    }
}
