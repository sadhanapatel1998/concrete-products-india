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
        const progressEl = document.getElementById('heroProgressBar');
        const pauseBtn = document.getElementById('heroPauseBtn');
        let isPaused = false;

        const updateProgress = (timeLeft, percentage) => {
            if (progressEl) {
                progressEl.style.width = `${Math.round((1 - percentage) * 100)}%`;
            }
        };

        const heroSwiper = new Swiper(heroEl, {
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
                autoplayTimeLeft(sw, time, progress) {
                    updateProgress(time, progress);
                },
            },
        });

        if (pauseBtn && heroSwiper.autoplay) {
            pauseBtn.addEventListener('click', () => {
                if (isPaused) {
                    heroSwiper.autoplay.start();
                    pauseBtn.innerHTML = '<i class="bi bi-pause-fill"></i>';
                    pauseBtn.setAttribute('aria-label', 'Pause Slider');
                    pauseBtn.setAttribute('aria-pressed', 'false');
                } else {
                    heroSwiper.autoplay.stop();
                    pauseBtn.innerHTML = '<i class="bi bi-play-fill"></i>';
                    pauseBtn.setAttribute('aria-label', 'Play Slider');
                    pauseBtn.setAttribute('aria-pressed', 'true');
                }
                isPaused = !isPaused;
            });
        }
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
