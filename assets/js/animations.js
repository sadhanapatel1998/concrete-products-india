/**
 * Concrete Products India (CPI) — GSAP, ScrollTrigger & Site-Wide Scroll Reveal
 * Safely degrades so all content remains visible if JS fails or reduced motion is enabled.
 */
document.addEventListener('DOMContentLoaded', () => {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReducedMotion) {
        const fill = document.getElementById('cpiTimelineFill');
        if (fill) fill.style.width = '100%';
        return;
    }

    // -------------------------------------------------------------------------
    // A. Site-Wide AOS / WOW Scroll Reveal Engine (Zoom In/Out & Slide Directions)
    // -------------------------------------------------------------------------
    const assignAos = (selector, anim, staggerMs = 0, maxStagger = 4) => {
        const nodes = document.querySelectorAll(selector);
        nodes.forEach((el, idx) => {
            if (el.closest('.cpi-hero-section') || el.closest('.cpi-header')) return;
            if (!el.hasAttribute('data-aos')) {
                el.setAttribute('data-aos', anim);
            }
            if (staggerMs > 0 && !el.hasAttribute('data-aos-delay')) {
                const delay = (idx % maxStagger) * staggerMs;
                if (delay > 0) {
                    el.setAttribute('data-aos-delay', String(delay));
                }
            }
        });
    };

    // Inner Page Banners
    assignAos('.cpi-page-banner .cpi-breadcrumb', 'fade-down', 0);
    assignAos('.cpi-page-banner-title', 'fade-up', 0);
    assignAos('.cpi-page-banner-desc', 'fade-up', 0);

    // Section Headings & Eyebrows
    assignAos('.cpi-section .cpi-eyebrow', 'fade-right', 0);
    assignAos('.cpi-section .cpi-section-title', 'fade-up', 0);

    // Credibility Strip
    assignAos('.cpi-cred-item', 'zoom-in', 90, 4);

    // About Section (Asymmetric Split)
    assignAos('.cpi-about-media', 'fade-right', 0);
    assignAos('.cpi-about-section .col-lg-6:last-child', 'fade-left', 0);

    // Core Pillars
    assignAos('.cpi-pillar-panel', 'fade-up', 110, 3);

    // Consultancy Services Cards (grid pages & homepage) & Service Details
    assignAos('.cpi-service-card, .cpi-svc-card, .cpi-rel-svc-card', 'zoom-in', 85, 3);
    assignAos('.cpi-svc-compare-card, .cpi-svc-step-card, .cpi-svc-benefit-item', 'fade-up', 80, 2);
    assignAos('.cpi-svc-cta-banner', 'fade-up', 0);

    // Building Applications Diagram & Info
    assignAos('.cpi-app-diagram', 'zoom-out', 0);
    assignAos('.cpi-app-info-card, .cpi-hotspot-list', 'fade-left', 0);

    // Why Choose Us
    assignAos('.cpi-why-item, .cpi-why-accordion-item', 'fade-up', 75, 6);

    // Founder Profile (Homepage & About Page)
    assignAos('.cpi-founder-card, .cpi-founder-media, .cpi-about-founder-card', 'fade-right', 0);
    assignAos('.cpi-founder-content, .cpi-founder-details', 'fade-left', 0);
    assignAos('.cpi-about-founder-item', 'fade-left', 95, 3);

    // About Page Divisions & Scope
    assignAos('.cpi-about-div-card, .cpi-scope-group-card', 'zoom-in', 100, 3);
    assignAos('.cpi-about-scope-item', 'fade-up', 55, 4);

    // Swipers (animate container rather than individual slides so swiped slides never stay hidden)
    assignAos('#cpiProjectsSwiper, #cpiIndustriesSwiper', 'fade-up', 0);

    // 7-Step Process Zigzag
    assignAos('.cpi-zigzag-item.is-top', 'fade-down', 90, 4);
    assignAos('.cpi-zigzag-item.is-bottom', 'fade-up', 90, 4);

    // Knowledge Centre Blog Cards
    assignAos('.cpi-blog-card', 'zoom-in', 100, 3);

    // Project Grid Cards (projects.php), Industry Rows (industries.php), Tables
    assignAos('.cpi-projects-grid .cpi-project-card', 'zoom-in', 85, 3);
    assignAos('.cpi-ind-row', 'fade-up', 60, 2);
    assignAos('.cpi-gov-table-wrap', 'fade-up', 0);

    // Forms, Sidebars & Contact Panels
    assignAos('.cpi-consult-panel', 'fade-right', 0);
    assignAos('.cpi-form-card, .cpi-sidebar-box', 'fade-left', 80, 3);

    // Footer Columns
    assignAos('.cpi-footer-main > div', 'fade-up', 90, 4);

    const aosElements = Array.from(document.querySelectorAll('[data-aos]'));
    if (aosElements.length > 0 && 'IntersectionObserver' in window) {
        aosElements.forEach((el) => {
            const delay = parseInt(el.getAttribute('data-aos-delay') || '0', 10);
            if (delay > 0) {
                el.style.setProperty('--cpi-aos-delay', `${delay}ms`);
            }
        });

        document.documentElement.classList.add('cpi-anim-ready');

        const revealObserver = new IntersectionObserver(
            (entries, observer) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('aos-animate');
                        observer.unobserve(entry.target);
                    }
                });
            },
            {
                threshold: 0.1,
                rootMargin: '0px 0px -36px 0px',
            }
        );

        requestAnimationFrame(() => {
            const vh = window.innerHeight || document.documentElement.clientHeight;
            aosElements.forEach((el) => {
                const rect = el.getBoundingClientRect();
                if (rect.top < vh * 0.94) {
                    el.classList.add('aos-animate');
                } else {
                    revealObserver.observe(el);
                }
            });
        });
    }

    // -------------------------------------------------------------------------
    // B. GSAP Hero, Numeric Counters & Process Timeline Progression
    // -------------------------------------------------------------------------
    if (typeof gsap === 'undefined') {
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
