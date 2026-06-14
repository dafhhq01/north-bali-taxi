<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tour;
use Illuminate\Support\Str;

class TourSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Mengosongkan data lama agar bersih dari sisa-sisa Jogja
        \App\Models\Tour::truncate();

        $packages = [
            // ================= FULL DAY TOURS (10 HOURS - 800K) =================
            [
                'id' => 1,
                'title' => 'North Bali Authentic Full Day Tour',
                'price' => '800K',
                'duration' => '10 Hours',
                'category' => 'north',
                'type' => 'Full Day Tour',
                'destinations' => ['Lovina Beach', 'Brahma Vihara Arama (Buddhist Monastery)', 'Banjar Hot Springs', 'Aling-Aling Waterfalls', 'Sekumpul Waterfalls'],
                'image' => 'tours/lovina-beach-north-bali.jpg',
                'bento_images' => [
                    'card_1' => 'tours/lovina-beach-north-bali.jpg',
                    'card_4' => 'tours/sekumpul-waterfalls-bali.jpg'
                ]
            ],
            [
                'id' => 2,
                'title' => 'West Bali National Park & Marine Full Day Tour',
                'price' => '800K',
                'duration' => '10 Hours',
                'category' => 'north',
                'type' => 'Full Day Tour',
                'destinations' => ['Bali West Park (Menjangan Island)', 'Lovina Coastline', 'Banjar Local Area'],
                'image' => 'tours/menjangan-island-west-bali-park.jpg',
                'bento_images' => [
                    'card_1' => 'tours/menjangan-island-west-bali-park.jpg',
                    'card_4' => 'tours/banjar-hot-springs-bali.jpg'
                ]
            ],
            [
                'id' => 3,
                'title' => 'East Bali Majestic Temples & Landscape Tour',
                'price' => '800K',
                'duration' => '10 Hours',
                'category' => 'east',
                'type' => 'Full Day Tour',
                'destinations' => ['Ponjok Batu Temple', 'Kintamani (Mount Batur View Point)', 'Besakih Temple', 'Lempuyang Temple (Gate of Heaven)'],
                'image' => 'tours/lempuyang-temple-gate-of-heaven.jpg',
                'bento_images' => [
                    'card_1' => 'tours/ponjok-batu-temple.jpg',
                    'card_4' => 'tours/lempuyang-temple-gate-of-heaven.jpg'
                ]
            ],
            [
                'id' => 4,
                'title' => 'East Bali Royal Palaces & Exotic Beach Tour',
                'price' => '800K',
                'duration' => '10 Hours',
                'category' => 'east',
                'type' => 'Full Day Tour',
                'destinations' => ['Taman Ujung Water Palace', 'Tirta Gangga', 'Lahangan Sweet Viewpoint', 'Amed Beach'],
                'image' => 'tours/taman-ujung-water-palace-bali.jpg',
                'bento_images' => [
                    'card_1' => 'tours/taman-ujung-water-palace-bali.jpg',
                    'card_4' => 'tours/amed-beach-bali.jpg'
                ]
            ],
            [
                'id' => 5,
                'title' => 'Central Bali Lakes & UNESCO Heritage Tour',
                'price' => '800K',
                'duration' => '10 Hours',
                'category' => 'central',
                'type' => 'Full Day Tour',
                'destinations' => ['Twin Lake View Point', 'Puncak Wanagiri Monkey\'s Conservation', 'Ulun Danu Beratan Temple (Temple on the Lake)', 'Botanical Garden', 'Jatiluwih Rice Terrace (The UNESCO Heritage)'],
                'image' => 'tours/twin-lake-view-point.jpg',
                'bento_images' => [
                    'card_1' => 'tours/twin-lake-view-point.jpg',
                    'card_4' => 'tours/botanical-garden.jpg'
                ]
            ],

            // ================= HALF DAY TOURS (6 HOURS - 500K) =================
            [
                'id' => 6,
                'title' => 'North Bali Culture Express Half Day Tour',
                'price' => '500K',
                'duration' => '6 Hours',
                'category' => 'north',
                'type' => 'Half Day Tour',
                'destinations' => ['Lovina Beach', 'Brahma Vihara Arama (Buddhist Monastery)', 'Banjar Hot Springs'],
                'image' => 'tours/lovina-beach.jpg',
                'bento_images' => [
                    'card_1' => 'tours/lovina-beach.jpg',
                    'card_4' => 'tours/banjar-hot-springs-bali.jpg'
                ]
            ],
            [
                'id' => 7,
                'title' => 'Central Bali Highland Express Half Day Tour',
                'price' => '500K',
                'duration' => '6 Hours',
                'category' => 'central',
                'type' => 'Half Day Tour',
                'destinations' => ['Twin Lake View Point', 'Puncak Wanagiri Monkey\'s Conservation', 'Ulun Danu Beratan Temple'],
                'image' => 'tours/twin-lake-view-point-bali.jpg',
                'bento_images' => [
                    'card_1' => 'tours/twin-lake-view-point-bali.jpg',
                    'card_4' => 'tours/ulun-danu-beratan-temple-bali.jpg'
                ]
            ],

            // ================= TRANSFER SERVICE (PRICE DEPENDS ON DESTINATION) =================
            [
                'id' => 8,
                'title' => 'Bali Private Inter-Hotel & Airport Transfer Service',
                'price' => 'Varies',
                'duration' => 'Flexible',
                'category' => 'transfer',
                'type' => 'Transfer Service',
                'destinations' => ['Singaraja / Jalak Putih', 'Ngurah Rai Airport (DPS)', 'Ubud', 'Kuta / Seminyak', 'Canggu', 'Sanur'],
                'image' => 'tours/singaraja-bali.jpg',
                'bento_images' => [
                    'card_1' => 'tours/singaraja-bali.jpg',
                    'card_4' => 'tours/kuta-bali.jpg'
                ]
            ]
        ];

        foreach ($packages as $pkg) {
            $slug = Str::slug($pkg['title']);
            $destinationsList = implode(', ', $pkg['destinations']);

            // Generate itinerary data
            $itineraryData = [];
            if ($pkg['category'] === 'transfer') {
                $itineraryData[] = [
                    'time_range' => 'Pickup Location',
                    'title' => 'Your Airport or Current Hotel',
                    'desc' => 'Our driver will meet you directly at the arrivals terminal or hotel lobby holding a sign with your name.'
                ];
                $itineraryData[] = [
                    'time_range' => 'Route Options',
                    'title' => 'Direct & Safe Point-to-Point Transfer',
                    'desc' => 'Seamless point-to-point drop-off service across Singaraja, Denpasar, Ubud, or southern Bali tourist zones.'
                ];
            } else {
                foreach ($pkg['destinations'] as $index => $dest) {
                    $itineraryData[] = [
                        'time_range' => 'Stop ' . ($index + 1),
                        'title' => $dest,
                        'desc' => "Explore the wonderful vistas and immersive atmosphere of {$dest}. Take custom photo breaks and enjoy the location at your own comfortable pace."
                    ];
                }
            }

            Tour::create([
                'title' => $pkg['title'],
                'slug' => $slug,
                // Menggunakan percabangan bawaan dari kode asli kamu untuk menjaga validasi filter kategori halaman
                'category' => ($pkg['id'] == 3 || $pkg['id'] == 4) ? 'heritage' : 'nature',
                'image_thumbnail' => $pkg['image'],
                'tour_type' => 'Private Charter (' . $pkg['type'] . ')',
                'price_label' => $pkg['price'] === 'Varies' ? 'Rates Depend on Destination' : 'IDR ' . $pkg['price'],
                
                'intro_title' => $pkg['category'] === 'transfer' ? 'Reliable point-to-point transit across Bali.' : 'Unveil the natural magic of Bali in comfort.',
                'intro_description' => $pkg['category'] === 'transfer' 
                    ? "Need a hassle-free ride? Our private transfer service offers smooth, reliable, and air-conditioned connectivity between Singaraja, airports, and major hotel hubs across Bali. Travel comfortably without waiting for public transport."
                    : "Skip the rigid, crowded tourist crowds. Enjoy an exclusive private itinerary covering: {$destinationsList}. This package is deliberately optimized for international travelers seeking smooth private transport handled by local professionals.",
                
                'start_time' => 'Flexible Booking',
                'duration' => $pkg['duration'],
                'max_guests' => 7, // Kapasitas 7 seater sesuai request
                'rating' => 5.0,

                'bento_highlights' => [
                    [
                        'type' => 'image_card',
                        'title' => $pkg['destinations'][0],
                        'desc' => 'A standout, highly recommended visual destination included within your charter timeline.',
                        'image' => $pkg['bento_images']['card_1']
                    ],
                    [
                        'type' => 'text_card',
                        'icon' => 'directions_car',
                        'title' => 'White Daihatsu Xenia',
                        'desc' => 'Travel inside an immaculate, deeply sanitized 7-seater white cabin featuring powerful dual air conditioning tailored for groups.',
                        'badge' => 'Verified Vehicle',
                        'bg_color' => 'bg-white border border-gray-200 text-black'
                    ],
                    [
                        'type' => 'text_card',
                        'icon' => 'support_agent',
                        'title' => 'Driver As Local Guide',
                        'desc' => 'Assisted by a dedicated English-fluent native driver who understands optimal route shortcuts and local Balinese heritage custom rules.',
                        'footer_icon' => 'photo_camera',
                        'bg_color' => 'bg-red-600 text-white' // Nuansa branding merah-putih
                    ],
                    [
                        'type' => 'image_card',
                        'title' => data_get($pkg['destinations'], 3, end($pkg['destinations'])),
                        'desc' => 'Stunning scenic lookouts and hidden backroads that turn an ordinary commute into a premium memory.',
                        'image' => $pkg['bento_images']['card_4']
                    ]
                ],

                'itinerary' => $itineraryData,

                'includes' => [
                    ['title' => 'Private 7-Seater Car', 'desc' => 'Exclusive use of a clean White Daihatsu Xenia for your family/group.'],
                    ['title' => 'Professional Team', 'desc' => 'Includes professional services of an English-fluent local driver and fuel / petrol (BBM).'],
                    ['title' => 'Base Singaraja Pickup', 'desc' => 'Door-to-door direct pickup and drop service from your base address at Jalak Putih Utama, Singaraja or surroundings.'],
                ],
                'excludes' => $pkg['category'] === 'transfer' 
                    ? [
                        'Highway toll road charges (if applicable)',
                        'Personal food, drinks, and structural tipping allowances'
                    ]
                    : [
                        'Destination entrance gate tickets and temple sarong fees',
                        'Vehicle parking validation fees at tourist spots',
                        'Personal dining expenses and structural tipping allowances'
                    ]
            ]);
        }
    }
}