<?php
/**
 * Concrete Products India (CPI) — Homepage (14 Sections)
 */
$pageTitle = "Waterproofing Consultant in India & Delhi NCR";
$pageDescription = "Concrete Products India (CPI) — Independent waterproofing consultant in India and Delhi NCR led by Mr. R. Pankaj Mathur, offering waterproofing consultancy services, system selection, technical specifications, leakage investigation, and quality supervision.";
$pageKeywords = "Waterproofing consultant in India, Waterproofing consultant in Delhi NCR, Waterproofing project consultant, Independent waterproofing consultant, Waterproofing consultancy services, Basement waterproofing consultant, Structural waterproofing consultant";
$activePage = "home";
$pageCanonicalPath = "index.php";

require_once __DIR__ . '/includes/data.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/services-data.php';
require_once __DIR__ . '/includes/systems-data.php';
require_once __DIR__ . '/includes/projects-data.php';
require_once __DIR__ . '/includes/blogs-data.php';

$featuredServices = array_values(array_filter($servicesList, fn($s) => !empty($s['featured'])));
$latestBlogs = array_slice($blogsList, 0, 3);

ob_start();
?>

<!-- =========================================================================
     SECTION 01 — HERO BANNER
     ========================================================================= -->
<section class="cpi-hero" aria-label="Featured Consultancy Highlights">
    <div class="swiper cpi-hero-swiper" id="cpiHeroSwiper">
        <div class="swiper-wrapper">
            <!-- Slide 01 -->
            <div class="swiper-slide cpi-hero-slide">
                <div class="cpi-hero-bg" style="background-image: url('assets/images/banner/hero-1.jpg');"></div>
                <div class="cpi-hero-gradient" aria-hidden="true"></div>
                <div class="cpi-blueprint-grid" aria-hidden="true"></div>
                <div class="cpi-hero-markers d-none d-lg-block" aria-hidden="true">
                    <div>SYS // ENV-01</div>
                    <div>28.6139° N, 77.2090° E</div>
                </div>
                <div class="container-xxl position-relative">
                    <div class="cpi-hero-content">
                        <div class="cpi-eyebrow cpi-eyebrow-light">
                            <span class="cpi-eyebrow-line" aria-hidden="true"></span>
                            <span>INDEPENDENT WATERPROOFING CONSULTANTS</span>
                        </div>
                        <h1 class="cpi-hero-title mb-5">Waterproofing Expertise That Protects Structures for
                            Generations.
                        </h1>
                        <!-- <p class="cpi-hero-desc">
                            Specialised waterproofing consultancy, technical guidance and material selection for
                            residential, commercial and industrial projects.
                        </p> -->
                        <div class="cpi-hero-actions">
                            <a href="contact.php#consultation-form" class="cpi-btn cpi-btn-accent">
                                <span>Book a Technical Consultation</span>
                                <span class="cpi-btn-arrow" aria-hidden="true">
                                    <i class="bi bi-arrow-up-right"></i>
                                </span>
                            </a>
                            <a href="projects.php" class="cpi-btn cpi-btn-outline-light">
                                <span>Explore Our Projects</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 02 -->
            <div class="swiper-slide cpi-hero-slide">
                <div class="cpi-hero-bg" style="background-image: url('assets/images/banner/hero-2.jpg');"></div>
                <div class="cpi-hero-gradient" aria-hidden="true"></div>
                <div class="cpi-blueprint-grid" aria-hidden="true"></div>
                <div class="cpi-hero-markers d-none d-lg-block" aria-hidden="true">
                    <div>SPEC // DESIGN-02</div>
                    <div>IS / ASTM / EN MATRIX</div>
                </div>
                <div class="container-xxl position-relative">
                    <div class="cpi-hero-content">
                        <div class="cpi-eyebrow cpi-eyebrow-light">
                            <span class="cpi-eyebrow-line" aria-hidden="true"></span>
                            <span>ENGINEERING PRECISION</span>
                        </div>
                        <h2 class="cpi-hero-title mb-5">The Right Waterproofing System Starts with the Right Expertise.
                        </h2>
                        <!-- <p class="cpi-hero-desc">
                            From design-stage specifications to material selection and site supervision, we help project
                            teams make informed engineering decisions.
                        </p> -->
                        <div class="cpi-hero-actions">
                            <a href="services.php" class="cpi-btn cpi-btn-accent">
                                <span>Explore Our Services</span>
                                <span class="cpi-btn-arrow" aria-hidden="true">
                                    <i class="bi bi-arrow-up-right"></i>
                                </span>
                            </a>
                            <a href="contact.php#consultation-form" class="cpi-btn cpi-btn-outline-light">
                                <span>Discuss Your Project</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 03 -->
            <div class="swiper-slide cpi-hero-slide">
                <div class="cpi-hero-bg" style="background-image: url('assets/images/banner/hero-3.jpg');"></div>
                <div class="cpi-hero-gradient" aria-hidden="true"></div>
                <div class="cpi-blueprint-grid" aria-hidden="true"></div>
                <div class="cpi-hero-markers d-none d-lg-block" aria-hidden="true">
                    <div>DIAG // REHAB-03</div>
                    <div>ROOT-CAUSE PROTOCOL</div>
                </div>
                <div class="container-xxl position-relative">
                    <div class="cpi-hero-content">
                        <div class="cpi-eyebrow cpi-eyebrow-light">
                            <span class="cpi-eyebrow-line" aria-hidden="true"></span>
                            <span>INVESTIGATION &amp; REHABILITATION</span>
                        </div>
                        <h2 class="cpi-hero-title mb-5">Understanding the Cause. Protecting the Structure.</h2>
                        <!-- <p class="cpi-hero-desc">
                            Specialised leakage investigation, technical assessment and remedial consultancy for
                            existing buildings and complex infrastructure.
                        </p> -->
                        <div class="cpi-hero-actions">
                            <a href="service-details.php?slug=leakage-investigation" class="cpi-btn cpi-btn-accent">
                                <span>Request an Assessment</span>
                                <span class="cpi-btn-arrow" aria-hidden="true">
                                    <i class="bi bi-arrow-up-right"></i>
                                </span>
                            </a>
                            <a href="projects.php" class="cpi-btn cpi-btn-outline-light">
                                <span>View Case Studies</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Left / Right Hero Navigation Arrows -->
    <button type="button" class="cpi-hero-arrow cpi-hero-prev" id="heroPrev" aria-label="Previous Slide">
        <i class="bi bi-arrow-left" aria-hidden="true"></i>
    </button>
    <button type="button" class="cpi-hero-arrow cpi-hero-next" id="heroNext" aria-label="Next Slide">
        <i class="bi bi-arrow-right" aria-hidden="true"></i>
    </button>

    <!-- Hero Bottom Indicators -->
    <div class="cpi-hero-controls">
        <div class="container-xxl">
            <div class="cpi-hero-controls-inner">
                <div class="cpi-hero-fraction" id="heroFraction" aria-live="polite">01 / 03</div>
                <a href="#credibility-strip" class="cpi-scroll-indicator">
                    <span>Scroll</span>
                    <i class="bi bi-arrow-down" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================================
     SECTION 02 — EXPERIENCE & CREDIBILITY STRIP
     ========================================================================= -->
