<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tour extends Model
{
    use HasFactory;

    /**
     * Atribut yang boleh diisi secara massal (Mass Assignment Protection).
     */
    protected $fillable = [
        'title',
        'slug',
        'category',
        'image_thumbnail',
        'tour_type',
        'price_label',
        'intro_title',
        'intro_description',
        'start_time',
        'duration',
        'max_guests',
        'rating',
        'bento_highlights',
        'itinerary',
        'includes',
        'excludes',
    ];

    /**
     * Mengubah format string JSON dari database menjadi Array PHP secara otomatis (Casting).
     */
    protected $casts = [
        'bento_highlights' => 'array',
        'itinerary' => 'array',
        'includes' => 'array',
        'excludes' => 'array',
        'rating' => 'float',
        'max_guests' => 'integer',
    ];
}