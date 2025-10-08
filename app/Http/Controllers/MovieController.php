<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    /**
     * Menampilkan daftar semua film dengan paginasi.
     */
    public function index()
    {
        // Ambil semua data film, diurutkan berdasarkan tanggal rilis terbaru
        // dan tampilkan 12 film per halaman
        $movies = Movie::orderBy('release_date', 'desc')->paginate(12);

        // Kirim data ke view 'movies.index'
        return view('movies.index', ['movies' => $movies]);
    }
}