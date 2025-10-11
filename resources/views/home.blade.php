@extends('layouts.template')

@section('title', 'Selamat Datang di Movie Disc')

@section('content')
    <div class="p-5 mb-4 bg-light rounded-3 text-center">
        <div class="container-fluid py-5">
            <h1 class="display-5 fw-bold">🎬 Selamat Datang di Movie Disc</h1>
            <p class="fs-4">Platform Anda untuk menemukan, menjelajahi, dan mendiskusikan film-film dari seluruh dunia. Dibuat dengan cinta menggunakan Laravel.</p>
            <a href="{{ route('movies.index') }}" class="btn btn-primary btn-lg" type="button">Lihat Semua Film</a>
        </div>
    </div>
@endsection