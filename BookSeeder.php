<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        Book::create(['title' => 'The Alchemist', 'author' => 'Paulo Coelho', 'year' => 1988]);
        Book::create(['title' => '1984', 'author' => 'George Orwell', 'year' => 1949]);
        Book::create(['title' => 'Clean Code', 'author' => 'Robert C. Martin', 'year' => 2008]);

        Book::create([
        'title' => 'The Alchemist',
        'author' => 'Paulo Coelho',
        'description' => 'A journey of self-discovery.',
        'price' => 299.99
         ]);

        Book::create([
            'title' => 'Atomic Habits',
            'author' => 'James Clear',
            'description' => 'A book about building good habits.',
            'price' => 499.00
        ]);
    }
}

