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
                    <img alt="{{ $tour->title }}"
                        class="w-full h-full object-cover object-center scale-105 animate-[subtle-zoom_20s_ease-out_forwards]"
                        data-alt="Premium view of {{ $tour->title }} landing screen"
                        src="{{ Storage::url($tour->image_thumbnail) }}">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/50 to-transparent"></div>
                    <div class="absolute inset-0 bg-black/20"></div>
                </div>

                <div class="relative z-10 px-6 md:px-margin-side pb-12 lg:pb-section-v-padding max-w-[1440px] mx-auto w-full">
                    <div
                        class="inline-flex items-center gap-2 px-4 py-2 bg-red-600 border border-red-700 mb-6 transition-transform hover:scale-[1.01] cursor-default">
                        <span class="w-1.5 h-1.5 rounded-none bg-white animate-pulse"></span>
                        <span class="font-label-caps text-xs text-white uppercase tracking-widest font-semibold">
                            {{ $tour->category == 'heritage' ? 'Heritage & Culture' : 'Nature & Adventure' }} |
                            {{ $tour->tour_type }}
                        </span>
                    </div>

                    <div class="max-w-5xl space-y-6">
                        <h1
                            class="font-hero-display text-4xl sm:text-5xl md:text-6xl lg:text-7xl xl:text-hero-display text-white font-bold leading-[1.02] tracking-tight">
                            {{ $tour->title }}
                        </h1>

                        <p
                            class="font-body-lg text-base lg:text-body-lg text-white/90 max-w-xl md:max-w-3xl leading-relaxed font-normal">
                            {{ $tour->intro_title }} {{ Str::limit($tour->intro_description, 140) }}
                        </p>
                    </div>
                </div>
            </header>

            <style>
                @keyframes subtle-zoom {
                    from {
                        transform: scale(1.03);
                    }

                    to {
                        transform: scale(1);
                    }
                }
            </style>


            <section class="py-16 lg:py-section-v-padding px-6 md:px-margin-side max-w-[1440px] mx-auto">
                <div class="grid grid-cols-1 md:grid-cols-[35%_65%] gap-8 lg:gap-grid-gutter items-start">
                    <div>
                        <span
                            class="font-label-caps text-xs text-red-600 uppercase tracking-widest block mb-3 font-semibold">Exclusive
                            Charter Overview</span>
                        <h2
                            class="font-headline-xl text-3xl lg:text-headline-xl leading-tight text-on-surface font-bold tracking-tight">
                            {{ $tour->intro_title }}
                        </h2>
                    </div>
                    <div class="flex flex-col justify-end md:pt-2">
                        <p class="font-body-lg text-base lg:text-body-lg text-on-surface-variant leading-relaxed max-w-3xl">
                            {{ $tour->intro_description }}
                        </p>

                        <div
                            class="grid grid-cols-2 sm:grid-cols-4 gap-6 sm:gap-8 mt-12 lg:mt-20 pt-10 border-t border-surface-border">
                            <div>
                                <div
                                    class="font-headline-lg text-2xl lg:text-headline-lg font-bold text-on-surface tracking-tight">
                                    {{ $tour->start_time }}
                                </div>
                                <div class="font-label-caps text-xs text-outline mt-2 uppercase tracking-wider font-medium">
                                    Start Timing</div>
                            </div>
                            <div>
                                <div
                                    class="font-headline-lg text-2xl lg:text-headline-lg font-bold text-on-surface tracking-tight">
                                    {{ $tour->duration }}
                                </div>
                                <div class="font-label-caps text-xs text-outline mt-2 uppercase tracking-wider font-medium">
                                    Duration</div>
                            </div>
                            <div>
                                <div
                                    class="font-headline-lg text-2xl lg:text-headline-lg font-bold text-on-surface tracking-tight">
                                    {{ $tour->max_guests }} Pax
                                </div>
                                <div class="font-label-caps text-xs text-outline mt-2 uppercase tracking-wider font-medium">Max
                                    Guests</div>
                            </div>
                            <div>
                                <div
                                    class="font-headline-lg text-2xl lg:text-headline-lg font-bold text-red-600 tracking-tight">
                                    {{ number_format($tour->rating, 1) }} ★
                                </div>
                                <div class="font-label-caps text-xs text-outline mt-2 uppercase tracking-wider font-medium">
                                    Service Rating</div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>


            <section
                class="py-16 lg:py-section-v-padding px-6 md:px-margin-side bg-background-subtle overflow-hidden border-t border-b border-surface-border">
                <div class="max-w-[1440px] mx-auto">
                    <div class="flex justify-between items-end mb-10 lg:mb-16">
                        <div>
                            <span
                                class="font-label-caps text-xs text-red-600 uppercase tracking-widest block mb-3 font-semibold">Curated
                                Experiences</span>
                            <h2 class="font-headline-xl text-3xl lg:text-headline-xl text-on-surface font-bold tracking-tight">
                                Premium Fleet & Route Highlights</h2>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 lg:gap-card-gap md:h-[750px]">
                        @foreach($tour->bento_highlights as $bento)
                            @if($bento['type'] === 'image_card')
                                <div
                                    class="md:col-span-8 relative rounded-none overflow-hidden bg-surface-container aspect-[4/3] md:aspect-auto md:h-full group border border-surface-border">
                                    <img alt="{{ $bento['title'] }}"
                                        class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-102"
                                        src="{{ \Illuminate\Support\Str::contains($bento['image'], 'http') ? $bento['image'] : Storage::url($bento['image']) }}">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent"></div>
                                    <div class="absolute bottom-8 left-8 right-8 text-white z-10">
                                        <h3 class="font-headline-lg text-xl lg:text-headline-lg font-bold tracking-tight">
                                            {{ $bento['title'] }}
                                        </h3>
                                        <p class="font-body-md text-sm text-white/85 mt-2 max-w-xl leading-relaxed">
                                            {{ $bento['desc'] }}
                                        </p>
                                    </div>
                                </div>
                            @else
                                <div
                                    class="md:col-span-4 rounded-none {{ $bento['bg_color'] }} p-8 lg:p-10 flex flex-col justify-between border border-surface-border min-h-[260px] md:min-h-0">
                                    <div>
                                        <span
                                            class="material-symbols-outlined text-3xl lg:text-4xl {{ \Illuminate\Support\Str::contains($bento['bg_color'], 'bg-red') ? 'text-white' : 'text-red-600' }}">
                                            {{ $bento['icon'] }}
                                        </span>
                                        <h3 class="font-headline-lg text-xl lg:text-headline-lg mt-6 font-bold tracking-tight">
                                            {{ $bento['title'] }}
                                        </h3>
                                        <p class="font-body-md text-sm mt-3 leading-relaxed opacity-90">
                                            {{ $bento['desc'] }}
                                        </p>
                                    </div>

                                    @if(isset($bento['badge']))
                                        <div class="pt-6 border-t border-current/20 mt-6">
                                            <p class="font-label-caps text-xs uppercase tracking-widest font-bold">
                                                {{ $bento['badge'] }}
                                            </p>
                                        </div>
                                    @endif

                                    @if(isset($bento['footer_icon']))
                                        <div class="flex justify-end mt-4">
                                            <span class="material-symbols-outlined text-3xl opacity-30">
                                                {{ $bento['footer_icon'] }}
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="py-16 lg:py-section-v-padding px-6 md:px-margin-side max-w-[1440px] mx-auto">
                <div class="grid grid-cols-1 md:grid-cols-[35%_65%] gap-8 lg:gap-grid-gutter items-start">

                    <div class="md:sticky md:top-12">
                        <span
                            class="font-label-caps text-xs text-red-600 uppercase tracking-widest block mb-3 font-semibold">Curated
                            Itinerary</span>
                        <h2
                            class="font-headline-xl text-3xl lg:text-headline-xl text-on-surface leading-tight font-bold tracking-tight">
                            Your Exclusive Travel Route
                        </h2>
                        <p class="font-body-md text-base text-on-surface-variant mt-4 lg:mt-6 md:pr-12 leading-relaxed">
                            This is the signature sequence of premium destinations for your single-day charter. As a completely
                            private vehicle service, the timeline, route adjustments, and stay duration at each location remain
                            entirely flexible—tailored strictly to your personal comfort and pace.
                        </p>
                    </div>

                    <div class="space-y-12 lg:space-y-16 mt-6 md:mt-2">
                        @foreach($tour->itinerary as $step)
                            <div class="flex gap-6 sm:gap-10 group">
                                <div class="flex flex-col items-center">
                                    <div
                                        class="w-10 h-10 sm:w-12 sm:h-12 rounded-none border border-primary flex items-center justify-center font-bold text-sm sm:text-base text-primary bg-background transition-all group-hover:bg-red-600 group-hover:border-red-700 group-hover:text-white flex-shrink-0">
                                        {{ sprintf('%02d', $loop->iteration) }}
                                    </div>
                                    @if(!$loop->last)
                                        <div class="w-px h-full bg-surface-border mt-4"></div>
                                    @endif
                                </div>
                                <div class="pb-6 lg:pb-8 border-b border-surface-border/60 w-full">
                                    <h4
                                        class="font-headline-lg text-lg sm:text-xl lg:text-headline-lg text-on-surface font-bold tracking-tight">
                                        {{ $step['title'] }}
                                    </h4>
                                    <p
                                        class="font-body-md text-sm lg:text-body-md text-on-surface-variant mt-2 max-w-2xl leading-relaxed">
                                        {{ $step['desc'] }}
                                    </p>
                                    <p class="font-label-caps text-xs text-red-600 mt-3 tracking-widest font-semibold uppercase">
                                        Estimated Schedule: {{ $step['time_range'] }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                </div>
            </section>


            <section
                class="py-16 lg:py-section-v-padding px-6 md:px-margin-side bg-primary text-white border-t border-surface-border">
                <div class="max-w-[1440px] mx-auto">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 lg:gap-24">

                        <div>
                            <h3
                                class="font-headline-xl text-3xl lg:text-headline-xl font-bold tracking-tight text-white border-b border-white/10 pb-4">
                                Service Inclusions</h3>
                            <ul class="mt-8 lg:mt-12 space-y-6">
                                @foreach($tour->includes as $inc)
                                    <li class="flex items-start gap-4">
                                        <span
                                            class="material-symbols-outlined text-red-600 mt-0.5 flex-shrink-0">check_circle</span>
                                        <div>
                                            <p class="font-body-lg text-base lg:text-body-lg text-white font-semibold">
                                                {{ $inc['title'] }}
                                            </p>
                                            <p class="font-body-md text-sm text-white/60 mt-1 leading-relaxed">{{ $inc['desc'] }}
                                            </p>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="flex flex-col justify-between">
                            <div>
                                <h3
                                    class="font-headline-xl text-3xl lg:text-headline-xl font-bold tracking-tight text-white border-b border-white/10 pb-4">
                                    Exclusions</h3>
                                <ul class="mt-8 lg:mt-12 space-y-4 lg:space-y-5 opacity-90">
                                    @foreach($tour->excludes as $exc)
                                        <li class="flex items-center gap-4">
                                            <span class="material-symbols-outlined text-red-600 flex-shrink-0">cancel</span>
                                            <p class="font-body-lg text-base text-white/90 font-medium">{{ $exc }}</p>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div class="mt-12 lg:mt-16 p-6 sm:p-8 border border-white/10 rounded-none bg-secondary/20">
                                <p class="font-label-caps text-xs text-red-600 uppercase tracking-widest font-bold">
                                    Important Admission Notice
                                </p>
                                <p class="font-body-md text-sm text-white/80 mt-3 italic leading-relaxed">
                                    "Destination entrance tickets and activity fees are not pre-packaged within this charter.
                                    This guarantees absolute pricing transparency, allowing rates to adjust cleanly based on
                                    your nationality, individual visa statuses, or sudden itinerary alterations."
                                </p>
                            </div>
                        </div>

                    </div>
                </div>
            </section>


            <section class="py-16 lg:py-section-v-padding px-6 md:px-margin-side relative overflow-hidden bg-background">
                <div
                    class="max-w-[1440px] mx-auto bg-surface-container border border-surface-border rounded-none p-8 sm:p-16 lg:p-24 flex flex-col items-center text-center relative overflow-hidden">
                    <span class="font-label-caps text-xs tracking-widest text-red-600 uppercase mb-4 block font-bold">Secure
                        Your Private Vehicle</span>
                    <h2
                        class="font-hero-display text-3xl sm:text-4xl lg:text-headline-xl text-on-surface max-w-4xl mb-6 font-bold leading-tight tracking-tight">
                        Begin Your Premium Northern Bali Expedition.
                    </h2>
                    <p
                        class="font-body-lg text-base lg:text-body-lg text-on-surface-variant max-w-2xl mb-10 lg:mb-14 leading-relaxed">
                        Our luxury private vehicle logs fill up rapidly. Reach out to our dedicated dispatch and concierge desk
                        via WhatsApp to finalize your custom route and confirm driver availability.
                    </p>

                    <div class="flex justify-center w-full sm:w-auto z-10">
                        @php
                            // Updated WhatsApp template and destination contact number for professional alignment
                            $phoneNumber = '6281338011404';
                            $messageTemplate = "Hello North Bali Taxi Personnel,%0A%0AI would like to book an exclusive private charter service for the following itinerary:%0A%0A"
                                . "▪️ Fleet / Route Route: " . $tour->title . "%0A"
                                . "▪️ Charter Duration: " . $tour->duration . "%0A"
                                . "▪️ Service Type: " . $tour->tour_type . "%0A%0A"
                                . "Please verify vehicle availability and provide detailed quotes for our scheduled dates. Thank you.";
                        @endphp

                        <a class="bg-red-600 text-white font-label-caps text-xs sm:text-label-caps px-10 sm:px-14 h-14 rounded-none hover:bg-red-700 transition-colors flex items-center justify-center gap-3 font-bold tracking-widest uppercase w-full sm:w-auto"
                            href="https://wa.me/{{ $phoneNumber }}?text={{ $messageTemplate }}" target="_blank"
                            rel="noopener noreferrer">
                            <svg class="w-5 h-5 fill-current flex-shrink-0" viewBox="0 0 24 24">
                                <path
                                    d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                            </svg>
                            Inquire via WhatsApp
                        </a>
                    </div>

                    <p
                        class="mt-8 lg:mt-12 text-on-surface-variant font-body-md text-xs sm:text-sm opacity-80 flex items-center justify-center gap-2 font-medium">
                        <span class="material-symbols-outlined text-base lg:text-[18px] text-red-600">verified_user</span>
                        Authorized and officially registered Indonesian premium transportation operator.
                    </p>
                </div>
            </section>
            <script>
                // Simple scroll interaction for the Navbar
                // window.addEventListener('scroll', () => {
                //     const nav = document.querySelector('nav');
                //     if (window.scrollY > 100) {
                //         nav.classList.add('h-16', 'shadow-sm');
                //         nav.classList.remove('h-20');
                //     } else {
                //         nav.classList.remove('h-16', 'shadow-sm');
                //         nav.classList.add('h-20');
                //     }
                // });
            </script>
        </body>

        </html>
    @endsection