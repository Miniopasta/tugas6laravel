<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Author;

class AuthorSeeder extends Seeder
{
    public function run(): void
    {
        Author::create([
            'name' => 'J.K. Rowling',
            'bio' => 'Author of Harry Potter series',
        ]);

        Author::create([
            'name' => 'Stephen Hawking',
            'bio' => 'Author of A Brief History of Time',
        ]);
    }
}
