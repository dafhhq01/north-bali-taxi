@extends('layouts.app')
<!DOCTYPE html>

<html lang="en">

<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Gallery | Yahya Tour Jogja - Curated Travel Experiences</title>
    {{--
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script> --}}
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&amp;family=Hanken+Grotesk:wght@500;600;700;800&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    {{--
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-surface": "#1b1b1b",
                        "surface": "#f9f9f9",
                        "surface-container-highest": "#e2e2e2",
                        "surface-container": "#eeeeee",
                        "secondary-fixed": "#e4e2e2",
                        "outline": "#7e7576",
                        "inverse-on-surface": "#f1f1f1",
                        "background-pure": "#FFFFFF",
                        "on-secondary-fixed": "#1b1c1c",
                        "primary-fixed": "#e2e2e2",
                        "surface-tint": "#5e5e5e",
                        "surface-dim": "#dadada",
                        "on-primary-container": "#848484",
                        "surface-variant": "#e2e2e2",
                        "on-tertiary": "#ffffff",
                        "surface-container-high": "#e8e8e8",
                        "on-tertiary-fixed": "#1b1b1b",
                        "on-primary-fixed": "#1b1b1b",
                        "inverse-primary": "#c6c6c6",
                        "tertiary": "#000000",
                        "outline-variant": "#cfc4c5",
                        "on-surface-variant": "#4c4546",
                        "secondary": "#5e5e5e",
                        "on-error-container": "#93000a",
                        "inverse-surface": "#303030",
                        "on-secondary-container": "#626263",
                        "tertiary-fixed": "#e2e2e2",
                        "surface-border": "#E5E5E5",
                        "tertiary-container": "#1b1b1b",
                        "on-primary-fixed-variant": "#474747",
                        "surface-container-low": "#f3f3f3",
                        "error-container": "#ffdad6",
                        "on-background": "#1b1b1b",
                        "on-tertiary-container": "#848484",
                        "on-error": "#ffffff",
                        "surface-bright": "#f9f9f9",
                        "primary-fixed-dim": "#c6c6c6",
                        "surface-container-lowest": "#ffffff",
                        "on-tertiary-fixed-variant": "#474747",
                        "secondary-fixed-dim": "#c7c6c6",
                        "on-primary": "#ffffff",
                        "secondary-container": "#e1dfdf",
                        "tertiary-fixed-dim": "#c6c6c6",
                        "on-secondary-fixed-variant": "#464747",
                        "background-subtle": "#FAFAFA",
                        "background": "#f9f9f9",
                        "primary-container": "#1b1b1b",
                        "on-secondary": "#ffffff",
                        "primary": "#000000",
                        "error": "#ba1a1a"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "section-v-padding": "160px",
                        "margin-side": "64px",
                        "grid-gutter": "32px",
                        "card-gap": "24px"
                    },
                    "fontFamily": {
                        "label-caps": ["Inter"],
                        "headline-lg": ["Hanken Grotesk"],
                        "hero-display": ["Hanken Grotesk"],
                        "body-lg": ["Inter"],
                        "headline-xl": ["Hanken Grotesk"],
                        "hero-display-mobile": ["Hanken Grotesk"],
                        "body-md": ["Inter"]
                    },
                    "fontSize": {
                        "label-caps": ["12px", { "lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "600" }],
                        "headline-lg": ["32px", { "lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "500" }],
                        "hero-display": ["96px", { "lineHeight": "104px", "letterSpacing": "-0.04em", "fontWeight": "600" }],
                        "body-lg": ["18px", { "lineHeight": "28px", "fontWeight": "400" }],
                        "headline-xl": ["64px", { "lineHeight": "72px", "letterSpacing": "-0.02em", "fontWeight": "600" }],
                        "hero-display-mobile": ["56px", { "lineHeight": "60px", "letterSpacing": "-0.03em", "fontWeight": "600" }],
                        "body-md": ["16px", { "lineHeight": "24px", "fontWeight": "400" }]
                    }
                },
            },
        }
    </script> --}}
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 300, 'GRAD' 0, 'opsz' 24;
        }

        .gallery-image-container {
            transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .gallery-image-container:hover {
            transform: scale(1.02);
        }

        .gallery-image-container:hover .overlay {
            opacity: 1;
        }

        .masonry-grid {
            columns: 1;
            column-gap: 24px;
        }

        @media (min-width: 768px) {
            .masonry-grid {
                columns: 2;
            }
        }

        @media (min-width: 1024px) {
            .masonry-grid {
                columns: 3;
            }
        }

        .masonry-item {
            break-inside: avoid;
            margin-bottom: 24px;
        }
    </style>
</head>

<body class="bg-background-pure text-on-surface antialiased selection:bg-primary selection:text-on-primary">
    @section('content')
            <!-- TopNavBar -->
            <header class="fixed w-full top-0 z-[100] bg-white border-b border-gray-200 shadow-sm">
            </header>

            <main class="pt-32 pb-section-v-padding bg-[#f9f9f9]">
                <section class="px-4 sm:px-6 md:px-margin-side max-w-[1440px] mx-auto mb-12 md:mb-24">
                    <div
                        class="flex flex-col md:flex-row md:items-end justify-between gap-6 md:gap-8 border-b border-gray-200 pb-8 md:pb-12">

                        <div class="max-w-3xl">
                            <span
                                class="font-label-caps text-xs md:text-label-caps text-red-600 uppercase tracking-widest block mb-3 md:mb-4 font-bold">
                                Visual Journal
                            </span>
                            <h1
                                class="font-headline-xl text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold tracking-tight text-black leading-[1.15] md:leading-tight uppercase">
                                Beautiful Moments in Bali.
                            </h1>
                        </div>

                        <div class="max-w-sm md:mb-2">
                            <p class="font-body-md text-sm md:text-body-md text-gray-600 leading-relaxed">
                                A curated collection of unforgettable journeys through ancient temples, pristine beaches, scenic
                                viewpoints, and the unmatched comfort of our white 7-seater fleet.
                            </p>
                        </div>

                    </div>
                </section>

                <section
                    class="px-4 sm:px-6 md:px-margin-side max-w-[1440px] mx-auto mb-10 md:mb-16 overflow-x-auto no-scrollbar flex-nowrap">
                    <div class="flex items-center gap-3 min-w-max pb-2">

                        <button
                            class="bg-red-600 text-white px-5 py-2 md:px-6 md:py-2.5 rounded-none font-label-caps text-xs md:text-label-caps font-semibold uppercase tracking-wider transition-all shadow-sm">
                            All Stories
                        </button>

                        <button
                            class="bg-white border border-gray-200 hover:border-red-600 hover:text-red-600 text-gray-700 px-5 py-2 md:px-6 md:py-2.5 rounded-none font-label-caps text-xs md:text-label-caps font-medium uppercase tracking-wider transition-all">
                            Our Fleet
                        </button>

                        <button
                            class="bg-white border border-gray-200 hover:border-red-600 hover:text-red-600 text-gray-700 px-5 py-2 md:px-6 md:py-2.5 rounded-none font-label-caps text-xs md:text-label-caps font-medium uppercase tracking-wider transition-all">
                            North Bali Tour
                        </button>

                        <button
                            class="bg-white border border-gray-200 hover:border-red-600 hover:text-red-600 text-gray-700 px-5 py-2 md:px-6 md:py-2.5 rounded-none font-label-caps text-xs md:text-label-caps font-medium uppercase tracking-wider transition-all">
                            Central Bali Tour
                        </button>

                        <button
                            class="bg-white border border-gray-200 hover:border-red-600 hover:text-red-600 text-gray-700 px-5 py-2 md:px-6 md:py-2.5 rounded-none font-label-caps text-xs md:text-label-caps font-medium uppercase tracking-wider transition-all">
                            East Bali Tour
                        </button>

                    </div>
                </section>

                <section class="px-4 sm:px-6 md:px-margin-side max-w-[1440px] mx-auto py-8 bg-[#f9f9f9]">
                    <div class="columns-1 sm:columns-2 lg:columns-3 gap-4 md:gap-grid-gutter space-y-4 md:space-y-grid-gutter">

                        <div
                            class="masonry-item gallery-image-container relative overflow-hidden rounded-none cursor-pointer group shadow-sm bg-background border border-surface-border p-4 break-inside-avoid transition-all duration-300 hover:shadow-md">
                            <div class="overflow-hidden">
                                <img class="w-full object-cover min-h-[300px] md:min-h-auto animate-fade-in transition-transform duration-700 group-hover:scale-102"
                                    alt="Lovina Beach Wild Dolphin Tour North Bali"
                                    src="{{ asset('assets/images/lovina-beach.jpg') }}" />
                            </div>
                            <div class="mt-4 flex flex-col justify-end">
                                <span class="font-label-caps text-[10px] text-red-600 uppercase mb-1 tracking-wider font-bold">
                                    North Bali
                                </span>
                                <h3
                                    class="font-headline-lg text-on-surface text-lg md:text-xl font-bold leading-tight uppercase">
                                    Lovina Beach Dolphin Watching
                                </h3>
                            </div>
                        </div>

                        <div
                            class="masonry-item gallery-image-container relative overflow-hidden rounded-none cursor-pointer group shadow-sm bg-background border border-surface-border p-4 break-inside-avoid transition-all duration-300 hover:shadow-md">
                            <div class="overflow-hidden">
                                <img class="w-full object-cover min-h-[220px] md:min-h-auto transition-transform duration-700 group-hover:scale-102"
                                    alt="Brahma Vihara Arama Buddhist Monastery Bali"
                                    src="{{ asset('assets/images/brahma-vihara-arama-monastery.jpg') }}" />
                            </div>
                            <div class="mt-4 flex flex-col justify-end">
                                <span class="font-label-caps text-[10px] text-red-600 uppercase mb-1 tracking-wider font-bold">
                                    Sacred Heritage
                                </span>
                                <h3
                                    class="font-headline-lg text-on-surface text-lg md:text-xl font-bold leading-tight uppercase">
                                    Buddhist Monastery Brahma Arama
                                </h3>
                            </div>
                        </div>

                        <div
                            class="masonry-item gallery-image-container relative overflow-hidden rounded-none cursor-pointer group shadow-sm bg-background border border-surface-border p-4 break-inside-avoid transition-all duration-300 hover:shadow-md">
                            <div class="overflow-hidden">
                                <img class="w-full aspect-square object-cover transition-transform duration-700 group-hover:scale-102"
                                    alt="Banjar Hot Springs Therapeutic Thermal Pool Bali"
                                    src="{{ asset('assets/images/banjar-hot-springs-bali.jpg') }}" />
                            </div>
                            <div class="mt-4 flex flex-col justify-end">
                                <span class="font-label-caps text-[10px] text-red-600 uppercase mb-1 tracking-wider font-bold">
                                    Wellness
                                </span>
                                <h3
                                    class="font-headline-lg text-on-surface text-lg md:text-xl font-bold leading-tight uppercase">
                                    Banjar Hot Springs Healing Pools
                                </h3>
                            </div>
                        </div>

                        <div
                            class="masonry-item gallery-image-container relative overflow-hidden rounded-none cursor-pointer group shadow-sm bg-background border border-surface-border p-4 break-inside-avoid transition-all duration-300 hover:shadow-md">
                            <div class="overflow-hidden">
                                <img class="w-full object-cover min-h-[300px] md:min-h-auto transition-transform duration-700 group-hover:scale-102"
                                    alt="Menjangan Island Snorkeling West Bali National Park"
                                    src="{{ asset('assets/images/menjangan-island-west-bali-park.jpg') }}" />
                            </div>
                            <div class="mt-4 flex flex-col justify-end">
                                <span class="font-label-caps text-[10px] text-red-600 uppercase mb-1 tracking-wider font-bold">
                                    Nature Reserve
                                </span>
                                <h3
                                    class="font-headline-lg text-on-surface text-lg md:text-xl font-bold leading-tight uppercase">
                                    Menjangan Island Marine Adventure
                                </h3>
                            </div>
                        </div>

                        <div
                            class="masonry-item gallery-image-container relative overflow-hidden rounded-none cursor-pointer group shadow-sm bg-background border border-surface-border p-4 break-inside-avoid transition-all duration-300 hover:shadow-md">
                            <div class="overflow-hidden">
                                <img class="w-full object-cover min-h-[220px] md:min-h-auto transition-transform duration-700 group-hover:scale-102"
                                    alt="Aling Aling Waterfall Cliff Jumping Bali"
                                    src="{{ asset('assets/images/aling-aling-waterfall-bali.jpg') }}" />
                            </div>
                            <div class="mt-4 flex flex-col justify-end">
                                <span class="font-label-caps text-[10px] text-red-600 uppercase mb-1 tracking-wider font-bold">
                                    Adventure
                                </span>
                                <h3
                                    class="font-headline-lg text-on-surface text-lg md:text-xl font-bold leading-tight uppercase">
                                    Aling-Aling Waterfalls
                                </h3>
                            </div>
                        </div>

                        <div
                            class="masonry-item gallery-image-container relative overflow-hidden rounded-none cursor-pointer group shadow-sm bg-background border border-surface-border p-4 break-inside-avoid transition-all duration-300 hover:shadow-md">
                            <div class="overflow-hidden">
                                <img class="w-full object-cover min-h-[300px] md:min-h-auto transition-transform duration-700 group-hover:scale-102"
                                    alt="Sekumpul Waterfall Nature Trekking North Bali"
                                    src="{{ asset('assets/images/sekumpul-waterfalls-bali.jpg') }}" />
                            </div>
                            <div class="mt-4 flex flex-col justify-end">
                                <span class="font-label-caps text-[10px] text-red-600 uppercase mb-1 tracking-wider font-bold">
                                    Iconic Nature
                                </span>
                                <h3
                                    class="font-headline-lg text-on-surface text-lg md:text-xl font-bold leading-tight uppercase">
                                    Majestic Sekumpul Waterfalls
                                </h3>
                            </div>
                        </div>

                        <div
                            class="masonry-item gallery-image-container relative overflow-hidden rounded-none cursor-pointer group shadow-sm bg-background border border-surface-border p-4 break-inside-avoid transition-all duration-300 hover:shadow-md">
                            <div class="overflow-hidden">
                                <img class="w-full aspect-[4/3] object-cover transition-transform duration-700 group-hover:scale-102"
                                    alt="Ponjok Batu Sea Temple East Bali Coastline"
                                    src="{{ asset('assets/images/ponjok-batu-temple.jpg') }}" />
                            </div>
                            <div class="mt-4 flex flex-col justify-end">
                                <span class="font-label-caps text-[10px] text-red-600 uppercase mb-1 tracking-wider font-bold">
                                    East Bali
                                </span>
                                <h3
                                    class="font-headline-lg text-on-surface text-lg md:text-xl font-bold leading-tight uppercase">
                                    Ponjok Batu Sea Temple
                                </h3>
                            </div>
                        </div>

                        <div
                            class="masonry-item gallery-image-container relative overflow-hidden rounded-none cursor-pointer group shadow-sm bg-background border border-surface-border p-4 break-inside-avoid transition-all duration-300 hover:shadow-md">
                            <div class="overflow-hidden">
                                <img class="w-full object-cover min-h-[260px] transition-transform duration-700 group-hover:scale-102"
                                    alt="Kintamani Mount Batur Volcano View Point Bali"
                                    src="{{ asset('assets/images/mount-batur-sunrise-jeep-tour-kintamani.jpg') }}" />
                            </div>
                            <div class="mt-4 flex flex-col justify-end">
                                <span class="font-label-caps text-[10px] text-red-600 uppercase mb-1 tracking-wider font-bold">
                                    Volcanic Panorama
                                </span>
                                <h3
                                    class="font-headline-lg text-on-surface text-lg md:text-xl font-bold leading-tight uppercase">
                                    Kintamani Mount Batur Overlook
                                </h3>
                            </div>
                        </div>

                        <div
                            class="masonry-item gallery-image-container relative overflow-hidden rounded-none cursor-pointer group shadow-sm bg-background border border-surface-border p-4 break-inside-avoid transition-all duration-300 hover:shadow-md">
                            <div class="overflow-hidden">
                                <img class="w-full object-cover min-h-[200px] transition-transform duration-700 group-hover:scale-102"
                                    alt="Besakih Mother Temple Mount Agung Bali"
                                    src="{{ asset('assets/images/besakih-mother-temple-bali.jpg') }}" />
                            </div>
                            <div class="mt-4 flex flex-col justify-end">
                                <span class="font-label-caps text-[10px] text-red-600 uppercase mb-1 tracking-wider font-bold">
                                    Mother Temple
                                </span>
                                <h3
                                    class="font-headline-lg text-on-surface text-lg md:text-xl font-bold leading-tight uppercase">
                                    Grand Besakih Temple Complex
                                </h3>
                            </div>
                        </div>

                        <div
                            class="masonry-item gallery-image-container relative overflow-hidden rounded-none cursor-pointer group shadow-sm bg-background border border-surface-border p-4 break-inside-avoid transition-all duration-300 hover:shadow-md">
                            <div class="overflow-hidden">
                                <img class="w-full object-cover min-h-[320px] transition-transform duration-700 group-hover:scale-102"
                                    alt="Taman Ujung Sukasada Water Palace Karangasem Bali"
                                    src="{{ asset('assets/images/taman-ujung-water-palace-bali.jpg') }}" />
                            </div>
                            <div class="mt-4 flex flex-col justify-end">
                                <span class="font-label-caps text-[10px] text-red-600 uppercase mb-1 tracking-wider font-bold">
                                    Royal Architecture
                                </span>
                                <h3
                                    class="font-headline-lg text-on-surface text-lg md:text-xl font-bold leading-tight uppercase">
                                    Taman Ujung Historic Water Palace
                                </h3>
                            </div>
                        </div>

                        <div
                            class="masonry-item gallery-image-container relative overflow-hidden rounded-none cursor-pointer group shadow-sm bg-background border border-surface-border p-4 break-inside-avoid transition-all duration-300 hover:shadow-md">
                            <div class="overflow-hidden">
                                <img class="w-full aspect-[4/3] object-cover transition-transform duration-700 group-hover:scale-102"
                                    alt="Tirta Gangga Royal Water Garden Koi Pond Bali"
                                    src="{{ asset('assets/images/tirta-gangga-water-garden.jpg') }}" />
                            </div>
                            <div class="mt-4 flex flex-col justify-end">
                                <span class="font-label-caps text-[10px] text-red-600 uppercase mb-1 tracking-wider font-bold">
                                    Cultural Heritage
                                </span>
                                <h3
                                    class="font-headline-lg text-on-surface text-lg md:text-xl font-bold leading-tight uppercase">
                                    Tirta Gangga Sacred Pools
                                </h3>
                            </div>
                        </div>

                        <div
                            class="masonry-item gallery-image-container relative overflow-hidden rounded-none cursor-pointer group shadow-sm bg-background border border-surface-border p-4 break-inside-avoid transition-all duration-300 hover:shadow-md">
                            <div class="overflow-hidden">
                                <img class="w-full object-cover min-h-[240px] transition-transform duration-700 group-hover:scale-102"
                                    alt="Pura Luhur Lempuyang Gate of Heaven Bali"
                                    src="{{ asset('assets/images/lempuyang-temple-gate-of-heaven.jpg') }}" />
                            </div>
                            <div class="mt-4 flex flex-col justify-end">
                                <span class="font-label-caps text-[10px] text-red-600 uppercase mb-1 tracking-wider font-bold">
                                    Iconic Landmark
                                </span>
                                <h3
                                    class="font-headline-lg text-on-surface text-lg md:text-xl font-bold leading-tight uppercase">
                                    Lempuyang Gate of Heaven
                                </h3>
                            </div>
                        </div>

                        <div
                            class="masonry-item gallery-image-container relative overflow-hidden rounded-none cursor-pointer group shadow-sm bg-background border border-surface-border p-4 break-inside-avoid transition-all duration-300 hover:shadow-md">
                            <div class="overflow-hidden">
                                <img class="w-full object-cover min-h-[220px] transition-transform duration-700 group-hover:scale-102"
                                    alt="Lahangan Sweet Mount Agung Viewpoint Karangasem Bali"
                                    src="{{ asset('assets/images/lahangan-sweet-viewpoint-bali.jpg') }}" />
                            </div>
                            <div class="mt-4 flex flex-col justify-end">
                                <span class="font-label-caps text-[10px] text-red-600 uppercase mb-1 tracking-wider font-bold">
                                    Epic Highlands
                                </span>
                                <h3
                                    class="font-headline-lg text-on-surface text-lg md:text-xl font-bold leading-tight uppercase">
                                    Lahangan Sweet Epic Viewpoint
                                </h3>
                            </div>
                        </div>

                        <div
                            class="masonry-item gallery-image-container relative overflow-hidden rounded-none cursor-pointer group shadow-sm bg-background border border-surface-border p-4 break-inside-avoid transition-all duration-300 hover:shadow-md">
                            <div class="overflow-hidden">
                                <img class="w-full object-cover min-h-[250px] transition-transform duration-700 group-hover:scale-102"
                                    alt="Amed Beach Black Sand Snorkeling Coastline Bali"
                                    src="{{ asset('assets/images/amed-beach-black-sand-bali.jpg') }}" />
                            </div>
                            <div class="mt-4 flex flex-col justify-end">
                                <span class="font-label-caps text-[10px] text-red-600 uppercase mb-1 tracking-wider font-bold">
                                    Coastal Paradise
                                </span>
                                <h3
                                    class="font-headline-lg text-on-surface text-lg md:text-xl font-bold leading-tight uppercase">
                                    Amed Black Sand Beach
                                </h3>
                            </div>
                        </div>

                        <div
                            class="masonry-item gallery-image-container relative overflow-hidden rounded-none cursor-pointer group shadow-sm bg-background border border-surface-border p-4 break-inside-avoid transition-all duration-300 hover:shadow-md">
                            <div class="overflow-hidden">
                                <img class="w-full object-cover min-h-[220px] transition-transform duration-700 group-hover:scale-102"
                                    alt="Twin Lake View Point Buyan Tamblingan Bali"
                                    src="{{ asset('assets/images/twin-lake-view-point-bali.jpg') }}" />
                            </div>
                            <div class="mt-4 flex flex-col justify-end">
                                <span class="font-label-caps text-[10px] text-red-600 uppercase mb-1 tracking-wider font-bold">
                                    Central Bali
                                </span>
                                <h3
                                    class="font-headline-lg text-on-surface text-lg md:text-xl font-bold leading-tight uppercase">
                                    Twin Lake View Point
                                </h3>
                            </div>
                        </div>

                        <div
                            class="masonry-item gallery-image-container relative overflow-hidden rounded-none cursor-pointer group shadow-sm bg-background border border-surface-border p-4 break-inside-avoid transition-all duration-300 hover:shadow-md">
                            <div class="overflow-hidden">
                                <img class="w-full object-cover min-h-[250px] transition-transform duration-700 group-hover:scale-102"
                                    alt="Puncak Wanagiri Monkey Conservation Central Bali"
                                    src="{{ asset('assets/images/puncak-wanagiri-monkey-conservation.jpg') }}" />
                            </div>
                            <div class="mt-4 flex flex-col justify-end">
                                <span class="font-label-caps text-[10px] text-red-600 uppercase mb-1 tracking-wider font-bold">
                                    Wildlife Sanctuary
                                </span>
                                <h3
                                    class="font-headline-lg text-on-surface text-lg md:text-xl font-bold leading-tight uppercase">
                                    Puncak Wanagiri Monkey Habitat
                                </h3>
                            </div>
                        </div>

                        <div
                            class="masonry-item gallery-image-container relative overflow-hidden rounded-none cursor-pointer group shadow-sm bg-background border border-surface-border p-4 break-inside-avoid transition-all duration-300 hover:shadow-md">
                            <div class="overflow-hidden">
                                <img class="w-full object-cover min-h-[300px] transition-transform duration-700 group-hover:scale-102"
                                    alt="Ulun Danu Beratan Lake Temple Bedugul Bali"
                                    src="{{ asset('assets/images/ulun-danu-beratan-temple-bali.jpg') }}" />
                            </div>
                            <div class="mt-4 flex flex-col justify-end">
                                <span class="font-label-caps text-[10px] text-red-600 uppercase mb-1 tracking-wider font-bold">
                                    Iconic Temple
                                </span>
                                <h3
                                    class="font-headline-lg text-on-surface text-lg md:text-xl font-bold leading-tight uppercase">
                                    Ulun Danu Beratan Lake Temple
                                </h3>
                            </div>
                        </div>

                        <div
                            class="masonry-item gallery-image-container relative overflow-hidden rounded-none cursor-pointer group shadow-sm bg-background border border-surface-border p-4 break-inside-avoid transition-all duration-300 hover:shadow-md">
                            <div class="overflow-hidden">
                                <img class="w-full object-cover min-h-[220px] transition-transform duration-700 group-hover:scale-102"
                                    alt="Bali Botanical Garden Bedugul Rainforest"
                                    src="{{ asset('assets/images/botanical-garden.jpg') }}" />
                            </div>
                            <div class="mt-4 flex flex-col justify-end">
                                <span class="font-label-caps text-[10px] text-red-600 uppercase mb-1 tracking-wider font-bold">
                                    Flora Reserves
                                </span>
                                <h3
                                    class="font-headline-lg text-on-surface text-lg md:text-xl font-bold leading-tight uppercase">
                                    Bedugul Botanical Garden
                                </h3>
                            </div>
                        </div>

                        <div
                            class="masonry-item gallery-image-container relative overflow-hidden rounded-none cursor-pointer group shadow-sm bg-background border border-surface-border p-4 break-inside-avoid transition-all duration-300 hover:shadow-md">
                            <div class="overflow-hidden">
                                <img class="w-full object-cover min-h-[250px] transition-transform duration-700 group-hover:scale-102"
                                    alt="Jatiluwih Rice Terrace UNESCO World Heritage Bali"
                                    src="{{ asset('assets/images/jatiluwih-rice-terrace-unesco-bali.jpg') }}" />
                            </div>
                            <div class="mt-4 flex flex-col justify-end">
                                <span class="font-label-caps text-[10px] text-red-600 uppercase mb-1 tracking-wider font-bold">
                                    UNESCO Heritage
                                </span>
                                <h3
                                    class="font-headline-lg text-on-surface text-lg md:text-xl font-bold leading-tight uppercase">
                                    Jatiluwih Emerald Rice Terraces
                                </h3>
                            </div>
                        </div>

                        <div
                            class="masonry-item gallery-image-container relative overflow-hidden rounded-none cursor-pointer group shadow-sm bg-background border border-surface-border p-4 break-inside-avoid transition-all duration-300 hover:shadow-md">
                            <div class="overflow-hidden">
                                <img class="w-full aspect-video object-cover transition-transform duration-700 group-hover:scale-102"
                                    alt="White Daihatsu Xenia Private Tour Fleet North Bali Taxi"
                                    src="{{ asset('assets/images/white-daihatsu-xenia-fleet.jpg') }}" />
                            </div>
                            <div class="mt-4 flex flex-col justify-end">
                                <span class="font-label-caps text-[10px] text-red-600 uppercase mb-1 tracking-wider font-bold">
                                    Comfort Fleet
                                </span>
                                <h3
                                    class="font-headline-lg text-on-surface text-lg md:text-xl font-bold leading-tight uppercase">
                                    Our White Xenia 7-Seater
                                </h3>
                            </div>
                        </div>

                    </div>
                </section>

                <section class="px-4 sm:px-6 md:px-margin-side max-w-[1440px] mx-auto mt-16 md:mt-section-v-padding mb-12">
                    <div
                        class="bg-black rounded-none p-8 py-16 md:p-24 flex flex-col items-center text-center overflow-hidden relative shadow-lg">
                        <div
                            class="absolute inset-0 opacity-10 bg-[url('https://images.unsplash.com/photo-1540316440269-80b6294711f7?q=80&w=2000')] bg-cover bg-center mix-blend-overlay pointer-events-none">
                        </div>

                        <div class="relative z-10 max-w-2xl balance-text">
                            <h2
                                class="font-headline-xl text-3xl sm:text-4xl md:text-headline-xl text-white mb-5 md:mb-8 font-bold leading-tight uppercase">
                                Ready to Write Your Own Bali Story?
                            </h2>
                            <p class="font-body-lg text-sm md:text-body-lg text-gray-300 mb-8 md:mb-12 leading-relaxed">
                                Every stunning destination in this gallery is just a comfortable ride away. Let North Bali Taxi
                                design a private custom tour package that exceeds your travel dreams.
                            </p>
                            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center w-full">

                                <a href="{{ route('tours.index') }}"
                                    class="bg-red-600 text-white w-full sm:w-auto px-8 md:px-12 py-4 md:py-5 rounded-none font-label-caps text-xs md:text-label-caps font-bold hover:bg-red-700 active:scale-98 transition-all flex items-center justify-center gap-2 uppercase tracking-wider">
                                    <span>Explore Our Tour Packages</span>
                                    <span class="material-symbols-outlined text-lg">arrow_forward</span>
                                </a>

                                <a href="https://wa.me/6281338011404?text=Hi%20North%20Bali%20Taxi,%20I'm%20interested%20in%20booking%20a%20tour%20package."
                                    target="_blank" rel="noopener noreferrer"
                                    class="border border-white/30 text-white w-full sm:w-auto px-8 md:px-12 py-4 md:py-5 rounded-none font-label-caps text-xs md:text-label-caps font-bold hover:bg-white/10 active:scale-98 transition-all flex items-center justify-center text-center uppercase tracking-wider">
                                    Contact WhatsApp Service
                                </a>

                            </div>
                        </div>
                    </div>
                </section>
            </main>
            <!-- Overlay Micro-interaction script -->
            <script>
                document.querySelectorAll('.gallery-image-container').forEach(item => {
                    item.addEventListener('click', () => {
                        // Here one could implement a lightbox, for now we simulate the interaction
                        console.log('Opening full-screen view for: ' + item.querySelector('h3').innerText);
                    });
                });

                // Simple scroll reveal
                const observerOptions = {
                    threshold: 0.1
                };

                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('opacity-100', 'translate-y-0');
                            entry.target.classList.remove('opacity-0', 'translate-y-8');
                        }
                    });
                }, observerOptions);

                document.querySelectorAll('.masonry-item').forEach(el => {
                    el.classList.add('transition-all', 'duration-700', 'opacity-0', 'translate-y-8');
                    observer.observe(el);
                });
            </script>
        </body>

        </html>
    @endsection