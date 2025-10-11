@extends('layouts.template')

@section('title', 'Daftar Film')

@section('content')
    <h1 class="mb-4 text-center">Jelajahi Film Kami</h1>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
        @forelse ($movies as $movie)
            <div class="col">
                <div class="card h-100 shadow-sm movie-card" data-bs-toggle="modal" data-bs-target="#movieDetailModal"
                    data-title="{{ $movie->title }}" data-director="{{ $movie->director }}"
                    data-release="{{ \Carbon\Carbon::parse($movie->release_date)->format('d F Y') }}"
                    data-description="{{ $movie->description }}" data-poster="{{ $movie->poster_url }}"
                    data-user="{{ $movie->user->name }}"> <img src="{{ $movie->poster_url }}" class="card-img-top"
                        alt="{{ $movie->title }}" style="height: 400px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title">{{ $movie->title }}</h5>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p class="text-center">Belum ada data film yang tersedia.</p>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-5">
        {{ $movies->links() }}
    </div>

    @include('movies.popups.modal')
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const movieDetailModal = document.getElementById('movieDetailModal');

            movieDetailModal.addEventListener('show.bs.modal', event => {
                const card = event.relatedTarget;
                const title = card.getAttribute('data-title');
                const director = card.getAttribute('data-director');
                const release = card.getAttribute('data-release');
                const description = card.getAttribute('data-description');
                const poster = card.getAttribute('data-poster');
                const user = card.getAttribute('data-user');

                const modalTitle = movieDetailModal.querySelector('#movieDetailModalLabel');
                const modalMovieTitle = movieDetailModal.querySelector('#modalMovieTitle');
                const modalDirector = movieDetailModal.querySelector('#modalDirector');
                const modalRelease = movieDetailModal.querySelector('#modalRelease');
                const modalDescription = movieDetailModal.querySelector('#modalDescription');
                const modalPoster = movieDetailModal.querySelector('#modalPoster');
                const modalUser = movieDetailModal.querySelector('#modalUser');

                modalTitle.textContent = title;
                modalMovieTitle.textContent = title;
                modalDirector.textContent = director;
                modalRelease.textContent = release;
                modalDescription.textContent = description;
                modalPoster.src = poster;
                modalUser.textContent = user;
            });
        });
    </script>
@endsection
