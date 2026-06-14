document.addEventListener('DOMContentLoaded', () => {

    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenuClose = document.getElementById('mobile-menu-close');
    const mobileMenu = document.getElementById('mobile-menu');
    const mobileOverlay = document.getElementById('mobile-overlay');

    function openMobileMenu(e) {
        if (e) e.preventDefault(); // Mencegah double trigger di HP

        mobileMenu.classList.remove('hidden');
        mobileMenu.classList.add('flex');
        mobileOverlay.classList.remove('hidden');

        setTimeout(() => {
            mobileMenu.classList.add('active');
            mobileOverlay.classList.add('active');
        }, 10);

        document.body.style.overflow = 'hidden';
    }

    function closeMobileMenu(e) {
        if (e) e.preventDefault(); // Mencegah double trigger di HP

        mobileMenu.classList.remove('active');
        mobileOverlay.classList.remove('active');
        
        // Langsung kembalikan scroll HP tanpa nunggu timeout biar tidak terasa nge-freeze
        document.body.style.overflow = ''; 

        setTimeout(() => {
            mobileMenu.classList.add('hidden');
            mobileMenu.classList.remove('flex');
            mobileOverlay.classList.add('hidden');
        }, 600);
    }

    // Fungsi helper untuk daftarkan event 'click' dan 'touchend' sekaligus
    function bindMobileEvents(element, action) {
        if (!element) return;
        ['click', 'touchend'].forEach(eventType => {
            element.addEventListener(eventType, action, { passive: false });
        });
    }

    // Daftarkan semua trigger menu
    bindMobileEvents(mobileMenuBtn, openMobileMenu);
    bindMobileEvents(mobileMenuClose, closeMobileMenu);
    bindMobileEvents(mobileOverlay, closeMobileMenu);

});