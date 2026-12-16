<?php
$pageTitle = "Consultancy Services";
$pageDescription = "Explore Concrete Products India's 10 specialised waterproofing consultancy services: system selection, specifications, BOQs, audits, leakage investigation, and supervision.";
$activePage = "services";
$pageCanonicalPath = "services.php";

require_once __DIR__ . '/includes/data.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/services-data.php';
require_once __DIR__ . '/includes/systems-data.php';

$bannerEyebrow = "CONSULTANCY SERVICES";
$bannerTitle   = "Specialised Waterproofing Engineering Services";
$bannerDesc    = "Ten structured advisory services covering design-stage specifications, procurement clarity, forensic diagnostics, and execution quality assurance.";
$breadcrumbs   = [['label' => 'Consultancy Services', 'url' => '']];

ob_start();
require __DIR__ . '/includes/page-banner.php';
?>

<section class="cpi-section">
    <div class="container-xxl">
        <div class="row g-4">
            <?php foreach ($servicesList as $svc): ?>
                <div class="col-md-6 col-lg-4">
                    <article class="cpi-service-card">
                        <div class="cpi-service-media">
                            <img src="<?= e($svc['image']) ?>" alt="<?= e($svc['title']) ?>" width="800" height="600" loading="lazy">
                            <span class="cpi-service-num"><?= e($svc['number']) ?></span>
                        </div>
                        <div class="cpi-service-body">
                            <div class="cpi-service-icon"><i class="bi <?= e($svc['icon']) ?>" aria-hidden="true"></i></div>
                            <h2 class="h4"><?= e($svc['title']) ?></h2>
                            <p><?= e($svc['summary']) ?></p>
                            <a href="service-details.php?slug=<?= e($svc['slug']) ?>" class="cpi-btn-link mt-auto">
                                <span>View Service Scope</span>
                                <i class="bi bi-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="cpi-section cpi-section-light">
    <div class="container-xxl">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <h2 class="cpi-subheading mb-2">Need help selecting the right consultancy scope for your project?</h2>
                <p class="mb-0">Speak directly with our advisory team to structure a tailored engagement for your building stage.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="contact.php#consultation-form" class="cpi-btn cpi-btn-primary">Book a Consultation</a>
            </div>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require __DIR__ . '/includes/layout.php';
?>
