{{--
Fungsi: Halaman detail pemesanan yang menampilkan informasi lengkap
        tiket: kode booking, info film, bioskop, kursi, harga, dan status.
        Juga menyediakan tombol untuk pembayaran dan pembatalan.
--}}

@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            {{-- Notifikasi Sukses/Error --}}
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="card shadow-lg">
                <div class="card-header 
                    @if($booking->status == 'paid') bg-success 
                    @elseif($booking->status == 'pending') bg-warning 
                    @elseif($booking->status == 'cancelled') bg-danger 
                    @else bg-secondary @endif text-white">
                    <h4 class="mb-0">
                        🎫 Detail Pemesanan - {{ strtoupper($booking->booking_code) }}
                    </h4>
                </div>
                <div class="card-body">
                    {{-- Status Pemesanan --}}
                    <div class="text-center mb-4">
                        <h5>Status: 
                            <span class="badge 
                                @if($booking->status == 'paid') bg-success 
                                @elseif($booking->status == 'pending') bg-warning text-dark
                                @elseif($booking->status == 'cancelled') bg-danger 
                                @else bg-secondary @endif fs-6">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </h5>
                    </div>

                    {{-- Informasi Film --}}
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6>🎬 Film</h6>
                            <p class="fs-5">{{ $booking->screening->movie->title }}</p>
                            <p class="text-muted">{{ $booking->screening->movie->genre }} | 
                                {{ $booking->screening->movie->duration }} menit</p>
                        </div>
                        <div class="col-md-6">
                            <h6>🏢 Bioskop</h6>
                            <p class="fs-5">{{ $booking->screening->cinema->name }}</p>
                            <p class="text-muted">Studio {{ $booking->screening->studio_name }}</p>
                        </div>
                    </div>

                    {{-- Waktu Tayang --}}
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6>📅 Tanggal & Waktu</h6>
                            <p>{{ $booking->screening->show_time->format('d M Y') }} | 
                               {{ $booking->screening->show_time->format('H:i') }} WIB</p>
                        </div>
                        <div class="col-md-6">
                            <h6>💺 Kursi</h6>
                            <p>
                                @foreach($booking->seats as $seat)
                                    <span class="badge bg-primary me-1">{{ $seat->seat_number }}</span>
                                @endforeach
                            </p>
                        </div>
                    </div>

                    <hr>

                    {{-- Ringkasan Harga --}}
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6>Jumlah Tiket</h6>
                            <p class="fs-5">{{ $booking->total_tickets }} tiket</p>
                        </div>
                        <div class="col-md-6 text-end">
                            <h6>Total Harga</h6>
                            <p class="fs-4 text-success fw-bold">
                                Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>

                    {{-- Info Pembayaran --}}
                    @if($booking->paid_at)
                        <div class="alert alert-success">
                            <strong>✅ Pembayaran Berhasil yeayyy!</strong><br>
                            Metode: {{ ucfirst($booking->payment_method) }}<br>
                            Waktu: {{ $booking->paid_at->format('d M Y H:i') }}
                        </div>
                    @endif

                    {{-- Tombol Aksi --}}
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('bookings.index') }}" class="btn btn-outline-secondary">
                            ← Kembali
                        </a>

                        <div>
                            {{-- Tombol Bayar (hanya muncul jika status pending) --}}
                            @if($booking->status == 'pending')
                                <form action="{{ route('bookings.pay', $booking->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <select name="payment_method" class="form-select d-inline w-auto" required>
                                        <option value="">Pilih Metode</option>
                                        <option value="transfer">Transfer Bank</option>
                                        <option value="ewallet">E-Wallet</option>
                                        <option value="credit_card">Kartu Kredit</option>
                                        <option value="cash">Tunai</option>
                                    </select>
                                    <button type="submit" class="btn btn-success">
                                        💳 Bayar Sekarang!!
                                    </button>
                                </form>
                            @endif

                            {{-- Tombol Cancel (hanya muncul jika belum completed) --}}
                            @if($booking->status != 'completed' && $booking->status != 'cancelled')
                                <form action="{{ route('bookings.cancel', $booking->id) }}" method="POST" class="d-inline ms-2">
                                    @csrf
                                    <button type="submit" class="btn btn-danger" 
                                            onclick="return confirm('Yakin mau membatalkan pemesanan??')">
                                        ❌ Batalkan
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection