<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TourController;
use App\Models\Tour;

// Halaman utama (Landing Page / Welcome)
Route::get('/', function () {
    // Mengambil 4 paket tur pertama dari database
    $featuredTours = Tour::take(4)->get(); 
    
    return view('welcome', compact('featuredTours'));
})->name('home');

// Halaman Statis Lainnya
Route::view('/contact', 'contact')->name('contact');
Route::view('/gallery', 'gallery')->name('gallery');
Route::view('/about', 'about')->name('about');
Route::view('/tours-package', 'tours-package')->name('tours-package');
Route::view('/car-rental', 'car-rental')->name('car-rental');

// --- PONDASI DINAMIS TOURS (UPDATE DI SINI) ---

// 1. Katalog Utama (Menggantikan /tours statis)
Route::get('/tours', [TourController::class, 'index'])->name('tours.index');

// 2. Detail Paket Tur (Dinamis menggunakan Slug)
Route::get('/tour/{tour:slug}', [TourController::class, 'show'])->name('tours.show');

Route::get('/relink-storage', function () {
    // Hapus link jika sisa lama masih mengunci
    if (is_link(base_path('../public_html/storage'))) {
        app('files')->delete(base_path('../public_html/storage'));
    }
    
    // Regenerasi symlink baru sesuai config filesystems yang baru kita ubah
    Artisan::call('storage:link');
    return 'Symlink Storage Berhasil Diperbarui!';
});