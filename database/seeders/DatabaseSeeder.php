<?php

namespace Database\Seeders;

use App\Models\Cinema;
use App\Models\Movie;
use App\Models\Screening;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ===== CINEMAS =====
        Cinema::insert([
            ['id' => 1, 'name' => 'XXI Grand Indonesia', 'address' => 'Jl. M.H. Thamrin No.1, Jakarta Pusat', 'phone' => '021-23580000', 'total_studios' => 10, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'name' => 'CGV Blitz Pacific Place', 'address' => 'Jl. Jend. Sudirman Kav. 52-53, Jakarta Selatan', 'phone' => '021-57973300', 'total_studios' => 8, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'name' => 'Cinepolis Lippo Mall Puri', 'address' => 'Jl. Puri Indah Raya, Jakarta Barat', 'phone' => '021-58900088', 'total_studios' => 6, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // ===== MOVIES (Anime) =====
        Movie::insert([
            ['id' => 1, 'title' => 'Demon Slayer: Infinity Castle', 'synopsis' => 'Tanjiro dan para Hashira memasuki Kastel Infinity milik Muzan Kibutsuji untuk pertempuran final yang menentukan nasib umat manusia.', 'genre' => 'Action', 'duration' => 145, 'poster' => '/KNY (Infinity Castle).jpg', 'rating' => 'PG-13', 'release_date' => '2026-05-01', 'status' => 'now_playing', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'title' => 'Bungo Stray Dogs: Dead Apple', 'synopsis' => 'Atsushi Nakajima dan Armed Detective Agency menghadapi musuh misterius yang membuat ability users bunuh diri secara massal.', 'genre' => 'Mystery', 'duration' => 120, 'poster' => '/BSD dead apple.jpg', 'rating' => 'PG-13', 'release_date' => '2026-04-15', 'status' => 'now_playing', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'title' => 'My Hero Academia: You\'re Next', 'synopsis' => 'Deku dan Class 1-A menghadapi villain terkuat yang meniru All Might. Pertarungan terakhir untuk menjadi pahlawan sejati.', 'genre' => 'Action', 'duration' => 135, 'poster' => '/Mha You\'re next.jpg', 'rating' => 'PG-13', 'release_date' => '2026-05-10', 'status' => 'now_playing', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'title' => 'Jujutsu Kaisen: Hidden Inventory', 'synopsis' => 'Kisah muda Gojo Satoru dan Geto Suguru saat menjadi siswa SMA Jujutsu. Misi di Hidden Inventory yang mengubah nasib mereka.', 'genre' => 'Action', 'duration' => 130, 'poster' => '/JJK.jpg', 'rating' => 'R', 'release_date' => '2026-06-20', 'status' => 'coming_soon', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5, 'title' => 'One Piece Film: Red 2', 'synopsis' => 'Luffy dan Topi Jerami menghadapi petualangan baru di dunia musik. Uta kembali dengan konser yang mengguncang dunia.', 'genre' => 'Adventure', 'duration' => 125, 'poster' => '/One Piece.jpg', 'rating' => 'PG-13', 'release_date' => '2026-07-04', 'status' => 'coming_soon', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // ===== SCREENINGS =====
        Screening::insert([
            ['movie_id' => 1, 'cinema_id' => 1, 'studio_name' => 'IMAX 1', 'show_time' => '2026-05-21 13:00:00', 'ticket_price' => 75000, 'total_seats' => 150, 'available_seats' => 150, 'created_at' => now(), 'updated_at' => now()],
            ['movie_id' => 1, 'cinema_id' => 1, 'studio_name' => 'Studio 3', 'show_time' => '2026-05-21 16:30:00', 'ticket_price' => 50000, 'total_seats' => 100, 'available_seats' => 100, 'created_at' => now(), 'updated_at' => now()],
            ['movie_id' => 1, 'cinema_id' => 2, 'studio_name' => 'Velvet 1', 'show_time' => '2026-05-21 14:00:00', 'ticket_price' => 65000, 'total_seats' => 80, 'available_seats' => 80, 'created_at' => now(), 'updated_at' => now()],
            ['movie_id' => 2, 'cinema_id' => 1, 'studio_name' => 'Studio 2', 'show_time' => '2026-05-21 15:00:00', 'ticket_price' => 45000, 'total_seats' => 100, 'available_seats' => 100, 'created_at' => now(), 'updated_at' => now()],
            ['movie_id' => 2, 'cinema_id' => 3, 'studio_name' => 'Macro XE 1', 'show_time' => '2026-05-21 16:00:00', 'ticket_price' => 40000, 'total_seats' => 120, 'available_seats' => 120, 'created_at' => now(), 'updated_at' => now()],
            ['movie_id' => 3, 'cinema_id' => 2, 'studio_name' => 'Studio 3', 'show_time' => '2026-05-21 21:00:00', 'ticket_price' => 55000, 'total_seats' => 100, 'available_seats' => 100, 'created_at' => now(), 'updated_at' => now()],
            ['movie_id' => 3, 'cinema_id' => 2, 'studio_name' => 'Studio 4', 'show_time' => '2026-05-21 23:30:00', 'ticket_price' => 50000, 'total_seats' => 100, 'available_seats' => 100, 'created_at' => now(), 'updated_at' => now()],
            ['movie_id' => 3, 'cinema_id' => 3, 'studio_name' => 'Studio 2', 'show_time' => '2026-05-21 22:00:00', 'ticket_price' => 45000, 'total_seats' => 100, 'available_seats' => 100, 'created_at' => now(), 'updated_at' => now()],
            ['movie_id' => 4, 'cinema_id' => 1, 'studio_name' => 'IMAX 2', 'show_time' => '2026-05-22 19:00:00', 'ticket_price' => 80000, 'total_seats' => 150, 'available_seats' => 150, 'created_at' => now(), 'updated_at' => now()],
            ['movie_id' => 5, 'cinema_id' => 2, 'studio_name' => 'Velvet 3', 'show_time' => '2026-07-05 13:00:00', 'ticket_price' => 60000, 'total_seats' => 80, 'available_seats' => 80, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // ===== USER DEFAULT (Akun Test) =====
        \App\Models\User::create([
        'name' => 'Admin Bioskop',
        'email' => 'admin@bioskop.com',
        'password' => \Illuminate\Support\Facades\Hash::make('password123'),
        ]);

        \App\Models\User::create([
        'name' => 'User Test',
        'email' => 'user@test.com',
        'password' => \Illuminate\Support\Facades\Hash::make('123456'),
        ]);

        $this->command->info('✅ Database seeded with Anime movies!');
    }
    
}