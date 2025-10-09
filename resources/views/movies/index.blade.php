@extends('layouts.app')

@section('title', 'Daftar Film Terbaru')

@section('content')
    <h1 class="mb-4 text-center">Film Populer</h1>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
        @forelse ($movies as $movie)
            <div class="col">
                <div class="card h-100 shadow-sm movie-card" data-bs-toggle="modal" data-bs-target="#movieDetailModal"
                    data-title="{{ $movie->title }}" data-director="{{ $movie->director }}"
                    data-release="{{ \Carbon\Carbon::parse($movie->release_date)->format('d F Y') }}"
                    data-description="{{ $movie->description }}" data-poster="{{ $movie->poster_url }}">
                    <img src="{{ $movie->poster_url }}" class="card-img-top" alt="{{ $movie->title }}"
                        style="height: 400px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title">{{ $movie->title }}</h5>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p class="text-center">Belum ada data film.</p>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-5">
        {{ $movies->links() }}
    </div>

    @include('movies.partials.modal')
@endsection

@section('scripts')
    <script>
        const movieDetailModal = document.getElementById('movieDetailModal');
        movieDetailModal.addEventListener('show.bs.modal', event => {
            const card = event.relatedTarget;
            const title = card.getAttribute('data-title');
            const director = card.getAttribute('data-director');
            const release = card.getAttribute('data-release');
            const description = card.getAttribute('data-description');
            const poster = card.getAttribute('data-poster');

            movieDetailModal.querySelector('#modalMovieTitle').textContent = title;
            movieDetailModal.querySelector('#modalDirector').textContent = director;
            movieDetailModal.querySelector('#modalRelease').textContent = release;
            movieDetailModal.querySelector('#modalDescription').textContent = description;
            movieDetailModal.querySelector('#modalPoster').src = poster;
            movieDetailModal.querySelector('#movieDetailModalLabel').textContent = title;
        });
    </script>


<div>
    <div>
        <div>
            <div>
                <div>
                    <div>
                        <div>
                            <img id="modalPoster" src="" alt="Poster Film" class="img-fluid mb-3" style="max-height: 400px; object-fit: cover;">
                        </div>
                        <div>
                            <h5 id="modalMovieTitle"></h5>
                            <p><strong>Sutradara:</strong> <span id="modalDirector"></span></p>
                            <p><strong>Tanggal Rilis:</strong> <span id="modalRelease"></span></p>
                            <p id="modalDescription"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>












@endsection