<section class="cpi-credibility-strip" id="credibility-strip">
    <div class="container-xxl">
        <div class="cpi-credibility-box">
            <div class="row g-0 align-items-stretch cpi-cred-grid">
                <div class="col-md-6 col-lg-3">
                    <div class="cpi-cred-item">
                        <div class="cpi-cred-icon"><i class="bi bi-award" aria-hidden="true"></i></div>
                        <div>
                            <div class="cpi-cred-value">
                                <?php if (!empty($siteConfig['experience_verified'])): ?>
                                    <span class="cpi-counter"
                                        data-target="<?= (int) $siteConfig['experience_numeric'] ?>"><?= (int) $siteConfig['experience_numeric'] ?></span>+
                                    Years
                                <?php else: ?>
                                    <?= e($siteConfig['experience_years']) ?> Years
                                <?php endif; ?>
                            </div>
                            <div class="cpi-cred-label">Professional Experience*</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="cpi-cred-item">
                        <div class="cpi-cred-icon"><i class="bi bi-buildings" aria-hidden="true"></i></div>
                        <div>
                            <div class="cpi-cred-value">Millions of Sq. Ft.</div>
                            <div class="cpi-cred-label">Consultancy Coverage</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="cpi-cred-item">
                        <div class="cpi-cred-icon"><i class="bi bi-compass" aria-hidden="true"></i></div>
                        <div>
                            <div class="cpi-cred-value">100% Independent</div>
                            <div class="cpi-cred-label">Unbiased Technical Guidance</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="cpi-cred-item">
                        <div class="cpi-cred-icon"><i class="bi bi-layers" aria-hidden="true"></i></div>
                        <div>
                            <div class="cpi-cred-value">End-to-End</div>
                            <div class="cpi-cred-label">Specialised Engineering Expertise</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================================
     SECTION 03 — ABOUT CONCRETE PRODUCTS INDIA
     ========================================================================= -->
