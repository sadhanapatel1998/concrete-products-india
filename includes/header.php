<?php
/**
 * Concrete Products India (CPI) — Two-Tier Engineering Header & Mega Menu
 */
global $siteConfig, $mainNav, $servicesList, $systemsList, $activePage;
$activePage = $activePage ?? '';
?>
<a class="skip-to-content" href="#main-content">Skip to main content</a>

<!-- Mobile-Only Top Info Bar (non-sticky; scrolls away while main header stays sticky) -->
<div class="cpi-mobile-topbar d-xl-none">
    <div class="container-xxl">
        <div class="cpi-mobile-topbar-inner">
            <div class="cpi-mobile-top-left">
                <a href="<?= e(formatTelHref($siteConfig['mobile_href'] ?? $siteConfig['phone_href'])) ?>" class="cpi-mobile-top-link">
                    <span class="cpi-mobile-top-icon" aria-hidden="true"><i class="bi bi-telephone"></i></span>
                    <span><?= e($siteConfig['mobile_display'] ?? $siteConfig['phone_display']) ?></span>
                </a>
                <span class="cpi-mobile-top-sep d-none d-sm-inline" aria-hidden="true"></span>
                <span class="cpi-mobile-top-loc d-none d-sm-inline-flex">
                    <i class="bi bi-geo-alt" aria-hidden="true"></i>
                    <span><?= e($siteConfig['address_short']) ?></span>
                </span>
            </div>
            <div class="cpi-mobile-top-actions">
                <a href="mailto:<?= e($siteConfig['email']) ?>" class="cpi-mobile-top-icon-btn" aria-label="Email Concrete Products India">
                    <i class="bi bi-envelope" aria-hidden="true"></i>
                </a>
                <?php if (!empty($siteConfig['whatsapp_number'])): ?>
                    <a href="https://wa.me/<?= e($siteConfig['whatsapp_number']) ?>" target="_blank" rel="noopener noreferrer" class="cpi-mobile-top-icon-btn is-wa" aria-label="WhatsApp">
                        <i class="bi bi-whatsapp" aria-hidden="true"></i>
                    </a>
                <?php endif; ?>
                <a href="contact.php#consultation-form" class="cpi-mobile-top-cta">
                    <span>Consult</span>
                    <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<header class="cpi-header" id="siteHeader">
    <!-- Upper White Tier: Logo, Office, Mobile, CTA -->
    <div class="cpi-header-upper">
        <div class="container-xxl">
            <div class="cpi-header-upper-inner">
                <!-- Left: CPI Logo -->
                <a href="index.php" class="cpi-brand" aria-label="<?= e($siteConfig['company_name']) ?> Home">
                    <img src="<?= e($siteConfig['primary_logo']) ?>" alt="<?= e($siteConfig['primary_logo_alt']) ?>" class="cpi-brand-logo" height="52">
                    <?php if (!empty($siteConfig['show_asset_logo']) && !empty($siteConfig['asset_logo'])): ?>
                        <span class="cpi-brand-divider" aria-hidden="true"></span>
                        <img src="<?= e($siteConfig['asset_logo']) ?>" alt="<?= e($siteConfig['asset_logo_alt']) ?>" class="cpi-asset-logo" height="36">
                    <?php endif; ?>
                </a>

                <!-- Right: Office, Mobile & Book Consultation CTA (Desktop) -->
                <div class="cpi-header-right d-none d-xl-flex">
                    <div class="cpi-header-info-item">
                        <span class="cpi-header-info-icon is-cyan" aria-hidden="true">
                            <i class="bi bi-geo-alt"></i>
                        </span>
                        <div class="cpi-header-info-text">
                            <span class="cpi-header-info-label">Our Office</span>
                            <span class="cpi-header-info-value"><?= e($siteConfig['address_short']) ?></span>
                        </div>
                    </div>

                    <span class="cpi-header-vsep" aria-hidden="true"></span>

                    <a href="<?= e(formatTelHref($siteConfig['mobile_href'] ?? $siteConfig['phone_href'])) ?>" class="cpi-header-info-item cpi-header-info-link">
                        <span class="cpi-header-info-icon is-cyan" aria-hidden="true">
                            <i class="bi bi-telephone"></i>
                        </span>
                        <div class="cpi-header-info-text">
                            <span class="cpi-header-info-label">Mobile</span>
                            <span class="cpi-header-info-value"><?= e($siteConfig['mobile_display'] ?? $siteConfig['phone_display']) ?></span>
                        </div>
                    </a>

                    <span class="cpi-header-vsep" aria-hidden="true"></span>

                    <a href="contact.php#consultation-form" class="cpi-btn cpi-btn-primary">
                        <span>Book a Consultation</span>
                        <span class="cpi-btn-arrow" aria-hidden="true">
                            <i class="bi bi-arrow-up-right"></i>
                        </span>
                    </a>
                </div>

                <!-- Mobile Controls (< 1200px) -->
                <div class="cpi-header-mobile-actions d-flex d-xl-none align-items-center gap-2">
                    <a href="contact.php#consultation-form" class="cpi-btn cpi-btn-primary cpi-btn-sm d-none d-sm-inline-flex">
                        <span>Book a Consultation</span>
                        <span class="cpi-btn-arrow" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
                    </a>
                    <button class="cpi-mobile-toggle"
                            type="button"
                            data-bs-toggle="offcanvas"
                            data-bs-target="#cpiMobileNav"
                            aria-controls="cpiMobileNav"
                            aria-label="Open Navigation Menu">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Lower Deep Navy Navigation Bar (Desktop) -->
    <div class="cpi-nav-bar d-none d-xl-block">
        <div class="container-xxl position-relative">
            <nav class="cpi-nav" aria-label="Primary Navigation">
                <ul class="cpi-nav-list">
                    <?php foreach ($mainNav as $nav):
                        $isActive = ($activePage === $nav['id']);
                        $hasMega = !empty($nav['mega']);
                        $isContact = ($nav['id'] === 'contact');
                    ?>
                        <li class="cpi-nav-item <?= $hasMega ? 'has-mega' : '' ?> <?= $isActive ? 'is-active' : '' ?>">
                            <a href="<?= e($nav['url']) ?>"
                               class="cpi-nav-link <?= $isActive ? 'active' : '' ?>"
                               <?= $hasMega ? 'aria-expanded="false" aria-haspopup="true"' : '' ?>>
                                <span><?= e($nav['label']) ?></span>
                                <?php if ($hasMega): ?>
                                    <i class="bi bi-chevron-down cpi-nav-caret" aria-hidden="true"></i>
                                <?php elseif ($isContact): ?>
                                    <i class="bi bi-arrow-up-right cpi-nav-ext" aria-hidden="true"></i>
                                <?php endif; ?>
                            </a>

                            <?php if ($hasMega && $nav['mega'] === 'services'): ?>
                                <!-- Mega Menu: Consultancy Services -->
                                <div class="cpi-mega-menu" role="region" aria-label="Consultancy Services Menu">
                                    <div class="cpi-mega-grid">
                                        <div class="cpi-mega-links">
                                            <div class="cpi-mega-header">
                                                <span class="cpi-eyebrow-sm">SPECIALISED ADVISORY</span>
                                                <a href="services.php" class="cpi-mega-all">View All 10 Services <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
                                            </div>
                                            <div class="row g-2">
                                                <?php foreach ($servicesList as $svc): ?>
                                                    <div class="col-md-6">
                                                        <a href="service-details.php?slug=<?= e($svc['slug']) ?>" class="cpi-mega-item">
                                                            <span class="cpi-mega-icon"><i class="bi <?= e($svc['icon']) ?>" aria-hidden="true"></i></span>
                                                            <span class="cpi-mega-text">
                                                                <strong><?= e($svc['title']) ?></strong>
                                                            </span>
                                                        </a>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                        <div class="cpi-mega-feature">
                                            <div class="cpi-mega-feature-card">
                                                <span class="cpi-mega-tag">Independent Consultancy</span>
                                                <h4>Right Guidance. Right System.</h4>
                                                <p>Vendor-neutral specifications, design reviews, and forensic leakage diagnostics across India.</p>
                                                <a href="contact.php#consultation-form" class="cpi-btn-link">
                                                    <span>Book Technical Review</span>
                                                    <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php elseif ($hasMega && $nav['mega'] === 'expertise'): ?>
                                <!-- Mega Menu: Technical Expertise -->
                                <div class="cpi-mega-menu" role="region" aria-label="Technical Expertise Menu">
                                    <div class="cpi-mega-grid">
                                        <div class="cpi-mega-links">
                                            <div class="cpi-mega-header">
                                                <span class="cpi-eyebrow-sm">WATERPROOFING SYSTEMS</span>
                                                <a href="technical-expertise.php" class="cpi-mega-all">Explore All 9 Systems <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
                                            </div>
                                            <div class="row g-2">
                                                <?php foreach ($systemsList as $sys): ?>
                                                    <div class="col-md-6">
                                                        <a href="system-details.php?slug=<?= e($sys['slug']) ?>" class="cpi-mega-item">
                                                            <span class="cpi-mega-num"><?= e($sys['number']) ?></span>
                                                            <span class="cpi-mega-text">
                                                                <strong><?= e($sys['title']) ?></strong>
                                                                <!-- <small> //e($sys['category'])</small> -->
                                                            </span>
                                                        </a>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                        <div class="cpi-mega-feature">
                                            <div class="cpi-mega-feature-card">
                                                <span class="cpi-mega-tag">Engineering Matrix</span>
                                                <h4>System Selection Advisory</h4>
                                                <p>Unbiased comparative evaluation of PU, sheet, crystalline, and rehabilitation systems.</p>
                                                <a href="service-details.php?slug=waterproofing-system-selection" class="cpi-btn-link">
                                                    <span>See Selection Methodology</span>
                                                    <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>
        </div>
    </div>
