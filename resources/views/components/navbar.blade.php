<nav id="navbar"
    class="fixed top-0 left-0 right-0 z-50 flex justify-center w-full bg-white border-b border-white/10 transition-all duration-300">

    <div class="flex items-center justify-between w-full max-w-[1440px] px-6 md:px-12 h-20">

        <a href="{{ route('home') }}" class="flex items-center gap-2 shrink-0">
            <span class="font-hero-display font-bold text-xl md:text-2xl text-black tracking-wider uppercase">
                North Bali Taxi
            </span>
        </a>

        <div class="hidden md:flex items-center space-x-8">

            <a href="{{ route('home') }}"
                class="text-black hover:text-red-500 font-body-md text-sm uppercase tracking-widest transition-colors font-medium">
                Home
            </a>

            <a href="{{ route('about') }}"
                class="text-black/80 hover:text-black font-body-md text-sm uppercase tracking-widest transition-colors font-medium">
                About
            </a>

            <a href="{{ route('tours.index') }}"
                class="text-black/80 hover:text-black font-body-md text-sm uppercase tracking-widest transition-colors font-medium">
                Tour Packages
            </a>

            <a href="{{ route('car-rental') }}"
                class="text-black/80 hover:text-black font-body-md text-sm uppercase tracking-widest transition-colors font-medium">
                Car Rental
            </a>

            <a href="{{ route('gallery') }}"
                class="text-black/80 hover:text-black font-body-md text-sm uppercase tracking-widest transition-colors font-medium">
                Gallery
            </a>

            <a href="{{ route('contact') }}"
                class="bg-red-600 text-white px-5 py-2.5 text-xs font-bold uppercase tracking-widest hover:bg-red-700 transition-all shadow-md">
                Contact Us
            </a>

        </div>

        <button id="mobile-menu-btn" class="md:hidden text-black p-2 focus:outline-none">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 8h16M4 16h16" />
            </svg>
        </button>

    </div>
</nav>

<div id="mobile-overlay"
    class="fixed inset-0 bg-black/70 z-50 hidden transition-opacity duration-300">
</div>

<div id="mobile-menu"
    class="fixed inset-y-0 right-0 w-[300px] z-[60] bg-white border-l border-zinc-800 hidden flex-col justify-between p-8 transition-transform duration-300">

    <div class="flex items-center justify-between">
        <span class="text-black font-hero-display font-bold text-lg uppercase tracking-wider">
            North Bali Taxi
        </span>

        <button id="mobile-menu-close" class="text-black hover:text-red-500 transition-transform duration-300">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <div class="flex flex-col space-y-6 text-left my-auto">

        <a href="{{ route('home') }}" class="text-xl font-semibold text-black hover:text-red-500 transition-colors uppercase tracking-widest text-sm">
            Home
        </a>

        <a href="{{ route('about') }}" class="text-xl font-semibold text-black/80 hover:text-black transition-colors uppercase tracking-widest text-sm">
            About
        </a>

        <a href="{{ route('tours.index') }}" class="text-xl font-semibold text-black/80 hover:text-black transition-colors uppercase tracking-widest text-sm">
            Tour Packages
        </a>

        <a href="{{ route('car-rental') }}" class="text-xl font-semibold text-black/80 hover:text-black transition-colors uppercase tracking-widest text-sm">
            Car Rental
        </a>

        <a href="{{ route('gallery') }}" class="text-xl font-semibold text-black/80 hover:text-black transition-colors uppercase tracking-widest text-sm">
            Gallery
        </a>

        <a href="{{ route('contact') }}" class="text-xl font-semibold text-red-500 transition-colors uppercase tracking-widest text-sm">
            Contact Us
        </a>

    </div>

    <div class="text-left border-t border-zinc-800 pt-4">
        <p class="text-black/40 text-[11px] uppercase tracking-widest mb-1">Owner Contact</p>
        <a href="https://wa.me/6281338011404" target="_blank" class="text-black text-xs hover:text-red-500 transition-colors">
            +62 813-3801-1404
        </a>
    </div>

</div>