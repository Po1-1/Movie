<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User; // <-- Tambahkan ini

class MovieFactory extends Factory
{
    public function definition(): array
    {
        return [
            // Pilih user secara acak untuk dijadikan "pemilik" film
            'user_id' => User::inRandomOrder()->first()->id,
            'title' => ucwords($this->faker->words(3, true)),
            'director' => $this->faker->name(),
            'release_date' => $this->faker->date(),
            'description' => $this->faker->paragraph(5),
            'poster_url' => 'https://picsum.photos/400/600?random=' . $this->faker->unique()->numberBetween(1, 1000),
        ];
    }
}