@extends('layouts.app')
<!DOCTYPE html>
<html lang="en">

<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Tour Packages - Yahya Tour Jogja</title>
    {{--
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script> --}}
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&amp;family=Hanken+Grotesk:wght@500;600;700;800&amp;display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet">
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
                        "2xl": "1.5rem",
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
            vertical-align: middle;
        }

        body {
            background-color: #FFFFFF;
            color: #1b1b1b;
            -webkit-font-smoothing: antialiased;
        }

        .bento-hover:hover .hover-icon {
            transform: translate(4px, -4px);
        }
    </style>
</head>

<body class="font-body-md text-on-surface">
    @section('content')
            <!-- TopNavBar -->
            <main class="pt-20">
                <section class="px-4 sm:px-6 md:px-margin-side py-12 lg:py-section-v-padding bg-background">
                    <div
                        class="max-w-[1440px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-grid-gutter items-start lg:items-end">
                        <div class="lg:col-span-5 font-hero">
                            <span
                                class="font-label-caps text-xs lg:text-label-caps text-red-600 tracking-widest block mb-3 lg:mb-4 uppercase font-semibold">
                                OUR COLLECTION
                            </span>
                            <h2
                                class="font-hero-display text-3xl sm:text-4xl lg:text-5xl font-bold uppercase tracking-tight text-black reveal leading-tight">
                                Discover Your <br class="hidden lg:inline"> Bali Symphony.
                            </h2>
                        </div>
                        <div class="lg:col-span-7 flex flex-col gap-6 w-full">
                            <p class="font-body-lg text-sm sm:text-base lg:text-body-lg text-secondary max-w-2xl reveal"
                                style="transition-delay: 100ms;">
                                We have curated premium, private routes tailored to reveal the raw beauty of Bali—from the
                                dramatic volcanic sunrises of Kintamani to the pristine hidden waterfalls of the northern coast.
                            </p>

                            <div class="flex gap-3 overflow-x-auto pb-3 no-scrollbar -mx-4 px-4 sm:mx-0 sm:px-0 reveal"
                                style="transition-delay: 150ms;">

                                <button data-filter="all"
                                    class="filter-btn whitespace-nowrap px-5 py-2 bg-red-600 text-white border-2 border-red-600 font-label-caps text-xs sm:text-label-caps tracking-wider uppercase font-semibold transition-all hover:bg-red-700 hover:border-red-700">
                                    All Routes
                                </button>

                                <button data-filter="nature"
                                    class="filter-btn whitespace-nowrap px-5 py-2 border border-surface-border bg-white text-secondary font-label-caps text-xs sm:text-label-caps tracking-wider uppercase font-medium transition-all hover:bg-red-600 hover:text-white hover:border-red-600">
                                    Nature & Volcanoes
                                </button>

                                <button data-filter="waterfall"
                                    class="filter-btn whitespace-nowrap px-5 py-2 border border-surface-border bg-white text-secondary font-label-caps text-xs sm:text-label-caps tracking-wider uppercase font-medium transition-all hover:bg-red-600 hover:text-white hover:border-red-600">
                                    Hidden Waterfalls
                                </button>

                                <button data-filter="culture"
                                    class="filter-btn whitespace-nowrap px-5 py-2 border border-surface-border bg-white text-secondary font-label-caps text-xs sm:text-label-caps tracking-wider uppercase font-medium transition-all hover:bg-red-600 hover:text-white hover:border-red-600">
                                    Heritage & Temples
                                </button>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="px-4 sm:px-6 md:px-margin-side pb-16 lg:pb-section-v-padding bg-background">
                    <div id="tour-grid"
                        class="max-w-[1440px] mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-card-gap">

                        @foreach ($tours as $t)
                            <div data-category="{{ $t->category }}"
                                class="gallery-item group flex flex-col bg-white border border-surface-border p-4 transition-all duration-400 hover:shadow-xl reveal"
                                style="transition-delay: {{ $loop->iteration * 50 }}ms;">

                                <a href="{{ route('tours.show', $t->slug) }}"
                                    class="block relative aspect-[16/11] overflow-hidden bg-zinc-100 border border-surface-border">
                                    <img alt="{{ $t->title }}"
                                        class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105"
                                        src="{{ Storage::url($t->image_thumbnail) }}">

                                    <div class="absolute top-0 left-0">
                                        <span
                                            class="px-3 py-1.5 bg-red-500 text-white text-[10px] font-label-caps tracking-widest uppercase block border-b border-r border-black/20">
                                            {{ $t->category == 'nature' ? 'Nature' : 'Heritage' }}
                                        </span>
                                    </div>
                                </a>

                                <div class="flex flex-col flex-grow pt-5 pb-2 px-1">
                                    <div
                                        class="flex items-center justify-between text-zinc-500 font-label-caps text-[11px] tracking-wider uppercase">
                                        <span class="font-semibold">{{ $t->tour_type }}</span>
                                        <div class="flex items-center gap-1 text-red-600 normal-case font-sans font-bold">
                                            <span class="material-symbols-outlined text-xs">star</span>
                                            {{ $t->rating ?? '5.0' }}
                                        </div>
                                    </div>

                                    <h3
                                        class="font-hero-display text-lg sm:text-xl text-black font-bold uppercase tracking-tight mt-2 line-clamp-2 group-hover:text-red-600 transition-colors duration-300 min-h-[56px] leading-snug">
                                        <a href="{{ route('tours.show', $t->slug) }}">
                                            {{ $t->title }}
                                        </a>
                                    </h3>

                                    <div class="w-full h-px bg-surface-border my-4"></div>

                                    <div class="flex items-center justify-between mt-auto">
                                        <div class="flex flex-col">
                                            <span
                                                class="text-[10px] font-label-caps text-zinc-400 tracking-wider uppercase font-semibold">From</span>
                                            <span class="text-base sm:text-lg font-bold text-black mt-0.5">
                                                {{ $t->price_label }}
                                            </span>
                                        </div>

                                        <a href="{{ route('tours.show', $t->slug) }}"
                                            class="inline-flex items-center gap-1.5 text-xs font-label-caps tracking-wider text-black group-hover:text-red-600 font-bold uppercase group/btn">
                                            <span>View Route</span>
                                            <span
                                                class="material-symbols-outlined text-sm transition-transform duration-300 group-hover/btn:translate-x-0.5 group-hover/btn:-translate-y-0.5">
                                                arrow_outward
                                            </span>
                                        </a>
                                    </div>
                                </div>

                            </div>
                        @endforeach

                    </div>
                </section>

                <section class="px-4 sm:px-6 md:px-margin-side pb-16 lg:pb-section-v-padding">
                    <div
                        class="max-w-[1440px] mx-auto bg-black text-white p-8 sm:p-16 lg:p-24 flex flex-col items-center text-center relative overflow-hidden shadow-xl reveal">

                        <span class="font-label-caps text-xs tracking-widest text-red-500 mb-4 sm:mb-6 uppercase font-bold">
                            Tailor-Made Bespoke Itinerary
                        </span>

                        <h2
                            class="font-hero-display text-2xl sm:text-4xl lg:text-headline-xl max-w-4xl mb-6 font-bold uppercase tracking-tight leading-tight">
                            Write Your Own Custom Narrative Across Bali.
                        </h2>

                        <p
                            class="font-body-lg text-sm sm:text-base lg:text-body-lg text-zinc-300 max-w-2xl mb-10 leading-relaxed font-normal">
                            Looking for a more intimate, specialized island exploration? Our custom tour planning service
                            designs your private route completely around your personal interests, rhythm, and luxury standards.
                        </p>

                        <div class="flex flex-col sm:flex-row gap-4 w-full sm:w-auto z-10">
                            <a href="https://wa.me/6281338011404?text=Hi%20North%20Bali%20Taxi,%20I'd%20like%20to%20consult%20and%20create%20a%20custom%20tour%20itinerary."
                                target="_blank" rel="noopener noreferrer"
                                class="bg-white text-black h-12 sm:h-14 px-8 font-label-caps text-xs sm:text-label-caps hover:bg-red-600 hover:text-white transition-all flex items-center justify-center font-bold uppercase tracking-wider w-full sm:w-auto">
                                Consult Custom Route
                            </a>
                            <a href="https://wa.me/6281338011404?text=Hi%20North%20Bali%20Taxi,%20I%20need%20to%20contact%20your%20customer%20service%20team."
                                target="_blank" rel="noopener noreferrer"
                                class="border border-white/40 text-white h-12 sm:h-14 px-8 font-label-caps text-xs sm:text-label-caps hover:bg-white hover:text-black transition-all flex items-center justify-center font-bold uppercase tracking-wider w-full sm:w-auto">
                                Contact Service Team
                            </a>
                        </div>

                        <div class="absolute inset-0 z-0 opacity-10 pointer-events-none">
                            <div class="absolute top-0 left-12 w-px h-full bg-white"></div>
                            <div class="absolute bottom-12 left-0 w-full h-px bg-white"></div>
                        </div>
                    </div>
                </section>


                <section
                    class="px-4 sm:px-6 md:px-margin-side py-16 lg:py-section-v-padding border-t-2 border-black bg-background">
                    <div class="max-w-[1440px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-grid-gutter">

                        <div class="lg:col-span-4 reveal">
                            <span class="font-label-caps text-xs text-red-600 tracking-widest block mb-3 uppercase font-bold">
                                QUESTIONS & ANSWERS
                            </span>
                            <h2
                                class="font-hero-display text-2xl sm:text-3xl lg:text-headline-xl text-black font-bold uppercase tracking-tight mb-4 leading-tight">
                                Frequently Asked Questions
                            </h2>
                            <p class="font-body-md text-sm sm:text-base text-secondary leading-relaxed">
                                Essential information regarding our private premium transportation, tour conditions, and
                                northern Bali custom routes.
                            </p>
                        </div>

                        <div class="lg:col-span-8 flex flex-col divide-y-2 divide-black/10 reveal"
                            style="transition-delay: 100ms;">

                            <div class="faq-item py-6 first:pt-0">
                                <button
                                    class="faq-toggle w-full flex justify-between items-center text-left group gap-4 focus:outline-none">
                                    <span
                                        class="font-hero-display text-base sm:text-lg lg:text-xl text-black font-bold uppercase tracking-tight group-hover:text-red-600 transition-colors duration-300">
                                        What amenities are included within the tour price?
                                    </span>
                                    <span
                                        class="faq-icon material-symbols-outlined text-black font-bold transition-transform duration-300 flex-shrink-0 group-hover:text-red-600">
                                        add
                                    </span>
                                </button>
                                <div class="faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                                    <p class="pt-3 font-body-md text-sm sm:text-base text-secondary max-w-2xl leading-relaxed">
                                        Our full-day private services include an experienced English-speaking driver, an
                                        air-conditioned premium 7-seater vehicle (including fuel/petrol), mineral water, and
                                        parking fees. Custom entrance tickets or activity fees can be bundled upon request.
                                    </p>
                                </div>
                            </div>

                            <div class="faq-item py-6">
                                <button
                                    class="faq-toggle w-full flex justify-between items-center text-left group gap-4 focus:outline-none">
                                    <span
                                        class="font-hero-display text-base sm:text-lg lg:text-xl text-black font-bold uppercase tracking-tight group-hover:text-red-600 transition-colors duration-300">
                                        Can I customize and select my own pick-up locations?
                                    </span>
                                    <span
                                        class="faq-icon material-symbols-outlined text-black font-bold transition-transform duration-300 flex-shrink-0 group-hover:text-red-600">
                                        add
                                    </span>
                                </button>
                                <div class="faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                                    <p class="pt-3 font-body-md text-sm sm:text-base text-secondary max-w-2xl leading-relaxed">
                                        Absolutely. We provide direct pick-up and drop-off services across all primary locations
                                        in Bali, including Bali Ngurah Rai International Airport (DPS), Ubud, Sanur, Kuta,
                                        Seminyak, Canggu, as well as direct hotel pick-ups in the Lovina/Singaraja region
                                        without hidden extra charges.
                                    </p>
                                </div>
                            </div>

                            <div class="faq-item py-6">
                                <button
                                    class="faq-toggle w-full flex justify-between items-center text-left group gap-4 focus:outline-none">
                                    <span
                                        class="font-hero-display text-base sm:text-lg lg:text-xl text-black font-bold uppercase tracking-tight group-hover:text-red-600 transition-colors duration-300">
                                        Are special packages or discounts available for larger group sizes?
                                    </span>
                                    <span
                                        class="faq-icon material-symbols-outlined text-black font-bold transition-transform duration-300 flex-shrink-0 group-hover:text-red-600">
                                        add
                                    </span>
                                </button>
                                <div class="faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                                    <p class="pt-3 font-body-md text-sm sm:text-base text-secondary max-w-2xl leading-relaxed">
                                        Yes, we offer scaled pricing setups for multi-car family groups, corporate field runs,
                                        or extended itinerary bookings. Contact our booking agents directly on WhatsApp to
                                        secure optimized multi-day route rates.
                                    </p>
                                </div>
                            </div>

                            <div class="faq-item py-6">
                                <button
                                    class="faq-toggle w-full flex justify-between items-center text-left group gap-4 focus:outline-none">
                                    <span
                                        class="font-hero-display text-base sm:text-lg lg:text-xl text-black font-bold uppercase tracking-tight group-hover:text-red-600 transition-colors duration-300">
                                        How many days in advance should I arrange my service booking?
                                    </span>
                                    <span
                                        class="faq-icon material-symbols-outlined text-black font-bold transition-transform duration-300 flex-shrink-0 group-hover:text-red-600">
                                        add
                                    </span>
                                </button>
                                <div class="faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                                    <p class="pt-3 font-body-md text-sm sm:text-base text-secondary max-w-2xl leading-relaxed">
                                        To confirm absolute vehicle availability and driver assignments, we advise placing
                                        reservations 2 to 4 days prior to your tour schedule. For peak dry-season travel months,
                                        booking multiple weeks in advance is highly recommended.
                                    </p>
                                </div>
                            </div>

                        </div>
                    </div>
                </section>
            </main>
            <script>
                // Simple scroll reveal effect for sections
                const observerOptions = {
                    threshold: 0.1
                };

                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('opacity-100', 'translate-y-0');
                            entry.target.classList.remove('opacity-0', 'translate-y-10');
                        }
                    });
                }, observerOptions);

                document.querySelectorAll('section').forEach(section => {
                    section.classList.add('transition-all', 'duration-1000', 'ease-out', 'opacity-0', 'translate-y-10');
                    observer.observe(section);
                });










                document.addEventListener("DOMContentLoaded", function () {

                    // --- 1. LOGIK FILTER GALERI BENTO ---
                    const filterButtons = document.querySelectorAll('.filter-btn');
                    const galleryItems = document.querySelectorAll('.gallery-item');

                    filterButtons.forEach(button => {
                        button.addEventListener('click', function () {
                            const targetFilter = this.getAttribute('data-filter');

                            // Switch style active state button filter
                            filterButtons.forEach(btn => {
                                btn.classList.remove('bg-primary', 'text-on-primary', 'border-primary');
                                btn.classList.add('border-surface-border', 'text-on-surface-variant', 'hover:bg-surface');
                            });
                            this.classList.add('bg-primary', 'text-on-primary', 'border-primary');
                            this.classList.remove('border-surface-border', 'text-on-surface-variant', 'hover:bg-surface');

                            // Filter animasinya
                            galleryItems.forEach(item => {
                                const itemCategory = item.getAttribute('data-category');

                                if (targetFilter === 'all' || itemCategory === targetFilter) {
                                    // Tampilkan item dengan scale up smooth
                                    item.style.display = 'block';
                                    setTimeout(() => {
                                        item.style.opacity = '1';
                                        item.style.transform = 'scale(1)';
                                    }, 50);
                                } else {
                                    // Sembunyikan item dengan efek scale down
                                    item.style.opacity = '0';
                                    item.style.transform = 'scale(0.9)';
                                    setTimeout(() => {
                                        item.style.display = 'none';
                                    }, 400); // Sinkron dengan durasi transisi CSS
                                }
                            });
                        });
                    });

                    // --- 2. LOGIK ACCORDION FAQ ---
                    const faqToggles = document.querySelectorAll('.faq-toggle');

                    faqToggles.forEach(toggle => {
                        toggle.addEventListener('click', function () {
                            const parentItem = this.closest('.faq-item');
                            const content = parentItem.querySelector('.faq-content');
                            const icon = parentItem.querySelector('.faq-icon');

                            // Periksa apakah item ini sudah terbuka sebelumnya
                            const isOpen = content.style.maxHeight && content.style.maxHeight !== '0px';

                            // Tutup semua FAQ terlebih dahulu (Mode Exclusive Accordion)
                            document.querySelectorAll('.faq-content').forEach(el => el.style.maxHeight = '0px');
                            document.querySelectorAll('.faq-icon').forEach(el => el.style.transform = 'rotate(0deg)');

                            // Jika sebelumnya tertutup, sekarang buka
                            if (!isOpen) {
                                // Gunakan scrollHeight agar tinggi kalkulasi otomatis dinamis menyesuaikan isi teks
                                content.style.maxHeight = content.scrollHeight + "px";
                                icon.style.transform = 'rotate(45deg)'; // Rotasi tanda "+" menjadi "x"
                            }
                        });
                    });
                });
            </script>
        </body>

        </html>
    @endsection