@extends('layouts.app')
<!DOCTYPE html>

<html class="scroll-smooth" lang="en">

<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Ghazy Tour | Premium Yogyakarta Travel &amp; Concierge</title>
    {{--
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script> --}}
    <link
        href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;800&amp;family=Inter:wght@400;500;600&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <style>
        body {
            background-color: #FFFFFF;
            color: #000000;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .editorial-shadow {
            box-shadow: 0px 10px 40px rgba(0, 0, 0, 0.04);
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
    </style>
</head>

<body class="antialiased selection:bg-primary selection:text-on-primary">
    <!-- 1. Premium Navigation -->
    @section('content')
            <main>

                <section
                    class="relative min-h-[680px] sm:h-screen sm:min-h-[600px] sm:max-h-[850px] flex items-center justify-center overflow-hidden pt-28 sm:pt-0">

                    <div class="absolute inset-0 z-0">
                        <img alt="Ulun Danu Beratan Temple, Bali" class="w-full h-full object-cover"
                            src="{{ asset('assets/images/bali-gateway.jpg') }}" />
                        <div class="absolute inset-0 bg-black/40"></div>
                    </div>

                    <div
                        class="relative z-10 w-full px-6 md:px-12 max-w-[1440px] mx-auto text-white flex flex-col items-center justify-center text-center py-12 sm:py-0">
                        <div class="max-w-3xl space-y-6 md:space-y-8 flex flex-col items-center">

                            <h1
                                class="font-hero-display text-3xl sm:text-4xl md:text-5xl lg:text-5xl font-bold tracking-tight leading-tight uppercase">
                                Discover Bali Through Fun, Easy & Memorable Experiences
                            </h1>

                            <p
                                class="font-body-lg text-sm sm:text-base md:text-xl max-w-[95%] sm:max-w-2xl opacity-90 leading-relaxed font-normal">
                                Enjoy premium car rental services and the best travel experiences in Bali. Find cultural beauty,
                                natural wonders, and iconic destinations with our professional team.
                            </p>

                            <div class="flex flex-col sm:flex-row gap-4 pt-4 w-full sm:w-auto justify-center items-center">

                                <a href="{{ route('tours.index') }}"
                                    class="w-fit sm:w-auto bg-red-600 text-white px-8 py-4 font-label-caps text-label-caps flex items-center justify-center gap-2 hover:bg-red-700 transition-all shadow-lg text-sm md:text-base font-semibold uppercase tracking-wider">
                                    Book Your Adventures
                                    <span class="material-symbols-outlined text-[18px] md:text-[20px]">arrow_outward</span>
                                </a>

                                <a href="https://wa.me/6281338011404?text=Hi North Bali Taxi, I'm interested in booking a tour."
                                    target="_blank" rel="noopener noreferrer"
                                    class="w-fit sm:w-auto border border-white text-white px-8 py-4 font-label-caps text-label-caps flex items-center justify-center hover:bg-white/10 transition-all text-sm md:text-base font-medium uppercase tracking-wider">
                                    Contact Us
                                </a>

                            </div>

                        </div>
                    </div>
                </section>

                <section class="bg-white py-12 md:py-16 border-b border-zinc-850">
                    <div class="px-6 md:px-12 max-w-[1440px] mx-auto">

                        <div
                            class="grid grid-cols-2 lg:grid-cols-4 gap-y-10 gap-x-6 divide-x-0 divide-y divide-zinc-800 md:divide-y-0 lg:divide-x lg:divide-zinc-800">

                            <div class="space-y-1 text-center lg:text-left lg:pl-0">
                                <p class="font-hero-display text-4xl md:text-5xl font-bold tracking-tight text-red-600">
                                    5+
                                </p>
                                <p class="text-[11px] font-bold tracking-widest text-zinc-400 uppercase">
                                    Years Experience
                                </p>
                            </div>

                            <div class="space-y-1 text-center lg:text-left pt-6 md:pt-0 lg:pl-10">
                                <p class="font-hero-display text-4xl md:text-5xl font-bold tracking-tight text-black">
                                    500+
                                </p>
                                <p class="text-[11px] font-bold tracking-widest text-zinc-400 uppercase">
                                    Happy Clients
                                </p>
                            </div>

                            <div class="space-y-1 text-center lg:text-left pt-6 md:pt-0 lg:pl-10">
                                <p class="font-hero-display text-4xl md:text-5xl font-bold tracking-tight text-black">
                                    100+
                                </p>
                                <p class="text-[11px] font-bold tracking-widest text-zinc-400 uppercase">
                                    Premium Fleets
                                </p>
                            </div>

                            <div class="space-y-1 text-center lg:text-left pt-6 md:pt-0 lg:pl-10">
                                <p
                                    class="font-hero-display text-4xl md:text-5xl font-bold tracking-tight flex items-center justify-center lg:justify-start gap-1 text-black">
                                    4.9
                                    <span class="material-symbols-outlined text-red-600 text-2xl md:text-3xl"
                                        style="font-variation-settings: 'FILL' 1;">
                                        star
                                    </span>
                                </p>
                                <p class="text-[11px] font-bold tracking-widest text-zinc-400 uppercase">
                                    Customer Rating
                                </p>
                            </div>

                        </div>
                    </div>
                </section>

                <section class="py-20 md:py-32 px-6 md:px-12 max-w-[1440px] mx-auto id=" about">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-20 items-stretch">

                        <div class="lg:col-span-5 flex flex-col justify-between space-y-8 lg:space-y-0">
                            <div class="space-y-4">
                                <p class="text-xs uppercase text-red-600 tracking-widest font-bold">
                                    Who We Are
                                </p>
                                <h2
                                    class="font-hero-display text-3xl sm:text-4xl md:text-5xl font-bold tracking-tight leading-none text-zinc-950 uppercase">
                                    Crafting Premium Journeys <br class="hidden md:inline">Since 2018
                                </h2>
                            </div>

                            <div class="hidden lg:block w-full h-[1px] bg-zinc-200 my-6"></div>

                            <div class="hidden lg:block">
                                <p class="text-xs text-zinc-400 tracking-wider uppercase font-medium">
                                    North Bali Private Transport & Concierge
                                </p>
                            </div>
                        </div>

                        <div class="lg:col-span-7 flex flex-col justify-between gap-10">

                            <div
                                class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8 text-sm leading-relaxed text-zinc-600 font-normal">
                                <p>
                                    North Bali Taxi was established with a singular focus: to elevate your Balinese travel
                                    experience into something completely seamless, safe, and profoundly memorable. We operate on
                                    the principle that transport should never be a chore, but an integral part of your island
                                    luxury.
                                </p>
                                <p>
                                    Backed by an immaculately maintained fleet, seasoned professional drivers, and deep-rooted
                                    insider knowledge of Bali's hidden gems, we ensure you explore the majestic landscapes and
                                    cultural heritage of the north coast with absolute peace of mind.
                                </p>
                            </div>

                            <div class="w-full aspect-[16/10] md:aspect-[21/9] overflow-hidden bg-zinc-100 shadow-md">
                                <img alt="Scenic Munduk Bali Highway"
                                    class="w-full h-full object-cover grayscale-[20%] hover:grayscale-0 transition-all duration-700"
                                    src="{{ asset('assets/images/north-bali-taxi.jpg') }}" />
                                {{-- Sembari merapikan halaman, kamu bisa mengganti file 'tugu-jogja.jpg' di atas dengan asset
                                pemandangan Bali Utara seperti Munduk atau Danau Tamblingan --}}
                            </div>

                        </div>

                    </div>
                </section>

                <!-- 5. Why Choose Us (Bento Grid) -->
                <section class="bg-white py-20 md:py-32 border-b border-zinc-200">
                    <div class="px-6 md:px-12 max-w-[1440px] mx-auto">

                        <div class="mb-12 md:mb-20">
                            <p class="text-xs uppercase text-red-600 tracking-widest font-bold mb-3">
                                Our Core Values
                            </p>
                            <h2
                                class="font-hero-display text-3xl sm:text-4xl md:text-5xl font-bold tracking-tight text-zinc-950 uppercase">
                                Why Choose North Bali Taxi?
                            </h2>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-12 border-t border-l border-zinc-200">

                            <div
                                class="md:col-span-4 p-8 md:p-10 border-r border-b border-zinc-200 space-y-4 flex flex-col justify-between">
                                <div class="space-y-4">
                                    <span class="material-symbols-outlined text-3xl text-red-600">verified_user</span>
                                    <h3 class="font-hero-display text-xl font-bold uppercase text-zinc-950">Professional Drivers
                                    </h3>
                                    <p class="text-sm text-zinc-600 leading-relaxed font-normal">
                                        Experienced, courteous drivers who possess deep knowledge of Bali's routes, ensuring
                                        your safety and comfort at every turn.
                                    </p>
                                </div>
                            </div>

                            <div
                                class="md:col-span-8 border-r border-b border-zinc-200 flex flex-col sm:flex-row items-stretch">
                                <div class="p-8 md:p-10 space-y-4 w-full sm:w-1/2 flex flex-col justify-center">
                                    <span class="material-symbols-outlined text-3xl text-zinc-950">directions_car</span>
                                    <h3 class="font-hero-display text-xl font-bold uppercase text-zinc-950">Immaculate Fleet
                                    </h3>
                                    <p class="text-sm text-zinc-600 leading-relaxed font-normal">
                                        Our entire vehicle collection is meticulously maintained and regularly serviced to
                                        guarantee a seamless, breakdown-free journey.
                                    </p>
                                </div>
                                <div class="w-full sm:w-1/2 h-[220px] sm:h-auto bg-zinc-100">
                                    <img alt="Luxury Interior"
                                        class="w-full h-full object-cover grayscale-[30%] hover:grayscale-0 transition-all duration-500"
                                        src="{{ asset('assets/images/interior.jpg') }}" />
                                </div>
                            </div>

                            <div
                                class="md:col-span-7 p-8 md:p-10 border-r border-b border-zinc-200 space-y-4 flex flex-col justify-between">
                                <div class="space-y-4">
                                    <span class="material-symbols-outlined text-3xl text-zinc-950">map</span>
                                    <h3 class="font-hero-display text-xl font-bold uppercase text-zinc-950">Local Insider
                                        Secrets</h3>
                                    <p class="text-sm text-zinc-600 leading-relaxed font-normal">
                                        Discover hidden waterfalls, authentic culinary spots, and serene cultural points that
                                        ordinary tourists often miss entirely.
                                    </p>
                                </div>
                            </div>

                            <div
                                class="md:col-span-5 p-8 md:p-10 border-r border-b border-zinc-200 space-y-4 flex flex-col justify-between">
                                <div class="space-y-4">
                                    <span class="material-symbols-outlined text-3xl text-zinc-950">event_available</span>
                                    <h3 class="font-hero-display text-xl font-bold uppercase text-zinc-950">Tailored Itineraries
                                    </h3>
                                    <p class="text-sm text-zinc-600 leading-relaxed font-normal">
                                        Complete structural freedom. Customize your departure times and destinations according
                                        to your personal pace and preferences.
                                    </p>
                                </div>
                            </div>

                            <div
                                class="md:col-span-6 p-8 md:p-10 border-r border-b border-zinc-200 space-y-4 flex flex-col justify-between">
                                <div class="space-y-4">
                                    <span class="material-symbols-outlined text-3xl text-zinc-950">support_agent</span>
                                    <h3 class="font-hero-display text-xl font-bold uppercase text-zinc-950">24/7 Concierge
                                        Support</h3>
                                    <p class="text-sm text-zinc-600 leading-relaxed font-normal">
                                        Our dedicated dispatch and support team remains standing by around the clock to handle
                                        sudden changes, requests, or questions.
                                    </p>
                                </div>
                            </div>

                            <a href="{{ route('tours.index') }}"
                                class="md:col-span-6 bg-zinc-950 text-white p-8 md:p-10 border-r border-b border-zinc-950 flex flex-row items-center justify-between group cursor-pointer transition-all hover:bg-red-600 duration-500">
                                <div class="space-y-3 pr-4">
                                    <h3 class="font-hero-display text-xl font-bold uppercase tracking-tight">
                                        Experience Premium Travel
                                    </h3>
                                    <p
                                        class="text-xs text-zinc-400 group-hover:text-white/90 transition-colors leading-relaxed font-normal max-w-sm">
                                        More than just transport, we offer an exclusive gateway to exceptional luxury and
                                        comfort across the island.
                                    </p>
                                </div>
                                <span
                                    class="material-symbols-outlined text-3xl group-hover:translate-x-2 transition-transform shrink-0 duration-500">
                                    arrow_forward
                                </span>
                            </a>

                        </div>
                    </div>
                </section>

                <section class="py-20 md:py-32 px-6 md:px-12 max-w-[1440px] mx-auto" id="tours">

                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end mb-12 md:mb-20 gap-6">
                        <div class="max-w-2xl">
                            <p class="text-xs uppercase text-red-600 tracking-widest font-bold mb-3">
                                Curated Expeditions
                            </p>
                            <h2
                                class="font-hero-display text-3xl sm:text-4xl md:text-5xl font-bold tracking-tight text-zinc-950 uppercase">
                                Featured Travel Packages
                            </h2>
                        </div>

                        <a href="{{ route('tours.index') }}"
                            class="inline-flex items-center gap-2 text-xs uppercase font-bold tracking-widest text-zinc-950 border-b-2 border-zinc-950 pb-1 hover:text-red-600 hover:border-red-600 transition-all duration-300 shrink-0">
                            View All Packages <span class="material-symbols-outlined text-sm">arrow_outward</span>
                        </a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-6 gap-y-12">

                        @forelse ($featuredTours as $t)
                            <div class="group cursor-pointer flex flex-col justify-between"
                                onclick="window.location='{{ route('tours.show', $t->slug) }}'">

                                <div>
                                    <div class="aspect-[3/4] overflow-hidden mb-5 relative bg-zinc-100 shadow-sm">
                                        <img alt="{{ $t->title }}"
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out"
                                            src="{{ \Illuminate\Support\Str::contains($t->image_thumbnail, 'http') ? $t->image_thumbnail : Storage::url($t->image_thumbnail) }}" />

                                        <div
                                            class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition-colors duration-500">
                                        </div>

                                        <div
                                            class="absolute bottom-4 right-4 bg-zinc-950/80 backdrop-blur-md w-9 h-9 text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-500 transform translate-y-2 group-hover:translate-y-0">
                                            <span class="material-symbols-outlined text-sm">north_east</span>
                                        </div>
                                    </div>

                                    <p class="text-[11px] font-bold tracking-widest text-zinc-400 uppercase mb-2">
                                        {{ $t->tour_type }}
                                    </p>

                                    <h3
                                        class="font-hero-display text-lg font-bold text-zinc-950 uppercase tracking-tight line-clamp-1 group-hover:text-red-600 transition-colors duration-300 mb-4">
                                        {{ $t->title }}
                                    </h3>
                                </div>

                                <div class="flex justify-between items-center border-t border-zinc-200 pt-4 mt-auto">
                                    <span class="text-[10px] font-semibold tracking-widest text-zinc-400 uppercase">
                                        Starting From
                                    </span>
                                    <span
                                        class="font-hero-display font-bold text-base text-zinc-950 group-hover:text-red-600 transition-colors">
                                        IDR {{ str_replace('Mulai dari Rp ', '', $t->price_label) }} <span
                                            class="text-[10px] font-normal text-zinc-400 lowercase font-sans">/ pax</span>
                                    </span>
                                </div>

                            </div>
                        @empty
                            <div class="col-span-full text-center py-16 border border-dashed border-zinc-300 text-zinc-400">
                                <p class="text-sm tracking-wider uppercase font-medium">No tour packages available at the moment.
                                </p>
                            </div>
                        @endforelse

                    </div>
                </section>

                <!-- 7. Vehicle Rental -->
                <section class="bg-white py-16 md:py-section-v-padding" id="rentals">
                    <div class="px-6 md:px-margin-side max-w-[1440px] mx-auto">

                        <div class="mb-10 md:mb-16 text-left md:text-center">
                            <p
                                class="font-label-caps text-xs md:text-label-caps uppercase text-red-600 mb-2 md:mb-4 font-bold tracking-wider relative inline-block">
                                Our Premium Fleet
                            </p>
                            <h2
                                class="font-headline-xl text-2xl sm:text-3xl md:text-headline-xl font-bold tracking-tight text-balance text-primary uppercase">
                                Comfortable Transport Services
                            </h2>
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

                            <div class="bg-white flex flex-col md:flex-row border border-surface-border group relative">
                                <div
                                    class="w-full md:w-1/2 aspect-[16/10] md:aspect-auto relative bg-surface-container-low flex items-center justify-center p-6">
                                    <img class="w-full h-full object-contain transition-transform duration-700 ease-out group-hover:scale-102"
                                        src="{{ asset('assets/images/daihatsu-xenia.jpg') }}"
                                        alt="North Bali Taxi - Daihatsu Xenia White" />
                                </div>

                                <div class="w-full md:w-1/2 p-6 md:p-8 flex flex-col justify-between gap-6">
                                    <div class="space-y-3">
                                        <div class="flex items-center justify-between flex-wrap gap-2">
                                            <h3
                                                class="font-headline-lg text-lg md:text-headline-lg font-bold text-on-surface uppercase">
                                                Full-Day Tour
                                            </h3>
                                            <span
                                                class="bg-red-600 text-white text-[9px] font-bold uppercase tracking-wider px-2.5 py-0.5">
                                                Recommended
                                            </span>
                                        </div>
                                        <p
                                            class="font-body-md text-sm md:text-body-md text-on-secondary-container opacity-90 leading-relaxed">
                                            Explore beautiful Bali destinations at your own pace with our private pristine white
                                            7-seater MPV.
                                        </p>

                                        <div class="space-y-2 pt-2 border-t border-surface-border">
                                            <div class="flex items-center gap-3 text-xs md:text-sm text-on-secondary-container">
                                                <span class="material-symbols-outlined text-red-600 text-xl">groups</span>
                                                Comfortably up to 7 Seats
                                            </div>
                                            <div class="flex items-center gap-3 text-xs md:text-sm text-on-secondary-container">
                                                <span class="material-symbols-outlined text-red-600 text-xl">schedule</span>
                                                10 Hours Service Duration
                                            </div>
                                            <div class="flex items-center gap-3 text-xs md:text-sm text-on-secondary-container">
                                                <span class="material-symbols-outlined text-red-600 text-xl">local_taxi</span>
                                                Includes Car, Professional Driver & Fuel
                                            </div>
                                        </div>
                                    </div>

                                    <div class="flex justify-between items-center border-t border-surface-border pt-4 mt-auto">
                                        <div>
                                            <p
                                                class="text-[10px] md:text-xs font-label-caps uppercase text-on-secondary-container/70 tracking-wider">
                                                All-Inclusive Rate
                                            </p>
                                            <p class="text-xl md:text-lg font-bold text-primary">
                                                IDR 800,000 <span class="text-xs font-normal text-on-secondary-container/70">/
                                                    trip</span>
                                            </p>
                                        </div>
                                        <a href="https://wa.me/6281338011404?text=Hi%20North%20Bali%20Taxi%2C%20I%20would%20like%20to%20book%20a%20Full-Day%20Tour%20(10%20Hours)%20with%20the%20White%20Xenia."
                                            target="_blank" rel="noopener noreferrer"
                                            class="bg-red-600 text-white hover:bg-red-700 px-5 py-3 font-label-caps text-[11px] md:text-[8px] uppercase tracking-wider font-semibold transition-colors flex items-center gap-1.5">
                                            Book Now <span class="material-symbols-outlined text-sm">arrow_outward</span>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-white flex flex-col md:flex-row border border-surface-border group relative">
                                <div
                                    class="w-full md:w-1/2 aspect-[16/10] md:aspect-auto relative bg-surface-container-low flex items-center justify-center p-6">
                                    <img class="w-full h-full object-contain transition-transform duration-700 ease-out group-hover:scale-102"
                                        src="{{ asset('assets/images/daihatsu-xenia.jpg') }}"
                                        alt="North Bali Taxi - Daihatsu Xenia White" />
                                </div>

                                <div class="w-full md:w-1/2 p-6 md:p-8 flex flex-col justify-between gap-6">
                                    <div class="space-y-3">
                                        <div class="flex items-center justify-between flex-wrap gap-2">
                                            <h3
                                                class="font-headline-lg text-lg md:text-headline-lg font-bold text-on-surface uppercase">
                                                Half-Day Tour
                                            </h3>
                                            <span
                                                class="border border-surface-border text-on-surface-variant text-[9px] font-bold uppercase tracking-wider px-2.5 py-0.5">
                                                Short Trip
                                            </span>
                                        </div>
                                        <p
                                            class="font-body-md text-sm md:text-body-md text-on-secondary-container opacity-90 leading-relaxed">
                                            Perfect for quick getaways, dinner transfers, or shorter customized itineraries
                                            around the region.
                                        </p>

                                        <div class="space-y-2 pt-2 border-t border-surface-border">
                                            <div class="flex items-center gap-3 text-xs md:text-sm text-on-secondary-container">
                                                <span class="material-symbols-outlined text-red-600 text-xl">groups</span>
                                                Comfortably up to 7 Seats
                                            </div>
                                            <div class="flex items-center gap-3 text-xs md:text-sm text-on-secondary-container">
                                                <span class="material-symbols-outlined text-red-600 text-xl">schedule</span>
                                                6 Hours Service Duration
                                            </div>
                                            <div class="flex items-center gap-3 text-xs md:text-sm text-on-secondary-container">
                                                <span class="material-symbols-outlined text-red-600 text-xl">local_taxi</span>
                                                Includes Car, Professional Driver & Fuel
                                            </div>
                                        </div>
                                    </div>

                                    <div class="flex justify-between items-center border-t border-surface-border pt-4 mt-auto">
                                        <div>
                                            <p
                                                class="text-[10px] md:text-xs font-label-caps uppercase text-on-secondary-container/70 tracking-wider">
                                                All-Inclusive Rate
                                            </p>
                                            <p class="text-xl md:text-lg font-bold text-primary">
                                                IDR 500,000 <span class="text-xs font-normal text-on-secondary-container/70">/
                                                    trip</span>
                                            </p>
                                        </div>
                                        <a href="https://wa.me/6281338011404?text=Hi%20North%20Bali%20Taxi%2C%20I%20would%20like%20to%20book%20a%20Half-Day%20Tour%20(6%20Hours)%20with%20the%20White%20Xenia."
                                            target="_blank" rel="noopener noreferrer"
                                            class="bg-red-600 text-white hover:bg-red-700 px-5 py-3 font-label-caps text-[11px] md:text-[8px] uppercase tracking-wider font-semibold transition-colors flex items-center gap-1.5">
                                            Book Now <span class="material-symbols-outlined text-sm">arrow_outward</span>
                                        </a>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </section>

                <!-- 8. Travel Gallery -->
                <section class="py-16 md:py-section-v-padding overflow-hidden bg-background-pure" id="gallery">
                    <div class="px-6 md:px-margin-side max-w-[1440px] mx-auto mb-10 md:mb-16">
                        <p
                            class="font-label-caps text-xs md:text-label-caps uppercase text-red-600 mb-2 md:mb-4 font-semibold tracking-wider">
                            Visual Gallery
                        </p>
                        <h2
                            class="font-headline-xl text-2xl sm:text-3xl md:text-headline-xl font-bold tracking-tight text-primary text-balance uppercase">
                            Memories From Our Guests
                        </h2>
                    </div>

                    <div class="w-full overflow-hidden pointer-events-none relative select-none">
                        <div class="flex gap-4 md:gap-6 w-max animate-[marquee_30s_linear_infinite]">

                            <div
                                class="w-[180px] sm:w-[220px] md:w-[280px] aspect-[9/16] rounded-none overflow-hidden bg-surface-border">
                                <img class="w-full h-full object-cover" src="{{ asset('assets/images/lovina-beach.jpg') }}"
                                    alt="Lovina Beach Wild Dolphin Tour North Bali" />
                            </div>

                            <div
                                class="w-[180px] sm:w-[220px] md:w-[280px] aspect-[9/16] rounded-none overflow-hidden bg-surface-border">
                                <img class="w-full h-full object-cover"
                                    src="{{ asset('assets/images/brahma-vihara-arama-monastery.jpg') }}"
                                    alt="Brahma Vihara Arama Buddhist Monastery Bali" />
                            </div>

                            <div
                                class="w-[180px] sm:w-[220px] md:w-[280px] aspect-[9/16] rounded-none overflow-hidden bg-surface-border">
                                <img class="w-full h-full object-cover"
                                    src="{{ asset('assets/images/banjar-hot-springs-bali.jpg') }}"
                                    alt="Banjar Hot Springs Therapeutic Thermal Pool Bali" />
                            </div>

                            <div
                                class="w-[180px] sm:w-[220px] md:w-[280px] aspect-[9/16] rounded-none overflow-hidden bg-surface-border">
                                <img class="w-full h-full object-cover"
                                    src="{{ asset('assets/images/menjangan-island-west-bali-park.jpg') }}"
                                    alt="Menjangan Island Snorkeling West Bali National Park" />
                            </div>

                            <div
                                class="w-[180px] sm:w-[220px] md:w-[280px] aspect-[9/16] rounded-none overflow-hidden bg-surface-border">
                                <img class="w-full h-full object-cover"
                                    src="{{ asset('assets/images/sekumpul-waterfalls-bali.jpg') }}"
                                    alt="Sekumpul Waterfall Nature Trekking North Bali" />
                            </div>

                            <div
                                class="w-[180px] sm:w-[220px] md:w-[280px] aspect-[9/16] rounded-none overflow-hidden bg-surface-border">
                                <img class="w-full h-full object-cover"
                                    src="{{ asset('assets/images/ulun-danu-beratan-temple-bali.jpg') }}"
                                    alt="Ulun Danu Beratan Lake Temple Bedugul Bali" />
                            </div>

                            <div
                                class="w-[180px] sm:w-[220px] md:w-[280px] aspect-[9/16] rounded-none overflow-hidden bg-surface-border">
                                <img class="w-full h-full object-cover" src="{{ asset('assets/images/lovina-beach.jpg') }}"
                                    alt="Lovina Beach Wild Dolphin Tour North Bali" />
                            </div>

                            <div
                                class="w-[180px] sm:w-[220px] md:w-[280px] aspect-[9/16] rounded-none overflow-hidden bg-surface-border">
                                <img class="w-full h-full object-cover"
                                    src="{{ asset('assets/images/brahma-vihara-arama-monastery.jpg') }}"
                                    alt="Brahma Vihara Arama Buddhist Monastery Bali" />
                            </div>

                            <div
                                class="w-[180px] sm:w-[220px] md:w-[280px] aspect-[9/16] rounded-none overflow-hidden bg-surface-border">
                                <img class="w-full h-full object-cover"
                                    src="{{ asset('assets/images/banjar-hot-springs-bali.jpg') }}"
                                    alt="Banjar Hot Springs Therapeutic Thermal Pool Bali" />
                            </div>

                        </div>
                    </div>

                    <div class="px-6 md:px-margin-side max-w-[1440px] mx-auto mt-8 text-left">
                        <p class="text-xs md:text-sm text-on-secondary-container opacity-60 tracking-wide font-medium">
                            Use the tag <span class="text-red-600 font-semibold">#NorthBaliTaxi</span> on Instagram to get
                            featured on our website.
                        </p>
                    </div>
                </section>

                <!-- 9. Culinary Experience (Premium Bento Grid) -->
                <section class="py-16 md:py-section-v-padding bg-background-pure" id="culinary">
                    <div class="px-4 sm:px-6 md:px-margin-side max-w-[1440px] mx-auto">

                        <div class="mb-10 md:mb-16 max-w-2xl">
                            <p
                                class="font-label-caps text-xs md:text-label-caps uppercase text-red-600 mb-2 md:mb-4 font-semibold tracking-wider">
                                Taste of paradise
                            </p>
                            <h2
                                class="font-hero-display text-2xl sm:text-3xl md:text-headline-xl font-bold tracking-tight text-on-surface text-balance uppercase">
                                Authentic Balinese Culinary Exploration
                            </h2>
                            <p class="text-on-surface-variant opacity-80 mt-4 text-sm md:text-base leading-relaxed">
                                Complete your private premium journey by tasting the legendary flavors of Bali, handpicked and
                                curated specifically to satisfy your palate.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6">

                            <div
                                class="md:col-span-2 md:row-span-2 group relative rounded-none overflow-hidden bg-surface-container min-h-[350px] md:min-h-[500px] flex flex-col justify-end p-6 md:p-10 transition-all duration-500">
                                <div class="absolute inset-0">
                                    <img class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105"
                                        src="{{ asset('assets/images/culinary-betutu.jpg') }}"
                                        alt="Authentic Balinese Ayam Betutu" />
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/50 to-transparent">
                                    </div>
                                </div>

                                <div class="relative z-10 text-white max-w-xl">
                                    <span
                                        class="inline-block bg-red-600 text-white text-[10px] md:text-xs font-bold uppercase tracking-widest px-3 py-1 rounded-none mb-4">
                                        Cultural Signature
                                    </span>
                                    <h3
                                        class="font-hero-display text-xl md:text-2xl lg:text-3xl font-bold mb-2 md:mb-3 uppercase tracking-tight">
                                        Ayam Betutu & Sate Lilit
                                    </h3>
                                    <p class="text-white/80 text-xs md:text-sm md:text-body-md leading-relaxed">
                                        Savor the rich, traditional flavors of slow-cooked chicken rich in "Base Gede" spice
                                        paste, paired perfectly with minced fish skewers grilled over coconut husks for a smoky,
                                        authentic aroma.
                                    </p>
                                </div>
                            </div>

                            <div
                                class="group relative rounded-none overflow-hidden bg-surface-container min-h-[240px] flex flex-col justify-end p-6 transition-all duration-500">
                                <div class="absolute inset-0">
                                    <img class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105"
                                        src="{{ asset('assets/images/culinary-seafood.jpg') }}"
                                        alt="Kedonganan Jimbaran Seafood" />
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent">
                                    </div>
                                </div>

                                <div class="relative z-10 text-white">
                                    <span
                                        class="inline-block bg-white text-black text-[10px] font-bold uppercase tracking-widest px-2.5 py-0.5 rounded-none mb-2">
                                        Ocean Fresh
                                    </span>
                                    <h3 class="font-hero-display text-lg font-bold mb-1 uppercase tracking-tight">Sunset Seafood
                                        Grill</h3>
                                    <p class="text-white/80 text-xs leading-relaxed">
                                        Freshly caught snapper, prawns, and clams grilled with a special Balinese red chili
                                        glaze, served right on the beach side.
                                    </p>
                                </div>
                            </div>

                            <div
                                class="group relative rounded-none overflow-hidden bg-surface-container min-h-[240px] flex flex-col justify-end p-6 transition-all duration-500">
                                <div class="absolute inset-0">
                                    <img class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105"
                                        src="{{ asset('assets/images/culinary-nasicampur.jpg') }}" alt="Nasi Campur Bali" />
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent">
                                    </div>
                                </div>

                                <div class="relative z-10 text-white">
                                    <span
                                        class="inline-block bg-white text-black text-[10px] font-bold uppercase tracking-widest px-2.5 py-0.5 rounded-none mb-2">
                                        Local Heritage
                                    </span>
                                    <h3 class="font-hero-display text-lg font-bold mb-1 uppercase tracking-tight">Balinese Mixed
                                        Rice</h3>
                                    <p class="text-white/80 text-xs leading-relaxed">
                                        A beautiful plate of local rice accompanied by various side dishes: lawar, spicy
                                        shredded chicken, roasted nuts, and sambal matah.
                                    </p>
                                </div>
                            </div>

                        </div>

                        <div
                            class="mt-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 border-t border-surface-border pt-6">
                            <p class="text-xs md:text-sm text-on-surface-variant opacity-70 font-medium">
                                *All culinary stops are completely <span class="text-red-600 font-semibold">flexible</span> and
                                can be tailored to match your private trip itinerary.
                            </p>
                            <a href="#tours"
                                class="text-xs md:text-sm text-primary font-bold inline-flex items-center gap-1 group hover:text-red-600 transition-colors uppercase tracking-wider">
                                Plan Your Culinary Route
                                <svg class="w-4 h-4 transform transition-transform group-hover:translate-x-0.5" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>

                    </div>
                </section>

                <!-- 9. Testimonials -->
                <section class="py-16 md:py-section-v-padding bg-background-pure" id="testimonials">
                    <div class="px-6 md:px-margin-side max-w-[1440px] mx-auto">
                        <div class="flex flex-col lg:flex-row justify-between gap-8 lg:gap-12 items-start">

                            <div class="w-full lg:w-1/3">
                                <p
                                    class="font-label-caps text-xs md:text-label-caps uppercase text-red-600 mb-2 md:mb-4 font-semibold tracking-wider">
                                    Testimonials
                                </p>
                                <h2
                                    class="font-headline-xl text-2xl sm:text-3xl md:text-headline-xl font-bold tracking-tight text-balance uppercase">
                                    What Our Guests Say
                                </h2>
                            </div>

                            <div class="w-full lg:w-2/3 grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8 pt-4 lg:pt-0">

                                <div
                                    class="p-6 md:p-8 border border-surface-border rounded-none space-y-4 md:space-y-6 bg-background-pure">
                                    <div class="flex text-red-600 gap-0.5">
                                        <span class="material-symbols-outlined text-[20px] md:text-[24px]"
                                            style="font-variation-settings: 'FILL' 1;">star</span>
                                        <span class="material-symbols-outlined text-[20px] md:text-[24px]"
                                            style="font-variation-settings: 'FILL' 1;">star</span>
                                        <span class="material-symbols-outlined text-[20px] md:text-[24px]"
                                            style="font-variation-settings: 'FILL' 1;">star</span>
                                        <span class="material-symbols-outlined text-[20px] md:text-[24px]"
                                            style="font-variation-settings: 'FILL' 1;">star</span>
                                        <span class="material-symbols-outlined text-[20px] md:text-[24px]"
                                            style="font-variation-settings: 'FILL' 1;">star</span>
                                    </div>
                                    <p
                                        class="font-body-lg text-base md:text-body-lg italic text-on-secondary-container/90 leading-relaxed">
                                        "The service was incredibly professional. From the airport pickup to navigating hidden
                                        beaches and local dining spots that most tourists miss. Everything ran smoothly and
                                        comfortably."
                                    </p>
                                    <p
                                        class="font-label-caps text-xs md:text-label-caps text-on-secondary-container/70 tracking-wider">
                                        — Elena M., Australia
                                    </p>
                                </div>

                                <div
                                    class="p-6 md:p-8 border border-surface-border rounded-none space-y-4 md:space-y-6 bg-background-pure">
                                    <div class="flex text-red-600 gap-0.5">
                                        <span class="material-symbols-outlined text-[20px] md:text-[24px]"
                                            style="font-variation-settings: 'FILL' 1;">star</span>
                                        <span class="material-symbols-outlined text-[20px] md:text-[24px]"
                                            style="font-variation-settings: 'FILL' 1;">star</span>
                                        <span class="material-symbols-outlined text-[20px] md:text-[24px]"
                                            style="font-variation-settings: 'FILL' 1;">star</span>
                                        <span class="material-symbols-outlined text-[20px] md:text-[24px]"
                                            style="font-variation-settings: 'FILL' 1;">star</span>
                                        <span class="material-symbols-outlined text-[20px] md:text-[24px]"
                                            style="font-variation-settings: 'FILL' 1;">star</span>
                                    </div>
                                    <p
                                        class="font-body-lg text-base md:text-body-lg italic text-on-secondary-container/90 leading-relaxed">
                                        "We took a 3-day customized private tour and were absolutely thrilled with the
                                        experience. The driver was highly knowledgeable about Bali's heritage, punctual, and the
                                        car was immaculate."
                                    </p>
                                    <p
                                        class="font-label-caps text-xs md:text-label-caps text-on-secondary-container/70 tracking-wider">
                                        — David K., Singapore
                                    </p>
                                </div>

                            </div>

                        </div>
                    </div>
                </section>

                <!-- 10. Final CTA -->
                <section class="py-12 md:py-section-v-padding bg-background-pure">
                    <div class="px-6 md:px-margin-side max-w-[1440px] mx-auto">
                        <div
                            class="bg-primary text-on-primary rounded-none p-8 sm:p-12 md:p-24 text-center space-y-6 md:space-y-10 relative overflow-hidden">

                            <h2
                                class="font-headline-xl text-3xl sm:text-4xl md:text-5xl lg:text-[56px] font-bold tracking-tight text-balance max-w-4xl mx-auto leading-tight uppercase">
                                Ready to Explore Bali?
                            </h2>
                            <p
                                class="font-body-lg text-sm md:text-body-lg opacity-85 max-w-xl mx-auto leading-relaxed text-balance">
                                Secure your private car and professional driver today. Experience a seamless, safe, and
                                sophisticated journey across the Island of Gods.
                            </p>

                            <div class="pt-4">
                                <a href="https://wa.me/6281338011404" target="_blank" rel="noopener noreferrer"
                                    class="bg-on-primary text-primary px-8 py-4 md:px-12 md:py-5 rounded-none font-label-caps text-xs md:text-label-caps font-bold tracking-wider hover:bg-red-600 hover:text-white transform active:scale-98 transition-all inline-flex items-center justify-center gap-3 w-full sm:w-auto text-center">
                                    BOOK YOUR JOURNEY
                                    <span class="material-symbols-outlined text-[18px] md:text-[20px]">calendar_month</span>
                                </a>
                            </div>

                        </div>
                    </div>
                </section>
            </main>
            <script>
                // Simple scroll reveal interaction
                const observerOptions = {
                    threshold: 0.1
                };

                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('opacity-100');
                            entry.target.classList.remove('opacity-0', 'translate-y-10');
                        }
                    });
                }, observerOptions);

                document.querySelectorAll('section').forEach(section => {
                    section.classList.add('transition-all', 'duration-1000', 'opacity-0', 'translate-y-10');
                    observer.observe(section);
                });

                // Instant activation for hero
                const hero = document.querySelector('section');
                hero.classList.remove('opacity-0', 'translate-y-10');
            </script>
        </body>

        </html>
    @endsection