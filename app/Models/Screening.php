<?php
// Fungsi: Model Eloquent untuk tabel screenings. Ini adalah tabel penghubung
//         (junction table) yang menghubungkan Movie, Cinema, dan waktu tayang.
//         Screening juga menyimpan harga tiket dan jumlah kursi tersedia.

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Screening extends Model
{
    use HasFactory;

    protected $fillable = [
        'movie_id',
        'cinema_id',
        'studio_name',
        'show_time',
        'ticket_price',
        'total_seats',
        'available_seats',
    ];

    protected $casts = [
        'show_time' => 'datetime', // String -> Carbon (objek tanggal & waktu)
        'ticket_price' => 'decimal:2',
    ];

    // Relasi: Screening milik 1 Movie (many-to-one)
    public function movie(): BelongsTo
    {
        return $this->belongsTo(Movie::class);
    }

    // Relasi: Screening berada di 1 Cinema (many-to-one)
    public function cinema(): BelongsTo
    {
        return $this->belongsTo(Cinema::class);
    }

    // Relasi: 1 Screening memiliki banyak Booking
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    // Relasi: 1 Screening memiliki banyak Seat
    public function seats(): HasMany
    {
        return $this->hasMany(Seat::class);
    }
}