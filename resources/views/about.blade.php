@extends('layouts.app')
<!DOCTYPE html>

<html class="scroll-smooth" lang="en">

<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>About Us | Yahya Tour Jogja</title>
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
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            display: inline-block;
            line-height: 1;
        }

        .text-stroke {
            -webkit-text-stroke: 1px currentColor;
            -webkit-text-fill-color: transparent;
        }

        .reveal {
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>

<body class="bg-background-pure text-on-surface font-body-md overflow-x-hidden">
    @section('content')
            <!-- TopNavBar -->
            {{-- <nav
                class="fixed w-full top-0 z-[100] bg-background-pure/80 backdrop-blur-md border-b border-surface-border shadow-sm">
                <div class="flex justify-between items-center h-20 px-4 sm:px-6 md:px-margin-side max-w-[1920px] mx-auto">
                    <div class="font-headline-lg text-headline-lg font-bold tracking-tighter text-on-surface">Yahya Tour Jogja
                    </div>
                    <div class="hidden md:flex items-center space-x-8">
                        <a class="font-label-caps text-label-caps text-on-surface-variant hover:text-primary transition-colors"
                            href="#">Home</a>
                        <a class="font-label-caps text-label-caps text-on-surface-variant hover:text-primary transition-colors"
                            href="#">Tour Packages</a>
                        <a class="font-label-caps text-label-caps text-on-surface-variant hover:text-primary transition-colors"
                            href="#">Car Rental</a>
                        <a class="font-label-caps text-label-caps text-primary border-b-2 border-primary pb-1" href="#">About
                            Us</a>
                        <a class="font-label-caps text-label-caps text-on-surface-variant hover:text-primary transition-colors"
                            href="#">Gallery</a>
                        <a class="font-label-caps text-label-caps text-on-surface-variant hover:text-primary transition-colors"
                            href="#">Blog</a>
                    </div>
                    <button
                        class="bg-primary text-on-primary px-8 h-12 rounded-full font-label-caps text-label-caps hover:opacity-80 transition-all active:scale-95">
                        Book Now
                    </button>
                </div>
            </nav> --}}
            <main>
                <section class="px-4 sm:px-6 md:px-margin-side pt-section-v-padding pb-16 md:pb-24 max-w-[1440px] mx-auto">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-grid-gutter items-end mb-12 lg:mb-20">
                        <div class="lg:col-span-7 font-hero">
                            <span
                                class="font-label-caps text-xs lg:text-label-caps text-red-600 tracking-widest block mb-4 lg:mb-6 font-semibold uppercase">
                                ESTABLISHED SINCE 2019
                            </span>
                            <h1
                                class="font-hero-display text-4xl sm:text-5xl lg:text-headline-xl max-w-4xl reveal leading-tight uppercase font-bold tracking-tight text-black">
                                Crafting Extraordinary <span class="text-red-600">Journeys</span> Across the Gods' Island.
                            </h1>
                        </div>
                        <div class="lg:col-span-5 pb-2 lg:pb-4">
                            <p class="font-body-lg text-base lg:text-body-lg text-secondary leading-relaxed reveal"
                                style="transition-delay: 100ms;">
                                Our journey began with a single mission: to guide travelers deep into the genuine essence of
                                Bali. From the breathtaking sunrise over ancient northern lakes to the hidden pristine
                                waterfalls and mystical eastern horizons, we deliver more than just transport—we create memories
                                that last a lifetime.
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-card-gap">
                        <div
                            class="col-span-1 lg:col-span-8 aspect-[4/3] lg:aspect-auto lg:h-[600px] overflow-hidden relative group">
                            <img class="w-full h-full object-cover transition-transform duration-1000 ease-out group-hover:scale-105"
                                alt="Cinematic view of Ulun Danu Beratan Temple, Bali"
                                src="{{ asset('assets/images/bali-gateway.jpg') }}" />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                            <div class="absolute bottom-6 left-6 lg:bottom-8 lg:left-8 text-white">
                                <span
                                    class="font-label-caps text-[10px] lg:text-[11px] tracking-widest opacity-80 block mb-1 uppercase">
                                    OUR SIGNATURE EXPERIENCE
                                </span>
                                <h3 class="font-hero-display text-2xl lg:text-headline-lg font-bold uppercase tracking-tight">
                                    The Majestic Lake Temple</h3>
                            </div>
                        </div>

                        <div
                            class="col-span-1 lg:col-span-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 lg:grid-rows-2 gap-card-gap lg:h-[600px]">
                            <div
                                class="bg-white p-6 sm:p-8 lg:p-10 flex flex-col justify-between border-t-4 border-red-600 border-x border-b border-surface-border min-h-[240px] sm:min-h-0 shadow-sm">
                                <span class="material-symbols-outlined text-4xl text-red-600 w-fit">verified_user</span>
                                <div>
                                    <h4
                                        class="font-hero-display text-xl lg:text-2xl font-bold uppercase tracking-tight mb-2 text-black">
                                        Crafted by Local Experts
                                    </h4>
                                    <p class="text-secondary text-sm lg:text-base leading-relaxed">
                                        Every single itinerary is meticulously curated by professional local guides who know
                                        every hidden gem and scenic route in North, East, and Central Bali.
                                    </p>
                                </div>
                            </div>

                            <div class="overflow-hidden relative group aspect-[4/3] sm:aspect-auto h-full">
                                <img class="w-full h-full object-cover transition-transform duration-1000 ease-out group-hover:scale-105"
                                    alt="Scenic driving route in Bali" src="{{ asset('assets/images/north-bali-taxi.jpg') }}" />
                            </div>
                        </div>
                    </div>
                </section>

                <section class="bg-zinc-50 py-16 lg:py-24 border-y border-surface-border">
                    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 md:px-margin-side">
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-y-10 gap-x-6 lg:gap-x-grid-gutter text-center">

                            <div class="reveal">
                                <div class="font-hero-display text-4xl lg:text-headline-xl font-bold text-black mb-1 lg:mb-2">5+
                                </div>
                                <div
                                    class="font-label-caps text-[10px] lg:text-label-caps text-secondary tracking-widest font-semibold uppercase">
                                    Years of Excellence
                                </div>
                            </div>

                            <div class="reveal" style="transition-delay: 100ms;">
                                <div class="font-hero-display text-4xl lg:text-headline-xl font-bold text-red-600 mb-1 lg:mb-2">
                                    1.2K+</div>
                                <div
                                    class="font-label-caps text-[10px] lg:text-label-caps text-secondary tracking-widest font-semibold uppercase">
                                    Happy Travelers
                                </div>
                            </div>

                            <div class="reveal" style="transition-delay: 200ms;">
                                <div class="font-hero-display text-4xl lg:text-headline-xl font-bold text-black mb-1 lg:mb-2">
                                    15+</div>
                                <div
                                    class="font-label-caps text-[10px] lg:text-label-caps text-secondary tracking-widest font-semibold uppercase">
                                    Bespoke Tour Routes
                                </div>
                            </div>

                            <div class="reveal" style="transition-delay: 300ms;">
                                <div class="font-hero-display text-4xl lg:text-headline-xl font-bold text-red-600 mb-1 lg:mb-2">
                                    4.9</div>
                                <div
                                    class="font-label-caps text-[10px] lg:text-label-caps text-secondary tracking-widest font-semibold uppercase">
                                    Average Client Rating
                                </div>
                            </div>

                        </div>
                    </div>
                </section>

                <section class="px-4 sm:px-6 md:px-margin-side py-section-v-padding max-w-[1440px] mx-auto">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-12 lg:mb-20 gap-6">
                        <div class="max-w-2xl">
                            <span
                                class="font-label-caps text-xs lg:text-label-caps text-red-600 tracking-widest block mb-4 lg:mb-6 font-semibold uppercase">
                                WHY CHOOSE US
                            </span>
                            <h2
                                class="font-hero-display text-3xl lg:text-headline-xl font-bold uppercase tracking-tight text-black leading-tight">
                                Why Travel with North Bali Taxi
                            </h2>
                        </div>
                        <div class="max-w-xs md:text-right">
                            <p class="font-body-md text-secondary italic leading-relaxed text-sm lg:text-base">
                                Because uncompromised safety, pristine comfort, and deep local knowledge are the foundations of
                                an unforgettable Balinese escape.
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-card-gap">

                        <div
                            class="bg-white border-t-4 border-red-600 border-x border-b border-surface-border p-6 lg:p-8 flex flex-col justify-between group hover:shadow-lg transition-all duration-500">
                            <div>
                                <div
                                    class="w-12 h-12 bg-zinc-100 flex items-center justify-center mb-6 border border-surface-border group-hover:bg-red-600 group-hover:text-white transition-colors duration-500">
                                    <span
                                        class="material-symbols-outlined text-red-600 group-hover:text-white transition-colors">explore</span>
                                </div>
                                <h3
                                    class="font-hero-display text-xl lg:text-2xl font-bold uppercase tracking-tight text-black mb-3">
                                    Profound Local Insights
                                </h3>
                                <p class="text-secondary text-sm lg:text-base leading-relaxed">
                                    Guided exclusively by professional drivers who were born and raised in Bali. Navigate secret
                                    pathways, skip the massive tourist traffic, and unlock authentic cultural hidden gems.
                                </p>
                            </div>
                            <div class="mt-8 pt-6 border-t border-surface-border/40 overflow-hidden">
                                <img class="w-full h-32 object-cover grayscale opacity-40 group-hover:grayscale-0 group-hover:opacity-100 group-hover:scale-105 transition-all duration-700 ease-out"
                                    alt="Minimalist driving map of North and Central Bali routes"
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuCmE4ai079ytaRzc0TTy2nE3IcRZJb_YAnJeODWsZxwSYDwRr8YXszz7sReHTLnWCvIAmxnBwHyZCBSINwPUT2QuMqDQqB7fLWrW6fSmuwD30dYUh8EX3MMQRlIGxysmNALeT9WOjgaiZvmMTLzKRBkYKGL004x-qA4J5Kl2xjjkUh7xUYhMGIHMGKQTLX1697_w_e3Y8XOdz6yO1tL-fgkJOH60yVqazXcPvIEDRTphthNXknt28fq4_DHM_JlnzquxtX_Zl6MBg" />
                            </div>
                        </div>

                        <div
                            class="bg-black text-white p-6 lg:p-8 flex flex-col justify-between overflow-hidden relative group min-h-[280px] md:min-h-0">
                            <div class="z-10">
                                <span
                                    class="font-label-caps text-[10px] tracking-widest text-zinc-400 font-semibold block mb-6 uppercase">
                                    PREMIUM FLEET STANDARDS
                                </span>
                                <h3 class="font-hero-display text-xl lg:text-2xl font-bold uppercase tracking-tight mb-3">
                                    Immaculate 7-Seater Fleet
                                </h3>
                                <p class="text-zinc-300 text-sm lg:text-base leading-relaxed">
                                    Travel comfortably in our clean, fully air-conditioned white Daihatsu Xenia/Toyota Avanza
                                    fleets. Perfectly maintained to ensure a smooth journey across winding mountainous terrains.
                                </p>
                            </div>

                            <div class="z-10 mt-8 flex items-center space-x-3">
                                <div class="flex -space-x-2">
                                    <div class="w-10 h-10 border-2 border-black bg-zinc-700 overflow-hidden relative z-30">
                                        <img class="w-full h-full object-cover" alt="North Bali Taxi Driver Profile"
                                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuAdYV9nLiHnM-hsMavSQEdKMS26p4Z_emHsv5Vb79dlZ6B77ahTURBtkpCQoDlzexCmxHu-AMdsM4-41GbunaWspVifLXaphvaU8UJTL0p4CYazrQsN6pXZVT4hX6SGhrcjOz3Aoc2Nn2J4a39KCJGuzO5CLyqvMVHXhZZbDbcplamW5KeokNBhRLcc0Wzy90ooh0rSED8BScueBGqL82a0eFiZcvanutboOY_NWbeBAa2yxoniZpIGEfEKUIATk4oyh69ybLVNnw" />
                                    </div>
                                    <div class="w-10 h-10 border-2 border-black bg-zinc-600 overflow-hidden relative z-20">
                                        <img class="w-full h-full object-cover" alt="North Bali Taxi Driver Profile"
                                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuCVlWkIiq-Lzutl67py2jWDrZGE4My2GTADX9-vFDmdUsPVUt9wJFfsbnM4WAkcVtQHxV1PD5pW-LvZO8EQx_5wuUBwSQVH5MJILhyvJttYN63qp91tQrIh68xfygYUwyZFBPIXx2Un5TYJubeG6Wfvo4KxOmD6guNsgZ7m0AaCIOtA1JeVfDdVDuekeyoELccvLprku8UB3PBXibf22rBlrZ56CfWjSn-Z6D3nFX2EFL3TPFXMBr3JiaUXZkheO9-BHMfAXssHdg" />
                                    </div>
                                </div>
                                <span class="text-xs lg:text-sm text-zinc-400 font-medium">Professional Dedicated Drivers</span>
                            </div>

                            <span
                                class="material-symbols-outlined absolute -bottom-10 -right-10 text-[180px] text-white/5 pointer-events-none group-hover:rotate-6 group-hover:scale-105 transition-transform duration-1000 ease-out">
                                minor_crash
                            </span>
                        </div>

                        <div
                            class="md:col-span-2 lg:col-span-1 bg-zinc-100 overflow-hidden relative group aspect-[4/3] sm:aspect-[16/10] md:aspect-auto md:min-h-[380px] lg:min-h-0 w-full">
                            <img class="w-full h-full object-cover transition-transform duration-1000 ease-out group-hover:scale-105"
                                alt="Travelers enjoying the dramatic sunrise view at Kintamani Mount Batur view point"
                                src="{{ asset('assets/images/mount-batur-sunrise-jeep-tour-kintamani.jpg') }}" />
                            <div class="absolute inset-0 bg-gradient-to-t from-black via-black/40 to-transparent"></div>

                            <div
                                class="absolute bottom-0 left-0 right-0 p-6 lg:p-8 flex items-end justify-between gap-4 z-10 w-full box-border">
                                <div class="min-w-0 flex-1">
                                    <h3
                                        class="font-hero-display text-lg sm:text-xl lg:text-2xl font-bold uppercase tracking-tight text-white leading-tight break-words">
                                        Explore Our Real<br class="hidden sm:inline" /> Journey Gallery.
                                    </h3>
                                </div>
                                <button aria-label="View gallery"
                                    class="w-12 h-12 bg-red-600 text-white flex items-center justify-center hover:bg-white hover:text-black hover:rotate-45 transition-all duration-500 shadow-md flex-shrink-0">
                                    <span class="material-symbols-outlined text-xl">arrow_outward</span>
                                </button>
                            </div>
                        </div>

                    </div>
                </section>

                {{-- <section class="px-4 sm:px-6 md:px-margin-side pb-section-v-padding max-w-[1440px] mx-auto">
                    <div class="text-center mb-12 lg:mb-24 reveal">
                        <span
                            class="font-label-caps text-xs lg:text-label-caps text-primary tracking-widest block mb-4 lg:mb-6">
                            TIM INTI KAMI
                        </span>
                        <h2 class="font-headline-xl text-3xl lg:text-headline-xl">Dipandu oleh Para Visioner</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-6 lg:gap-x-grid-gutter gap-y-10">
                        <div class="group reveal" style="transition-delay: 50ms;">
                            <div
                                class="aspect-[3/4] overflow-hidden rounded-[24px] mb-4 grayscale hover:grayscale-0 group-hover:shadow-lg transition-all duration-700 ease-out relative bg-background-subtle">
                                <img class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.05]"
                                    alt="Foto Profil Yahya Sudirman"
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuCB2H_P3SQCV8pIMSX0b3aTyfYH_mDUztdbpawrFoFw-gFcf47C-jtYIjaz2PmIf4DnSqxF8S3UMipOrxEIlf142o--6oRKesCWKNtC9nAm4UD_fMNCgqQXhNRsvglL9szfOakcgnplko9vixuNaWH6c3TmIVmM3DvyaE6jGd0R5i0L_1g2LFF5v1oeykSSX0pwAoVjRp2fOQ9QZJ70XKY-pRBc9h6EUewnCAXSRXPL6LVEGJdiVmXglBFmvTDUmO6x2J1dU9XGkQ" />
                            </div>
                            <h4
                                class="font-headline-lg text-lg lg:text-[24px] mb-1 group-hover:text-primary transition-colors duration-300">
                                Yahya Sudirman
                            </h4>
                            <p class="font-label-caps text-[10px] text-on-surface-variant uppercase tracking-widest">Founder &
                                Lead Guide</p>
                        </div>

                        <div class="group reveal" style="transition-delay: 150ms;">
                            <div
                                class="aspect-[3/4] overflow-hidden rounded-[24px] mb-4 grayscale hover:grayscale-0 group-hover:shadow-lg transition-all duration-700 ease-out relative bg-background-subtle">
                                <img class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.05]"
                                    alt="Foto Profil Dian Pratama"
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuCuxzWEXsLJqCzcn4B6e8v56IfO3UKD_jznBFmVNRMF4nSBOCnGUtdNXPxVqB_82uF7BestZsFkMwMjR_jQOjgbZryuoZkoW30UyDMJ0GuKQGVmSnQFCJRdwbS6MLbyRo70vZo2MBv6WI_6BA5rfi-WXJhwAg0EP8h4wdmarmyLJQ4uLAsstTVO_YMnmxB0XgZZf6E38_c1QyG186I85oKkRx1MwbBD17qYEf86K4zFyg2EZVLW4r9ej2t1w7bvnlwXzmI6CbdNPQ" />
                            </div>
                            <h4
                                class="font-headline-lg text-lg lg:text-[24px] mb-1 group-hover:text-primary transition-colors duration-300">
                                Dian Pratama
                            </h4>
                            <p class="font-label-caps text-[10px] text-on-surface-variant uppercase tracking-widest">Head of
                                Operations</p>
                        </div>

                        <div class="group reveal" style="transition-delay: 250ms;">
                            <div
                                class="aspect-[3/4] overflow-hidden rounded-[24px] mb-4 grayscale hover:grayscale-0 group-hover:shadow-lg transition-all duration-700 ease-out relative bg-background-subtle">
                                <img class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.05]"
                                    alt="Foto Profil Sari Wijaya"
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuBaTrXNeLozYEazwSgQz2lvwBn5yCMSCSH3MCzRzhN6LkqSkvo6jQJrmCPRoXEo3_vvd8pYb3nSW7L3gj4V8SxNtKXxj8nPj8J2blZLQC23d_P7O8j4tYoxl2rbxy2HbqOPFwd5ladB3MdZR4dbKJoiRIE8vTZOCVm8qfd9nuUchQrogLg_jkCUjyMoN2K5PKavDfcPMFFOmVQXmfD9OEZGJ3TxAbz-XmZcOveE_zl1EdSYQusbwPk5KfqbiNFuYkS7dutnYN1ZIg" />
                            </div>
                            <h4
                                class="font-headline-lg text-lg lg:text-[24px] mb-1 group-hover:text-primary transition-colors duration-300">
                                Sari Wijaya
                            </h4>
                            <p class="font-label-caps text-[10px] text-on-surface-variant uppercase tracking-widest">Experience
                                Designer</p>
                        </div>

                        <div class="group reveal" style="transition-delay: 350ms;">
                            <div
                                class="aspect-[3/4] overflow-hidden rounded-[24px] mb-4 grayscale hover:grayscale-0 group-hover:shadow-lg transition-all duration-700 ease-out relative bg-background-subtle">
                                <img class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.05]"
                                    alt="Foto Profil Bambang Hartono"
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuBC-IuKaSkZVlslX3o2Ycoye2wNaRcVYNpbWuP3KMfDlGlTO1-0S_bXiuSacsbNw-vO56LpTp3IXNRO0ZKIDzJCt8i89oJdalxxeo6K_1IPZ3Ww8xPKTScWHKWkvbjyxVjsa67vHcrbbNH2__LBiFqLVw4dyZwPZcELsjBl_S6UWR3NRLGFlzszokPY6krXrH-2mClttLgU56dUEDDQFtqXRHSvZTtZrxoiYDmiOVUYuqeQhqpHOrDKi6auCZhMQcDeFG6nDcoJVA" />
                            </div>
                            <h4
                                class="font-headline-lg text-lg lg:text-[24px] mb-1 group-hover:text-primary transition-colors duration-300">
                                Bambang Hartono
                            </h4>
                            <p class="font-label-caps text-[10px] text-on-surface-variant uppercase tracking-widest">Cultural
                                Advisor</p>
                        </div>
                    </div>
                </section> --}}

                <section class="px-4 sm:px-6 md:px-margin-side mb-20 lg:mb-32 max-w-[1440px] mx-auto">
                    <div
                        class="bg-red-600 p-8 sm:p-16 lg:p-20 text-center text-white relative overflow-hidden shadow-xl">
                        <div class="relative z-10 max-w-2xl mx-auto">

                            <h2
                                class="font-hero-display text-3xl sm:text-4xl lg:text-headline-xl mb-6 lg:mb-8 font-bold uppercase tracking-tight leading-tight">
                                Ready to Experience Bali with North Bali Taxi?
                            </h2>

                            <p
                                class="text-white/90 mb-10 lg:mb-12 text-sm sm:text-base lg:text-lg max-w-lg mx-auto leading-relaxed font-normal">
                                Plan your custom journey across North, East, or Central Bali. Book our premium 7-seater fleet
                                today for full-day tours, half-day explorations, or seamless transfer services.
                            </p>

                            <div class="flex flex-col sm:flex-row justify-center gap-4 max-w-md sm:max-w-none mx-auto">

                                <a href="https://wa.me/6281338011404?text=Hi%20North%20Bali%20Taxi,%20I'm%20interested%20in%20booking%20a%20tour%20service."
                                    target="_blank" rel="noopener noreferrer"
                                    class="bg-white text-black h-14 lg:h-16 px-8 lg:px-10 font-label-caps text-xs lg:text-label-caps hover:bg-zinc-900 transition-all flex items-center justify-center gap-3 group w-full sm:w-auto font-bold uppercase tracking-wider">
                                    Book via WhatsApp
                                    <svg class="w-4 h-4 fill-current transition-transform duration-300 group-hover:translate-x-1"
                                        viewBox="0 0 24 24">
                                        <path
                                            d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.713-1.457L0 24zm6.59-4.846c1.6.95 3.488 1.449 5.414 1.451 5.408 0 9.81-4.394 9.813-9.792.001-2.615-1.017-5.074-2.871-6.931C17.09 2.026 14.637.01 12.011.01c-5.41 0-9.811 4.394-9.815 9.793-.001 1.97.513 3.894 1.493 5.598L2.68 19.91l4.567-1.196z" />
                                    </svg>
                                </a>

                                <a href="{{ route('tours.index') }}"
                                    class="bg-transparent border-2 border-white text-white h-14 lg:h-16 px-8 lg:px-10 font-label-caps text-xs lg:text-label-caps hover:bg-white hover:text-black transition-all w-full sm:w-auto flex items-center justify-center font-bold uppercase tracking-wider">
                                    Explore Our Tours
                                </a>

                            </div>
                        </div>

                        <div class="absolute inset-0 z-0 opacity-10 pointer-events-none">
                            <div class="absolute top-0 right-0 w-32 h-full border-l-2 border-white"></div>
                            <div class="absolute bottom-0 left-0 w-full h-32 border-t-2 border-white"></div>
                        </div>
                    </div>
                </section>
            </main>
            <script>
                // Reveal on scroll logic
                const observerOptions = {
                    threshold: 0.1
                };

                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('active');
                        }
                    });
                }, observerOptions);

                document.querySelectorAll('.reveal').forEach((el) => {
                    observer.observe(el);
                });

                // Interactive Header Scroll
                // window.addEventListener('scroll', () => {
                //     const nav = document.querySelector('nav');
                //     if (window.scrollY > 50) {
                //         nav.classList.add('py-2');
                //         nav.classList.remove('h-20');
                //         nav.classList.add('h-16');
                //     } else {
                //         nav.classList.remove('py-2');
                //         nav.classList.add('h-20');
                //         nav.classList.remove('h-16');
                //     }
                // });
            </script>
        </body>

        </html>
    @endsection