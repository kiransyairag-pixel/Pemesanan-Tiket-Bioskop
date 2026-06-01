<?php
// Fungsi: Model Eloquent untuk tabel cinemas. Berfungsi sebagai representasi
//         data bioskop dalam bentuk objek PHP. Model ini memungkinkan kita
//         melakukan CRUD (Create, Read, Update, Delete) ke database dengan
//         syntax yang lebih mudah dibanding SQL mentah.

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cinema extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi massal (mass assignment)
    protected $fillable = [
        'name',
        'address',
        'phone',
        'total_studios',
    ];

    // Relasi: 1 Cinema memiliki banyak Screening (jadwal tayang)
    // Cara pakai: $cinema->screenings akan mengembalikan semua jadwal di bioskop tersebut
    public function screenings(): HasMany
    {
        return $this->hasMany(Screening::class);
    }
}