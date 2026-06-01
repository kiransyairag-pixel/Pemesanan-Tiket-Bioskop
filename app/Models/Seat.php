<?php
// Fungsi: Model Eloquent untuk tabel seats. Menyimpan detail nomor kursi
//         yang dipesan dalam satu booking. Status kursi (available, booked,
//         reserved) membantu mencegah double booking pada kursi yang sama.

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Seat extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'screening_id',
        'seat_number',
        'status',
    ];

    // Relasi: Seat milik 1 Booking
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    // Relasi: Seat berada di 1 Screening
    public function screening(): BelongsTo
    {
        return $this->belongsTo(Screening::class);
    }

    // Scope: filter kursi yang masih tersedia
    // Cara pakai: Seat::available()->get()
    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }

    // Scope: filter kursi yang sudah dipesan
    public function scopeBooked($query)
    {
        return $query->where('status', 'booked');
    }
}