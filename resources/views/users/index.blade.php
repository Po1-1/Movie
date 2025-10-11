@extends('layouts.template')

@section('title', 'Tim Kami')

@section('content')
    <h1 class="mb-4 text-center">Tim Kontributor</h1>
    <div class="row">
        @forelse($users as $user)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title">{{ $user->name }}</h5>
                        <p class="card-text text-muted">{{ $user->email }}</p>
                        <p class="card-text"><small>Bergabung pada: {{ $user->created_at->format('d F Y') }}</small></p>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center">Belum ada user terdaftar.</p>
        @endforelse
    </div>
@endsection