<?php
$pageTitle = "Contact Us & Book a Consultation";
$pageDescription = "Contact Concrete Products India (CPI) in New Delhi for waterproofing consultancy, system selection, leakage investigation, or project supervision.";
$activePage = "contact";
$pageCanonicalPath = "contact.php";

require_once __DIR__ . '/includes/data.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/services-data.php';
require_once __DIR__ . '/includes/systems-data.php';

$preselectedService = $_GET['service'] ?? '';
$bannerEyebrow = "CONTACT CPI";
$bannerTitle = "Book a Technical Consultation";
$bannerDesc = "Connect with Concrete Products India for independent waterproofing consultancy, tender specifications, or leakage diagnostics.";
$breadcrumbs = [['label' => 'Contact Us', 'url' => '']];

ob_start();
require __DIR__ . '/includes/page-banner.php';
?>

<section class="cpi-section" id="consultation-form">
    <div class="container-xxl">
        <div class="row g-5">
            <div class="col-lg-5">
                <div class="cpi-eyebrow">
                    <span class="cpi-eyebrow-line" aria-hidden="true"></span>
                    <span>OFFICE &amp; DIRECT CONTACT</span>
                </div>
                <h2 class="cpi-subheading mb-3">Concrete Products India (CPI)</h2>
                <p>Share your project stage, building type, and location using the consultation form, or reach our
                    office directly.</p>

                <div class="p-4 bg-light border rounded-2 mb-4">
                    <p class="mb-3"><strong class="d-block text-dark">Office Location</strong><i
                            class="bi bi-geo-alt text-primary me-2"></i><?= e($siteConfig['address_full']) ?></p>
                    <p class="mb-3"><strong class="d-block text-dark">Telephone</strong><i
                            class="bi bi-telephone text-primary me-2"></i><a
                            href="<?= e(formatTelHref($siteConfig['phone_href'])) ?>"><?= e($siteConfig['phone_display']) ?></a>
                    </p>
                    <p class="mb-3"><strong class="d-block text-dark">Email</strong><i
                            class="bi bi-envelope text-primary me-2"></i><a
                            href="mailto:<?= e(str_replace(' [Placeholder]', '', $siteConfig['email'])) ?>"><?= e($siteConfig['email']) ?></a>
                    </p>
                    <p class="mb-0"><strong class="d-block text-dark">Consultation Hours</strong><i
                            class="bi bi-clock text-primary me-2"></i><?= e($siteConfig['office_hours']) ?></p>
                </div>

                <?php if (!empty($siteConfig['whatsapp_number'])): ?>
                    <a href="https://wa.me/<?= e($siteConfig['whatsapp_number']) ?>" target="_blank"
                        rel="noopener noreferrer" class="cpi-btn cpi-btn-outline-dark w-100 justify-content-center mb-3">
                        <i class="bi bi-whatsapp" aria-hidden="true"></i>
                        <span>Connect on WhatsApp (Placeholder)</span>
                    </a>
                <?php endif; ?>

                <div class="p-4 border rounded-2 bg-white small text-muted">
                    <strong class="d-block text-dark mb-1">Google Maps Location</strong>
                    <?php if (!empty($siteConfig['google_maps_embed'])): ?>
                        <div class="ratio ratio-16x9 mt-2">
                            <iframe src="<?= e($siteConfig['google_maps_embed']) ?>" title="CPI New Delhi Location"
                                loading="lazy" allowfullscreen></iframe>
                        </div>
                    <?php else: ?>
                        <p class="mb-0">Verified Google Maps embed will appear here once the exact New Delhi office address
                            is confirmed in <code>includes/data.php</code>.</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="cpi-form-card">
                    <h3 class="h4 mb-3">Technical Consultation Form</h3>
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