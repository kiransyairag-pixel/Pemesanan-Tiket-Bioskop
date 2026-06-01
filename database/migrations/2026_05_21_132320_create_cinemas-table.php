<?php
// Fungsi: Membuat tabel bioskop yang menyimpan data lokasi bioskop

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cinemas', function (Blueprint $table) {
            $table->id(); // Primary key auto-increment
            $table->string('name'); // Nama bioskop (contoh: "XXI Grand Indonesia")
            $table->text('address'); // Alamat lengkap bioskop
            $table->string('phone')->nullable(); // Nomor telepon bioskop
            $table->integer('total_studios')->default(0); // Jumlah studio yang dimiliki
            $table->timestamps(); // created_at & updated_at otomatis
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cinemas');
    }
};