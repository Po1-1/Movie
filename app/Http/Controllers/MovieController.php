<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    public function index()
{
    // ambil data film berdasar releas date
    $movies = Movie::with('user')->orderBy('release_date', 'desc')->paginate(12);
    return view('movies.index', ['movies' => $movies]);
}
}