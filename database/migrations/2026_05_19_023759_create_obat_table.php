<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('obat', function (Blueprint $table) {
            $table->id();
            $table->string('kode_obat', 20)->unique();
            $table->string('nama_obat', 100);
            $table->enum('jenis_obat', ['Tablet', 'Kapsul', 'Sirup', 'Salep', 'Injeksi', 'Tetes']);
            $table->string('kategori', 50);
            $table->integer('harga_beli');
            $table->integer('harga_jual');
            $table->integer('stok')->default(0);
            $table->string('satuan', 20);
            $table->date('tanggal_kadaluarsa');
            $table->string('supplier', 100);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('obat');
    }
};