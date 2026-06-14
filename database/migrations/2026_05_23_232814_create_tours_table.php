<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tours', function (Blueprint $table) {
            $table->id();
            
            // 1. Data untuk komponen Katalog Utama (Tour Card的前端)
            $table->string('title');            // Contoh: "Jelajah Agung Warisan Jawa"
            $table->string('slug')->unique();    // Contoh: "jelajah-agung-warisan-jawa"
            $table->string('category');         // Menyimpan data-category: "heritage", "nature", dll.
            $table->text('image_thumbnail');   // Gambar utama katalog (src gambar Borobudur)
            $table->string('tour_type');        // Teks: "Tur Seharian Penuh"
            $table->string('price_label');      // Teks: "Mulai dari Rp 850rb"
            
            // 2. Data untuk komponen Detail - Bagian Introduksi & Atribut Statistik
            $table->string('intro_title');      // Teks: "Lebih dari sekadar rute wisata biasa."
            $table->text('intro_description');  // Teks paragraf panjang sejak 2019...
            $table->string('start_time');       // Teks: "04:00"
            $table->string('duration');         // Teks: "6-8j"
            $table->integer('max_guests');      // Angka: 12
            $table->decimal('rating', 2, 1);    // Angka desimal: 5.0
            
            // 3. Data untuk komponen Detail - Sorotan Terpilih (4 Kartu Bento)
            // Disimpan dalam format JSON karena berisi struktur gambar, judul, dan deskripsi bento.
            $table->json('bento_highlights'); 
            
            // 4. Data untuk komponen Detail - Rencana Perjalanan (Itinerary Timeline)
            // Disimpan dalam format JSON karena berisi array objek jam, judul aktivitas, dan detailnya.
            $table->json('itinerary'); 
            
            // 5. Data untuk komponen Detail - Fasilitas Include & Exclude
            // Disimpan dalam format JSON berupa array teks list biasa.
            $table->json('includes'); 
            $table->json('excludes'); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tours');
    }
};