<?php

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

class BorrowingFactory extends Factory
{
    public function definition(): array
    {
        $borrowedAt = now()->subDays(fake()->numberBetween(1, 20));

        return [
            'book_id'            => Book::factory(),
            'borrower_name'      => fake()->name(),
            'borrower_id_number' => fake()->numerify('20##-####'),
            'borrowed_at'        => $borrowedAt->toDateString(),
            'due_date'           => $borrowedAt->copy()->addDays(14)->toDateString(),
            'returned_at'        => null,
        ];
    }

    public function returned(): static
    {
        return $this->state(fn (array $a) => [
            'returned_at' => now()->subDays(fake()->numberBetween(0, 3))->toDateString(),
        ]);
    }

    public function overdue(): static
    {
        return $this->state(fn (array $a) => [
            'borrowed_at' => now()->subDays(25)->toDateString(),
            'due_date'    => now()->subDays(fake()->numberBetween(1, 10))->toDateString(),
            'returned_at' => null,
        ]);
    }

    public function active(): static
    {
        return $this->state(fn (array $a) => [
            'borrowed_at' => now()->subDays(3)->toDateString(),
            'due_date'    => now()->addDays(fake()->numberBetween(3, 14))->toDateString(),
            'returned_at' => null,
        ]);
    }
}