</header>

<!-- Mobile Offcanvas Navigation -->
<div class="offcanvas offcanvas-end cpi-offcanvas" tabindex="-1" id="cpiMobileNav" aria-labelledby="cpiMobileNavLabel">
    <div class="offcanvas-header">
        <div class="cpi-offcanvas-brand" id="cpiMobileNavLabel">
            <img src="<?= e($siteConfig['primary_logo']) ?>" alt="<?= e($siteConfig['primary_logo_alt']) ?>" height="38">
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <ul class="cpi-mobile-nav">
            <?php foreach ($mainNav as $nav):
                $isActive = ($activePage === $nav['id']);
                $hasMega = !empty($nav['mega']);
            ?>
                <li class="cpi-mobile-item <?= $isActive ? 'is-active' : '' ?>">
                    <?php if ($hasMega): ?>
                        <div class="cpi-mobile-row">
                            <a href="<?= e($nav['url']) ?>" class="cpi-mobile-link"><?= e($nav['label']) ?></a>
                            <button class="cpi-mobile-sub-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#mob-<?= e($nav['id']) ?>" aria-expanded="false" aria-label="Toggle <?= e($nav['label']) ?> submenu">
                                <i class="bi bi-plus-lg"></i>
                            </button>
                        </div>
                        <div class="collapse" id="mob-<?= e($nav['id']) ?>">
                            <ul class="cpi-mobile-sublist">
                                <?php
                                $subItems = ($nav['mega'] === 'services') ? $servicesList : $systemsList;
                                $detailPage = ($nav['mega'] === 'services') ? 'service-details.php' : 'system-details.php';
                                foreach ($subItems as $sub): ?>
                                    <li><a href="<?= e($detailPage) ?>?slug=<?= e($sub['slug']) ?>"><?= e($sub['title']) ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a href="<?= e($nav['url']) ?>" class="cpi-mobile-link"><?= e($nav['label']) ?></a>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>

        <div class="cpi-mobile-cta mt-4">
            <a href="contact.php#consultation-form" class="cpi-btn cpi-btn-accent w-100 justify-content-center">
                <span>Book a Consultation</span>
                <span class="cpi-btn-arrow" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
            </a>
        </div>

        <div class="cpi-mobile-contact mt-4 pt-4 border-top border-secondary-subtle">
            <p class="small text-uppercase tracking-wider text-info mb-2">Direct Contact</p>
            <p class="mb-2"><a href="<?= e(formatTelHref($siteConfig['mobile_href'] ?? $siteConfig['phone_href'])) ?>"><i class="bi bi-telephone me-2"></i><?= e($siteConfig['mobile_display'] ?? $siteConfig['phone_display']) ?></a></p>
            <p class="mb-2"><a href="mailto:<?= e(str_replace(' [Placeholder]', '', $siteConfig['email'])) ?>"><i class="bi bi-envelope me-2"></i><?= e($siteConfig['email']) ?></a></p>
            <p class="mb-0 small opacity-75"><i class="bi bi-geo-alt me-2"></i><?= e($siteConfig['address_short']) ?></p>
        </div>
    </div>
</div>
