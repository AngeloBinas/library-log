<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Database\Seeder;

class BorrowingSeeder extends Seeder
{
    public function run(): void
    {
        $books = Book::inRandomOrder()->get();

        // 4 returned, 3 currently borrowed, 3 overdue = 10 borrowings
        $plan = [
            ['returned', 4],
            ['active', 3],
            ['overdue', 3],
        ];

        $i = 0;
        foreach ($plan as [$state, $count]) {
            for ($n = 0; $n < $count; $n++) {
                $book = $books[$i++ % $books->count()];

                Borrowing::factory()->{$state}()->create(['book_id' => $book->id]);

                // unreturned items take a copy off the shelf
                if ($state !== 'returned') {
                    $book->decrement('copies_available');
                }
            }
        }
    }
}
