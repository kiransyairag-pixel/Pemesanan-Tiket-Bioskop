<?php
// Fungsi: Controller ini menangani semua logika bisnis (business logic)
//         terkait pemesanan tiket bioskop. Controller menerima request dari
//         user, memproses data, memanggil Model, lalu mengembalikan response.
//         Ini mengikuti pola MVC (Model-View-Controller) di Laravel.

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Screening;
use App\Models\Seat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    // ============================================
    // METHOD: index()
    // Fungsi: Menampilkan daftar semua pemesanan milik user yang sedang login.
    //         Menggunakan Auth::id() untuk mengambil ID user yang login,
    //         lalu query ke tabel bookings dengan relasi screening dan movie.
    // ============================================
    public function index()
    {
        $bookings = Booking::with(['screening.movie', 'screening.cinema'])
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('bookings.index', compact('bookings'));
    }

    // ============================================
    // METHOD: create($screening_id)
    // Fungsi: Menampilkan halaman form pemesanan untuk jadwal tayang tertentu.
    //         Mengambil data screening beserta relasi movie dan cinema,
    //         serta mengambil kursi yang sudah dipesan agar user tidak memilih kursi yang sama.
    // ============================================
    public function create($screening_id)
    {
        $screening = Screening::with(['movie', 'cinema'])->findOrFail($screening_id);
        
        // Ambil nomor kursi yang sudah dipesan untuk jadwal ini
        $bookedSeats = Seat::where('screening_id', $screening_id)
            ->where('status', 'booked')
            ->pluck('seat_number')
            ->toArray();

        return view('bookings.create', compact('screening', 'bookedSeats'));
    }

    // ============================================
    // METHOD: store(Request $request)
    // Fungsi: Menyimpan pemesanan tiket baru ke database.
    //         Proses:
    //         1. Validasi input (kursi harus dipilih, kursi tidak boleh sudah dipesan)
    //         2. Generate kode booking unik (BOOK-XXXXX)
    //         3. Hitung total harga = jumlah tiket × harga per tiket
    //         4. Simpan data booking ke tabel bookings
    //         5. Simpan detail kursi ke tabel seats
    //         6. Kurangi jumlah kursi tersedia di tabel screenings
    //         7. Redirect ke halaman detail booking dengan pesan sukses
    // ============================================
    public function store(Request $request)
    {
        // Validasi input dari form
        $validated = $request->validate([
            'screening_id' => 'required|exists:screenings,id',
            'seat_numbers' => 'required|array|min:1', // Minimal 1 kursi
            'seat_numbers.*' => 'string', // Setiap elemen array adalah string (A1, B2, dll)
        ]);

        $screening = Screening::findOrFail($validated['screening_id']);
        $seatNumbers = $validated['seat_numbers'];

        // Cek apakah ada kursi yang sudah dipesan orang lain
        $alreadyBooked = Seat::where('screening_id', $screening->id)
            ->whereIn('seat_number', $seatNumbers)
            ->where('status', 'booked')
            ->exists();

        if ($alreadyBooked) {
            return back()->with('error', 'Maaf, beberapa kursi udah dipesan orang lain.');
        }

        // Cek apakah kursi tersedia cukup
        if ($screening->available_seats < count($seatNumbers)) {
            return back()->with('error', 'Kursi tersedia tidak cukup.');
        }

        // Hitung total harga
        $totalPrice = count($seatNumbers) * $screening->ticket_price;

        // Buat booking baru
        $booking = Booking::create([
            'user_id' => Auth::id(),
            'screening_id' => $screening->id,
            'booking_code' => 'BOOK-' . Str::upper(Str::random(8)),
            'total_tickets' => count($seatNumbers),
            'total_price' => $totalPrice,
            'status' => 'pending', // Status awal: menunggu pembayaran
        ]);

        // Simpan detail kursi yang dipesan
        foreach ($seatNumbers as $seatNumber) {
            Seat::create([
                'booking_id' => $booking->id,
                'screening_id' => $screening->id,
                'seat_number' => $seatNumber,
                'status' => 'booked',
            ]);
        }

        // Kurangi kursi tersedia
        $screening->decrement('available_seats', count($seatNumbers));

        return redirect()->route('bookings.show', $booking->id)
            ->with('success', 'Pemesanan berhasil! Silakan lakukan pembayaran.');
    }

    // ============================================
    // METHOD: show($id)
    // Fungsi: Menampilkan detail satu pemesanan beserta informasi film,
    //         bioskop, kursi yang dipesan, dan status pembayaran.
    // ============================================
    public function show($id)
    {
        $booking = Booking::with(['screening.movie', 'screening.cinema', 'seats'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view('bookings.show', compact('booking'));
    }

    // ============================================
    // METHOD: pay($id)
    // Fungsi: Mengubah status booking dari "pending" menjadi "paid" setelah
    //         user melakukan pembayaran. Juga mencatat metode pembayaran
    //         dan waktu pembayaran.
    // ============================================
    public function pay(Request $request, $id)
    {
        $booking = Booking::where('user_id', Auth::id())->findOrFail($id);

        $validated = $request->validate([
            'payment_method' => 'required|in:transfer,ewallet,credit_card,cash,Qris',
        ]);

        $booking->update([
            'status' => 'paid',
            'payment_method' => $validated['payment_method'],
            'paid_at' => now(),
        ]);

        return redirect()->route('bookings.show', $booking->id)
            ->with('success', 'Pembayaran berhasil! Tiket mu sudah ada bung!.');
    }

    // ============================================
    // METHOD: cancel($id)
    // Fungsi: Membatalkan pemesanan. Mengembalikan kursi yang dipesan
    //         ke status "available" dan menambah kembali jumlah kursi tersedia.
    //         Hanya bisa dibatalkan jika status masih "pending" atau "paid".
    // ============================================
    public function cancel($id)
    {
        $booking = Booking::where('user_id', Auth::id())->findOrFail($id);

        // Hanya bisa cancel jika belum completed
        if ($booking->status === 'completed') {
            return back()->with('error', 'kalo udah mesan tiket, ga bisa dibatalkan wkwkwk.');
        }

        // Kembalikan kursi ke available
        Seat::where('booking_id', $booking->id)->update(['status' => 'available']);

        // Tambah kembali kursi tersedia di screening
        $booking->screening->increment('available_seats', $booking->total_tickets);

        // Update status booking
        $booking->update(['status' => 'cancelled']);

        return redirect()->route('bookings.index')
            ->with('success', 'Pemesanan berhasil dibatalkan.');
    }
}