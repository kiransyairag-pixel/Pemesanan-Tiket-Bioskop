{{--
Fungsi: Halaman daftar semua pemesanan milik user yang sedang login.
        Menampilkan ringkasan setiap pemesanan dengan status warna
        yang berbeda (hijau=Paid, kuning=Pending, merah=Cancelled).
--}}

@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">📋 Riwayat Pemesanan gua</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        @forelse($bookings as $booking)
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h5 class="card-title">{{ $booking->screening->movie->title }}</h5>
                                <p class="text-muted mb-1">
                                    <i class="bi bi-geo-alt"></i> {{ $booking->screening->cinema->name }}
                                </p>
                                <p class="text-muted mb-1">
                                    <i class="bi bi-calendar"></i> 
                                    {{ $booking->screening->show_time->format('d M Y H:i') }}
                                </p>
                                <p class="mb-1">
                                    💺 Kursi: 
                                    @foreach($booking->seats as $seat)
                                        <span class="badge bg-secondary">{{ $seat->seat_number }}</span>
                                    @endforeach
                                </p>
                            </div>
                            <span class="badge 
                                @if($booking->status == 'paid') bg-success 
                                @elseif($booking->status == 'pending') bg-warning text-dark
                                @elseif($booking->status == 'cancelled') bg-danger 
                                @else bg-secondary @endif">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted">Kode: {{ $booking->booking_code }}</small><br>
                                <strong class="text-success">
                                    Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                                </strong>
                            </div>
                            <a href="{{ route('bookings.show', $booking->id) }}" class="btn btn-primary btn-sm">
                                Detail
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <h4 class="text-muted">Belum ada pemesanan</h4>
                <p class="text-muted">Ayo guys, pesan tiket anime favoritmu!</p>
                <a href="{{ route('movies.index') }}" class="btn btn-primary">
                    Lihat Anime Sekarang!
                </a>
            </div>
        @endforelse
    </div>
</div>
@endsection