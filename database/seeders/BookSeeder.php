<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            ['Noli Me Tangere', 'José Rizal', 'Fiction'],
            ['El Filibusterismo', 'José Rizal', 'Fiction'],
            ['Harry Potter and the Sorcerer\'s Stone', 'J.K. Rowling', 'Fiction'],
            ['The Hobbit', 'J.R.R. Tolkien', 'Fiction'],
            ['A Brief History of Time', 'Stephen Hawking', 'Science'],
            ['Cosmos', 'Carl Sagan', 'Science'],
            ['The Selfish Gene', 'Richard Dawkins', 'Science'],
            ['Clean Code', 'Robert C. Martin', 'IT'],
            ['The Pragmatic Programmer', 'Andrew Hunt', 'IT'],
            ['Introduction to Algorithms', 'Thomas H. Cormen', 'IT'],
            ['Eloquent JavaScript', 'Marijn Haverbeke', 'IT'],
            ['Sapiens', 'Yuval Noah Harari', 'History'],
            ['Guns, Germs, and Steel', 'Jared Diamond', 'History'],
            ['Calculus: Early Transcendentals', 'James Stewart', 'Math'],
            ['The Art of Problem Solving', 'Richard Rusczyk', 'Math'],
        ];

        foreach ($books as [$title, $author, $category]) {
            Book::factory()->create([
                'title' => $title,
                'author' => $author,
                'category' => $category,
            ]);
        }
    }
}
