/**
 * Concrete Products India (CPI) — Core UI Interactions
 */
document.addEventListener('DOMContentLoaded', () => {
    // 1. Sticky Header Scroll State & Back-to-Top Progress Ring
    const header = document.getElementById('siteHeader');
    const backBtn = document.getElementById('backToTopBtn');
    const progressFill = document.querySelector('.cpi-progress-fill');
    const ringCircumference = 125.66;

    const handleScroll = () => {
        const scrollTop = window.scrollY || document.documentElement.scrollTop;
        if (header) {
            header.classList.toggle('is-scrolled', scrollTop > 40);
        }
        if (backBtn) {
            backBtn.classList.toggle('is-visible', scrollTop > 320);
        }
        if (progressFill) {
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const progress = docHeight > 0 ? Math.min(scrollTop / docHeight, 1) : 0;
            progressFill.style.strokeDashoffset = String(ringCircumference * (1 - progress));
        }
    };

    window.addEventListener('scroll', handleScroll, { passive: true });
    handleScroll();

    if (backBtn) {
        backBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // 2. Mega Menu Keyboard Accessibility
    const megaItems = document.querySelectorAll('.cpi-nav-item.has-mega');
    megaItems.forEach((item) => {
        const trigger = item.querySelector('.cpi-nav-link');
        item.addEventListener('mouseenter', () => {
            item.classList.add('is-open');
            trigger?.setAttribute('aria-expanded', 'true');
        });
        item.addEventListener('mouseleave', () => {
            item.classList.remove('is-open');
            trigger?.setAttribute('aria-expanded', 'false');
        });
        item.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                item.classList.remove('is-open');
                trigger?.setAttribute('aria-expanded', 'false');
                trigger?.focus();
            }
        });
    });

    // 3. Expanding Core Business Pillars
    const pillars = document.querySelectorAll('#cpiPillars .cpi-pillar-panel');
    pillars.forEach((panel) => {
        const activate = () => {
            pillars.forEach((p) => p.classList.remove('is-active'));
            panel.classList.add('is-active');
        };
        panel.addEventListener('mouseenter', activate);
        panel.addEventListener('focus', activate);
        panel.addEventListener('click', activate);
    });

    // 4. Interactive Building Hotspots
    if (Array.isArray(window.CPI_HOTSPOTS)) {
        const hotspotMap = Object.fromEntries(window.CPI_HOTSPOTS.map((h) => [h.id, h]));
        const hsButtons = document.querySelectorAll('[data-hotspot-id]');
        const hsCode = document.getElementById('hsCode');
        const hsImage = document.getElementById('hsImage');
        const hsTitle = document.getElementById('hsTitle');
        const hsSummary = document.getElementById('hsSummary');
        const hsRisks = document.getElementById('hsRisks');
        const hsSystems = document.getElementById('hsSystems');
        const hsLink = document.getElementById('hsLink');
        const hsCta = document.getElementById('hsCta');

        const selectHotspot = (id) => {
            const data = hotspotMap[id];
            if (!data) return;

            hsButtons.forEach((btn) => {
                const match = btn.getAttribute('data-hotspot-id') === id;
                btn.classList.toggle('is-active', match);
                if (btn.hasAttribute('aria-selected')) {
                    btn.setAttribute('aria-selected', match ? 'true' : 'false');
                }
            });

            document.querySelectorAll('[data-env-item]').forEach((item) => {
                item.classList.toggle('is-open', item.getAttribute('data-env-item') === id);
            });

            if (hsCode) hsCode.textContent = data.code;
            if (hsImage && data.image) {
                hsImage.src = data.image;
                hsImage.alt = data.label;
            }
            if (hsTitle) hsTitle.textContent = data.label;
            if (hsSummary) hsSummary.textContent = data.summary;
            if (hsRisks) hsRisks.textContent = data.risks;
            if (hsSystems) hsSystems.textContent = data.systems;
            if (hsLink) hsLink.setAttribute('href', `service-details.php?slug=${encodeURIComponent(data.service_slug)}`);
            if (hsCta) hsCta.textContent = data.service_cta;
            if (hsProjectLink && data.project_slug) {
                hsProjectLink.setAttribute('href', `project-details.php?slug=${encodeURIComponent(data.project_slug)}`);
            }
            if (hsProjectName && data.project_name) hsProjectName.textContent = data.project_name;
            if (hsSystemLink && data.system_slug) {
                hsSystemLink.setAttribute('href', `system-details.php?slug=${encodeURIComponent(data.system_slug)}`);
            }
            if (hsSystemLabel && data.system_label) hsSystemLabel.textContent = data.system_label;
        };

        hsButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const targetId = btn.getAttribute('data-hotspot-id');
                const parentItem = btn.closest('[data-env-item]');
                if (window.innerWidth < 992 && parentItem && parentItem.classList.contains('is-open')) {
                    parentItem.classList.remove('is-open');
                    btn.classList.remove('is-active');
                    btn.setAttribute('aria-selected', 'false');
                    return;
                }
                selectHotspot(targetId);
            });
            btn.addEventListener('mouseenter', () => {
                if (window.innerWidth >= 992) {
                    selectHotspot(btn.getAttribute('data-hotspot-id'));
                }
            });
        });
    }

    // 5. Why Choose Us Chamfered Accordion
    const advItems = document.querySelectorAll('#cpiWhyAccordion .cpi-adv-item');
    advItems.forEach((item) => {
        const trigger = item.querySelector('.cpi-adv-trigger');
        if (!trigger) return;
        trigger.addEventListener('click', () => {
            const wasActive = item.classList.contains('is-active');
            advItems.forEach((el) => {
                el.classList.remove('is-active');
                el.querySelector('.cpi-adv-trigger')?.setAttribute('aria-expanded', 'false');
            });
            if (!wasActive) {
                item.classList.add('is-active');
                trigger.setAttribute('aria-expanded', 'true');
            }
        });
    });

    // 6. Industries Interactive Switcher
    const indButtons = document.querySelectorAll('#cpiIndustryList .cpi-industry-item');
    const indImg = document.getElementById('cpiIndImg');
    const indTitle = document.getElementById('cpiIndTitle');
    const indShort = document.getElementById('cpiIndShort');
    const indValue = document.getElementById('cpiIndValue');

    indButtons.forEach((btn) => {
        const activateInd = () => {
            indButtons.forEach((b) => b.classList.remove('is-active'));
            btn.classList.add('is-active');
            if (indTitle) indTitle.textContent = btn.dataset.indTitle || '';
            if (indShort) indShort.textContent = btn.dataset.indShort || '';
            if (indValue) indValue.textContent = btn.dataset.indValue || '';
            if (indImg && btn.dataset.indImage) indImg.src = btn.dataset.indImage;
        };
        btn.addEventListener('click', activateInd);
        btn.addEventListener('mouseenter', activateInd);
    });

    // 7. Projects Category Filter
    const projFilterBtns = document.querySelectorAll('#cpiProjectFilters [data-filter]');
    const projCols = document.querySelectorAll('#cpiProjectsGrid .cpi-project-col');
    projFilterBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            const filter = btn.dataset.filter;
            projFilterBtns.forEach((b) => b.classList.remove('is-active'));
            btn.classList.add('is-active');
            projCols.forEach((col) => {
                const match = filter === 'all' || col.dataset.category === filter;
                col.classList.toggle('d-none', !match);
            });
        });
    });

    // 8. Knowledge Centre Search & Category Filter
    const blogSearch = document.getElementById('cpiBlogSearch');
    const blogFilterBtns = document.querySelectorAll('#cpiBlogFilters [data-blog-cat]');
    const blogCols = document.querySelectorAll('#cpiBlogsGrid .cpi-blog-col');
    const blogEmpty = document.getElementById('cpiBlogEmpty');
    let activeBlogCat = 'All';

    const filterBlogs = () => {
        const query = (blogSearch?.value || '').trim().toLowerCase();
        let visibleCount = 0;
        blogCols.forEach((col) => {
            const catMatch = activeBlogCat === 'All' || col.dataset.category === activeBlogCat;
            const textMatch = !query || (col.dataset.search || '').includes(query);
            const show = catMatch && textMatch;
            col.classList.toggle('d-none', !show);
            if (show) visibleCount++;
        });
        if (blogEmpty) {
            blogEmpty.classList.toggle('d-none', visibleCount > 0);
        }
    };

    if (blogSearch) {
        blogSearch.addEventListener('input', filterBlogs);
    }
    blogFilterBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            activeBlogCat = btn.dataset.blogCat || 'All';
            blogFilterBtns.forEach((b) => b.classList.remove('is-active'));
            btn.classList.add('is-active');
            filterBlogs();
        });
    });

    // 9. Copy Article Link
    const copyBtn = document.getElementById('cpiCopyLinkBtn');
    if (copyBtn && navigator.clipboard) {
        copyBtn.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(window.location.href);
                copyBtn.innerHTML = '<i class="bi bi-check2 me-1"></i>Link Copied';
            } catch {
                // Ignore clipboard permission errors
            }
        });
    }

    // 10. GLightbox Init (when gallery links exist)
    if (typeof GLightbox !== 'undefined' && document.querySelector('.glightbox')) {
        GLightbox({ selector: '.glightbox' });
    }

    // 11. Industries Jump Bar Horizontal Scroll Arrows
    const indJumpBar = document.getElementById('indJumpBar');
    const indJumpPrev = document.getElementById('indJumpPrev');
    const indJumpNext = document.getElementById('indJumpNext');
    if (indJumpBar && indJumpPrev && indJumpNext) {
        const updateJumpArrows = () => {
            const maxScroll = indJumpBar.scrollWidth - indJumpBar.clientWidth;
            indJumpPrev.disabled = indJumpBar.scrollLeft <= 2;
            indJumpNext.disabled = indJumpBar.scrollLeft >= maxScroll - 2;
        };
        indJumpPrev.addEventListener('click', () => {
            indJumpBar.scrollBy({ left: -280, behavior: 'smooth' });
        });
        indJumpNext.addEventListener('click', () => {
            indJumpBar.scrollBy({ left: 280, behavior: 'smooth' });
        });
        indJumpBar.addEventListener('scroll', updateJumpArrows, { passive: true });
        window.addEventListener('resize', updateJumpArrows);
        updateJumpArrows();
    }
});
