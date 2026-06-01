<?php
// Fungsi: Membuat tabel pemesanan tiket yang mencatat transaksi pembelian

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->foreignId('user_id') // Relasi ke tabel users (pelanggan)
                  ->constrained('users')
                  ->onDelete('cascade');
            $table->foreignId('screening_id') // Relasi ke jadwal tayang
                  ->constrained('screenings')
                  ->onDelete('cascade');
            $table->string('booking_code')->unique(); // Kode unik pemesanan (BOOK-12345)
            $table->integer('total_tickets'); // Jumlah tiket yang dipesan
            $table->decimal('total_price', 12, 2); // Total harga semua tiket
            $table->enum('status', ['pending', 'paid', 'cancelled', 'completed'])
                  ->default('pending'); // Status pembayaran
            $table->enum('payment_method', ['transfer', 'ewallet', 'credit_card', 'cash'])
                  ->nullable(); // Metode pembayaran
            $table->timestamp('paid_at')->nullable(); // Waktu pembayaran berhasil
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};