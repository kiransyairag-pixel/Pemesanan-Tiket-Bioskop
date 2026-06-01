{{--
Fungsi: Halaman detail film yang menampilkan informasi lengkap film
        beserta jadwal tayang di berbagai bioskop. User bisa memilih
        jadwal dan langsung menuju halaman pemesanan tiket.
--}}

@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        {{-- Kolom Kiri: Poster Film --}}
        <div class="col-md-4">
            <img src="{{ $movie->poster ?? 'https://via.placeholder.com/400x600' }}" 
                 class="img-fluid rounded shadow" alt="{{ $movie->title }}">
        </div>

        {{-- Kolom Kanan: Info Film & Jadwal --}}
        <div class="col-md-8">
            <h1>{{ $movie->title }}</h1>
            
            {{-- Info dasar film --}}
            <div class="mb-3">
                <span class="badge bg-primary fs-6 me-2">{{ $movie->genre }}</span>
                <span class="badge bg-warning text-dark fs-6 me-2">{{ $movie->rating }}</span>
                <span class="badge bg-secondary fs-6">{{ $movie->duration }} menit</span>
            </div>

            {{-- Sinopsis --}}
            <h5>Sinopsis</h5>
            <p class="text-muted">{{ $movie->synopsis }}</p>

            <hr>

            {{-- Daftar Jadwal Tayang --}}
            <h4 class="mb-3">🎟️ Jadwal Tayang</h4>
            
            @forelse($screenings as $screening)
                <div class="card mb-3 border-primary">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                {{-- Nama Bioskop & Studio --}}
                                <h5 class="card-title mb-1">{{ $screening->cinema->name }}</h5>
                                <p class="text-muted mb-1">
                                    <i class="bi bi-geo-alt"></i> {{ $screening->cinema->address }}
                                </p>
                                <p class="mb-0">
                                    <span class="badge bg-info">Studio {{ $screening->studio_name }}</span>
                                </p>
                            </div>
                            <div class="col-md-3 text-center">
                                {{-- Waktu Tayang --}}
                                <h5 class="text-primary mb-0">
                                    {{ $screening->show_time->format('H:i') }}
                                </h5>
                                <small class="text-muted">
                                    {{ $screening->show_time->format('d M Y') }}
                                </small>
                            </div>
                            <div class="col-md-3 text-end">
                                {{-- Harga & Kursi Tersedia --}}
                                <h5 class="text-success mb-1">
                                    Rp {{ number_format($screening->ticket_price, 0, ',', '.') }}
                                </h5>
                                <small class="text-muted">
                                    {{ $screening->available_seats }} kursi tersedia
                                </small>
                                <br>
                                {{-- Tombol Pesan --}}
                                @auth
                                    <a href="{{ route('bookings.create', $screening->id) }}" 
                                       class="btn btn-primary btn-sm mt-2">
                                        Pesan Tiket
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm mt-2">
                                        Login untuk Pesan
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="alert alert-info">
                    Belum ada jadwal tayang untuk film ini.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection