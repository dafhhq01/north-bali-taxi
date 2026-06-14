<?php

namespace App\Http\Controllers;

use App\Models\Tour;
use Illuminate\Http\Request;

class TourController extends Controller
{
    /**
     * Menampilkan semua daftar tour di halaman depan (Katalog Utama)
     */
    public function index()
    {
        $tours = Tour::latest()->get();
        return view('tours.index', compact('tours'));
    }

    /**
     * Menampilkan halaman detail tour secara dinamis berdasarkan slug
     */
    public function show(Tour $tour)
    {
        // Berkat Route Model Binding, Laravel otomatis mencari baris data yang slug-nya cocok.
        return view('tours.show', compact('tour'));
    }
}