<?php
// Fungsi: Model Eloquent untuk tabel bookings. Mencatat setiap transaksi
//         pemesanan tiket beserta statusnya (pending, paid, cancelled, completed).
//         Booking menghubungkan User (pelanggan) dengan Screening (jadwal tayang).

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'screening_id',
        'booking_code',
        'total_tickets',
        'total_price',
        'status',
        'payment_method',
        'paid_at',
    ];

    protected $casts = [
        'total_price' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    // Relasi: Booking dilakukan oleh 1 User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Booking untuk 1 Screening
    public function screening(): BelongsTo
    {
        return $this->belongsTo(Screening::class);
    }

    // Relasi: 1 Booking memiliki banyak Seat (kursi yang dipesan)
    public function seats(): HasMany
    {
        return $this->hasMany(Seat::class);
    }

    // Accessor: otomatis menghitung total harga saat model dibuat/diupdate
    public function setTotalTicketsAttribute($value)
    {
        $this->attributes['total_tickets'] = $value;
        if ($this->screening) {
            $this->attributes['total_price'] = $value * $this->screening->ticket_price;
        }
    }
}