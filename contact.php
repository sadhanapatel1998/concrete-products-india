<?php
$pageTitle = "Contact Us & Book a Consultation";
$pageDescription = "Contact Concrete Products India (CPI) in Pitampura, New Delhi for independent waterproofing consultancy, system selection, technical specifications, leakage investigation, and project supervision across India.";
$pageKeywords = "Waterproofing consultant in Delhi NCR, Waterproofing consultant in India, Book waterproofing consultation, Independent waterproofing consultant, Waterproofing leakage investigation";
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

<section class="cpi-section cpi-section-light" id="consultation-form">
    <div class="container-xxl">
        <div class="row g-4 g-lg-5 align-items-stretch">
            <div class="col-lg-5">
                <div class="cpi-consult-panel h-100 d-flex flex-column justify-content-between">
                    <div class="cpi-consult-panel-bg" aria-hidden="true"></div>
                    <div class="position-relative">
                        <div class="cpi-eyebrow cpi-eyebrow-light">
                            <span class="cpi-eyebrow-line" aria-hidden="true"></span>
                            <span>OFFICE &amp; DIRECT CONTACT</span>
                        </div>
                        <h2 class="cpi-section-title text-white mb-3">Concrete Products India (CPI)</h2>
                        <p class="cpi-consult-lead mb-4">
                            Share your project stage, building typology, and location using the consultation form, or connect directly with our Pitampura, New Delhi office.
                        </p>

                        <ul class="list-unstyled cpi-consult-points mb-4">
                            <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>Independent, vendor-neutral technical guidance</span></li>
                            <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>Design-stage reviews, BOQs &amp; system selection</span></li>
                            <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>Forensic leakage diagnostics &amp; QA/QC supervision</span></li>
                        </ul>
                    </div>

                    <div class="position-relative">
                        <div class="cpi-consult-contacts">
                            <div class="cpi-consult-contact-item">
                                <span class="cpi-consult-contact-icon" aria-hidden="true"><i class="bi bi-geo-alt"></i></span>
                                <div>
                                    <span class="cpi-consult-contact-label">Registered Office</span>
                                    <span class="cpi-consult-contact-val"><?= e($siteConfig['address_full']) ?></span>
                                </div>
                            </div>
                            <div class="cpi-consult-contact-item">
                                <span class="cpi-consult-contact-icon" aria-hidden="true"><i class="bi bi-telephone"></i></span>
                                <div>
                                    <span class="cpi-consult-contact-label">Mobile</span>
                                    <a class="cpi-consult-contact-val text-decoration-none"
                                       href="<?= e(formatTelHref($siteConfig['phone_href'])) ?>"><?= e($siteConfig['phone_display']) ?></a>
                                </div>
                            </div>
                            <div class="cpi-consult-contact-item">
                                <span class="cpi-consult-contact-icon" aria-hidden="true"><i class="bi bi-envelope"></i></span>
                                <div>
                                    <span class="cpi-consult-contact-label">Email Address</span>
                                    <a class="cpi-consult-contact-val text-decoration-none"
                                       href="mailto:<?= e($siteConfig['email']) ?>"><?= e($siteConfig['email']) ?></a>
                                </div>
                            </div>
                            <div class="cpi-consult-contact-item mb-0">
                                <span class="cpi-consult-contact-icon" aria-hidden="true"><i class="bi bi-clock"></i></span>
                                <div>
                                    <span class="cpi-consult-contact-label">Consultation Hours</span>
                                    <span class="cpi-consult-contact-val"><?= e($siteConfig['office_hours']) ?></span>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2 mt-4">
                            <a href="<?= e(formatTelHref($siteConfig['phone_href'])) ?>" class="cpi-btn cpi-btn-accent cpi-btn-sm flex-fill justify-content-center">
                                <i class="bi bi-telephone" aria-hidden="true"></i>
                                <span>Call Now</span>
                            </a>
                            <?php if (!empty($siteConfig['whatsapp_number'])): ?>
                                <a href="https://wa.me/<?= e($siteConfig['whatsapp_number']) ?>" target="_blank"
                                   rel="noopener noreferrer" class="cpi-btn cpi-btn-outline-light cpi-btn-sm flex-fill justify-content-center">
                                    <i class="bi bi-whatsapp" aria-hidden="true"></i>
                                    <span>WhatsApp</span>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="cpi-form-card h-100">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-4 border-bottom">
                        <div>
                            <h3 class="h4 fw-bold mb-1 text-dark">Technical Consultation Form</h3>
                            <p class="small text-muted mb-0">Provide your project details for an independent engineering discussion.</p>
                        </div>
                        <span class="cpi-form-badge">CPI ADVISORY</span>
                    </div>
                    <?php require __DIR__ . '/includes/enquiry-form.php'; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cpi-section">
    <div class="container-xxl">
        <div class="cpi-contact-map-card">
            <div class="row g-0 align-items-center">
                <div class="col-lg-5 p-4 p-lg-5">
                    <div class="cpi-eyebrow">
                        <span class="cpi-eyebrow-line" aria-hidden="true"></span>
                        <span>OFFICE LOCATION</span>
                    </div>
                    <h3 class="h4 fw-bold mb-2">Visit Our Registered Office</h3>
                    <p class="small text-muted mb-3"><?= e($siteConfig['address_full']) ?></p>
                    <a href="https://www.google.com/maps/search/?api=1&query=C+140+Maharana+Pratap+Enclave+Rani+Bagh+Road+Pitampura+New+Delhi+110034"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="cpi-btn cpi-btn-primary cpi-btn-sm">
                        <span>Open in Google Maps</span>
                        <span class="cpi-btn-arrow" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
                    </a>
                </div>
                <div class="col-lg-7">
                    <?php if (!empty($siteConfig['google_maps_embed'])): ?>
                        <div class="ratio ratio-21x9">
                            <iframe src="<?= e($siteConfig['google_maps_embed']) ?>" title="CPI New Delhi Location"
                                loading="lazy" allowfullscreen></iframe>
                        </div>
                    <?php else: ?>
                        <div class="cpi-contact-map-embed">
                            <iframe
                                src="https://maps.google.com/maps?q=C%20140%2C%20Maharana%20Pratap%20Enclave%2C%20Rani%20Bagh%20Road%2C%20Pitampura%2C%20New%20Delhi%20110034&t=&z=15&ie=UTF8&iwloc=&output=embed"
                                title="Concrete Products India — Pitampura, New Delhi Map"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                allowfullscreen></iframe>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require __DIR__ . '/includes/layout.php';
?>