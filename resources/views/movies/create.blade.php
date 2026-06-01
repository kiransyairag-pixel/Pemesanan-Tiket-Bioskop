{{--
Fungsi: Halaman pemilihan kursi untuk pemesanan tiket. Menampilkan
        layout kursi bioskop (A1-A10, B1-B10, dll) dengan kursi yang
        sudah dipesan ditandai tidak bisa dipilih.
--}}

@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">🎟️ Pilih Kursi - {{ $screening->movie->title }}</h4>
                </div>
                <div class="card-body">
                    {{-- Info Film & Jadwal --}}
                    <div class="alert alert-light border mb-4">
                        <div class="row">
                            <div class="col-md-6">
                                <strong>🎬 Film:</strong> {{ $screening->movie->title }}<br>
                                <strong>🏢 Bioskop:</strong> {{ $screening->cinema->name }}<br>
                                <strong>🚪 Studio:</strong> {{ $screening->studio_name }}
                            </div>
                            <div class="col-md-6 text-end">
                                <strong>📅 Tanggal:</strong> {{ $screening->show_time->format('d M Y') }}<br>
                                <strong>⏰ Jam:</strong> {{ $screening->show_time->format('H:i') }}<br>
                                <strong>💰 Harga:</strong> Rp {{ number_format($screening->ticket_price, 0, ',', '.') }}/tiket
                            </div>
                        </div>
                    </div>

                    {{-- Layar Bioskop --}}
                    <div class="text-center mb-4">
                        <div class="bg-dark text-white py-2 rounded mx-auto" style="width: 80%;">
                            📽️ LAYAR BIOSKOP
                        </div>
                    </div>

                    {{-- Form Pemesanan --}}
                    <form action="{{ route('bookings.store') }}" method="POST" id="bookingForm">
                        @csrf
                        <input type="hidden" name="screening_id" value="{{ $screening->id }}">

                        {{-- Layout Kursi (Baris A-J, Kolom 1-10) --}}
                        <div class="text-center mb-4">
                            @php
                                $rows = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J'];
                            @endphp

                            @foreach($rows as $row)
                                <div class="d-flex justify-content-center mb-2">
                                    @for($col = 1; $col <= 10; $col++)
                                        @php
                                            $seatNumber = $row . $col;
                                            $isBooked = in_array($seatNumber, $bookedSeats);
                                        @endphp

                                        @if($isBooked)
                                            {{-- Kursi sudah dipesan (tidak bisa dipilih) --}}
                                            <button type="button" class="btn btn-danger btn-sm m-1" 
                                                    style="width: 40px; height: 40px;" disabled>
                                                {{ $seatNumber }}
                                            </button>
                                        @else
                                            {{-- Kursi tersedia (bisa dipilih) --}}
                                            <button type="button" class="btn btn-outline-primary btn-sm m-1 seat-btn" 
                                                    style="width: 40px; height: 40px;"
                                                    data-seat="{{ $seatNumber }}"
                                                    onclick="toggleSeat(this)">
                                                {{ $seatNumber }}
                                            </button>
                                        @endif
                                    @endfor
                                </div>
                            @endforeach
                        </div>

                        {{-- Input hidden untuk menyimpan kursi yang dipilih --}}
                        <div id="selectedSeatsContainer"></div>

                        {{-- Ringkasan Pemesanan --}}
                        <div class="alert alert-info">
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>Kursi Dipilih:</strong> <span id="selectedSeatsText">-</span>
                                </div>
                                <div class="col-md-6 text-end">
                                    <strong>Total:</strong> 
                                    <span id="totalPrice" class="fs-5 text-success">Rp 0</span>
                                </div>
                            </div>
                        </div>

                        {{-- Tombol Submit --}}
                        <div class="text-center">
                            <button type="submit" class="btn btn-success btn-lg" id="btnSubmit" disabled>
                                ✅ Konfirmasi Pemesanan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- JavaScript untuk interaksi pemilihan kursi --}}
<script>
    const ticketPrice = {{ $screening->ticket_price }};
    let selectedSeats = [];

    function toggleSeat(btn) {
        const seatNumber = btn.getAttribute('data-seat');

        if (selectedSeats.includes(seatNumber)) {
            // Hapus dari daftar pilihan
            selectedSeats = selectedSeats.filter(s => s !== seatNumber);
            btn.classList.remove('btn-primary');
            btn.classList.add('btn-outline-primary');
        } else {
            // Tambah ke daftar pilihan
            selectedSeats.push(seatNumber);
            btn.classList.remove('btn-outline-primary');
            btn.classList.add('btn-primary');
        }

        updateSummary();
    }

    function updateSummary() {
        const container = document.getElementById('selectedSeatsContainer');
        const seatsText = document.getElementById('selectedSeatsText');
        const totalPriceEl = document.getElementById('totalPrice');
        const btnSubmit = document.getElementById('btnSubmit');

        // Update input hidden
        container.innerHTML = '';
        selectedSeats.forEach(seat => {
            container.innerHTML += `<input type="hidden" name="seat_numbers[]" value="${seat}">`;
        });

        // Update tampilan
        seatsText.textContent = selectedSeats.length > 0 ? selectedSeats.join(', ') : '-';
        const total = selectedSeats.length * ticketPrice;
        totalPriceEl.textContent = 'Rp ' + total.toLocaleString('id-ID');

        // Enable/disable tombol submit
        btnSubmit.disabled = selectedSeats.length === 0;
    }
</script>
@endsection