@extends('layouts.template')

@section('title', 'Tentang Kami - Movie Disc')

@section('content')

    <div class="p-5 mb-4 bg-light rounded-3 text-center shadow-sm">
        <div class="container-fluid py-5">
            <h1 class="display-5 fw-bold">Kisah di Balik Layar</h1>
            <p class="fs-4 col-md-10 mx-auto">Movie Disc bukan sekadar database film. Kami adalah komunitas, platform, dan surat cinta untuk dunia sinema yang tak lekang oleh waktu.</p>
        </div>
    </div>


    <div class="row align-items-md-stretch mb-4">
        <div class="col-md-6 mb-4 mb-md-0">
            <div class="h-100 p-5 text-white bg-dark rounded-3 d-flex flex-column justify-content-center">
                <h2>Misi Kami</h2>
                <p>Lahir dari hasrat murni terhadap seni perfilman, Movie Disc diciptakan untuk menjadi jembatan antara Anda dan cerita-cerita luar biasa dari seluruh dunia. Misi kami sederhana: menyediakan platform yang elegan, cepat, dan informatif bagi para pecinta film untuk menemukan, mendiskusikan, dan merayakan setiap karya sinematik.</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="h-100 p-5 bg-white border rounded-3 d-flex flex-column justify-content-center">
                <h2>Filosofi Kami</h2>
                <p>Kami percaya bahwa setiap film, besar atau kecil, memiliki kekuatan untuk menginspirasi, menghibur, dan mengubah perspektif. Oleh karena itu, kami berkomitmen untuk menyajikan setiap informasi dengan akurat dan antusiasme yang sama seperti yang Anda rasakan saat lampu bioskop mulai meredup.</p>
            </div>
        </div>
    </div>


    <div class="card shadow-sm mb-4">
        <div class="card-body p-5">
            <h2 class="card-title text-center mb-4">Dibangun dengan Teknologi Modern</h2>
            <p class="lead text-center text-muted mb-5">Untuk memberikan pengalaman terbaik, kami membangun Movie Disc di atas fondasi teknologi yang solid dan terpercaya. Website ini adalah portofolio yang menunjukkan penguasaan konsep pengembangan web modern.</p>
            <div class="row text-center g-4">
                <div class="col-md-4">
                    <div class="p-3 border bg-light rounded">
                        <h5><strong>Laravel Framework</strong></h5>
                        <p class="mb-0">Menggunakan arsitektur MVC yang elegan untuk memastikan kode yang bersih, terstruktur, dan mudah dikelola.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 border bg-light rounded">
                        <h5><strong>Database Handal</strong></h5>
                        <p class="mb-0">Memanfaatkan Migrations, Seeders, dan Factories untuk pengelolaan skema dan data yang konsisten.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 border bg-light rounded">
                        <h5><strong>Eloquent ORM</strong></h5>
                        <p class="mb-0">Berinteraksi dengan database secara intuitif, membuat manipulasi data menjadi sebuah kesenangan.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="text-center py-4">
        <h3 class="fw-light">Terima kasih telah berkunjung.</h3>
        <p class="lead text-muted">Sekarang, mari temukan film favorit Anda berikutnya.</p>
        <a href="{{ route('movies.index') }}" class="btn btn-primary btn-lg mt-3">Jelajahi Koleksi Film</a>
    </div>
@endsection
