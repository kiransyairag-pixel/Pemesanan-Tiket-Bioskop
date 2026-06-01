<?php
// Fungsi: Membuat tabel jadwal tayang yang menghubungkan film, bioskop, dan waktu tayang

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('screenings', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->foreignId('movie_id') // Relasi ke tabel movies
                  ->constrained('movies')
                  ->onDelete('cascade'); // Hapus jadwal jika film dihapus
            $table->foreignId('cinema_id') // Relasi ke tabel cinemas
                  ->constrained('cinemas')
                  ->onDelete('cascade');
            $table->string('studio_name'); // Nama studio (Studio 1, Studio IMAX, dll)
            $table->dateTime('show_time'); // Waktu tayang (tanggal & jam)
            $table->decimal('ticket_price', 12, 2); // Harga tiket
            $table->integer('total_seats')->default(100); // Total kursi tersedia
            $table->integer('available_seats')->default(100); // Kursi yang masih kosong
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('screenings');
    }
};