/**
 * Concrete Products India (CPI) — GSAP & ScrollTrigger Animations
 * Safely degrades so all content remains visible if GSAP fails or reduced motion is enabled.
 */
document.addEventListener('DOMContentLoaded', () => {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReducedMotion || typeof gsap === 'undefined') {
        const fill = document.getElementById('cpiTimelineFill');
        if (fill) fill.style.width = '100%';
        return;
    }

    if (typeof ScrollTrigger !== 'undefined') {
        gsap.registerPlugin(ScrollTrigger);
    }

    // 1. Hero Entrance (subtle transform + opacity)
    gsap.from('.cpi-hero-slide.swiper-slide-active .cpi-hero-content > *', {
        y: 22,
        opacity: 0,
        duration: 0.75,
        stagger: 0.1,
        ease: 'power3.out',
        clearProps: 'transform,opacity',
    });

    // 2. Numeric Counters (verified values only)
    document.querySelectorAll('.cpi-counter').forEach((el) => {
        const target = parseInt(el.dataset.target || '0', 10);
        if (!target) return;
        const obj = { val: 0 };
        gsap.to(obj, {
            val: target,
            duration: 1.5,
            ease: 'power2.out',
            scrollTrigger: {
                trigger: el,
                start: 'top 90%',
                once: true,
            },
            onUpdate: () => {
                el.textContent = String(Math.round(obj.val));
            },
        });
    });

    // 3. Process Timeline Line Progression
    const timelineFill = document.getElementById('cpiTimelineFill');
    const timelineGrid = document.getElementById('cpiProcessTimeline');
    if (timelineFill && timelineGrid && typeof ScrollTrigger !== 'undefined') {
        gsap.to(timelineFill, {
            width: '100%',
            duration: 1.2,
            ease: 'power2.out',
            scrollTrigger: {
                trigger: timelineGrid,
                start: 'top 80%',
                once: true,
            },
        });
    }
});
