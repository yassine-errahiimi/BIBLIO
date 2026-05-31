<?php

use App\Http\Controllers\FilterController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookController;

Route::view("/", "index")->name("index");
Route::view("/about", "about")->name("about");
Route::view("/contact", "contact")->name("contact");

Route::get("/books", FilterController::class)->name("books");

Route::resource("book", BookController::class);

Route::post("/book/{book}/send-email", [BookController::class, "sendEmail"])
    ->middleware("auth")
    ->name("book.sendEmail");

Route::view("/dashboard", "dashboard")
    ->middleware(["auth", "verified"])
    ->name("dashboard");

Route::middleware("auth")->group(function () {
    Route::get("/profile", [ProfileController::class, "edit"])->name(
        "profile.edit",
    );
    Route::patch("/profile", [ProfileController::class, "update"])->name(
        "profile.update",
    );
    Route::delete("/profile", [ProfileController::class, "destroy"])->name(
        "profile.destroy",
    );
});

// Language switch
Route::post("/language", function (Illuminate\Http\Request $request) {
    $locale = $request->input("locale");
    if (in_array($locale, ["en", "fr"])) {
        session()->put("locale", $locale);
    }
    return redirect()->back();
})->name("language.switch");

require __DIR__ . "/auth.php";
