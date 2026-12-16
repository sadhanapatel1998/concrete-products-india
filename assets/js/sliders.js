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

    // 2. Featured Projects Carousel (partial next slide visible on larger screens)
    const projEl = document.getElementById('cpiProjectsSwiper');
    if (projEl) {
        const projFraction = document.getElementById('projectFraction');
        new Swiper(projEl, {
            slidesPerView: 1.12,
            spaceBetween: 20,
            speed: prefersReducedMotion ? 10 : 650,
            navigation: {
                nextEl: '#projNext',
                prevEl: '#projPrev',
            },
            breakpoints: {
                768: { slidesPerView: 2.15, spaceBetween: 24 },
                1200: { slidesPerView: 2.45, spaceBetween: 28 },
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
});
