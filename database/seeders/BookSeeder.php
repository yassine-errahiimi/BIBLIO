<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tags = \App\Models\Tag::all();
        \App\Models\Book::factory()->count(20)->create()->each(function ($book) use ($tags) {
            $book->tags()->attach($tags->random(rand(1, 3))->pluck('id'));
        });
    }
}
