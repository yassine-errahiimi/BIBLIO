<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use App\Mail\BookDetailsMail;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = Book::all();
        return view("book.index", compact("books"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("book.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "designation" => "required|string|max:255",
            "type" => "required|string|max:255",
            "langue" => "required|string|max:255",
            "editeur" => "required|string|max:255",
            "auteur" => "required|string|max:255",
            "categorie" => "required|string|max:255",
            "prix" => "required|numeric",
            "description" => "required|string",
            "cover" => "nullable|file|image|mimes:jpeg,png,jpg,svg|max:2048",
        ]);

        if ($request->hasFile("cover")) {
            $coverName =
                time() . "_" . $request->file("cover")->getClientOriginalName();
            $request->file("cover")->move(public_path("covers"), $coverName);
        } else {
            $coverName = "no_cover.jpg";
        }

        $book = Book::create([
            "designation" => $request->designation,
            "type" => $request->type,
            "langue" => $request->langue,
            "editeur" => $request->editeur,
            "auteur" => $request->auteur,
            "prix" => $request->prix,
            "category_id" => $request->categorie,
            "description" => $request->description,
            "cover" => $coverName,
        ]);

        Log::info("new book was created", ["id" => $book->id]);

        return redirect()
            ->route("book.index")
            ->with("success", "$book->designation created successfully.");
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        return view("book.show", compact("book"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Book $book)
    {
        return view("book.edit", compact("book"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book)
    {
        $request->validate([
            "designation" => "required|string|max:255",
            "type" => "required|string|max:255",
            "langue" => "required|string|max:255",
            "editeur" => "required|string|max:255",
            "auteur" => "required|string|max:255",
            "categorie" => "required|string|max:255",
            "prix" => "required|numeric",
            "description" => "required|string",
            "cover" => "nullable|file|image|mimes:jpeg,png,jpg,svg|max:2048",
        ]);

        if ($request->hasFile("cover")) {
            if ($book->cover !== "no_cover.jpg") {
                unlink(public_path("covers/") . $book->cover);
            }
            $coverName =
                time() . "_" . $request->file("cover")->getClientOriginalName();
            $request->file("cover")->move(public_path("covers"), $coverName);
        } else {
            $coverName = $book->cover;
        }

        $book->update([
            "designation" => $request->designation,
            "type" => $request->type,
            "langue" => $request->langue,
            "editeur" => $request->editeur,
            "auteur" => $request->auteur,
            "category_id" => $request->categorie,
            "prix" => $request->prix,
            "description" => $request->description,
            "cover" => $coverName,
        ]);
        
        Log::info("a book was updated", ["id" => $book->id]);

        return redirect()
            ->route("book.index")
            ->with("success", "$book->designation updated successfully.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        if ($book->cover !== "no_cover.jpg") {
            unlink(public_path("covers/") . $book->cover);
        }
        $book->delete();

        Log::info("a book was deleted", ["id" => $book->id]);

        return redirect()
            ->back()
            ->with("success", "$book->designation deleted successfully.");
    }

    /**
     * Send book details via email.
     */
    public function sendEmail(Book $book)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->with('error', __('messages.email_error'));
        }

        Mail::to($user->email)->send(new BookDetailsMail($book));

        return redirect()->back()->with('success', __('messages.email_sent'));
    }
}
