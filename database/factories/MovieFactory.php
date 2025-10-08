<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class MovieFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => ucwords($this->faker->words(3, true)),
            'director' => $this->faker->name(),
            'release_date' => $this->faker->date(),
            'description' => $this->faker->paragraph(5),
            'poster_url' => 'https://picsum.photos/400/600?random=' . $this->faker->unique()->numberBetween(1, 1000),
        ];
    }
}