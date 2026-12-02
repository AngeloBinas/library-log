<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title'            => rtrim(fake()->unique()->sentence(rand(2, 4)), '.'),
            'author'           => fake()->name(),
            'isbn'             => fake()->unique()->isbn13(),
            'category'         => fake()->randomElement(['Fiction', 'Science', 'IT', 'History', 'Math', 'Literature']),
            'copies_available' => fake()->numberBetween(2, 6),
        ];
    }
}
