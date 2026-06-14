@extends('layouts.app')
<!DOCTYPE html>
<html class="scroll-smooth" lang="en">

<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Borobudur Spiritual Sunrise | Yahya Tour Jogja</title>
    {{--
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script> --}}
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&amp;family=Hanken+Grotesk:wght@500;600&amp;display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet">
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .glass-nav {
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        .bento-card {
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.4s ease;
        }

        .bento-card:hover {
            transform: translateY(-4px);
            box-shadow: 0px 10px 40px rgba(0, 0, 0, 0.04);
        }
    </style>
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
</head>

<body class="bg-background-pure text-on-surface font-body-md antialiased overflow-x-hidden">
    @section('content')
            <header class="relative h-screen md:h-[100dvh] w-full overflow-hidden flex flex-col justify-end">
                <div class="absolute inset-0 z-0">
                    <img alt="Matahari Terbit Spiritual Borobudur"
                        class="w-full h-full object-cover object-center scale-105 animate-[subtle-zoom_20s_ease-out_forwards]"
                        data-alt="Sebuah bidikan sinematik beresolusi tinggi dari kompleks candi Borobudur saat fajar, dengan kabut pagi yang tebal menyelimuti stupa batu kuno. Matahari baru saja mengintip di ufuk timur, memancarkan cahaya keemasan yang syahdu ke seluruh relief pahatan yang rumit dan lanskap Jawa yang asri di sekitarnya. Suasananya terasa sangat spiritual, tenang, dan damai, diabadikan dalam gaya fotografi editorial dengan fokus pada keindahan minimalis dan pencahayaan yang lembut nan hangat."
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuATaE9b2rMIhqP1a-HGCA7vGnJuiZvDiFPNcDngeWUvzJOtqrLQ1532OYR206tmeDYQFDbljYXiNuMvgIK7BVtS3OeQ0qMGFosl8b6mHWf_sarxMT43nqpnwS7BFezi5b2UPywkwl6tqooOwi9pV0Dcn6eJdNQC0XNefg0aVbXhIKPljwP1LJZyDhb27StyzxAswu2_bmIQQcKXeuf9nTzPmfeySmTYta8YzSkGgd1rrHPa7QVXY76Wog-jyM5YW7sLQARLlpOv2Q">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent"></div>
                    <div class="absolute inset-0 bg-gradient-to-b from-black/20 via-transparent to-transparent"></div>
                </div>

                <div
                    class="relative z-10 px-4 sm:px-6 md:px-margin-side pb-10 sm:pb-16 lg:pb-section-v-padding max-w-[1440px] mx-auto w-full">
                    <div
                        class="inline-flex items-center gap-2 px-3.5 py-1.5 bg-white/10 backdrop-blur-md rounded-full border border-white/20 mb-4 sm:mb-6 lg:mb-8 transition-transform hover:scale-[1.02] cursor-default">
                        <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span>
                        <span
                            class="font-label-caps text-[10px] sm:text-xs lg:text-label-caps text-white uppercase tracking-widest font-medium">
                            Pengalaman Spiritual
                        </span>
                    </div>

                    <div class="max-w-4xl">
                        <h1
                            class="font-hero-display text-4xl sm:text-5xl md:text-6xl lg:text-7xl xl:text-hero-display text-white font-bold leading-[1.05] tracking-tight">
                            Borobudur <br class="sm:hidden"> Spiritual Sunrise
                        </h1>

                        <p
                            class="font-body-lg text-sm sm:text-base lg:text-body-lg text-white/85 max-w-xl md:max-w-2xl mt-4 sm:mt-6 lg:mt-8 leading-relaxed">
                            Keintiman spiritual yang mendalam bersama monumen Buddhis terbesar di dunia pada jam-jam emas saat
                            semesta terjaga.
                        </p>
                    </div>
                </div>
            </header>

            <style>
                @keyframes subtle-zoom {
                    from {
                        transform: scale(1.05);
                    }

                    to {
                        transform: scale(1);
                    }
                }
            </style>

            <section class="py-12 lg:py-section-v-padding px-4 sm:px-6 md:px-margin-side max-w-[1440px] mx-auto">
                <div class="grid grid-cols-1 md:grid-cols-[40%_60%] gap-8 lg:gap-grid-gutter items-start">
                    <div>
                        <span
                            class="font-label-caps text-xs lg:text-label-caps text-outline uppercase tracking-widest block mb-2">Introduksi</span>
                        <h2
                            class="font-headline-xl text-2xl sm:text-3xl lg:text-headline-xl mt-2 leading-tight text-on-surface">
                            Lebih dari sekadar rute wisata biasa.
                        </h2>
                    </div>
                    <div class="flex flex-col justify-end md:pt-6">
                        <p
                            class="font-body-lg text-sm sm:text-base lg:text-body-lg text-on-surface-variant leading-relaxed max-w-2xl">
                            Sejak 2019, tim kami telah memandu ratusan pelancong menyusuri lanskap paling sakral di tanah Jawa.
                            Perjalanan ini dirancang khusus bagi mereka yang mendambakan makna spiritual, bukan sekadar
                            dokumentasi gambar—sebuah ajakan eksklusif untuk merasakan keheningan ritmis Candi Borobudur sebelum
                            dunia terbangun. Setiap detail dikurasi secara saksama demi menjaga ketenangan dan kemewahan
                            pengalaman Anda.
                        </p>
                        <div
                            class="grid grid-cols-2 sm:grid-cols-4 gap-6 sm:gap-8 mt-10 lg:mt-16 pt-8 lg:pt-16 border-t border-surface-border">
                            <div>
                                <div class="font-headline-lg text-xl sm:text-2xl lg:text-headline-lg font-bold text-on-surface">
                                    04:00</div>
                                <div
                                    class="font-label-caps text-[10px] sm:text-label-caps text-outline mt-1 uppercase tracking-wider">
                                    Waktu Mulai</div>
                            </div>
                            <div>
                                <div class="font-headline-lg text-xl sm:text-2xl lg:text-headline-lg font-bold text-on-surface">
                                    6-8j</div>
                                <div
                                    class="font-label-caps text-[10px] sm:text-label-caps text-outline mt-1 uppercase tracking-wider">
                                    Durasi</div>
                            </div>
                            <div>
                                <div class="font-headline-lg text-xl sm:text-2xl lg:text-headline-lg font-bold text-on-surface">
                                    12</div>
                                <div
                                    class="font-label-caps text-[10px] sm:text-label-caps text-outline mt-1 uppercase tracking-wider">
                                    Maks Tamu</div>
                            </div>
                            <div>
                                <div class="font-headline-lg text-xl sm:text-2xl lg:text-headline-lg font-bold text-on-surface">
                                    5.0</div>
                                <div
                                    class="font-label-caps text-[10px] sm:text-label-caps text-outline mt-1 uppercase tracking-wider">
                                    Rating</div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="py-12 lg:py-section-v-padding px-4 sm:px-6 md:px-margin-side bg-background-subtle overflow-hidden">
                <div class="max-w-[1440px] mx-auto">
                    <div class="flex justify-between items-end mb-8 lg:mb-16">
                        <div>
                            <span
                                class="font-label-caps text-xs lg:text-label-caps text-outline uppercase tracking-widest block mb-2">Sorotan
                                Terpilih</span>
                            <h2 class="font-headline-xl text-2xl sm:text-3xl lg:text-headline-xl mt-2 text-on-surface">Momen
                                Berharga</h2>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 lg:gap-card-gap md:h-[800px]">
                        <div
                            class="md:col-span-8 relative rounded-[24px] overflow-hidden bento-card bg-surface-container aspect-[4/3] md:aspect-auto md:h-full group cursor-pointer">
                            <img alt="Candi Sebelum Fajar"
                                class="w-full h-full object-cover transition-transform duration-1000 ease-out group-hover:scale-105"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuCgTB1v8DNCGaaKLEHRtXfvta96yWPh1vcck5gPCzprm7EzqrBsbP7DyrryROcENsuunx4JSh-UCgFOwj2chuCd5yVZ0nB3EUrm86mkK1m3koItyJH7B0KMnFhObQlmI0i92qO3f_MgcibkXgNnsQPaZs-j7kI6S7lFUdRcjq_sPLvktoThjUWV3P2r2DG7TxQn1E32dkYu373uFPaaKuqomOFiMuaGp99qlsq__4iNOt3jHUEsobBPDeQmRHTOuuie1UtN7wE5UQ">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                            <div class="absolute bottom-6 left-6 right-6 md:bottom-10 md:left-10 text-white z-10">
                                <h3 class="font-headline-lg text-lg sm:text-xl lg:text-headline-lg font-semibold">Meditasi
                                    Cahaya Pertama</h3>
                                <p class="font-body-md text-xs sm:text-sm lg:text-body-md text-white/80 mt-1 sm:mt-2 max-w-md">
                                    Tiba di lokasi saat siluet megah deretan stupa masih bersanding syahdu bersama gugusan
                                    bintang.
                                </p>
                            </div>
                        </div>

                        <div
                            class="md:col-span-4 rounded-[24px] bg-background-pure border border-surface-border p-6 sm:p-8 lg:p-10 flex flex-col justify-between bento-card min-h-[220px] md:min-h-0">
                            <div>
                                <span class="material-symbols-outlined text-3xl lg:text-4xl text-primary">psychology_alt</span>
                                <h3
                                    class="font-headline-lg text-lg sm:text-xl lg:text-headline-lg mt-4 lg:mt-6 text-on-surface font-semibold">
                                    Naratif Sejarah Berkelas</h3>
                                <p
                                    class="font-body-md text-xs sm:text-sm lg:text-body-md text-on-surface-variant mt-2 lg:mt-4 leading-relaxed">
                                    Pemandu kami bukan sekadar pembaca teks naskah; melainkan sejarawan lokal murni yang siap
                                    membedah kedalaman filosofis di balik setiap relief batu.
                                </p>
                            </div>
                            <div class="pt-4 lg:pt-8 border-t border-surface-border mt-6">
                                <p class="font-label-caps text-[11px] lg:text-label-caps text-primary uppercase tracking-wider">
                                    Akses Eksklusif</p>
                            </div>
                        </div>

                        <div
                            class="md:col-span-4 rounded-[24px] bg-primary text-on-primary p-6 sm:p-8 lg:p-10 flex flex-col justify-between bento-card min-h-[220px] md:min-h-0">
                            <div>
                                <span class="material-symbols-outlined text-3xl lg:text-4xl">local_cafe</span>
                                <h3 class="font-headline-lg text-lg sm:text-xl lg:text-headline-lg mt-4 lg:mt-6 font-semibold">
                                    Sarapan Mewah ala Kerajaan</h3>
                                <p
                                    class="font-body-md text-xs sm:text-sm lg:text-body-md text-on-primary/80 mt-2 lg:mt-4 leading-relaxed">
                                    Nikmati kelezatan hidangan tradisional otentik di resor privat berlatar pemandangan lembah
                                    candi yang asri.
                                </p>
                            </div>
                            <div class="flex justify-end mt-6">
                                <span class="material-symbols-outlined text-3xl lg:text-4xl opacity-20">restaurant_menu</span>
                            </div>
                        </div>

                        <div
                            class="md:col-span-8 relative rounded-[24px] overflow-hidden bento-card bg-surface-container aspect-[4/3] md:aspect-auto md:h-full group cursor-pointer">
                            <img alt="Kebudayaan Lokal"
                                class="w-full h-full object-cover transition-transform duration-1000 ease-out group-hover:scale-105"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuDkepsXR43khRL1jZckpmC3JANgb4qjoRFuFqegOS6rm5XKwr2WlW5ZdQVsw4y6gizviaBbLYcnIkC5BfvEPPdyq8mMELIjxWgJBjPLU08hucTomP5ttpB6q1-xGC1-vRSqhJkWmuKEx8Fb5g9shIiZ78M3b5eY4yUvDE5gheQa6atWBXDTZaTbUpTixGVErWKC6Y3gpR8iPPwxMMGN4AQTzblloc3ugE61Jrnawg524mWJke50j0rbP_qdMf-OinbP86aFkao9pA">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                            <div class="absolute bottom-6 left-6 right-6 md:bottom-10 md:left-10 text-white z-10">
                                <h3 class="font-headline-lg text-lg sm:text-xl lg:text-headline-lg font-semibold">Imersi Budaya
                                    Nusantara</h3>
                                <p class="font-body-md text-xs sm:text-sm lg:text-body-md text-white/80 mt-1 sm:mt-2 max-w-md">
                                    Menyusuri hangatnya suasana pedesaan Candirejo untuk menyaksikan langsung ritual tradisi
                                    pagi masyarakat lokal.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="py-12 lg:py-section-v-padding px-4 sm:px-6 md:px-margin-side max-w-[1440px] mx-auto">
                <div class="grid grid-cols-1 md:grid-cols-[40%_60%] gap-8 lg:gap-grid-gutter items-start">
                    <div class="md:sticky md:top-6">
                        <span
                            class="font-label-caps text-xs lg:text-label-caps text-outline uppercase tracking-widest block mb-2">Rencana
                            Perjalanan</span>
                        <h2
                            class="font-headline-xl text-2xl sm:text-3xl lg:text-headline-xl mt-2 text-on-surface leading-tight">
                            Waktu yang Terencana Sempurna</h2>
                        <p
                            class="font-body-md text-sm sm:text-base text-on-surface-variant mt-4 lg:mt-6 md:pr-10 leading-relaxed">
                            Kami menangani seluruh aspek logistik operasional, Anda cukup fokus menikmati kesunyian fajar.
                            Setiap perhentian dikalkulasi presisi demi momen pencahayaan terbaik dan kepadatan massa paling
                            minim.
                        </p>
                    </div>
                    <div class="space-y-10 lg:space-y-16 mt-4 md:mt-0">
                        <div class="flex gap-4 sm:gap-10 group">
                            <div class="flex flex-col items-center">
                                <div
                                    class="w-10 h-10 sm:w-12 sm:h-12 rounded-full border border-primary flex items-center justify-center font-bold text-sm sm:text-base text-primary transition-all group-hover:bg-primary group-hover:text-white flex-shrink-0">
                                    01
                                </div>
                                <div class="w-px h-full bg-surface-border mt-4"></div>
                            </div>
                            <div class="pb-6 lg:pb-8">
                                <h4
                                    class="font-headline-lg text-base sm:text-lg lg:text-headline-lg text-on-surface font-semibold">
                                    Keberangkatan Subuh</h4>
                                <p
                                    class="font-body-md text-xs sm:text-sm lg:text-body-md text-on-surface-variant mt-2 max-w-xl leading-relaxed">
                                    Layanan penjemputan privat dari hotel tempat Anda menginap di Yogyakarta menggunakan armada
                                    eksekutif premium. Kopi hangat dan kudapan ringan disajikan di dalam kendaraan selama
                                    perjalanan.
                                </p>
                                <p
                                    class="font-label-caps text-[11px] lg:text-label-caps text-outline mt-3 tracking-wider font-medium">
                                    03:30 WIB — 04:30 WIB</p>
                            </div>
                        </div>
                        <div class="flex gap-4 sm:gap-10 group">
                            <div class="flex flex-col items-center">
                                <div
                                    class="w-10 h-10 sm:w-12 sm:h-12 rounded-full border border-primary flex items-center justify-center font-bold text-sm sm:text-base text-primary transition-all group-hover:bg-primary group-hover:text-white flex-shrink-0">
                                    02
                                </div>
                                <div class="w-px h-full bg-surface-border mt-4"></div>
                            </div>
                            <div class="pb-6 lg:pb-8">
                                <h4
                                    class="font-headline-lg text-base sm:text-lg lg:text-headline-lg text-on-surface font-semibold">
                                    Ambang Batas Sakral</h4>
                                <p
                                    class="font-body-md text-xs sm:text-sm lg:text-body-md text-on-surface-variant mt-2 max-w-xl leading-relaxed">
                                    Tiba di kawasan Borobudur. Kami akan memandu Anda melalui akses masuk menuju titik
                                    pengamatan matahari terbit terbaik yang terisolasi dari kerumunan wisatawan umum.
                                </p>
                                <p
                                    class="font-label-caps text-[11px] lg:text-label-caps text-outline mt-3 tracking-wider font-medium">
                                    05:00 WIB — 07:00 WIB</p>
                            </div>
                        </div>
                        <div class="flex gap-4 sm:gap-10 group">
                            <div class="flex flex-col items-center">
                                <div
                                    class="w-10 h-10 sm:w-12 sm:h-12 rounded-full border border-primary flex items-center justify-center font-bold text-sm sm:text-base text-primary transition-all group-hover:bg-primary group-hover:text-white flex-shrink-0">
                                    03
                                </div>
                                <div class="w-px h-full bg-surface-border mt-4"></div>
                            </div>
                            <div class="pb-6 lg:pb-8">
                                <h4
                                    class="font-headline-lg text-base sm:text-lg lg:text-headline-lg text-on-surface font-semibold">
                                    Eksplorasi Kedalaman Sejarah</h4>
                                <p
                                    class="font-body-md text-xs sm:text-sm lg:text-body-md text-on-surface-variant mt-2 max-w-xl leading-relaxed">
                                    Tur jalan kaki komprehensif mengitari tingkatan filosofis Kamadhatu, Rupadhatu, hingga
                                    Arupadhatu. Temukan makna rahasia panel relief tersembunyi beserta kearifan kuno di
                                    dalamnya.
                                </p>
                                <p
                                    class="font-label-caps text-[11px] lg:text-label-caps text-outline mt-3 tracking-wider font-medium">
                                    07:00 WIB — 09:00 WIB</p>
                            </div>
                        </div>
                        <div class="flex gap-4 sm:gap-10 group">
                            <div class="flex flex-col items-center">
                                <div
                                    class="w-10 h-10 sm:w-12 sm:h-12 rounded-full border border-primary flex items-center justify-center font-bold text-sm sm:text-base text-primary transition-all group-hover:bg-primary group-hover:text-white flex-shrink-0">
                                    04
                                </div>
                            </div>
                            <div class="pb-2">
                                <h4
                                    class="font-headline-lg text-base sm:text-lg lg:text-headline-lg text-on-surface font-semibold">
                                    Candi Pawon & Mendut</h4>
                                <p
                                    class="font-body-md text-xs sm:text-sm lg:text-body-md text-on-surface-variant mt-2 max-w-xl leading-relaxed">
                                    Lengkapi pemahaman Triad Buddhis dengan mengunjungi dua candi sekunder berarsitektur indah
                                    nan menawan yang lokasinya terletak satu garis lurus geografis dengan Borobudur.
                                </p>
                                <p
                                    class="font-label-caps text-[11px] lg:text-label-caps text-outline mt-3 tracking-wider font-medium">
                                    09:30 WIB — 11:30 WIB</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="py-12 lg:py-section-v-padding px-4 sm:px-6 md:px-margin-side bg-on-surface text-white">
                <div class="max-w-[1440px] mx-auto">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 lg:gap-24">
                        <div>
                            <h3 class="font-headline-xl text-2xl sm:text-3xl lg:text-headline-xl">Sudah Termasuk</h3>
                            <ul class="mt-8 lg:mt-12 space-y-6">
                                <li class="flex items-start gap-4">
                                    <span
                                        class="material-symbols-outlined text-primary-fixed-dim mt-0.5 flex-shrink-0">check_circle</span>
                                    <div>
                                        <p class="font-body-lg text-sm sm:text-base lg:text-body-lg text-white font-medium">
                                            Transportasi Mewah Privat</p>
                                        <p class="font-body-md text-xs sm:text-sm text-white/50 mt-1">Armada modern Toyota
                                            Innova Reborn dengan pendingin udara kabin penuh serta air mineral.</p>
                                    </div>
                                </li>
                                <li class="flex items-start gap-4">
                                    <span
                                        class="material-symbols-outlined text-primary-fixed-dim mt-0.5 flex-shrink-0">check_circle</span>
                                    <div>
                                        <p class="font-body-lg text-sm sm:text-base lg:text-body-lg text-white font-medium">
                                            Sejarawan Berlisensi Resmi</p>
                                        <p class="font-body-md text-xs sm:text-sm text-white/50 mt-1">Pemandu ahli dengan
                                            kompetensi linguistik murni dan pemahaman mendalam atas ikonografi candi.</p>
                                    </div>
                                </li>
                                <li class="flex items-start gap-4">
                                    <span
                                        class="material-symbols-outlined text-primary-fixed-dim mt-0.5 flex-shrink-0">check_circle</span>
                                    <div>
                                        <p class="font-body-lg text-sm sm:text-base lg:text-body-lg text-white font-medium">
                                            Sarapan & Penyegar Dahaga</p>
                                        <p class="font-body-md text-xs sm:text-sm text-white/50 mt-1">Sajian menu makan pagi
                                            tradisional lengkap di restoran bernuansa alam panorama estetik.</p>
                                    </div>
                                </li>
                            </ul>
                        </div>

                        <div class="flex flex-col justify-between">
                            <div>
                                <h3 class="font-headline-xl text-2xl sm:text-3xl lg:text-headline-xl">Tidak Termasuk</h3>
                                <ul class="mt-8 lg:mt-12 space-y-4 lg:space-y-6 opacity-80">
                                    <li class="flex items-center gap-4">
                                        <span class="material-symbols-outlined text-error flex-shrink-0">cancel</span>
                                        <p class="font-body-lg text-sm sm:text-base text-white">Tiket Pesawat Internasional /
                                            Domestik</p>
                                    </li>
                                    <li class="flex items-center gap-4">
                                        <span class="material-symbols-outlined text-error flex-shrink-0">cancel</span>
                                        <p class="font-body-lg text-sm sm:text-base text-white">Uang Tip / Insentif Personal
                                            Pemandu</p>
                                    </li>
                                    <li class="flex items-center gap-4">
                                        <span class="material-symbols-outlined text-error flex-shrink-0">cancel</span>
                                        <p class="font-body-lg text-sm sm:text-base text-white">Asuransi Jiwa & Perjalanan</p>
                                    </li>
                                </ul>
                            </div>

                            <div
                                class="mt-10 lg:mt-16 p-6 sm:p-8 border border-white/10 rounded-2xl bg-white/5 backdrop-blur-sm">
                                <p
                                    class="font-label-caps text-xs text-primary-fixed-dim uppercase tracking-wider font-semibold">
                                    Catatan Mengenai Tiket Masuk</p>
                                <p class="font-body-md text-xs sm:text-sm text-white/70 mt-3 italic leading-relaxed">
                                    "Tiket masuk candi dibeli secara terpisah di gerbang utama loket guna memastikan
                                    transparansi regulasi harga yang disesuaikan berdasarkan kewarganegaraan serta jenis visa
                                    aktif Anda."
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="py-12 lg:py-section-v-padding px-4 sm:px-6 md:px-margin-side relative overflow-hidden">
                <div
                    class="max-w-[1440px] mx-auto bg-surface-container rounded-[32px] lg:rounded-[40px] p-8 sm:p-16 lg:p-24 flex flex-col items-center text-center relative overflow-hidden shadow-sm">
                    <span class="font-label-caps text-xs tracking-widest text-outline uppercase mb-4 block">Reservasi</span>
                    <h2
                        class="font-hero-display text-2xl sm:text-4xl lg:text-headline-xl text-on-surface max-w-3xl mb-4 lg:mb-6 leading-tight">
                        Mulailah perjalanan batin Anda menuju candi penuh cahaya.
                    </h2>
                    <p
                        class="font-body-lg text-sm sm:text-base lg:text-body-lg text-on-surface-variant max-w-xl mb-8 lg:mb-12 leading-relaxed">
                        Ketersediaan tanggal berkunjung menipis dengan sangat cepat. Hubungi layanan concierge perjalanan kami
                        via WhatsApp untuk memfinalisasi jadwal petualangan privat Anda.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-4 w-full sm:w-auto z-10">
                        <a class="bg-[#25D366] text-white font-label-caps text-xs sm:text-label-caps px-8 lg:px-12 h-12 sm:h-14 rounded-full hover:opacity-90 transition-all flex items-center justify-center gap-3 font-medium tracking-wide shadow-md w-full sm:w-auto"
                            href="https://wa.me/yournumber">
                            <svg class="w-5 h-5 fill-current flex-shrink-0" viewBox="0 0 24 24">
                                <path
                                    d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                            </svg>
                            Hubungi via WhatsApp
                        </a>
                        <button
                            class="bg-primary text-on-primary font-label-caps text-xs sm:text-label-caps px-8 lg:px-12 h-12 sm:h-14 rounded-full hover:bg-primary/90 transition-all flex items-center justify-center font-medium tracking-wide shadow-md w-full sm:w-auto">
                            Ajukan Pertanyaan via Email
                        </button>
                    </div>

                    <p
                        class="mt-8 lg:mt-12 text-on-surface-variant font-body-md text-xs sm:text-sm opacity-70 flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-base lg:text-[18px]">verified_user</span>
                        Operator tur resmi Indonesia yang aman dan tepercaya.
                    </p>
                </div>
            </section>
            <script>
                // Simple scroll interaction for the Navbar
                window.addEventListener('scroll', () => {
                    const nav = document.querySelector('nav');
                    if (window.scrollY > 100) {
                        nav.classList.add('h-16', 'shadow-sm');
                        nav.classList.remove('h-20');
                    } else {
                        nav.classList.remove('h-16', 'shadow-sm');
                        nav.classList.add('h-20');
                    }
                });
            </script>
        </body>

        </html>
    @endsection