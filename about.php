<?php
$pageTitle = "About Us";
$pageDescription = "Learn about Concrete Products India (CPI), an independent waterproofing consultancy in New Delhi led by Mr. R. Pankaj Mathur.";
$activePage = "about";
$pageCanonicalPath = "about.php";

require_once __DIR__ . '/includes/data.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/services-data.php';
require_once __DIR__ . '/includes/systems-data.php';

$bannerEyebrow = "ABOUT CONCRETE PRODUCTS INDIA";
$bannerTitle   = "Independent Waterproofing Engineering & Advisory";
$bannerDesc    = "Bridging polymer chemistry and civil engineering to protect structures across residential, commercial, industrial, and institutional developments.";
$breadcrumbs   = [['label' => 'About Us', 'url' => '']];

ob_start();
require __DIR__ . '/includes/page-banner.php';
?>

<section class="cpi-section">
    <div class="container-xxl">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <div class="cpi-eyebrow">
                    <span class="cpi-eyebrow-line" aria-hidden="true"></span>
                    <span>WHO WE ARE</span>
                </div>
                <h2 class="cpi-section-title">Right Guidance. Right System. Lasting Protection.</h2>
                <p class="cpi-lead">
                    Concrete Products India (CPI) is a specialised waterproofing consultancy headquartered in New Delhi, India.
                </p>
                <p>
                    In an industry often dominated by product-pushing vendors and unverified contracting claims, CPI provides an independent engineering voice. We advise real estate developers, government departments, PSUs, architects, structural consultants, and building owners on how to design, specify, audit, and supervise durable waterproofing assemblies.
                </p>
                <p>
                    We do not sell waterproofing chemicals or supply labour crews. That independence ensures every recommendation is grounded solely in structural suitability, site hydrology, and lifecycle value.
                </p>
            </div>
            <div class="col-lg-6">
                <img src="assets/images/about/about-main.jpg" alt="CPI architectural engineering illustration" class="rounded-2 border w-100" width="800" height="600">
            </div>
        </div>
    </div>
</section>

<section class="cpi-section cpi-section-light" id="founder-profile">
    <div class="container-xxl">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5">
                <div class="cpi-founder-frame">
                    <img src="assets/images/founder/founder-placeholder.svg" alt="Placeholder frame for <?= e($siteConfig['founder_name']) ?>" width="800" height="1000">
                    <div class="cpi-founder-caption">
                        <h4><?= e($siteConfig['founder_name']) ?></h4>
                        <span><?= e($siteConfig['founder_title']) ?></span>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="cpi-eyebrow">
                    <span class="cpi-eyebrow-line" aria-hidden="true"></span>
                    <span>FOUNDER PROFILE</span>
                </div>
                <h2 class="cpi-section-title"><?= e($siteConfig['founder_name']) ?></h2>
                <p class="cpi-lead">
                    With <?= e($siteConfig['experience_years']) ?> years of professional experience* in waterproofing and construction chemical engineering, <?= e($siteConfig['founder_name']) ?> founded CPI to bring disciplined technical advisory to Indian construction.
                </p>
                <p>
                    His advisory spans design-stage waterproofing reviews, tender specification drafting, material performance evaluation, forensic leakage investigation, and quality supervision across complex residential, institutional, and public-sector projects.
                </p>
                <div class="alert alert-light border mt-4 small">
                    <strong>Note on Verification:</strong> <?= e($siteConfig['experience_note']) ?> Detailed biography milestones and official portrait will be updated upon client sign-off.
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cpi-section">
    <div class="container-xxl">
        <div class="text-center mx-auto mb-5" style="max-width: 700px;">
            <div class="cpi-eyebrow justify-content-center">
                <span class="cpi-eyebrow-line" aria-hidden="true"></span>
                <span>CONSULTANCY DIVISIONS</span>
            </div>
            <h2 class="cpi-section-title">How We Deliver Engineering Value</h2>
        </div>
        <div class="row g-4 mb-5">
            <?php foreach ($consultancyDivisions as $dIdx => $div): ?>
                <div class="col-lg-4">
                    <div class="p-4 border rounded-2 h-100 bg-white">
                        <span class="cpi-eyebrow-sm">0<?= $dIdx + 1 ?></span>
                        <h3 class="h4 mt-2"><?= e($div['title']) ?></h3>
                        <p class="mb-0"><?= e($div['desc']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="p-4 p-lg-5 bg-light border rounded-2">
            <div class="cpi-eyebrow">
                <span class="cpi-eyebrow-line" aria-hidden="true"></span>
                <span>SCOPE OF ENGAGEMENT</span>
            </div>
            <h3 class="h3 mb-4">Our Responsibilities as a Waterproofing &amp; Structural Rehabilitation Consultant</h3>
            <div class="row g-3">
                <?php foreach ($consultantResponsibilities as $resp): ?>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start gap-2">
                            <i class="bi bi-check2-circle text-primary mt-1 flex-shrink-0" aria-hidden="true"></i>
                            <span class="small text-dark"><?= e($resp) ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require __DIR__ . '/includes/layout.php';
?>
