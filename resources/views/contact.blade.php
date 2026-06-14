@extends('layouts.app')
<!DOCTYPE html>

<html class="scroll-smooth" lang="id">

<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Hubungi Kami — Yahya Tour Jogja</title>
    <meta content="Hubungi Yahya Tour Jogja untuk merencanakan pengalaman liburan eksklusif dan kustom di Yogyakarta."
        name="description" />

    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link
        href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@500;600&family=Inter:wght@400;600&display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" />

    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 300, 'GRAD' 0, 'opsz' 24;
        }

        .bento-card {
            background-color: #FAFAFA;
            border: 1px solid #E5E5E5;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .bento-card:hover {
            box-shadow: 0px 10px 40px rgba(0, 0, 0, 0.04);
            transform: translateY(-4px);
        }

        .input-underlined {
            border: none;
            border-bottom: 1px solid #E5E5E5;
            background: transparent;
            padding-left: 0;
            padding-right: 0;
        }

        .input-underlined:focus {
            outline: none;
            box-shadow: none;
            border-bottom: 1px solid #000000;
        }
    </style>
</head>

<body class="bg-background-pure text-on-surface selection:bg-primary-fixed selection:text-on-primary-fixed">
    @section('content')
        <main class="pt-32 pb-section-v-padding">
            <section class="px-6 md:px-margin-side max-w-[1440px] mx-auto mb-12 md:mb-20">
                <span
                    class="font-label-caps text-xs md:text-label-caps uppercase tracking-widest text-red-600 mb-3 md:mb-4 block font-bold">
                    Connect With Us
                </span>
                <div class="flex flex-col lg:flex-row justify-between items-start lg:items-end gap-6 lg:gap-12">
                    <h1
                        class="font-hero-display text-4xl sm:text-5xl md:text-6xl max-w-4xl leading-tight font-bold tracking-tight text-on-surface">
                        Begin your <span class="italic font-light text-red-600">bespoke journey</span> across Northern Bali.
                    </h1>
                    <p class="font-body-lg text-base md:text-body-lg text-on-surface-variant max-w-sm leading-relaxed">
                        Every transit detail, private transfer, and customized excursion is coordinated for flawless luxury
                        and absolute peace of mind.
                    </p>
                </div>
            </section>

            <section class="px-6 md:px-margin-side max-w-[1440px] mx-auto pb-16 md:pb-24">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-grid-gutter">

                    <div class="lg:col-span-7 space-y-8 md:space-y-12">
                        <div class="bg-background p-6 md:p-12 border border-surface-border rounded-none shadow-sm">
                            <form class="space-y-8 md:space-y-10" id="contact-form">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-10">
                                    <div class="flex flex-col space-y-2">
                                        <label
                                            class="font-label-caps text-xs uppercase text-on-surface-variant/80 font-bold tracking-wider">
                                            Full Name
                                        </label>
                                        <input id="form-name"
                                            class="input-underlined font-body-md text-body-md py-2 border-b border-surface-border focus:border-red-600 outline-none bg-transparent transition-colors rounded-none"
                                            placeholder="e.g., Alexander Wright" type="text" required />
                                    </div>
                                    <div class="flex flex-col space-y-2">
                                        <label
                                            class="font-label-caps text-xs uppercase text-on-surface-variant/80 font-bold tracking-wider">
                                            Email Address
                                        </label>
                                        <input id="form-email"
                                            class="input-underlined font-body-md text-body-md py-2 border-b border-surface-border focus:border-red-600 outline-none bg-transparent transition-colors rounded-none"
                                            placeholder="alexander@domain.com" type="email" required />
                                    </div>
                                </div>

                                <div class="flex flex-col space-y-2">
                                    <label
                                        class="font-label-caps text-xs uppercase text-on-surface-variant/80 font-bold tracking-wider">
                                        Desired Charter Fleet / Route
                                    </label>

                                    <input type="hidden" id="form-service"
                                        value="{{ $tour->title ?? 'Full Day Private North Bali Tour' }}">

                                    <div class="relative" id="custom-dropdown-container">
                                        <div id="dropdown-trigger"
                                            class="w-full input-underlined font-body-md text-body-md py-2 border-b border-surface-border focus:border-red-600 cursor-pointer flex justify-between items-center transition-colors rounded-none">
                                            <span id="dropdown-value" class="text-on-surface font-medium">
                                                {{ $tour->title ?? 'Full Day Private North Bali Tour' }}
                                            </span>
                                            <span id="dropdown-icon"
                                                class="material-symbols-outlined text-xl transition-transform duration-300 text-on-surface-variant/60">expand_more</span>
                                        </div>

                                        <div id="dropdown-options"
                                            class="hidden absolute z-50 left-0 right-0 mt-2 bg-background border border-surface-border rounded-none shadow-xl overflow-hidden transition-all">
                                            <div class="dropdown-item px-5 py-3 text-sm hover:bg-surface-container-low cursor-pointer transition-colors text-on-surface font-medium"
                                                data-value="Full Day Private North Bali Tour">
                                                Full Day Private North Bali Tour
                                            </div>
                                            <div class="dropdown-item px-5 py-3 text-sm hover:bg-surface-container-low cursor-pointer transition-colors text-on-surface font-medium"
                                                data-value="Premium Airport Transfer (Direct Luxury)">
                                                Premium Airport Transfer (Direct Luxury)
                                            </div>
                                            <div class="dropdown-item px-5 py-3 text-sm hover:bg-surface-container-low cursor-pointer transition-colors text-on-surface font-medium"
                                                data-value="Lovina Dolphin & Sunrise Coastal Cruise">
                                                Lovina Dolphin & Sunrise Coastal Cruise
                                            </div>
                                            <div class="dropdown-item px-5 py-3 text-sm hover:bg-surface-container-low cursor-pointer transition-colors text-on-surface font-medium"
                                                data-value="Bespoke Multi-Day North Bali Tailored Route">
                                                Bespoke Multi-Day North Bali Tailored Route
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex flex-col space-y-2">
                                    <label
                                        class="font-label-caps text-xs uppercase text-on-surface-variant/80 font-bold tracking-wider">
                                        Transit Details & Itinerary Requests
                                    </label>
                                    <textarea id="form-message"
                                        class="input-underlined font-body-md text-body-md py-2 border-b border-surface-border focus:border-red-600 outline-none bg-transparent resize-none rounded-none"
                                        placeholder="Specify your pickup schedule, estimated passenger count, luggage details, or specific luxury requests..."
                                        rows="4" required></textarea>
                                </div>

                                <button
                                    class="bg-red-600 text-white min-h-[56px] w-full sm:w-auto px-10 rounded-none font-label-caps text-xs uppercase tracking-widest flex items-center justify-center gap-2 hover:bg-red-700 transition-colors group font-bold"
                                    type="submit">
                                    <span>Dispatch via WhatsApp</span>
                                    <span
                                        class="material-symbols-outlined text-lg transition-transform group-hover:translate-x-1 group-hover:-translate-y-1">arrow_outward</span>
                                </button>
                            </form>
                        </div>

                        <div
                            class="relative h-[300px] md:h-[400px] rounded-none overflow-hidden group border border-surface-border">
                            <img alt="Scenic Coastal Drive Northern Bali"
                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-102"
                                src="{{ asset('assets/images/kuta-bali-tour.jpg') }}" />
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent flex items-end p-6 md:p-12">
                                <p
                                    class="text-white font-headline-lg text-xl md:text-2xl max-w-lg font-bold tracking-tight leading-tight">
                                    Experience the raw, unhurried authenticity of Northern Bali's coastal highways.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-5 space-y-6 md:space-y-grid-gutter">

                        <a class="block p-8 md:p-12 rounded-none bg-red-500 text-white group border border-surface-border"
                            href="https://wa.me/6281338011404" target="_blank" rel="noopener">
                            <div class="flex justify-between items-start mb-10 md:mb-16">
                                <span
                                    class="material-symbols-outlined text-3xl md:text-[40px] text-white">chat_bubble</span>
                                <span
                                    class="material-symbols-outlined text-xl transition-transform group-hover:translate-x-1 group-hover:-translate-y-1 text-white/60 group-hover:text-white">arrow_outward</span>
                            </div>
                            <h3 class="font-headline-lg text-xl md:text-2xl mb-3 font-bold tracking-tight">Direct Chauffeur
                                Concierge</h3>
                            <p class="font-body-md text-sm md:text-base text-white/70 mb-6 md:mb-10 leading-relaxed">
                                Connect directly with our fleet coordinators for real-time schedule variations, instant
                                quotes, and active driver dispatchments.
                            </p>
                            <div
                                class="inline-flex items-center gap-2.5 px-4 py-2 bg-black rounded-none border border-white/5">
                                <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                                <span class="font-label-caps text-xs uppercase tracking-wider font-bold">Desk Active
                                    Now</span>
                            </div>
                        </a>

                        <div class="bg-background p-8 md:p-12 border border-surface-border rounded-none shadow-sm">
                            <h3
                                class="font-label-caps text-xs uppercase text-red-600 font-bold mb-6 md:mb-8 tracking-widest">
                                Operational Headquarters
                            </h3>
                            <div class="space-y-6">
                                <div>
                                    <h4 class="font-headline-lg text-lg md:text-xl font-bold mb-2 text-on-surface">
                                        Singaraja, Northern Bali
                                    </h4>
                                    <p class="font-body-md text-sm md:text-base text-on-surface-variant leading-relaxed">
                                        Jl. Raya Lovina-Singaraja, Anturan<br />Kec. Buleleng, Kabupaten Buleleng, Bali
                                    </p>
                                </div>

                                <div
                                    class="aspect-video sm:aspect-square lg:aspect-video xl:aspect-square rounded-none overflow-hidden bg-surface-container border border-surface-border transition-all duration-700 shadow-sm">
                                    <iframe 
                                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d480559.7518214945!2d114.46446557882234!3d-8.121207000000005!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd19bd81b5d2b8f%3A0x4a3dc98fca3f0364!2sNorth%20Bali%20Taxi!5e1!3m2!1sen!2sid!4v1781400427302!5m2!1sen!2sid"
                                        class="w-full h-full border-0" allowfullscreen="" loading="lazy"
                                        referrerpolicy="no-referrer-when-downgrade">
                                    </iframe>
                                </div>
                            </div>
                        </div>

                        <div class="bg-background p-8 md:p-12 border border-surface-border rounded-none shadow-sm">
                            <h3
                                class="font-label-caps text-xs uppercase text-red-600 font-bold mb-6 md:mb-8 tracking-widest">
                                Digital Fleet Channels
                            </h3>
                            <div class="space-y-2">
                                <a class="flex items-center justify-between group py-4 border-b border-surface-border hover:border-red-600 transition-colors"
                                    href="https://www.instagram.com/northbalitaxi/" target="_blank" rel="noopener">
                                    <span
                                        class="font-body-lg text-base font-semibold text-on-surface group-hover:text-red-600 transition-colors">@northbalitaxi</span>
                                    <span
                                        class="font-label-caps text-xs uppercase text-on-surface-variant/60 group-hover:text-red-600 font-bold tracking-wider transition-colors">Instagram</span>
                                </a>
                                <a class="flex items-center justify-between group py-4 border-b border-surface-border hover:border-red-600 transition-colors"
                                    href="https://www.tiktok.com/@northbalitaxi" target="_blank" rel="noopener">
                                    <span
                                        class="font-body-lg text-base font-semibold text-on-surface group-hover:text-red-600 transition-colors">@northbalitaxi.official</span>
                                    <span
                                        class="font-label-caps text-xs uppercase text-on-surface-variant/60 group-hover:text-red-600 font-bold tracking-wider transition-colors">TikTok</span>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            </section>
        </main>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const form = document.getElementById('contact-form');

                form.addEventListener('submit', (e) => {
                    e.preventDefault();

                    // 1. Tentukan nomor WA tujuan Anda di sini (Gunakan kode negara, tanpa '+' atau '0')
                    const whatsappNumber = "6281338011404";

                    // 2. Ambil value input data form
                    const name = document.getElementById('form-name').value;
                    const email = document.getElementById('form-email').value;
                    const service = document.getElementById('form-service').value;
                    const message = document.getElementById('form-message').value;

                    // 3. Susun template teks pesan WhatsApp
                    const textMessage = `Halo Yahya Tour Jogja,%0A%0ASaya ingin memesan layanan tour dengan detail berikut:%0A%0A` +
                        `• *Nama*: ${name}%0A` +
                        `• *Email*: ${email}%0A` +
                        `• *Layanan*: ${service}%0A` +
                        `• *Catatan Rencana*: ${message}`;

                    // 4. Buat URL resmi API WhatsApp
                    const whatsappUrl = `https://api.whatsapp.com/send?phone=${whatsappNumber}&text=${textMessage}`;

                    // 5. Animasi feedback visual tombol submit sebelum redirect
                    const btn = e.target.querySelector('button');
                    const originalText = btn.innerHTML;
                    btn.innerHTML = '<span class="material-symbols-outlined animate-spin">progress_activity</span> Membuka WhatsApp...';
                    btn.style.opacity = '0.7';

                    setTimeout(() => {
                        btn.innerHTML = 'Membuka Chat...';
                        btn.classList.replace('bg-primary', 'bg-green-600');

                        // 6. Buka Tab Baru menuju aplikasi WhatsApp user
                        window.open(whatsappUrl, '_blank');

                        setTimeout(() => {
                            btn.innerHTML = originalText;
                            btn.classList.replace('bg-green-600', 'bg-primary');
                            btn.style.opacity = '1';
                            form.reset();
                        }, 2000);
                    }, 1000);
                });

                // Smooth reveal animation on scroll (Bento-cards)
                const observerOptions = { threshold: 0.1 };
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('opacity-100', 'translate-y-0');
                            entry.target.classList.remove('opacity-0', 'translate-y-10');
                        }
                    });
                }, observerOptions);

                document.querySelectorAll('.bento-card').forEach(card => {
                    card.classList.add('transition-all', 'duration-700', 'opacity-0', 'translate-y-10');
                    observer.observe(card);
                });
            });







            // Logic untuk Custom Dropdown Layanan
            const dropdownTrigger = document.getElementById('dropdown-trigger');
            const dropdownOptions = document.getElementById('dropdown-options');
            const dropdownValue = document.getElementById('dropdown-value');
            const dropdownIcon = document.getElementById('dropdown-icon');
            const hiddenInput = document.getElementById('form-service');
            const optionItems = document.querySelectorAll('.dropdown-item');

            // 1. Toggle (Buka/Tutup) list opsi saat tombol pemicu diklik
            dropdownTrigger.addEventListener('click', (e) => {
                e.stopPropagation(); // Mencegah event bubble global
                const isHidden = dropdownOptions.classList.contains('hidden');

                if (isHidden) {
                    dropdownOptions.classList.remove('hidden');
                    dropdownIcon.classList.add('rotate-180');
                } else {
                    dropdownOptions.classList.add('hidden');
                    dropdownIcon.classList.remove('rotate-180');
                }
            });

            // 2. Aksi ketika salah satu opsi dipilih
            optionItems.forEach(item => {
                item.addEventListener('click', function () {
                    const value = this.getAttribute('data-value');

                    // Update teks visual di tombol dan pasang nilainya ke input hidden
                    dropdownValue.innerText = value;
                    hiddenInput.value = value;

                    // Tutup kembali dropdown-nya
                    dropdownOptions.classList.add('hidden');
                    dropdownIcon.classList.remove('rotate-180');
                });
            });

            // 3. Tutup dropdown secara otomatis jika pengguna mengklik di luar area dropdown
            document.addEventListener('click', (e) => {
                if (!dropdownTrigger.contains(e.target) && !dropdownOptions.contains(e.target)) {
                    dropdownOptions.classList.add('hidden');
                    dropdownIcon.classList.remove('rotate-180');
                }
            });
        </script>
    @endsection
</body>

</html>