<?php
// Fungsi: Controller untuk menangani logika terkait film (Movie).
//         Menampilkan daftar film, detail film, dan jadwal tayang film.

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Screening;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    // ============================================
    // METHOD: index()
    // Fungsi: Menampilkan daftar semua film yang sedang tayang (now_playing)
    //         dan film yang akan datang (coming_soon). Data diurutkan
    //         berdasarkan tanggal rilis terbaru.
    // ============================================
    public function index()
    {
        $nowPlaying = Movie::where('status', 'now_playing')
            ->orderBy('release_date', 'desc')
            ->get();

        $comingSoon = Movie::where('status', 'coming_soon')
            ->orderBy('release_date', 'asc')
            ->get();

        return view('movies.index', compact('nowPlaying', 'comingSoon'));
    }

    // ============================================
    // METHOD: show($id)
    // Fungsi: Menampilkan detail lengkap satu film beserta sinopsis,
    //         durasi, genre, rating, dan jadwal tayang di berbagai bioskop.
    // ============================================
    public function show($id)
    {
        $movie = Movie::findOrFail($id);

        // Ambil jadwal tayang film ini beserta data bioskop
        // Hapus filter 'show_time > now()' agar semua jadwal muncul
        $screenings = Screening::with('cinema')
        ->where('movie_id', $id)
        ->where('available_seats', '>', 0)
        ->orderBy('show_time', 'asc')
        ->get();

        return view('movies.show', compact('movie', 'screenings'));
    }

    // ============================================
    // METHOD: search(Request $request)
    // Fungsi: Mencari film berdasarkan judul atau genre.
    //         Menggunakan query LIKE untuk pencarian yang fleksibel.
    // ============================================
    public function search(Request $request)
    {
        $query = $request->input('q');

        $movies = Movie::where('title', 'like', "%{$query}%")
            ->orWhere('genre', 'like', "%{$query}%")
            ->where('status', 'now_playing')
            ->get();

        return view('movies.search', compact('movies', 'query'));
    }
}