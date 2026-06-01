<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';
    protected $fillable = ['kode_transaksi', 'nama_pembeli', 'total_harga', 'bayar', 'kembalian', 'tanggal'];

    public function detailTransaksi()
    {
        return $this->hasMany(DetailTransaksi::class);
    }
}