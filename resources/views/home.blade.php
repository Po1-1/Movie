
@extends('layouts.template')

@section('title', 'Selamat Datang di Movie Disc')

@section('content')
    {{-- Hero Section with Gradient --}}
    <div class="p-5 mb-5 text-center bg-dark text-white rounded-3 shadow-lg"
        style="background: linear-gradient(45deg, #141e30, #243b55);">
        <div class="container-fluid py-5">
            <h1 class="display-4 fw-bold">🎬 Movie Disc</h1>
            <p class="fs-4 col-md-8 mx-auto">Gerbang Anda menuju dunia sinematik tanpa batas. Temukan, jelajahi, dan
                bagikan kecintaan Anda pada film.</p>
            <a href="{{ route('movies.index') }}" class="btn btn-primary btn-lg mt-3" type="button">Mulai Menjelajah</a>
        </div>
    </div>

    {{-- About Us Section --}}
    <div class="container py-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <h2 class="display-5 fw-bold lh-1 mb-3">Tentang Movie Disc</h2>
                <p class="lead">
                    Movie Disc lahir dari hasrat murni terhadap seni perfilman. Kami adalah platform yang didedikasikan
                    untuk para pecinta film, menyediakan katalog yang kaya dan terus berkembang.
                </p>
                <p>
                    Misi kami adalah menciptakan ruang di mana setiap orang dapat menemukan film favorit baru mereka,
                    membaca informasi mendalam, dan menjadi bagian dari komunitas yang menghargai cerita hebat.
                </p>
            </div>
            <div class="col-lg-5 text-center">
                {{-- Icon Block instead of image --}}
                <div class="d-flex justify-content-center align-items-center bg-light rounded-3 shadow-sm p-5" style="min-height: 300px;">
                    {{-- Bootstrap Icon: Film --}}
                    <svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" fill="currentColor" class="bi bi-film text-secondary" viewBox="0 0 16 16">
                        <path d="M0 1a1 1 0 0 1 1-1h14a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1H1a1 1 0 0 1-1-1V1zm4 0v6h8V1H4zm8 8H4v6h8V9zM1 1v2h2V1H1zm2 3H1v2h2V4zM1 7v2h2V7H1zm2 3H1v2h2v-2zm-2 3v2h2v-2H1zM15 1h-2v2h2V1zm-2 3v2h2V4h-2zm2 3h-2v2h2V7zm-2 3v2h2v-2h-2zm2 3h-2v2h2v-2z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Features Section --}}
    <div class="bg-light py-5">
        <div class="container">
            <h2 class="text-center mb-5 display-5">Fitur Unggulan Kami</h2>
            <div class="row text-center g-4">
                <div class="col-lg-4">
                    <div class="p-4">
                        <h3 class="fw-bold">Koleksi Luas</h3>
                        <p>Jelajahi ribuan film dari berbagai genre, mulai dari film klasik abadi hingga blockbuster
                            terbaru.</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="p-4">
                        <h3 class="fw-bold">Informasi Detail</h3>
                        <p>Dapatkan semua detail yang Anda butuhkan: sinopsis, sutradara, tanggal rilis, dan banyak lagi.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="p-4">
                        <h3 class="fw-bold">Dibuat dengan Laravel</h3>
                        <p>Dibangun di atas framework PHP modern yang andal, memastikan pengalaman yang cepat dan aman.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Final Call to Action --}}
    <div class="container py-5 text-center">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h2 class="fw-bold">Siap untuk Memulai?</h2>
                <p class="lead mb-4">Petualangan sinematik Anda hanya selangkah lagi. Klik tombol di bawah untuk melihat
                    koleksi lengkap kami.</p>
                <a href="{{ route('movies.index') }}" class="btn btn-primary btn-lg">Lihat Semua Film</a>
            </div>
        </div>
    </div>
@endsection
