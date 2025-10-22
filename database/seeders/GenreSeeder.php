<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Genre;

class GenreSeeder extends Seeder
{
    public function run(): void
    {
        Genre::create([
            'name' => 'Fiction',
            'slug' => 'fiction',
            'description' => 'Fictional books',
            'is_active' => true,
        ]);

        Genre::create([
            'name' => 'Science',
            'slug' => 'science',
            'description' => 'Science books',
            'is_active' => true,
        ]);
    }
}
