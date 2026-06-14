@extends('layouts.app')
<!DOCTYPE html>
<html class="scroll-smooth" lang="en">

<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Premium Car Rental | Yahya Tour Jogja</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&amp;family=Hanken+Grotesk:wght@500;600&amp;display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet">
    {{--
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script> --}}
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
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            display: inline-block;
            line-height: 1;
            text-transform: none;
            letter-spacing: normal;
            word-wrap: normal;
            white-space: nowrap;
            direction: ltr;
        }

        .luxury-shadow {
            box-shadow: 0px 10px 40px rgba(0, 0, 0, 0.04);
        }

        .asymmetric-30-70 {
            display: grid;
            grid-template-columns: 3fr 7fr;
            gap: var(--grid-gutter);
        }

        @media (max-width: 1024px) {
            .asymmetric-30-70 {
                grid-template-columns: 1fr;
            }
        }

        .mask-fade-bottom {
            -webkit-mask-image: linear-gradient(to bottom, black 80%, transparent 100%);
            mask-image: linear-gradient(to bottom, black 80%, transparent 100%);
        }
    </style>
</head>

<body class="bg-background-pure text-on-surface font-body-md antialiased overflow-x-hidden">
    @section('content')
            <header class="pt-24 pb-12 md:pt-36 md:pb-20 bg-white">
                <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-12 items-start mb-12 md:mb-20">
                        <div class="lg:col-span-8 space-y-4">
                            <span class="text-xs font-bold tracking-widest uppercase text-red-600 block font-label-caps">
                                NORTH BALI PRIVATE TRANSPORT
                            </span>
                            <h1
                                class="font-hero-display text-4xl sm:text-5xl md:text-6xl font-black uppercase tracking-tight text-black leading-[1.05]">
                                Premium Bespoke Travel Across Bali.
                            </h1>
                        </div>
                        <div class="lg:col-span-4 lg:pt-8 border-l-4 border-red-600 pl-6">
                            <p class="font-body-lg text-base md:text-lg text-secondary leading-relaxed font-normal">
                                Experience seamless island travel without compromises. We provide a fleet of pristine,
                                air-conditioned vehicles driven by professional local guides ready to chart your routes.
                            </p>
                        </div>
                    </div>

                    <div class="relative w-full aspect-[16/10] md:aspect-[21/9] overflow-hidden shadow-xl group">
                        <img class="w-full h-full object-cover transform scale-100 group-hover:scale-102 transition-transform duration-1000 ease-out"
                            src="{{ asset('assets/images/bali.jpg') }}"
                            alt="North Bali Taxi Private Tour Car Rental">
                        {{-- <div class="absolute inset-0 bg-black/10"></div> --}}
                        <div class="absolute bottom-0 left-0 bg-red-500 text-white p-6 md:p-10 max-w-md space-y-1 md:space-y-2">
                            <span
                                class="text-[10px] md:text-xs font-bold tracking-widest uppercase text-red-500 block font-label-caps">
                                PRIMARY SERVICE
                            </span>
                            <h2 class="font-hero-display text-xl sm:text-2xl md:text-3xl font-bold uppercase tracking-tight">
                                Private Trips & Northern Route Charter
                            </h2>
                        </div>
                    </div>
                </div>
            </header>

            <section class="py-12 md:py-24 bg-white">
                <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 items-start">

                        <div class="lg:sticky lg:top-28 space-y-4">
                            <span class="text-xs font-bold tracking-widest uppercase text-red-600 block font-label-caps">
                                SERVICE STANDARD
                            </span>
                            <h3
                                class="font-hero-display text-3xl sm:text-4xl font-black uppercase tracking-tight text-black leading-tight">
                                The North Bali Standard.
                            </h3>
                            <p class="font-body-md text-base text-secondary leading-relaxed">
                                Every private route is structured to offer total freedom, absolute navigation certainty, and
                                relaxation without any hidden logistical constraints.
                            </p>

                            <div class="pt-6 border-t-2 border-black/10 space-y-4 hidden sm:block">
                                <div class="flex items-center gap-3 text-sm text-black font-semibold font-body-md">
                                    <span class="material-symbols-outlined text-red-600 text-xl font-bold"
                                        style="font-variation-settings: 'FILL' 1;">commute</span>
                                    <span>Full Day 10-12 Hour Service Window</span>
                                </div>
                                <div class="flex items-center gap-3 text-sm text-black font-semibold font-body-md">
                                    <span class="material-symbols-outlined text-red-600 text-xl font-bold"
                                        style="font-variation-settings: 'FILL' 1;">local_gas_station</span>
                                    <span>All-Inclusive Vehicle, Fuel, & Driver</span>
                                </div>
                            </div>
                        </div>

                        <div class="lg:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-6">

                            <div
                                class="bg-background-pure p-8 border-2 border-black hover:border-red-600 transition-colors duration-300">
                                <div class="w-12 h-12 bg-red-500 text-white flex items-center justify-center mb-6">
                                    <span class="material-symbols-outlined text-white text-2xl font-bold">person_check</span>
                                </div>
                                <h4 class="font-hero-display text-lg font-bold uppercase tracking-tight text-black mb-2">
                                    Experienced Guides
                                </h4>
                                <p class="font-body-md text-sm text-secondary leading-relaxed">
                                    Courteous English-speaking drivers doubling as experienced route navigators, ready to fetch
                                    you directly from any villa or resort checkpoint.
                                </p>
                            </div>

                            <div
                                class="bg-background-pure p-8 border-2 border-black hover:border-red-600 transition-colors duration-300">
                                <div class="w-12 h-12 bg-red-500 text-white flex items-center justify-center mb-6">
                                    <span class="material-symbols-outlined text-white text-2xl font-bold">shield</span>
                                </div>
                                <h4 class="font-hero-display text-lg font-bold uppercase tracking-tight text-black mb-2">
                                    All-Inclusive Transparent Pricing
                                </h4>
                                <p class="font-body-md text-sm text-secondary leading-relaxed">
                                    No separate accounting calculations for fuel allocations or driver overheads—everything is
                                    locked securely into a single flat rate.
                                </p>
                            </div>

                            <div
                                class="bg-background-pure p-8 border-2 border-black hover:border-red-600 transition-colors duration-300">
                                <div class="w-12 h-12 bg-red-500 text-white flex items-center justify-center mb-6">
                                    <span class="material-symbols-outlined text-white text-2xl font-bold">star</span>
                                </div>
                                <h4 class="font-hero-display text-lg font-bold uppercase tracking-tight text-black mb-2">
                                    Absolute Route Isolation
                                </h4>
                                <p class="font-body-md text-sm text-secondary leading-relaxed">
                                    Tours run strictly as isolated private entities. No collaborative ride-sharing with
                                    unfamiliar parties to guarantee maximum space and personal safety.
                                </p>
                            </div>

                            <div
                                class="bg-background-pure p-8 border-2 border-black hover:border-red-600 transition-colors duration-300">
                                <div class="w-12 h-12 bg-red-500 text-white flex items-center justify-center mb-6">
                                    <span class="material-symbols-outlined text-white text-2xl font-bold">payments</span>
                                </div>
                                <h4 class="font-hero-display text-lg font-bold uppercase tracking-tight text-black mb-2">
                                    Optimized Fleet Tiers
                                </h4>
                                <p class="font-body-md text-sm text-secondary leading-relaxed">
                                    Flexible tariff setups mapped directly across chosen hardware profiles, scaling effortlessly
                                    from nimble multi-use hatchbacks to high-occupancy minivans.
                                </p>
                            </div>

                        </div>
                    </div>
                </div>
            </section>

            <section class="bg-white py-16 md:py-section-v-padding" id="rentals">
                <div class="px-6 md:px-margin-side max-w-[1440px] mx-auto">

                    <div class="mb-10 md:mb-16 text-left md:text-center">
                        <p
                            class="font-label-caps text-xs md:text-label-caps uppercase text-red-600 mb-2 md:mb-4 font-bold tracking-wider relative inline-block">
                            Authorized Private Transport
                        </p>
                        <h2
                            class="font-headline-xl text-2xl sm:text-3xl md:text-headline-xl font-black tracking-tight text-balance text-primary uppercase">
                            Our Fleet & Charter Services
                        </h2>
                        <div class="h-1 w-20 bg-red-600 md:mx-auto mt-4"></div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

                        <div class="bg-white flex flex-col md:flex-row border border-surface-border group relative">
                            <div
                                class="w-full md:w-1/2 aspect-[16/10] md:aspect-auto relative bg-surface-container-low flex flex-col items-center justify-center p-6 border-b md:border-b-0 md:border-r border-surface-border">
                                <img class="w-full h-auto object-contain transition-transform duration-700 ease-out group-hover:scale-102"
                                    src="{{ asset('assets/images/daihatsu-xenia.jpg') }}"
                                    alt="North Bali Taxi - White Daihatsu Xenia 7-Seater" />
                                <span
                                    class="absolute bottom-3 left-3 bg-black text-white text-[9px] font-mono tracking-widest uppercase px-2 py-0.5">
                                    Unit: Daihatsu Xenia (White)
                                </span>
                            </div>

                            <div class="w-full md:w-1/2 p-6 md:p-8 flex flex-col justify-between gap-6">
                                <div class="space-y-3">
                                    <div class="flex items-center justify-between flex-wrap gap-2">
                                        <h3
                                            class="font-headline-lg text-lg md:text-headline-lg font-bold text-on-surface uppercase">
                                            Full-Day Private Tour
                                        </h3>
                                        <span
                                            class="bg-red-600 text-white text-[9px] font-bold uppercase tracking-wider px-2.5 py-0.5">
                                            10 Hours Service
                                        </span>
                                    </div>
                                    <p
                                        class="font-body-md text-sm md:text-body-md text-on-secondary-container opacity-90 leading-relaxed">
                                        Perfect for extensive itineraries across Northern, Central, or Eastern Bali exploration
                                        checkpoints. Completely customizable route layout.
                                    </p>

                                    <div class="space-y-2 pt-2 border-t border-surface-border">
                                        <div class="flex items-center gap-3 text-xs md:text-sm text-on-secondary-container">
                                            <span class="material-symbols-outlined text-red-600 text-xl">groups</span>
                                            Comfortably up to 7 Seats Available
                                        </div>
                                        <div class="flex items-center gap-3 text-xs md:text-sm text-on-secondary-container">
                                            <span class="material-symbols-outlined text-red-600 text-xl">schedule</span>
                                            10 Hours Absolute Duration
                                        </div>
                                        <div class="flex items-center gap-3 text-xs md:text-sm text-on-secondary-container">
                                            <span class="material-symbols-outlined text-red-600 text-xl">local_taxi</span>
                                            Includes Car, Fuel, & Native Guide Driver
                                        </div>
                                    </div>
                                </div>

                                <div class="flex justify-between items-center border-t border-surface-border pt-4 mt-auto">
                                    <div>
                                        <p
                                            class="text-[10px] md:text-xs font-label-caps uppercase text-on-secondary-container/70 tracking-wider">
                                            Fixed Package Rate
                                        </p>
                                        <p class="text-lg md:text-sm font-mono font-bold text-primary">
                                            IDR 800,000 <span class="text-xs font-normal text-on-secondary-container/70">/
                                                trip</span>
                                        </p>
                                    </div>
                                    <a href="https://wa.me/6281338011404?text=Hello%20North%20Bali%20Taxi%2C%20I%20would%20like%20to%20book%20a%20Full-Day%20Private%20Tour%20(10%20Hours)%20with%20the%20White%20Xenia%20unit."
                                        target="_blank" rel="noopener noreferrer"
                                        class="bg-red-600 text-white hover:bg-red-700 px-5 py-3 font-label-caps text-[8px] uppercase tracking-wider font-semibold transition-colors flex items-center gap-1.5">
                                        Book Tour <span class="material-symbols-outlined text-sm">arrow_outward</span>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white flex flex-col md:flex-row border border-surface-border group relative">
                            <div
                                class="w-full md:w-1/2 aspect-[16/10] md:aspect-auto relative bg-surface-container-low flex flex-col items-center justify-center p-6 border-b md:border-b-0 md:border-r border-surface-border">
                                <img class="w-full h-auto object-contain transition-transform duration-700 ease-out group-hover:scale-102"
                                    src="{{ asset('assets/images/daihatsu-xenia.jpg') }}"
                                    alt="North Bali Taxi - White Daihatsu Xenia 7-Seater" />
                                <span
                                    class="absolute bottom-3 left-3 bg-black text-white text-[9px] font-mono tracking-widest uppercase px-2 py-0.5">
                                    Unit: Daihatsu Xenia (White)
                                </span>
                            </div>

                            <div class="w-full md:w-1/2 p-6 md:p-8 flex flex-col justify-between gap-6">
                                <div class="space-y-3">
                                    <div class="flex items-center justify-between flex-wrap gap-2">
                                        <h3
                                            class="font-headline-lg text-lg md:text-headline-lg font-bold text-on-surface uppercase">
                                            Half-Day Private Tour
                                        </h3>
                                        <span
                                            class="border border-surface-border text-on-surface-variant text-[9px] font-bold uppercase tracking-wider px-2.5 py-0.5">
                                            6 Hours Service
                                        </span>
                                    </div>
                                    <p
                                        class="font-body-md text-sm md:text-body-md text-on-secondary-container opacity-90 leading-relaxed">
                                        Ideal for condensed point-to-point transfers, brief regional sightseeing runs, culinary
                                        trips, or short custom excursions.
                                    </p>

                                    <div class="space-y-2 pt-2 border-t border-surface-border">
                                        <div class="flex items-center gap-3 text-xs md:text-sm text-on-secondary-container">
                                            <span class="material-symbols-outlined text-red-600 text-xl">groups</span>
                                            Comfortably up to 7 Seats Available
                                        </div>
                                        <div class="flex items-center gap-3 text-xs md:text-sm text-on-secondary-container">
                                            <span class="material-symbols-outlined text-red-600 text-xl">schedule</span>
                                            6 Hours Absolute Duration
                                        </div>
                                        <div class="flex items-center gap-3 text-xs md:text-sm text-on-secondary-container">
                                            <span class="material-symbols-outlined text-red-600 text-xl">local_taxi</span>
                                            Includes Car, Fuel, & Native Guide Driver
                                        </div>
                                    </div>
                                </div>

                                <div class="flex justify-between items-center border-t border-surface-border pt-4 mt-auto">
                                    <div>
                                        <p
                                            class="text-[10px] md:text-xs font-label-caps uppercase text-on-secondary-container/70 tracking-wider">
                                            Fixed Package Rate
                                        </p>
                                        <p class="text-lg md:text-sm font-mono font-bold text-primary">
                                            IDR 500,000 <span class="text-xs font-normal text-on-secondary-container/70">/
                                                trip</span>
                                        </p>
                                    </div>
                                    <a href="https://wa.me/6281338011404?text=Hello%20North%20Bali%20Taxi%2C%20I%20would%20like%20to%20book%20a%20Half-Day%20Private%20Tour%20(6%20Hours)%20with%20the%20White%20Xenia%20unit."
                                        target="_blank" rel="noopener noreferrer"
                                        class="bg-red-600 text-white hover:bg-red-700 px-5 py-3 font-label-caps text-[8px] uppercase tracking-wider font-semibold transition-colors flex items-center gap-1.5">
                                        Book Tour <span class="material-symbols-outlined text-sm">arrow_outward</span>
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="mt-16 pt-16 border-t-2 border-black">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                            <div class="border-2 border-red-500 bg-white p-6">
                                <div class="flex items-center justify-between mb-4 border-b border-black pb-2">
                                    <h4 class="font-headline-lg text-base font-black uppercase text-black">North Bali Route</h4>
                                    <span class="text-[10px] font-bold bg-red-500 text-white px-2 py-0.5 font-mono">REGION
                                        01</span>
                                </div>
                                <ul class="space-y-2 text-sm text-on-secondary-container font-body-md">
                                    <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-red-600"></span> Lovina
                                        Beach</li>
                                    <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-red-600"></span> Buddhist
                                        Monastery (Brahma Vihara Arama)</li>
                                    <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-red-600"></span> Banjar Hot
                                        Springs</li>
                                    <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-red-600"></span> Bali West
                                        National Park (Menjangan Island)</li>
                                    <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-red-600"></span> Aling-Aling
                                        Waterfalls</li>
                                    <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-red-600"></span> Sekumpul
                                        Waterfalls</li>
                                </ul>
                            </div>

                            <div class="border-2 border-red-500 bg-white p-6">
                                <div class="flex items-center justify-between mb-4 border-b border-black pb-2">
                                    <h4 class="font-headline-lg text-base font-black uppercase text-black">East Bali Route</h4>
                                    <span class="text-[10px] font-bold bg-red-500 text-white px-2 py-0.5 font-mono">REGION
                                        02</span>
                                </div>
                                <ul class="space-y-2 text-sm text-on-secondary-container font-body-md">
                                    <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-red-600"></span> Ponjok Batu
                                        Temple</li>
                                    <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-red-600"></span> Kintamani
                                        (Mount Batur Viewpoint)</li>
                                    <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-red-600"></span> Besakih
                                        Mother Temple</li>
                                    <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-red-600"></span> Taman Ujung
                                        Water Palace</li>
                                    <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-red-600"></span> Tirta
                                        Gangga</li>
                                    <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-red-600"></span> Lempuyang
                                        Heaven Temple</li>
                                    <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-red-600"></span> Lahangan
                                        Sweet</li>
                                    <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-red-600"></span> Amed Beach
                                    </li>
                                </ul>
                            </div>

                            <div class="border-2 border-red-500 bg-white p-6">
                                <div class="flex items-center justify-between mb-4 border-b border-black pb-2">
                                    <h4 class="font-headline-lg text-base font-black uppercase text-black">Central Bali Route
                                    </h4>
                                    <span class="text-[10px] font-bold bg-red-500 text-white px-2 py-0.5 font-mono">REGION
                                        03</span>
                                </div>
                                <ul class="space-y-2 text-sm text-on-secondary-container font-body-md">
                                    <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-red-600"></span> Twin Lake
                                        Viewpoint (Buyan & Tamblingan)</li>
                                    <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-red-600"></span> Puncak
                                        Wanagiri Monkey Conservation</li>
                                    <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-red-600"></span> Ulun Danu
                                        Beratan Temple</li>
                                    <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-red-600"></span> Bedugul
                                        Botanical Garden</li>
                                    <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-red-600"></span> Jatiluwih
                                        Rice Terraces (UNESCO Heritage)</li>
                                </ul>
                            </div>

                        </div>

                        <div
                            class="mt-8 p-6 bg-red-500 text-white flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                            <div class="space-y-1">
                                <span
                                    class="text-[10px] font-bold text-red-500 uppercase tracking-widest font-label-caps block">Point-to-Point
                                    Logistics</span>
                                <h4 class="text-xl font-bold uppercase tracking-tight font-hero-display">Need a direct hotel or
                                    airport transfer service?</h4>
                                <p class="text-xs text-white font-body-md">Rates dynamically adapt depending on your
                                    absolute destination coordinates.</p>
                            </div>
                            <a href="https://wa.me/6281338011404?text=Hello%20North%20Bali%20Taxi%2C%20I%20would%20like%20to%20inquire%20about%20the%20Transfer%20Service%20rates."
                                target="_blank" rel="noopener noreferrer"
                                class="bg-white text-black hover:bg-stone-200 px-6 py-3 font-label-caps text-xs uppercase tracking-wider font-bold transition-all">
                                Inquire Rates
                            </a>
                        </div>
                    </div>

                </div>
            </section>

            <section class="py-16 md:py-section-v-padding bg-white">
                <div class="px-6 md:px-margin-side max-w-[1440px] mx-auto">

                    <div class="mb-8 border-l-4 border-red-600 pl-4">
                        <span class="text-xs font-bold tracking-widest uppercase text-red-600 block mb-2 font-label-caps">
                            Rate Transparency
                        </span>
                        <h2
                            class="font-headline-xl text-2xl sm:text-3xl md:text-headline-lg font-black tracking-tight text-primary uppercase">
                            Service Pricing Directory
                        </h2>
                    </div>

                    <div class="flex items-start gap-2 mb-4 px-1 text-on-secondary-container md:hidden">
                        <span class="material-symbols-outlined text-base animate-pulse text-red-600">swipe_left</span>
                        <p class="text-xs leading-relaxed font-body-md">
                            Screen too narrow? <strong class="text-black">Swipe the table horizontally</strong> to view
                            capacities, package inclusions, and direct booking triggers.
                        </p>
                    </div>

                    <div class="border-1 border-slate-700 bg-white overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse min-w-[850px]">
                                <thead>
                                    <tr class="border-b-2 border-black bg-surface-container font-label-caps text-xs">
                                        <th class="p-5 font-bold uppercase tracking-wider text-black w-[25%]">Service Type</th>
                                        <th class="p-5 font-bold uppercase tracking-wider text-black w-[15%]">Capacity</th>
                                        <th class="p-5 font-bold uppercase tracking-wider text-black w-[15%]">Service Duration
                                        </th>
                                        <th class="p-5 font-bold uppercase tracking-wider text-black w-[25%]">Package Inclusions
                                        </th>
                                        <th class="p-5 font-bold uppercase tracking-wider text-black text-right w-[12%]">Rate
                                            All-In</th>
                                        <th class="p-5 font-bold uppercase tracking-wider text-black text-center w-[8%]">Action
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="text-sm font-body-md divide-y divide-surface-border">

                                    <tr class="hover:bg-background-subtle transition-colors">
                                        <td class="p-5 font-bold text-black uppercase tracking-tight">Half-Day Private Tour</td>
                                        <td class="p-5 text-on-secondary-container">1 - 7 Passengers</td>
                                        <td class="p-5 text-on-secondary-container">6 Hours / Day</td>
                                        <td class="p-5 text-on-secondary-container/80 text-xs">White Daihatsu Xenia + Driver +
                                            Fuel Gas</td>
                                        <td class="p-5 text-right font-mono font-bold text-black">IDR 500,000</td>
                                        <td class="p-5 text-center">
                                            <a href="https://wa.me/6281338011404?text=Hello%20North%20Bali%20Taxi%2C%20I%20want%20to%20book%20the%20Half-Day%20Private%20Tour%20(6%20Hours)%20for%20IDR%20500,000."
                                                target="_blank" rel="noopener noreferrer"
                                                class="inline-flex items-center gap-1 bg-black hover:bg-red-600 text-white px-4 py-2 font-label-caps text-[10px] uppercase tracking-wider font-bold transition-colors whitespace-nowrap">
                                                Book <span class="material-symbols-outlined text-xs">arrow_outward</span>
                                            </a>
                                        </td>
                                    </tr>

                                    <tr class="hover:bg-background-subtle transition-colors">
                                        <td class="p-5 font-bold text-black uppercase tracking-tight bg-red-600/5">Full-Day
                                            Private Tour</td>
                                        <td class="p-5 text-on-secondary-container bg-red-600/5">1 - 7 Passengers</td>
                                        <td class="p-5 text-on-secondary-container bg-red-600/5">10 Hours / Day</td>
                                        <td class="p-5 text-on-secondary-container/80 text-xs bg-red-600/5">White Daihatsu Xenia
                                            + Driver + Fuel Gas</td>
                                        <td class="p-5 text-right font-mono font-bold text-red-600 bg-red-600/5">IDR 800,000
                                        </td>
                                        <td class="p-5 text-center bg-red-600/5">
                                            <a href="https://wa.me/6281338011404?text=Hello%20North%20Bali%20Taxi%2C%20I%20want%20to%20book%20the%20Full-Day%20Private%20Tour%20(10%20Hours)%20for%20IDR%20800,000."
                                                target="_blank" rel="noopener noreferrer"
                                                class="inline-flex items-center gap-1 bg-red-600 hover:bg-black text-white px-4 py-2 font-label-caps text-[10px] uppercase tracking-wider font-bold transition-all whitespace-nowrap">
                                                Book <span class="material-symbols-outlined text-xs">arrow_outward</span>
                                            </a>
                                        </td>
                                    </tr>

                                    <tr class="hover:bg-background-subtle transition-colors">
                                        <td class="p-5 font-bold text-black uppercase tracking-tight">Point-to-Point Transfer
                                        </td>
                                        <td class="p-5 text-on-secondary-container">1 - 7 Passengers</td>
                                        <td class="p-5 text-on-secondary-container">One-Way Drop</td>
                                        <td class="p-5 text-on-secondary-container/80 text-xs">Direct Hotel / Airport Transport
                                            Services</td>
                                        <td class="p-5 text-right font-mono font-bold text-stone-500 italic text-xs">By Distance
                                        </td>
                                        <td class="p-5 text-center">
                                            <a href="https://wa.me/6281338011404?text=Hello%20North%20Bali%20Taxi%2C%20I%20would%20like%20to%20check%20the%20transfer%20rate.%20%0APickup%20Location%3A%20%0ADestination%3A%20"
                                                target="_blank" rel="noopener noreferrer"
                                                class="inline-flex items-center gap-1 bg-stone-800 hover:bg-black text-white px-4 py-2 font-label-caps text-[10px] uppercase tracking-wider font-bold transition-colors whitespace-nowrap">
                                                Quote <span class="material-symbols-outlined text-xs">chat</span>
                                            </a>
                                        </td>
                                    </tr>

                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div
                        class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6 text-xs font-body-md text-on-secondary-container border-t border-surface-border pt-4">
                        <div class="space-y-2">
                            <p class="flex items-center gap-2">
                                <span class="w-1.5 h-1.5 bg-red-600 block shrink-0"></span>
                                Rates do not cover destination entrance tickets, parking clearances, or activity attraction
                                fees.
                            </p>
                            <p class="flex items-center gap-2">
                                <span class="w-1.5 h-1.5 bg-red-600 block shrink-0"></span>
                                Free operational pickup service coverage applies primarily across the Northern Bali baseline
                                sectors (Singaraja / Lovina).
                            </p>
                        </div>
                        <div class="space-y-1 md:text-right border-t md:border-t-0 border-surface-border pt-4 md:pt-0">
                            <p class="font-bold text-black uppercase tracking-wide">⚠️ Variable Distance Clause:</p>
                            <p class="leading-relaxed">
                                Transfer logistics cost depends completely on your pickup and landing coordinates. Contact our
                                admin support block for fixed upfront calculation quotes.
                            </p>
                        </div>
                    </div>

                </div>
            </section>
            <!-- Interactive Scripts -->
            <script>
                // Simple fade-in effect on scroll
                const observerOptions = {
                    root: null,
                    threshold: 0.1,
                    rootMargin: '0px'
                };

                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('opacity-100');
                            entry.target.classList.remove('opacity-0', 'translate-y-10');
                        }
                    });
                }, observerOptions);

                document.querySelectorAll('section > div').forEach(el => {
                    el.classList.add('transition-all', 'duration-1000', 'opacity-0', 'translate-y-10');
                    observer.observe(el);
                });

                // Sticky Nav logic
                let lastScroll = 0;
                const nav = document.querySelector('nav');
                window.addEventListener('scroll', () => {
                    const currentScroll = window.pageYOffset;
                    if (currentScroll > lastScroll && currentScroll > 100) {
                        nav.style.transform = 'translateY(-100%)';
                    } else {
                        nav.style.transform = 'translateY(0)';
                    }
                    lastScroll = currentScroll;
                });
            </script>
        </body>

        </html>
    @endsection