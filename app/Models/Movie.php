<?php
// Fungsi: Model Eloquent untuk tabel movies. Menyimpan data film dan memiliki
//         relasi ke Screening (jadwal tayang). Dengan model ini, kita bisa
//         dengan mudah mencari film, mengupdate informasi film, atau melihat
//         jadwal tayang suatu film.

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Movie extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'synopsis',
        'genre',
        'duration',
        'poster',
        'rating',
        'release_date',
        'status',
    ];

    // Casting: otomatis mengubah tipe data saat diambil dari database
    protected $casts = [
        'release_date' => 'date', // String -> Carbon (objek tanggal)
    ];

    // Relasi: 1 Movie memiliki banyak Screening
    public function screenings(): HasMany
    {
        return $this->hasMany(Screening::class);
    }
}