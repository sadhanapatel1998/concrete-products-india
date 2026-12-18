<?php
/**
 * Concrete Products India (CPI) — Reusable Deep Navy Footer
 */
global $siteConfig, $mainNav, $servicesList, $systemsList;
$currentYear = date('Y');
?>
<footer class="cpi-footer" id="siteFooter">
    <div class="cpi-footer-blueprint" aria-hidden="true"></div>
    <div class="cpi-footer-cyan-line" aria-hidden="true"></div>

    <div class="container-xxl position-relative">
        <div class="row g-4 g-lg-5 cpi-footer-main">
            <!-- Brand & Intro -->
            <div class="col-lg-4 col-md-6">
                <div class="cpi-footer-logo-wrap">
                    <img src="<?= e($siteConfig['primary_logo']) ?>" alt="<?= e($siteConfig['primary_logo_alt']) ?>" class="cpi-footer-logo" width="100">
                </div>
                <p class="cpi-footer-tagline mt-3"><?= e($siteConfig['tagline']) ?></p>
                <p class="cpi-footer-intro">
                    An independent waterproofing consultancy in <?= e($siteConfig['address_short']) ?> delivering technical specifications, system selection, leakage investigation, and quality supervision for lasting structural protection.
                </p>
                <!-- <div class="mt-3">
                    <a href="<? //= e($siteConfig['company_profile_url']) ?>" class="cpi-footer-profile-btn" download>
                        <i class="bi bi-file-earmark-arrow-down" aria-hidden="true"></i>
                        <span><? //= e($siteConfig['company_profile_label']) ?></span>
                    </a>
                </div> -->

                <div class="social-icons">

                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6 col-sm-6">
                <h3 class="cpi-footer-heading">Quick Links</h3>
                <ul class="cpi-footer-links">
                    <?php foreach ($mainNav as $nav): ?>
                        <li><a href="<?= e($nav['url']) ?>"><?= e($nav['label']) ?></a></li>
                    <?php endforeach; ?>
                    <li><a href="privacy-policy.php">Privacy Policy</a></li>
                </ul>
            </div>

            <!-- Consultancy Services -->
            <div class="col-lg-3 col-md-6 col-sm-6">
                <h3 class="cpi-footer-heading">Consultancy Services</h3>
                <ul class="cpi-footer-links">
                    <?php foreach (array_slice($servicesList, 0, 7) as $svc): ?>
                        <li><a href="service-details.php?slug=<?= e($svc['slug']) ?>"><?= e($svc['title']) ?></a></li>
                    <?php endforeach; ?>
                    <li><a href="services.php" class="text-info">View All Services →</a></li>
                </ul>
            </div>

            <!-- Technical Expertise & Contact -->
            <div class="col-lg-3 col-md-6">
                <h3 class="cpi-footer-heading">Technical Expertise</h3>
                <ul class="cpi-footer-links mb-4">
                    <?php foreach (array_slice($systemsList, 0, 5) as $sys): ?>
                        <li><a href="system-details.php?slug=<?= e($sys['slug']) ?>"><?= e($sys['short_title']) ?></a></li>
                    <?php endforeach; ?>
                </ul>

                <h3 class="cpi-footer-heading">Contact Office</h3>
                <ul class="cpi-footer-contact">
                    <li>
                        <i class="bi bi-geo-alt" aria-hidden="true"></i>
                        <span><?= e($siteConfig['address_full']) ?></span>
                    </li>
                    <li>
                        <i class="bi bi-telephone" aria-hidden="true"></i>
                        <a href="<?= e(formatTelHref($siteConfig['phone_href'])) ?>"><?= e($siteConfig['phone_display']) ?></a>
                    </li>
                    <li>
                        <i class="bi bi-envelope" aria-hidden="true"></i>
                        <a href="mailto:<?= e(str_replace(' [Placeholder]', '', $siteConfig['email'])) ?>"><?= e($siteConfig['email']) ?></a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="cpi-footer-bottom">
            <div class="cpi-footer-copy">
                &copy; <?= e($currentYear) ?> <?= e($siteConfig['company_name']) ?>. All Rights Reserved.
                <span class="mx-2 opacity-50">|</span>
                <a href="privacy-policy.php">Privacy Policy</a>
            </div>
            <div class="cpi-footer-credit">
                Developed by <a href="<?= e($siteConfig['developed_by_url']) ?>"><?= e($siteConfig['developed_by_text']) ?></a>
            </div>
        </div>
    </div>
</footer>

<!-- Floating Quick Actions (WhatsApp, Call, Back to Top with Progress) -->
<div class="cpi-floating-actions" aria-label="Quick Contact Actions">
    <?php if (!empty($siteConfig['whatsapp_number'])): ?>
        <a href="https://wa.me/<?= e($siteConfig['whatsapp_number']) ?>"
           target="_blank"
           rel="noopener noreferrer"
           class="cpi-float-btn cpi-float-whatsapp"
           aria-label="Chat on WhatsApp (Placeholder Number)">
            <i class="bi bi-whatsapp" aria-hidden="true"></i>
        </a>
    <?php endif; ?>
    <a href="<?= e(formatTelHref($siteConfig['phone_href'])) ?>"
       class="cpi-float-btn cpi-float-call"
       aria-label="Call Concrete Products India">
        <i class="bi bi-telephone" aria-hidden="true"></i>
    </a>
    <button type="button"
            class="cpi-back-to-top"
            id="backToTopBtn"
            aria-label="Back to top">
        <svg class="cpi-progress-ring" width="46" height="46" viewBox="0 0 46 46" aria-hidden="true">
            <circle class="cpi-progress-track" cx="23" cy="23" r="20" fill="none" stroke-width="2.5"></circle>
            <circle class="cpi-progress-fill" cx="23" cy="23" r="20" fill="none" stroke-width="2.5"></circle>
        </svg>
        <i class="bi bi-arrow-up" aria-hidden="true"></i>
    </button>
</div>
