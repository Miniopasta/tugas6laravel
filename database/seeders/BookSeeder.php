<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        Book::create([
            'title' => 'Harry Potter and the Sorcerer\'s Stone',
            'description' => 'Fantasy novel',
            'published_year' => 1997,
            'genre_id' => 1,
            'author_id' => 1,
        ]);

        Book::create([
            'title' => 'A Brief History of Time',
            'description' => 'Popular-science book',
            'published_year' => 1988,
            'genre_id' => 2,
            'author_id' => 2,
        ]);
    }
}
