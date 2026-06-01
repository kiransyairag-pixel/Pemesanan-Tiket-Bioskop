<?php
// Fungsi: Membuat tabel film yang menyimpan informasi film yang sedang tayang

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movies', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->string('title'); // Judul film
            $table->text('synopsis'); // Sinopsis/cerita film
            $table->string('genre'); // Genre (Action, Comedy, Horror, dll)
            $table->integer('duration'); // Durasi dalam menit
            $table->string('poster')->nullable(); // URL/gambar poster film
            $table->string('rating')->default('PG-13'); // Rating usia (PG-13, R, dll)
            $table->date('release_date'); // Tanggal rilis film
            $table->enum('status', ['now_playing', 'coming_soon', 'ended'])
                  ->default('coming_soon'); // Status penayangan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movies');
    }
};