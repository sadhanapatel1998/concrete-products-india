/**
 * Concrete Products India (CPI) — Swiper Sliders
 */
document.addEventListener('DOMContentLoaded', () => {
    if (typeof Swiper === 'undefined') return;

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // 1. Hero Banner Swiper
    const heroEl = document.getElementById('cpiHeroSwiper');
    if (heroEl) {
        const fractionEl = document.getElementById('heroFraction');

        new Swiper(heroEl, {
            effect: 'fade',
            fadeEffect: { crossFade: true },
            speed: prefersReducedMotion ? 10 : 850,
            loop: true,
            autoplay: prefersReducedMotion ? false : {
                delay: 6500,
                disableOnInteraction: false,
            },
            navigation: {
                nextEl: '#heroNext',
                prevEl: '#heroPrev',
            },
            on: {
                slideChange(sw) {
                    if (fractionEl) {
                        const current = String(sw.realIndex + 1).padStart(2, '0');
                        const total = String(sw.slides.length).padStart(2, '0');
                        fractionEl.textContent = `${current} / ${total}`;
                    }
                },
            },
        });
    }

    // 2. Featured Projects Carousel (4 cards on desktop)
    const projEl = document.getElementById('cpiProjectsSwiper');
    if (projEl) {
        const projFraction = document.getElementById('projectFraction');
        new Swiper(projEl, {
            slidesPerView: 1.15,
            spaceBetween: 16,
            speed: prefersReducedMotion ? 10 : 650,
            navigation: {
                nextEl: '#projNext',
                prevEl: '#projPrev',
            },
            breakpoints: {
                576: { slidesPerView: 2, spaceBetween: 18 },
                992: { slidesPerView: 3, spaceBetween: 22 },
                1200: { slidesPerView: 3, spaceBetween: 24 },
            },
            on: {
                slideChange(sw) {
                    if (projFraction) {
                        const current = String(sw.realIndex + 1).padStart(2, '0');
                        const total = String(sw.slides.length).padStart(2, '0');
                        projFraction.textContent = `${current} / ${total}`;
                    }
                },
            },
        });
    }

    // 3. Industries & Stakeholders Slider
    const indEl = document.getElementById('cpiIndustriesSwiper');
    if (indEl) {
        const indFraction = document.getElementById('indFraction');
        new Swiper(indEl, {
            slidesPerView: 1.15,
            spaceBetween: 16,
            speed: prefersReducedMotion ? 10 : 650,
            navigation: {
                nextEl: '#indNext',
                prevEl: '#indPrev',
            },
            breakpoints: {
                576: { slidesPerView: 2, spaceBetween: 18 },
                992: { slidesPerView: 3, spaceBetween: 24 },
            },
            on: {
                slideChange(sw) {
                    if (indFraction) {
                        const current = String(sw.realIndex + 1).padStart(2, '0');
                        const total = String(sw.slides.length).padStart(2, '0');
                        indFraction.textContent = `${current} / ${total}`;
                    }
                },
            },
        });
    }
});
