{{-- 
Fungsi: Halaman utama yang menampilkan daftar film yang sedang tayang
        (Now Playing) dan film yang akan datang (Coming Soon).
        Menggunakan Blade templating engine bawaan Laravel.
--}}

@extends('layouts.app')

@section('content')
<div class="container">
    {{-- Bagian: Film Sedang Tayang --}}
    <h2 class="mb-4">🎬 Sedang Tayang</h2>
    <div class="row">
        @forelse($nowPlaying as $movie)
            <div class="col-md-3 mb-4">
                <div class="card h-100 shadow-sm">
                    {{-- Poster Film --}}
                    <img src="{{ $movie->poster ?? 'https://via.placeholder.com/300x450' }}" 
                         class="card-img-top" alt="{{ $movie->title }}" style="height: 300px; object-fit: cover;">
                    
                    <div class="card-body">
                        {{-- Judul Film --}}
                        <h5 class="card-title">{{ $movie->title }}</h5>
                        
                        {{-- Genre & Rating --}}
                        <p class="card-text">
                            <span class="badge bg-primary">{{ $movie->genre }}</span>
                            <span class="badge bg-warning text-dark">{{ $movie->rating }}</span>
                        </p>
                        
                        {{-- Durasi Film --}}
                        <p class="card-text text-muted">
                            <i class="bi bi-clock"></i> {{ $movie->duration }} menit
                        </p>
                        
                        {{-- Tombol Lihat Detail & Pesan Tiket --}}
                        <a href="{{ route('movies.show', $movie->id) }}" class="btn btn-primary w-100">
                            Lihat Jadwal & Pesan
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted">Belum ada film yang sedang tayang.</p>
            </div>
        @endforelse
    </div>

    {{-- Bagian: Film Akan Datang --}}
    <h2 class="mb-4 mt-5">📅 Akan Datang</h2>
    <div class="row">
        @forelse($comingSoon as $movie)
            <div class="col-md-3 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="{{ $movie->poster ?? 'https://via.placeholder.com/300x450' }}" 
                         class="card-img-top" alt="{{ $movie->title }}" style="height: 300px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title">{{ $movie->title }}</h5>
                        <p class="card-text">
                            <span class="badge bg-primary">{{ $movie->genre }}</span>
                        </p>
                        <p class="card-text text-muted">
                            Rilis: {{ $movie->release_date->format('d M Y') }}
                        </p>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted">Belum ada film yang akan datang.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection