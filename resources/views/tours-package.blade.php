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
                <section class="px-4 sm:px-6 md:px-margin-side py-12 lg:py-section-v-padding">
                    <div
                        class="max-w-[1440px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-grid-gutter items-start lg:items-end">
                        <div class="lg:col-span-5 font-hero">
                            <span
                                class="font-label-caps text-xs lg:text-label-caps text-primary tracking-widest block mb-3 lg:mb-4 uppercase">
                                Koleksi Kami
                            </span>
                            <h2
                                class="font-hero-display text-3xl sm:text-4xl lg:text-hero-display text-on-surface reveal leading-tight">
                                Temukan Simfoni <br class="hidden lg:inline"> Perjalanan Anda.
                            </h2>
                        </div>
                        <div class="lg:col-span-7 flex flex-col gap-6 w-full">
                            <p class="font-body-lg text-sm sm:text-base lg:text-body-lg text-on-surface-variant max-w-2xl reveal"
                                style="transition-delay: 100ms;">
                                Sejak 2019, kami telah merancang ratusan rute privat untuk menyingkap pesona tersembunyi
                                Yogyakarta—mulai dari kabut mistis Borobudur di fajar hari hingga harmoni rasa kuliner
                                legendaris kota ini.
                            </p>

                            <div class="flex gap-3 overflow-x-auto pb-3 no-scrollbar -mx-4 px-4 sm:mx-0 sm:px-0 reveal"
                                style="transition-delay: 150ms;">
                                <button data-filter="all"
                                    class="filter-btn whitespace-nowrap px-5 py-2 rounded-full border border-primary bg-primary text-on-primary font-label-caps text-xs sm:text-label-caps tracking-wider transition-all">
                                    Semua Paket
                                </button>
                                <button data-filter="heritage"
                                    class="filter-btn whitespace-nowrap px-5 py-2 rounded-full border border-surface-border hover:bg-surface text-on-surface-variant hover:text-on-surface font-label-caps text-xs sm:text-label-caps tracking-wider transition-colors">
                                    Sejarah & Warisan Budaya
                                </button>
                                <button data-filter="adventure"
                                    class="filter-btn whitespace-nowrap px-5 py-2 rounded-full border border-surface-border hover:bg-surface text-on-surface-variant hover:text-on-surface font-label-caps text-xs sm:text-label-caps tracking-wider transition-colors">
                                    Alam & Petualangan
                                </button>
                                <button data-filter="culture"
                                    class="filter-btn whitespace-nowrap px-5 py-2 rounded-full border border-surface-border hover:bg-surface text-on-surface-variant hover:text-on-surface font-label-caps text-xs sm:text-label-caps tracking-wider transition-colors">
                                    Seni & Budaya Lokal
                                </button>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="px-4 sm:px-6 md:px-margin-side pb-16 lg:pb-section-v-padding">
                    <div id="bento-gallery"
                        class="max-w-[1440px] mx-auto grid grid-cols-1 md:grid-cols-12 gap-4 lg:gap-card-gap transition-all duration-500">

                        <div data-category="heritage"
                            class="gallery-item md:col-span-8 group cursor-pointer reveal transition-all duration-500 origin-center">
                            <div
                                class="relative overflow-hidden rounded-[24px] aspect-[4/3] sm:aspect-[16/10] bg-surface-container">
                                <img alt="Matahari Terbit di Borobudur"
                                    class="w-full h-full object-cover transition-transform duration-1000 ease-out group-hover:scale-105"
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuA9jbMRevc6GRQDlo2UhTuPLGhcy2EyRW79WLh4tNSYdJIaBq3j8LrKnZIiHjT4UXoLdYtIJ9cZe9T9TpSfuCLD3lo7CDUgjZOlfuIniZSaovc0DjP9v5uUIKRC8_GJ4L8CuRXw2PsrVsBZx-cj_i-xQIXW1u1iiLNFQJoepdP-oau-m2o2jnmo-UmCacDOw8uksU97oH9lI3rEFOE96c3VE8IvHAijW-7mNYwNsBZioMotFD324ULB2K4MHn_sUV8mdgf1diVJkQ">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent flex flex-col justify-end p-6 sm:p-10">
                                    <div class="flex justify-between items-end gap-4">
                                        <div>
                                            <h3
                                                class="font-headline-lg text-xl sm:text-2xl lg:text-headline-xl text-white mb-2">
                                                Jelajah Agung Warisan Jawa
                                            </h3>
                                            <div
                                                class="flex flex-wrap items-center gap-x-3 gap-y-1 text-white/80 font-label-caps text-[11px] sm:text-label-caps tracking-wider">
                                                <span>Tur Seharian Penuh</span>
                                                <span class="opacity-50">•</span>
                                                <span>Mulai dari Rp 850rb</span>
                                            </div>
                                        </div>
                                        <div
                                            class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-white text-on-surface flex items-center justify-center transition-all duration-500 group-hover:bg-primary group-hover:text-white group-hover:rotate-45 shadow-md flex-shrink-0">
                                            <span class="material-symbols-outlined text-lg sm:text-xl">arrow_outward</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div data-category="adventure"
                            class="gallery-item md:col-span-4 group cursor-pointer reveal transition-all duration-500 origin-center"
                            style="transition-delay: 100ms;">
                            <div
                                class="relative overflow-hidden rounded-[24px] aspect-[4/3] sm:aspect-auto md:h-full min-h-[250px] bg-surface-container">
                                <img alt="Petualangan Lava Merapi"
                                    class="w-full h-full object-cover transition-transform duration-1000 ease-out group-hover:scale-105"
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuCIy-CjAuRygeVBW_1TrcSmj0Dlg5fr7Zh0eWeUDBDb14-LWMfidmju07AihqcucYfDxH-Wtt8DnVPLNZXvI6MBXi5fXdRmdwG2vUEHGsI2js0UeAIixqKI4qPkwEEB79Ub7psO5tv_KIxaYvoSEX8vjaNFd5vpVQh2IsT_diIL6vlyhUc9ajuwGBc4_BZoGgAGJgggE2G7K07NBqcuiOOHdC5IYfNr9_SVN30t5bt0L74BjxQqzUEZZPUr6g04COCTCfm7yQrWNA">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent flex flex-col justify-end p-6 sm:p-8">
                                    <h3 class="font-headline-lg text-xl text-white mb-2">Ekspedisi Lava Merapi</h3>
                                    <div
                                        class="flex items-center gap-3 text-white/80 font-label-caps text-[11px] tracking-wider">
                                        <span>Durasi 6 Jam</span>
                                        <span class="opacity-50">•</span>
                                        <span>Mulai dari Rp 450rb</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div data-category="culture"
                            class="gallery-item md:col-span-4 group cursor-pointer reveal transition-all duration-500 origin-center">
                            <div
                                class="relative overflow-hidden rounded-[24px] aspect-[4/3] sm:aspect-[4/5] bg-surface-container">
                                <img alt="Workshop Batik Premium"
                                    class="w-full h-full object-cover transition-transform duration-1000 ease-out group-hover:scale-105"
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuCv7zqQvjMBOYVD63Wy5-cYUhBX1P7E0B9AKtnUj5JV0EaJnsEft5GTHGpKWmFYLZtG3F2i3i9JSuteYwzFcA8QdwV4YGdxkind6SCPPb1UElAHveXoAKQ7PXHH2Tuq8qyIEY2nON2be36dzEvegj_JLo792zkjJeBKz_qF_osS3-aLFuL18goZqJZpimn1dkv8m07sQ5jqJJMmiY_R1Yc-IejGlrFgVFj4Ll9rTP8MKeSS638pdbtnUwxx9clymE0Q9DkLxuh0IQ">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent flex flex-col justify-end p-6 sm:p-8">
                                    <h3 class="font-headline-lg text-lg sm:text-xl text-white mb-2">Privat Workshop Batik Motif
                                        Klasik</h3>
                                    <div
                                        class="flex items-center gap-3 text-white/80 font-label-caps text-[11px] tracking-wider">
                                        <span>Durasi 4 Jam</span>
                                        <span class="opacity-50">•</span>
                                        <span>Mulai dari Rp 300rb</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div data-category="heritage"
                            class="gallery-item md:col-span-4 group cursor-pointer reveal transition-all duration-500 origin-center"
                            style="transition-delay: 100ms;">
                            <div
                                class="relative overflow-hidden rounded-[24px] aspect-[4/3] sm:aspect-[4/5] bg-surface-container">
                                <img alt="Malam di Prambanan"
                                    class="w-full h-full object-cover transition-transform duration-1000 ease-out group-hover:scale-105"
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuBy_HQY9cNMD927ffaQHJw_Oj0YlNfPMT8TAXKjaJaps9EYfML2lxqw2Z7LaTxEt7rOJV0KxCyN0_cBa2exVP8gE_UlX9DvbyqCLRyvy096gwepvOoeWQk67BqrTNDUsaqvH7FpZ_BJASJzxoLBihDkEygE9VmsKfXqGJ1mDgT_HDVoCDfBn-rqo-UuPkW53zucJjy33nKXWkeW8o2GQDgC-BByS4WxjvKfzfLkx0ONpEPzqlfsw1QI9sKkqjYIeNS0x3_QR6uFlg">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent flex flex-col justify-end p-6 sm:p-8">
                                    <h3 class="font-headline-lg text-lg sm:text-xl text-white mb-2">Makan Dinner Bintang
                                        Prambanan</h3>
                                    <div
                                        class="flex items-center gap-3 text-white/80 font-label-caps text-[11px] tracking-wider">
                                        <span>Tur Malam Hari</span>
                                        <span class="opacity-50">•</span>
                                        <span>Mulai dari Rp 1.2jt</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div data-category="adventure"
                            class="gallery-item md:col-span-4 group cursor-pointer reveal transition-all duration-500 origin-center"
                            style="transition-delay: 200ms;">
                            <div
                                class="relative overflow-hidden rounded-[24px] aspect-[4/3] sm:aspect-[4/5] bg-surface-container">
                                <img alt="Pantai Timang"
                                    class="w-full h-full object-cover transition-transform duration-1000 ease-out group-hover:scale-105"
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuDJFV1iAfB3TN9NZtNCJKVVx3aelNCpbewap6jjQV3lVwg-vU5YAU-gDuMU7exMFKGB3PZey_GGjF4U7RSmWhu-81JiXwCHRYbblGr-FpCaCeDwMTGvIUrOdM_L1ecBnA8sGG5lkH6Jr6y8xRGrl3GJIni6t_4RyOmHoaq565H_QJQeewRMKydiEq2Rw9bwqis5UYT12axo1dtRiUALBp75gR_iIvCkzz6z2vcnISHcWBKE06xZtJaXP9gtdu_mX4zFuF78i3R7eg">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent flex flex-col justify-end p-6 sm:p-8">
                                    <h3 class="font-headline-lg text-lg sm:text-xl text-white mb-2">Gondola Tradisional Pantai
                                        Timang</h3>
                                    <div
                                        class="flex items-center gap-3 text-white/80 font-label-caps text-[11px] tracking-wider">
                                        <span>Tur Seharian Penuh</span>
                                        <span class="opacity-50">•</span>
                                        <span>Mulai dari Rp 600rb</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="px-4 sm:px-6 md:px-margin-side pb-16 lg:pb-section-v-padding">
                    <div
                        class="max-w-[1440px] mx-auto bg-on-surface text-white rounded-[32px] lg:rounded-[40px] p-8 sm:p-16 lg:p-24 flex flex-col items-center text-center relative overflow-hidden shadow-2xl reveal">
                        <span
                            class="font-label-caps text-xs tracking-widest text-surface-variant opacity-60 mb-4 sm:mb-6 uppercase">
                            Rencana Perjalanan Kustom
                        </span>
                        <h2 class="font-hero-display text-2xl sm:text-4xl lg:text-headline-xl max-w-4xl mb-6 leading-tight">
                            Tulis Sendiri Narasi Perjalanan Anda di Tanah Jawa.
                        </h2>
                        <p
                            class="font-body-lg text-sm sm:text-base lg:text-body-lg text-surface-variant opacity-80 max-w-2xl mb-10 leading-relaxed">
                            Menginginkan liburan yang lebih personal dan intim? Tim *concierge* mewah kami siap merancang
                            rencana perjalanan privat yang disesuaikan sepenuhnya dengan minat, ritme, serta kenyamanan
                            eksklusif Anda.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4 w-full sm:w-auto z-10">
                            <button
                                class="bg-white text-on-surface h-12 sm:h-14 px-8 rounded-full font-label-caps text-xs sm:text-label-caps hover:bg-surface-container transition-all flex items-center justify-center shadow-lg w-full sm:w-auto font-medium">
                                Mulai Konsultasi Rute
                            </button>
                            <button
                                class="border border-white/20 h-12 sm:h-14 px-8 rounded-full font-label-caps text-xs sm:text-label-caps hover:bg-white/10 hover:border-white/40 transition-all flex items-center justify-center w-full sm:w-auto">
                                Hubungi Tim Layanan
                            </button>
                        </div>
                        <div class="absolute -top-24 -left-24 w-96 h-96 bg-white/5 rounded-full blur-3xl pointer-events-none">
                        </div>
                        <div
                            class="absolute -bottom-24 -right-24 w-96 h-96 bg-white/5 rounded-full blur-3xl pointer-events-none">
                        </div>
                    </div>
                </section>

                <section class="px-4 sm:px-6 md:px-margin-side py-16 lg:py-section-v-padding border-t border-surface-border">
                    <div class="max-w-[1440px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-grid-gutter">
                        <div class="lg:col-span-4 reveal">
                            <span class="font-label-caps text-xs text-primary tracking-widest block mb-3 uppercase">Tanya
                                Jawab</span>
                            <h2
                                class="font-headline-xl text-2xl sm:text-3xl lg:text-headline-xl text-on-surface mb-4 leading-tight">
                                Hal yang Sering Ditanyakan
                            </h2>
                            <p class="font-body-md text-sm sm:text-base text-on-surface-variant leading-relaxed">
                                Segala informasi penting yang perlu Anda ketahui mengenai layanan dan kurasi perjalanan premium
                                kami.
                            </p>
                        </div>

                        <div class="lg:col-span-8 flex flex-col divide-y divide-surface-border reveal"
                            style="transition-delay: 100ms;">
                            <div class="faq-item py-6 first:pt-0">
                                <button
                                    class="faq-toggle w-full flex justify-between items-center text-left group gap-4 focus:outline-none">
                                    <span
                                        class="font-headline-lg text-base sm:text-lg lg:text-headline-lg text-on-surface group-hover:text-primary transition-colors duration-300">
                                        Apa saja fasilitas yang sudah termasuk di dalam harga paket?
                                    </span>
                                    <span
                                        class="faq-icon material-symbols-outlined text-on-surface-variant transition-transform duration-300 flex-shrink-0">
                                        add
                                    </span>
                                </button>
                                <div class="faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                                    <p
                                        class="pt-3 font-body-md text-sm sm:text-base text-on-surface-variant max-w-2xl leading-relaxed">
                                        Setiap opsi paket kami mencakup pemandu lokal bersertifikat, transportasi privat
                                        berpendingin udara (AC), tiket masuk destinasi, serta air mineral. Rincian konsumsi
                                        tertera spesifik di masing-masing rute perjalanan.
                                    </p>
                                </div>
                            </div>

                            <div class="faq-item py-6">
                                <button
                                    class="faq-toggle w-full flex justify-between items-center text-left group gap-4 focus:outline-none">
                                    <span
                                        class="font-headline-lg text-base sm:text-lg lg:text-headline-lg text-on-surface group-hover:text-primary transition-colors duration-300">
                                        Apakah saya bisa menentukan lokasi penjemputan sendiri?
                                    </span>
                                    <span
                                        class="faq-icon material-symbols-outlined text-on-surface-variant transition-transform duration-300 flex-shrink-0">
                                        add
                                    </span>
                                </button>
                                <div class="faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                                    <p
                                        class="pt-3 font-body-md text-sm sm:text-base text-on-surface-variant max-w-2xl leading-relaxed">
                                        Tentu saja. Kami melayani penjemputan di seluruh area utama Kota Yogyakarta, termasuk
                                        Bandara Internasional Yogyakarta (YIA), Stasiun Tugu, Lempuyangan, serta seluruh hotel
                                        tempat Anda menginap tanpa biaya tambahan.
                                    </p>
                                </div>
                            </div>

                            <div class="faq-item py-6">
                                <button
                                    class="faq-toggle w-full flex justify-between items-center text-left group gap-4 focus:outline-none">
                                    <span
                                        class="font-headline-lg text-base sm:text-lg lg:text-headline-lg text-on-surface group-hover:text-primary transition-colors duration-300">
                                        Apakah tersedia penawaran khusus atau diskon untuk grup besar?
                                    </span>
                                    <span
                                        class="faq-icon material-symbols-outlined text-on-surface-variant transition-transform duration-300 flex-shrink-0">
                                        add
                                    </span>
                                </button>
                                <div class="faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                                    <p
                                        class="pt-3 font-body-md text-sm sm:text-base text-on-surface-variant max-w-2xl leading-relaxed">
                                        Ya, kami menyediakan penyesuaian harga khusus untuk perjalanan korporat, rombongan
                                        keluarga besar, atau acara khusus. Silakan hubungi tim concierge kami untuk mendapatkan
                                        penawaran harga insentif terbaik.
                                    </p>
                                </div>
                            </div>

                            <div class="faq-item py-6">
                                <button
                                    class="faq-toggle w-full flex justify-between items-center text-left group gap-4 focus:outline-none">
                                    <span
                                        class="font-headline-lg text-base sm:text-lg lg:text-headline-lg text-on-surface group-hover:text-primary transition-colors duration-300">
                                        Berapa hari sebelum keberangkatan saya idealnya melakukan reservasi?
                                    </span>
                                    <span
                                        class="faq-icon material-symbols-outlined text-on-surface-variant transition-transform duration-300 flex-shrink-0">
                                        add
                                    </span>
                                </button>
                                <div class="faq-content max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                                    <p
                                        class="pt-3 font-body-md text-sm sm:text-base text-on-surface-variant max-w-2xl leading-relaxed">
                                        Untuk menjaga eksklusivitas dan ketersediaan akomodasi atau pemandu terbaik, kami
                                        menyarankan Anda melakukan reservasi minimal 3 hingga 7 hari sebelum jadwal
                                        keberangkatan. Untuk high-season (libur nasional), pemesanan sebulan sebelumnya sangat
                                        direkomendasikan.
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