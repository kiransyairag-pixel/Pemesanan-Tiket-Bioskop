<?php
// Fungsi: Membuat tabel kursi yang menyimpan detail nomor kursi per pemesanan

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seats', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->foreignId('booking_id') // Relasi ke tabel bookings
                  ->constrained('bookings')
                  ->onDelete('cascade');
            $table->foreignId('screening_id') // Relasi ke jadwal tayang
                  ->constrained('screenings')
                  ->onDelete('cascade');
            $table->string('seat_number'); // Nomor kursi (A1, A2, B5, dll)
            $table->enum('status', ['available', 'booked', 'reserved'])
                  ->default('available'); // Status kursi
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seats');
    }
};