<section class="cpi-section">
    <div class="container-xxl">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <div class="cpi-about-visual">
                    <div class="cpi-about-img-main cpi-img-reveal">
                        <img src="assets/images/about/about-main.jpg"
                            alt="Modern commercial building envelope architecture" width="800" height="600"
                            loading="lazy">
                    </div>
                    <div class="cpi-about-img-sub">
                        <img src="assets/images/about/about-inspect.jpg"
                            alt="Engineering site inspection and moisture evaluation" width="800" height="600"
                            loading="lazy">
                    </div>
                    <div class="cpi-exp-badge">
                        <strong><?= e($siteConfig['experience_years']) ?></strong>
                        <span>Years Experience*</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="cpi-eyebrow">
                    <span class="cpi-eyebrow-line" aria-hidden="true"></span>
                    <span>ABOUT CONCRETE PRODUCTS INDIA</span>
                </div>
                <h2 class="cpi-section-title">Bridging the Gap Between Chemistry and Civil Engineering</h2>
                <p class="cpi-lead">
                    Concrete Products India (CPI) is an independent, specialised waterproofing consultancy based in New
                    Delhi, dedicated to protecting buildings and civil infrastructure from moisture-related
                    deterioration.
                </p>
                <!-- <p>
                    Unlike contractors or chemical vendors tied to specific product lines, CPI provides objective
                    engineering advice—combining polymer material science with practical structural detailing, tender
                    specifications, leakage diagnostics, and on-site quality verification.
                </p> -->

                <div class="cpi-about-animation">
                    <img src="assets/images/about/cpi-services.webp"
                        alt="Waterproofing, leakage investigation and crack repair" class="img-fluid w-100"
                        loading="lazy">
                </div>


                <!-- Signature Lightweight SVG Animation: Water Droplets Meeting Protective Barrier -->
                <!-- <div class="my-4 px-3 py-2 bg-light border rounded-2 d-flex align-items-center gap-3">
                    <svg class="cpi-waterproof-svg flex-shrink-0" width="96" height="64" viewBox="0 0 96 64" fill="none"
                        aria-hidden="true">
                        <g class="cpi-drop-1">
                            <path
                                d="M24 6C24 6 20 11 20 14C20 16.2 21.8 18 24 18C26.2 18 28 16.2 28 14C28 11 24 6 24 6Z"
                                fill="#00A3CE" />
                        </g>
                        <g class="cpi-drop-2">
                            <path d="M48 4C48 4 44 9 44 12C44 14.2 45.8 16 48 16C50.2 16 52 14.2 52 12C52 9 48 4 48 4Z"
                                fill="#00A3CE" />
                        </g>
                        <g class="cpi-drop-3">
                            <path
                                d="M72 8C72 8 68 13 68 16C68 18.2 69.8 20 72 20C74.2 20 76 18.2 76 16C76 13 72 8 72 8Z"
                                fill="#00A3CE" />
                        </g>
                        <line class="cpi-shield-wave" x1="14" y1="38" x2="82" y2="38" stroke="#00A3CE" stroke-width="2"
                            stroke-linecap="round" />
                        <rect x="6" y="42" width="84" height="5" rx="2" fill="#00A3CE" />
                        <rect x="6" y="47" width="84" height="13" rx="2" fill="#194A78" />
                    </svg>
                    <div class="small">
                        <strong class="d-block text-dark">Engineered Barrier Continuity</strong>
                        <span>Right Guidance. Right System. Lasting Protection.</span>
                    </div>
                </div> -->

                <!-- <ul class="cpi-check-list">
                    <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>Vendor-neutral waterproofing design
                            &amp; material selection</span></li>
                    <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>Design-stage drawing review &amp;
                            BOQ specification clarity</span></li>
                    <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>Forensic leakage investigation &amp;
                            remedial engineering</span></li>
                    <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>Stage-wise site quality assessment
                            &amp; supervision</span></li>
                </ul> -->

                <a href="about.php" class="cpi-btn cpi-btn-primary">
                    <span>Discover Our Story</span>
                    <span class="cpi-btn-arrow" aria-hidden="true">
                        <i class="bi bi-arrow-up-right"></i>
                    </span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================================
     SECTION 04 — THREE CORE BUSINESS PILLARS
     ========================================================================= -->
<section class="cpi-section cpi-section-light">
    <div class="container-xxl">
        <div class="row mb-4 align-items-center">
            <div class="col-lg-7">
                <div class="cpi-eyebrow">
                    <span class="cpi-eyebrow-line" aria-hidden="true"></span>
                    <span>CORE ADVISORY PILLARS</span>
                </div>
                <h2 class="cpi-section-title mb-0">Three Pillars of Technical Engagement</h2>
            </div>
            <div class="col-lg-5">
                <p class="mb-0">Structured consultancy across new construction design, on-site execution oversight, and
                    complex leakage resolution.</p>
            </div>
        </div>

        <div class="cpi-pillars-wrap" id="cpiPillars">
            <?php foreach ($corePillars as $idx => $pillar): ?>
                <article class="cpi-pillar-panel <?= $idx === 0 ? 'is-active' : '' ?>" tabindex="0">
                    <div class="cpi-pillar-media">
                        <img src="<?= e($pillar['image']) ?>" alt="<?= e($pillar['title']) ?>" width="800" height="500"
                            loading="lazy">
                        <span class="cpi-pillar-num"><?= e($pillar['number']) ?></span>
                    </div>
                    <div class="cpi-pillar-content">
                        <div>
                            <h3><?= e($pillar['title']) ?></h3>
                            <div class="cpi-pillar-sub"><?= e($pillar['subtitle']) ?></div>
                            <p class="cpi-pillar-desc"><?= e($pillar['description']) ?></p>
                            <!-- <ul class="cpi-pillar-points">
                                <?php //foreach ($pillar['points'] as $pt): ?>
                                    <li><? //= e($pt) ?></li>
                                <?php //endforeach; ?>
                            </ul> -->
                        </div>
                        <div class="cpi-pillar-footer">
                            <a href="<?= e($pillar['link']) ?>" class="cpi-pillar-cta">
                                <span><?= e($pillar['cta']) ?></span>
                                <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- =========================================================================
     SECTION 05 — CONSULTANCY SERVICES (6 Featured)
     ========================================================================= -->
<section class="cpi-section">
    <div class="container-xxl">
        <div class="row mb-5 align-items-end">
            <div class="col-lg-7">
                <div class="cpi-eyebrow">
                    <span class="cpi-eyebrow-line" aria-hidden="true"></span>
                    <span>WHAT WE DO</span>
                </div>
                <h2 class="cpi-section-title mb-0">Comprehensive Waterproofing Consultancy Services</h2>
            </div>
            <div class="col-lg-5 text-lg-end mt-3 mt-lg-0">
                <a href="services.php" class="cpi-btn cpi-btn-outline-dark">
                    <span> All Services</span>
                    <span class="cpi-btn-arrow" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
                </a>
            </div>
        </div>

        <div class="row g-4">
            <?php foreach (array_slice($featuredServices, 0, 6) as $sIdx => $svc):
                $isLeadCard = $sIdx < 2;
                ?>
                <div class="col-md-6 col-lg-4">
                    <article class="cpi-service-card">
                        <div class="cpi-service-media">
                            <img src="<?= e($svc['image']) ?>" alt="<?= e($svc['title']) ?>" width="800" height="600"
                                loading="lazy">
                            <span class="cpi-service-num"><?= e($svc['number']) ?></span>
                        </div>
                        <div class="cpi-service-body">
                            <div class="cpi-service-icon"><i class="bi <?= e($svc['icon']) ?>" aria-hidden="true"></i></div>
                            <h3 class="mb-3 mt-1"><?= e($svc['title']) ?></h3>
                            <p class="d-none"><?= e($svc['summary']) ?></p>
                            <?php if ($isLeadCard && !empty($svc['applications'])): ?>
                                <div class="cpi-service-tags d-none ">
                                    <?php foreach (array_slice($svc['applications'], 0, 3) as $appTag): ?>
                                        <span><?= e($appTag) ?></span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                            <a href="service-details.php?slug=<?= e($svc['slug']) ?>" class="cpi-service-cta mt-auto">
                                <span>Explore Service</span>
                                <span class="cpi-service-cta-arrow" aria-hidden="true"><i
                                        class="bi bi-arrow-up-right"></i></span>
                            </a>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- =========================================================================
     SECTION 06 — INTERACTIVE WATERPROOFING APPLICATIONS
     ========================================================================= -->
