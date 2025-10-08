<?php

namespace Database\Seeders;

use App\Models\Movie;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MovieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hapus data lama untuk menghindari duplikat jika seeder dijalankan lagi
        Movie::truncate();

        // Buat 150 data movie menggunakan factory
        Movie::factory()->count(150)->create();
    }
}