<section class="cpi-section cpi-section-light" id="building-applications">
    <div class="container-xxl">
        <div class="row mb-5 pb-2 align-items-end g-3">
            <div class="col-lg-7">
                <div class="cpi-eyebrow">
                    <span class="cpi-eyebrow-line" aria-hidden="true"></span>
                    <span>STRUCTURAL ENVELOPE COVERAGE</span>
                </div>
                <h2 class="cpi-section-title mb-0">Protection Across Every Part of Your Structure</h2>
            </div>
            <div class="col-lg-5">
                <p class="mb-0">
                    Select any structural zone in the building elevation profile to inspect key moisture risks, system
                    considerations, and CPI case studies.
                </p>
            </div>
        </div>

        <?php $firstSpot = $buildingHotspots[0]; ?>
        <div class="cpi-env-card">
            <div class="row g-0 align-items-stretch">
                <!-- Left: Interactive Vertical Architectural Elevation Stack -->
                <div class="col-lg-5 cpi-env-elevation">
                    <div class="cpi-env-elev-head">
                        <span>BUILDING ELEVATION PROFILE</span>
                        <span class="text-info">TOP TO SUBSTRUCTURE</span>
                    </div>
                    <div class="cpi-env-stack" role="tablist" aria-label="Building Waterproofing Zones">
                        <?php foreach ($buildingHotspots as $idx => $spot): ?>
                            <div class="cpi-env-item <?= $idx === 0 ? 'is-open' : '' ?>"
                                data-env-item="<?= e($spot['id']) ?>">
                                <button type="button"
                                    class="cpi-env-layer <?= $idx === 0 ? 'is-active' : '' ?> <?= $spot['id'] === 'podium' ? 'is-ground-line' : '' ?>"
                                    data-hotspot-id="<?= e($spot['id']) ?>" role="tab"
                                    aria-selected="<?= $idx === 0 ? 'true' : 'false' ?>">
                                    <span class="cpi-env-elev"><?= e($spot['code']) ?></span>
                                    <span class="cpi-env-bar" aria-hidden="true"></span>
                                    <span class="cpi-env-name">
                                        <strong><?= e($spot['label']) ?></strong>
                                    </span>
                                    <i class="bi bi-chevron-right cpi-env-chev" aria-hidden="true"></i>
                                </button>

                                <!-- Mobile Inline Content Directly Below Tapped Topic -->
                                <div class="cpi-env-mobile-body d-lg-none">
                                    <div class="cpi-env-mobile-img">
                                        <img src="<?= e($spot['image'] ?? 'assets/images/blogs/blog-engineering.jpg') ?>"
                                            alt="<?= e($spot['label']) ?>" width="800" height="450" loading="lazy">
                                    </div>
                                    <p class="small text-white-50 mb-3"><?= e($spot['summary']) ?></p>
                                    <div class="cpi-env-mobile-spec mb-2">
                                        <strong class="text-warning d-block small text-uppercase mb-1">Key Risk
                                            Factors</strong>
                                        <p class="small text-white mb-0"><?= e($spot['risks']) ?></p>
                                    </div>
                                    <div class="cpi-env-mobile-spec mb-3">
                                        <strong class="text-info d-block small text-uppercase mb-1">System
                                            Considerations</strong>
                                        <p class="small text-white mb-0"><?= e($spot['systems']) ?></p>
                                    </div>
                                    <?php if (!empty($spot['project_slug'])): ?>
                                        <div class="mb-3 small">
                                            <span class="text-white-50 d-block">Reference Case Study:</span>
                                            <a href="project-details.php?slug=<?= e($spot['project_slug']) ?>"
                                                class="text-info fw-semibold">
                                                <?= e($spot['project_name'] ?? $spot['label']) ?> <i
                                                    class="bi bi-arrow-up-right"></i>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                    <div class="d-flex flex-wrap gap-2">
                                        <a href="service-details.php?slug=<?= e($spot['service_slug']) ?>"
                                            class="cpi-btn cpi-btn-accent cpi-btn-sm">
                                            <span><?= e($spot['service_cta']) ?></span>
                                            <span class="cpi-btn-arrow" aria-hidden="true"><i
                                                    class="bi bi-arrow-up-right"></i></span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Right: Technical Zone Dossier (Desktop) -->
                <div class="col-lg-7 cpi-env-dossier d-none d-lg-flex flex-column justify-content-between">
                    <div id="cpiHotspotDetail">
                        <div class="cpi-env-dossier-media mb-4">
                            <img id="hsImage"
                                src="<?= e($firstSpot['image'] ?? 'assets/images/blogs/blog-engineering.jpg') ?>"
                                alt="<?= e($firstSpot['label']) ?>" width="800" height="450" loading="lazy">
                            <span class="cpi-env-dossier-badge" id="hsCode"><?= e($firstSpot['code']) ?></span>
                        </div>

                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                            <h3 class="mb-0" id="hsTitle"><?= e($firstSpot['label']) ?></h3>
                            <span class="badge text-bg-light border text-primary">Zone Specification Focus</span>
                        </div>
                        <p class="mb-4" id="hsSummary"><?= e($firstSpot['summary']) ?></p>

                        <div class="row g-3 mb-4">
                            <div class="col-sm-6">
                                <div class="cpi-spec-box is-risk h-100">
                                    <strong class="cpi-spec-label"><i class="bi bi-exclamation-triangle me-1"
                                            aria-hidden="true"></i>Key Risk Factors</strong>
                                    <p class="small mb-0" id="hsRisks"><?= e($firstSpot['risks']) ?></p>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="cpi-spec-box is-system h-100">
                                    <strong class="cpi-spec-label"><i class="bi bi-shield-check me-1"
                                            aria-hidden="true"></i>System Considerations</strong>
                                    <p class="small mb-0" id="hsSystems"><?= e($firstSpot['systems']) ?></p>
                                </div>
                            </div>
                        </div>

                        <div class="cpi-hs-ref mb-4 d-none">
                            <span class="cpi-hs-ref-label">CPI Reference Case Study</span>
                            <a href="project-details.php?slug=<?= e($firstSpot['project_slug'] ?? 'delhi-secretariat') ?>"
                                id="hsProjectLink" class="cpi-hs-ref-link">
                                <span
                                    id="hsProjectName"><?= e($firstSpot['project_name'] ?? 'Delhi Secretariat (Level 9 Terrace)') ?></span>
                                <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>

                    <div class="pt-3 border-top d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <a href="service-details.php?slug=<?= e($firstSpot['service_slug']) ?>" id="hsLink"
                            class="cpi-btn cpi-btn-primary">
                            <span id="hsCta"><?= e($firstSpot['service_cta']) ?></span>
                            <span class="cpi-btn-arrow" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
                        </a>
                        <a href="system-details.php?slug=<?= e($firstSpot['system_slug'] ?? 'polyurethane-waterproofing-membranes') ?>"
                            id="hsSystemLink" class="cpi-btn-link">
                            <span
                                id="hsSystemLabel"><?= e($firstSpot['system_label'] ?? 'Polyurethane (PU) Membranes') ?></span>
                            <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    window.CPI_HOTSPOTS =
        <?= json_encode($buildingHotspots, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
</script>

<!-- =========================================================================
     SECTION 07 — WHY CHOOSE US (Dark Navy Icon-Driven Engineering Advantage)
     ========================================================================= -->
<section class="cpi-section cpi-section-navy position-relative overflow-hidden">
    <div class="cpi-blueprint-grid" aria-hidden="true"></div>
    <div class="container-xxl position-relative">
        <div class="row g-4 g-lg-5 align-items-start">
            <!-- Left Sticky Summary & Key Industry Metrics -->
            <div class="col-lg-5">
                <div class="cpi-adv-summary">
                    <div class="cpi-eyebrow cpi-eyebrow-light">
                        <span class="cpi-eyebrow-line" aria-hidden="true"></span>
                        <span>OUR CORE ADVANTAGE</span>
                    </div>
                    <h2 class="cpi-section-title">Why Leading Developers &amp; Architects Partner With Us</h2>
                    <p class="text-white-40 mb-4">
                        Partnering with an independent waterproofing consultant protects your asset from the ground
                        up—bridging architectural vision, structural engineering, and on-site execution.
                    </p>

                    <div class="cpi-adv-stat-grid d-none mb-4">
                        <div class="cpi-adv-stat">
                            <strong>1–2%</strong>
                            <span>Share of total construction cost</span>
                        </div>
                        <div class="cpi-adv-stat">
                            <strong>80%+</strong>
                            <span>Of post-handover building defects</span>
                        </div>
                        <div class="cpi-adv-stat is-wide">
                            <strong>10× – 50×</strong>
                            <span>Higher cost to rectify failed waterproofing after occupancy</span>
                        </div>
                    </div>

                    <a href="contact.php#consultation-form" class="cpi-btn cpi-btn-accent">
                        <span>Schedule a Consultation</span>
                        <span class="cpi-btn-arrow" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
                    </a>
                </div>
            </div>

            <!-- Right Chamfered Icon-Driven Accordion -->
            <div class="col-lg-7">
                <div class="cpi-adv-accordion" id="cpiWhyAccordion">
                    <?php foreach ($whyChooseUs as $idx => $item): ?>
                        <div class="cpi-adv-item">
                            <button type="button" class="cpi-adv-trigger"
                                aria-expanded="<?= $idx === 0 ? 'true' : 'false' ?>">
                                <span class="cpi-adv-icon" aria-hidden="true">
                                    <i class="bi <?= e($item['icon'] ?? 'bi-shield-check') ?>"></i>
                                </span>
                                <span class="cpi-adv-num d-none"><?= e($item['number']) ?></span>
                                <span class="cpi-adv-title"><?= e($item['title']) ?></span>
                                <span class="cpi-adv-chev" aria-hidden="true"><i class="bi bi-chevron-down"></i></span>
                            </button>
                            <div class="cpi-adv-panel">
                                <p class="mb-0"><?= e($item['description']) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================================
     SECTION 08 — FOUNDER PROFILE
     ========================================================================= -->
<section class="cpi-section">
    <div class="container-xxl">
        <div class="row g-4 g-lg-5 align-items-stretch">
            <div class="col-lg-5">
                <div class="cpi-founder-dossier">
                    <div class="cpi-founder-bg" style="background-image: url('assets/images/about/auth-bg.jpg');"
                        aria-hidden="true"></div>
                    <div class="cpi-founder-bg-overlay" aria-hidden="true"></div>

                    <div class="position-relative">
                        <div class="cpi-founder-exp-head">
                            <span class="cpi-founder-exp-num"><?= e($siteConfig['experience_years']) ?></span>
                            <span class="cpi-founder-exp-label">Years of Experience</span>
                        </div>

                        <div class="cpi-founder-bars">
                            <div class="cpi-founder-bar-item">
                                <div class="cpi-founder-bar-top">
                                    <span>Waterproofing &amp; Consultancy</span>
                                    <strong>26 years</strong>
                                </div>
                                <div class="cpi-founder-track"><span style="width: 76%;"></span></div>
                            </div>
                            <div class="cpi-founder-bar-item">
                                <div class="cpi-founder-bar-top">
                                    <span>Cement Industry</span>
                                    <strong>6 years</strong>
                                </div>
                                <div class="cpi-founder-track"><span style="width: 22%;"></span></div>
                            </div>
                            <div class="cpi-founder-bar-item">
                                <div class="cpi-founder-bar-top">
                                    <span>Construction</span>
                                    <strong>2 years</strong>
                                </div>
                                <div class="cpi-founder-track"><span style="width: 10%;"></span></div>
                            </div>
                        </div>

                        <div class="cpi-founder-metrics-2col">
                            <div>
                                <strong>10+ years</strong>
                                <span>At Technical Director level</span>
                            </div>
                            <div>
                                <strong>2024</strong>
                                <span>CPI founded</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div>
                    <div class="cpi-eyebrow">
                        <span class="cpi-eyebrow-line" aria-hidden="true"></span>
                        <span>MEET OUR FOUNDER</span>
                    </div>
                    <h2 class="cpi-section-title mb-1"><?= e($siteConfig['founder_name']) ?></h2>
                    <p class="cpi-founder-role mb-3">Founder &amp; Principal Consultant</p>
                    <p class="cpi-lead mb-4">
                        Founded in 2024 by Mr. R. Pankaj Mathur, Concrete Products India brings 34+ years of overall
                        industry experience across waterproofing, cement, and construction to complex building envelopes.
                    </p>

                    <div class="cpi-founder-rows mb-4">
                        <div class="cpi-founder-row is-cyan">
                            <span class="cpi-founder-row-icon" aria-hidden="true"><i class="bi bi-layers"></i></span>
                            <div class="width-75">
                                <strong class="d-block text-dark">Technical expertise</strong>
                                <span class="small">Substructure rafts, landscaped podiums, exposed roofs, water-retaining
                                    structures, and structural rehabilitation.</span>
                            </div>
                        </div>
                        <div class="cpi-founder-row is-blue">
                            <span class="cpi-founder-row-icon" aria-hidden="true"><i class="bi bi-compass"></i></span>
                            <div class="width-75">
                                <strong class="d-block text-dark">Consultancy approach</strong>
                                <span class="small">Diagnose accurately, specify clearly, and verify execution
                                    quality at every critical hold point.</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <a href="about.php#founder-profile" class="cpi-btn cpi-btn-primary">
                        <span>Read Full Profile</span>
                        <span class="cpi-btn-arrow" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================================
     SECTION 09 — FEATURED PROJECTS CAROUSEL
     ========================================================================= -->
<section class="cpi-section cpi-section-light">
    <div class="container-xxl">
        <div class="row mb-4 align-items-end">
            <div class="col-lg-7">
                <div class="cpi-eyebrow">
                    <span class="cpi-eyebrow-line" aria-hidden="true"></span>
                    <span>PROJECT PORTFOLIO</span>
                </div>
                <h2 class="cpi-section-title mb-0">Engineering Expertise Across Landmark Projects</h2>
            </div>
            <div class="col-lg-5 text-lg-end mt-3 mt-lg-0">
                <div class="d-inline-flex align-items-center gap-3">
                    <a href="projects.php" class="cpi-btn-link me-2">
                        <span>View All</span>
                        <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                    </a>
                    <span class="fw-bold text-primary" id="projectFraction">01 /
                        <?= sprintf('%02d', count($projectsList)) ?></span>
                    <button type="button" class="btn btn-outline-primary btn-sm rounded-circle" id="projPrev"
                        aria-label="Previous Project"><i class="bi bi-arrow-left"></i></button>
                    <button type="button" class="btn btn-outline-primary btn-sm rounded-circle" id="projNext"
                        aria-label="Next Project"><i class="bi bi-arrow-right"></i></button>
                </div>
            </div>
        </div>

        <div class="swiper" id="cpiProjectsSwiper">
            <div class="swiper-wrapper">
                <?php foreach ($projectsList as $proj): ?>
                    <div class="swiper-slide h-auto">
                        <article class="cpi-project-card h-100 d-flex flex-column">
                            <div class="cpi-project-media">
                                <img src="<?= e($proj['image']) ?>" alt="<?= e($proj['title']) ?>" width="1200" height="800"
                                    loading="lazy">
                                <span class="cpi-project-badge"><?= e($proj['category_label']) ?></span>
                                <?php if ($proj['approval_status'] !== 'approved'): ?>
                                    <span class="cpi-project-draft-tag">Draft — Pending Approval</span>
                                <?php endif; ?>
                            </div>
                            <div class="cpi-project-body">
                                <div class="cpi-project-loc"><i class="bi bi-geo-alt me-1"
                                        aria-hidden="true"></i><?= e($proj['location']) ?></div>
                                <h3 class="h5 mb-2"><?= e($proj['title']) ?></h3>
                                <p class="cpi-project-desc mb-3"><?= e($proj['technical_focus']) ?></p>
                                <a href="project-details.php?slug=<?= e($proj['slug']) ?>" class="cpi-service-cta mt-auto">
                                    <span>View Case Study</span>
                                    <span class="cpi-service-cta-arrow" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
                                </a>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================================
     SECTION 10 — CONSULTANCY PROCESS (7-Step Engineering Timeline)
     ========================================================================= -->
<section class="cpi-section">
    <div class="container-xxl">
        <div class="row mb-5 pb-2 align-items-end g-3">
            <div class="col-lg-7">
                <div class="cpi-eyebrow">
                    <span class="cpi-eyebrow-line" aria-hidden="true"></span>
                    <span>METHODOLOGY</span>
                </div>
                <h2 class="cpi-section-title mb-0">A Structured Approach to Lasting Protection</h2>
            </div>
            <div class="col-lg-5">
                <p class="mb-0">A disciplined seven-stage engineering workflow—from initial drawing review and diagnostics through supervised execution and final flood-test sign-off.</p>
            </div>
        </div>

        <div class="cpi-zigzag-wrap" id="cpiProcessTimeline">
            <!-- Smooth S-Curve Dashed Path Behind Isometric Tiles (Desktop) -->
            <svg class="cpi-zigzag-svg d-none d-lg-block" viewBox="0 0 1200 240" preserveAspectRatio="none" aria-hidden="true">
                <path d="M 85 170 C 145 170, 195 70, 257 70 C 319 70, 369 170, 429 170 C 489 170, 539 70, 600 70 C 661 70, 711 170, 771 170 C 831 170, 881 70, 943 70 C 1005 70, 1055 170, 1115 170"
                      fill="none" stroke="#00A3CE" stroke-width="2.5" stroke-dasharray="6 6" stroke-opacity="0.75"/>
            </svg>

            <div class="cpi-zigzag-grid">
                <?php foreach ($processSteps as $sIdx => $step):
                    $isTop = ($sIdx % 2 === 1); // Steps 02, 04, 06 sit on the upper row
                ?>
                    <div class="cpi-zigzag-item <?= $isTop ? 'is-top' : 'is-bottom' ?> cpi-step-tone-<?= $sIdx + 1 ?>">
                        <div class="cpi-zigzag-tile-wrap">
                            <div class="cpi-iso-diamond">
                                <span class="cpi-iso-inner">
                                    <i class="bi <?= e($step['icon'] ?? 'bi-check2-circle') ?>" aria-hidden="true"></i>
                                </span>
                            </div>
                            <span class="cpi-iso-badge"><?= e($step['step']) ?></span>
                        </div>
                        <div class="cpi-zigzag-copy">
                            <h3><?= e($step['title']) ?></h3>
                            <p><?= e($step['desc']) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================================
     SECTION 11 — INDUSTRIES WE SERVE
     ========================================================================= -->
<section class="cpi-section cpi-section-navy position-relative overflow-hidden">
    <div class="cpi-blueprint-grid" aria-hidden="true"></div>
    <div class="container-xxl position-relative">
        <div class="row mb-4 align-items-end">
            <div class="col-lg-7">
                <div class="cpi-eyebrow cpi-eyebrow-light">
                    <span class="cpi-eyebrow-line" aria-hidden="true"></span>
                    <span>SECTORS WE ADVISE</span>
                </div>
                <h2 class="cpi-section-title text-white mb-0">Industries &amp; Stakeholders We Serve</h2>
            </div>
            <div class="col-lg-5 text-lg-end mt-3 mt-lg-0">
                <div class="d-inline-flex align-items-center gap-3">
                    <a href="industries.php" class="cpi-btn-link cpi-btn-link-light me-2">
                        <span>All Sectors</span>
                        <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                    </a>
                    <span class="fw-bold text-info" id="indFraction">01 / <?= sprintf('%02d', count($industriesList)) ?></span>
                    <button type="button" class="btn btn-outline-light btn-sm rounded-circle" id="indPrev"
                        aria-label="Previous Industry"><i class="bi bi-arrow-left"></i></button>
                    <button type="button" class="btn btn-outline-light btn-sm rounded-circle" id="indNext"
                        aria-label="Next Industry"><i class="bi bi-arrow-right"></i></button>
                </div>
            </div>
        </div>

        <div class="swiper" id="cpiIndustriesSwiper">
            <div class="swiper-wrapper">
                <?php foreach ($industriesList as $idx => $ind): ?>
                    <div class="swiper-slide h-auto">
                        <article class="cpi-ind-slide-card h-100 d-flex flex-column">
                            <div class="cpi-ind-slide-media">
                                <img src="<?= e($ind['image']) ?>" alt="<?= e($ind['title']) ?>" width="1200" height="800" loading="lazy">
                                <span class="cpi-ind-slide-num">SECTOR // <?= sprintf('%02d', $idx + 1) ?></span>
                            </div>
                            <div class="cpi-ind-slide-body">
                                <h3 class="h5 fw-bold mb-2"><?= e($ind['title']) ?></h3>
                                <p class="small mb-2 d-none"><?= e($ind['short']) ?></p>
                                <p class="cpi-ind-value small mb-3"><?= e($ind['value']) ?></p>
                                <a href="industries.php#<?= e($ind['id']) ?>" class="cpi-service-cta mt-auto">
                                    <span>Explore Sector</span>
                                    <span class="cpi-service-cta-arrow" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
                                </a>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================================
     SECTION 12 — KNOWLEDGE CENTRE
     ========================================================================= -->
<section class="cpi-section">
    <div class="container-xxl">
        <div class="row mb-5 align-items-end">
            <div class="col-lg-7">
                <div class="cpi-eyebrow">
                    <span class="cpi-eyebrow-line" aria-hidden="true"></span>
                    <span>TECHNICAL INSIGHTS</span>
                </div>
                <h2 class="cpi-section-title mb-0">Knowledge Centre</h2>
            </div>
            <div class="col-lg-5 text-lg-end mt-3 mt-lg-0">
                <a href="blogs.php" class="cpi-btn cpi-btn-outline-dark">
                    <span>Explore All Articles</span>
                    <span class="cpi-btn-arrow" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
                </a>
            </div>
        </div>

        <div class="row g-4 align-items-stretch">
            <?php foreach ($latestBlogs as $idx => $post): ?>
                <div class="<?= $idx === 0 ? 'col-lg-5' : 'col-md-6 col-lg' ?>">
                    <article class="cpi-blog-card<?= $idx === 0 ? ' is-featured' : '' ?>">
                        <div class="cpi-blog-media">
                            <img src="<?= e($post['image']) ?>" alt="<?= e($post['title']) ?>" width="1200" height="700"
                                loading="lazy">
                            <span class="cpi-blog-num">0<?= $idx + 1 ?></span>
                            <span class="cpi-blog-time"><i class="bi bi-clock me-1" aria-hidden="true"></i><?= e($post['read_time']) ?></span>
                        </div>
                        <div class="cpi-blog-body">
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                <span class="cpi-blog-cat mb-0"><?= e($post['category']) ?></span>
                                <?php if ($idx === 0): ?>
                                    <span class="cpi-blog-featured-tag">Featured</span>
                                <?php endif; ?>
                            </div>
                            <h3 class="<?= $idx === 0 ? 'h4' : 'h5' ?> fw-bold mb-2">
                                <a href="blog-details.php?slug=<?= e($post['slug']) ?>" class="text-decoration-none text-reset">
                                    <?= e($post['title']) ?>
                                </a>
                            </h3>
                            <p class="small flex-grow-1 mb-3 d-none"><?= e($post['excerpt']) ?></p>
                            <a href="blog-details.php?slug=<?= e($post['slug']) ?>" class="cpi-service-cta mt-auto">
                                <span>Read Technical Brief</span>
                                <span class="cpi-service-cta-arrow" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
                            </a>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- =========================================================================
     SECTION 13 — CONSULTATION CTA & ENQUIRY FORM
     ========================================================================= -->
<section class="cpi-section cpi-section-light position-relative overflow-hidden d-none" id="consultation-form">
    <div class="container-xxl position-relative">
        <div class="row g-4 g-lg-5 align-items-stretch">
            <div class="col-lg-5">
                <div class="cpi-consult-panel h-100 d-flex flex-column justify-content-between">
                    <div class="cpi-consult-panel-bg" aria-hidden="true"></div>
                    <div class="position-relative">
                        <div class="cpi-eyebrow cpi-eyebrow-light">
                            <span class="cpi-eyebrow-line" aria-hidden="true"></span>
                            <span>BOOK A CONSULTATION</span>
                        </div>
                        <h2 class="cpi-section-title text-white mb-3">Let's Discuss Your Project</h2>
                        <p class="cpi-consult-lead mb-4">
                            Whether you are reviewing GFC drawings for an upcoming development, drafting a government tender, or
                            diagnosing persistent leakage in an existing building, share your requirements for an independent
                            technical discussion.
                        </p>

                        <ul class="list-unstyled cpi-consult-points mb-4">
                            <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>Independent, vendor-neutral technical guidance</span></li>
                            <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>Drawing review, BOQ clarity &amp; system selection</span></li>
                            <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>Root-cause diagnostics &amp; stage-wise supervision</span></li>
                        </ul>
                    </div>

                    <div class="cpi-consult-contacts position-relative">
                        <div class="cpi-consult-contact-item">
                            <span class="cpi-consult-contact-icon" aria-hidden="true"><i class="bi bi-geo-alt"></i></span>
                            <div>
                                <span class="cpi-consult-contact-label">Office</span>
                                <span class="cpi-consult-contact-val"><?= e($siteConfig['address_full']) ?></span>
                            </div>
                        </div>
                        <div class="cpi-consult-contact-item">
                            <span class="cpi-consult-contact-icon" aria-hidden="true"><i class="bi bi-telephone"></i></span>
                            <div>
                                <span class="cpi-consult-contact-label">Direct Line</span>
                                <a class="cpi-consult-contact-val text-decoration-none"
                                    href="<?= e(formatTelHref($siteConfig['phone_href'])) ?>"><?= e($siteConfig['phone_display']) ?></a>
                            </div>
                        </div>
                        <div class="cpi-consult-contact-item mb-0">
                            <span class="cpi-consult-contact-icon" aria-hidden="true"><i class="bi bi-envelope"></i></span>
                            <div>
                                <span class="cpi-consult-contact-label">Email</span>
                                <a class="cpi-consult-contact-val text-decoration-none"
                                    href="mailto:<?= e(str_replace(' [Placeholder]', '', $siteConfig['email'])) ?>"><?= e($siteConfig['email']) ?></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="cpi-form-card h-100">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-4 border-bottom">
                        <div>
                            <h3 class="h5 fw-bold mb-1 text-dark">Technical Consultation Request</h3>
                            <p class="small text-muted mb-0">Share your project stage and structural scope for a focused review.</p>
                        </div>
                        <span class="cpi-form-badge">CPI ADVISORY</span>
                    </div>
                    <?php require __DIR__ . '/includes/enquiry-form.php'; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require __DIR__ . '/includes/layout.php';
?>