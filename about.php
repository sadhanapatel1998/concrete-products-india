<?php
$pageTitle = "Independent Waterproofing Consultant — About CPI";
$pageDescription = "Learn about Concrete Products India (CPI), an independent waterproofing consultant in New Delhi, India led by Mr. R. Pankaj Mathur with 34+ years of waterproofing and structural advisory experience.";
$pageKeywords = "Independent waterproofing consultant, Waterproofing consultant in India, Structural waterproofing consultant, Mr. R. Pankaj Mathur, Concrete Products India, Waterproofing technical consultant";
$activePage = "about";
$pageCanonicalPath = "about.php";

require_once __DIR__ . '/includes/data.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/services-data.php';
require_once __DIR__ . '/includes/systems-data.php';

$bannerEyebrow = "ABOUT CONCRETE PRODUCTS INDIA";
$bannerTitle   = "About Us";
$bannerDesc    = "Bridging polymer chemistry and civil engineering to protect structures across residential, commercial, industrial, and institutional developments.";
$breadcrumbs   = [['label' => 'About Us', 'url' => '']];

ob_start();
require __DIR__ . '/includes/page-banner.php';
?>

<section class="cpi-section cpi-about-section cpi-about-page-who">
    <div class="container-xxl">
        <div class="row g-5 align-items-stretch">
            <div class="col-lg-6 d-flex flex-column justify-content-center">
                <div class="cpi-eyebrow">
                    <span class="cpi-eyebrow-line" aria-hidden="true"></span>
                    <span>WHO WE ARE</span>
                </div>
                <h2 class="cpi-section-title">Right Guidance. Right System. Lasting Protection.</h2>
                <p class="cpi-lead">
                    Concrete Products India (CPI) is an independent waterproofing consultancy headquartered in New Delhi, India.
                </p>
                <p>
                    In an industry often dominated by product-pushing vendors and unverified contracting claims, CPI provides an objective engineering voice. We advise real estate developers, government departments, PSUs, architects, structural consultants, and building owners on how to design, specify, audit, and supervise durable waterproofing assemblies.
                </p>
                <p class="mb-4">
                    We do not sell waterproofing chemicals or supply labour crews. That independence ensures every recommendation is grounded solely in structural suitability, site hydrology, and lifecycle value.
                </p>

                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <div class="cpi-about-pillar-mini h-100">
                            <i class="bi bi-shield-check" aria-hidden="true"></i>
                            <div>
                                <strong>100% Vendor-Neutral</strong>
                                <span>Unbiased system &amp; material advice</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="cpi-about-pillar-mini h-100">
                            <i class="bi bi-diagram-3" aria-hidden="true"></i>
                            <div>
                                <strong>Chemistry + Civil</strong>
                                <span>Polymer science meets structural design</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-3">
                    <a href="services.php" class="cpi-btn cpi-btn-primary cpi-btn-sm">
                        <span>Explore Consultancy Services</span>
                        <span class="cpi-btn-arrow" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
                    </a>
                    <a href="projects.php" class="cpi-btn cpi-btn-outline-dark cpi-btn-sm">
                        <span>View Landmark Projects</span>
                        <span class="cpi-btn-arrow" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
                    </a>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="cpi-about-media h-100">
                    <div class="cpi-about-main-frame">
                        <img src="assets/images/about/about-main.jpg" alt="CPI architectural engineering and structural waterproofing review" width="800" height="600">
                    </div>
                    <div class="cpi-about-inset-frame d-none d-sm-block">
                        <img src="assets/images/about/about-inspect.jpg" alt="On-site waterproofing quality inspection" width="800" height="600">
                    </div>
                    <div class="cpi-about-exp-badge">
                        <span class="cpi-about-exp-num"><?= e($siteConfig['experience_years']) ?></span>
                        <span class="cpi-about-exp-label">Years of Advisory<br>Experience*</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cpi-section cpi-about-founder-section position-relative overflow-hidden" id="founder-profile">
    <div class="cpi-about-founder-bg" aria-hidden="true"></div>
    <div class="cpi-blueprint-grid" aria-hidden="true"></div>
    <div class="container-xxl position-relative">
        <div class="row g-4 g-lg-5 align-items-stretch">
            <div class="col-lg-5">
                <div class="cpi-about-founder-card h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="cpi-eyebrow cpi-eyebrow-light">
                            <span class="cpi-eyebrow-line" aria-hidden="true"></span>
                            <span>FOUNDER &amp; PRINCIPAL ADVISOR</span>
                        </div>
                        <h2 class="cpi-about-founder-name text-white mb-2"><?= e($siteConfig['founder_name']) ?></h2>
                        <p class="text-info fw-semibold mb-4"><?= e($siteConfig['founder_title']) ?></p>
                        <p class="cpi-about-founder-lead mb-4">
                            With <?= e($siteConfig['experience_years']) ?> years of professional experience* across waterproofing systems, cement technology, and civil construction, <?= e($siteConfig['founder_name']) ?> established CPI to bring disciplined, specification-driven engineering to Indian structures.
                        </p>
                    </div>

                    <div>
                        <div class="cpi-founder-exp-grid mb-4">
                            <div class="cpi-founder-exp-cell">
                                <strong>26 Yrs</strong>
                                <span>Waterproofing</span>
                            </div>
                            <div class="cpi-founder-exp-cell">
                                <strong>6 Yrs</strong>
                                <span>Cement Sector</span>
                            </div>
                            <div class="cpi-founder-exp-cell">
                                <strong>2 Yrs</strong>
                                <span>Construction</span>
                            </div>
                        </div>
                        <p class="small text-white-50 mb-0">
                            <i class="bi bi-info-circle text-info me-1" aria-hidden="true"></i>
                            <?= e($siteConfig['experience_note']) ?>
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="d-flex flex-column gap-3 h-100 justify-content-between">
                    <div class="cpi-about-founder-item">
                        <div class="cpi-about-founder-icon" aria-hidden="true"><i class="bi bi-compass"></i></div>
                        <div>
                            <h3 class="h5 text-white fw-bold mb-1">Design-Stage &amp; Tender Advisory</h3>
                            <p class="mb-0">Translates architectural and structural drawings into clear, zone-by-zone waterproofing matrices, junction details, and vendor-neutral BOQs for developers and public-sector tenders.</p>
                        </div>
                    </div>
                    <div class="cpi-about-founder-item">
                        <div class="cpi-about-founder-icon" aria-hidden="true"><i class="bi bi-activity"></i></div>
                        <div>
                            <h3 class="h5 text-white fw-bold mb-1">Forensic Leakage Diagnostics</h3>
                            <p class="mb-0">Specialises in tracing root-cause ingress paths in basements, podiums, heritage roofs, and water-retaining structures—eliminating trial-and-error surface patching.</p>
                        </div>
                    </div>
                    <div class="cpi-about-founder-item">
                        <div class="cpi-about-founder-icon" aria-hidden="true"><i class="bi bi-clipboard2-check"></i></div>
                        <div>
                            <h3 class="h5 text-white fw-bold mb-1">Independent Quality Governance</h3>
                            <p class="mb-0">Maintains strict separation from chemical sales and labour contracting so every site audit, mock-up sign-off, and flood test serves only structural durability.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cpi-section cpi-section-light">
    <div class="container-xxl">
        <div class="row mb-5 align-items-end">
            <div class="col-lg-7">
                <div class="cpi-eyebrow">
                    <span class="cpi-eyebrow-line" aria-hidden="true"></span>
                    <span>CONSULTANCY DIVISIONS</span>
                </div>
                <h2 class="cpi-section-title mb-0">How We Deliver Engineering Value</h2>
            </div>
            <div class="col-lg-5 text-lg-end mt-3 mt-lg-0">
                <p class="text-muted mb-0">Three integrated advisory divisions supporting new developments and existing structures.</p>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <?php $divIcons = ['bi-search', 'bi-file-earmark-ruled', 'bi-shield-check']; ?>
            <?php foreach ($consultancyDivisions as $dIdx => $div): ?>
                <div class="col-lg-4">
                    <div class="cpi-about-div-card cpi-div-tone-<?= $dIdx + 1 ?> h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="cpi-about-div-num">0<?= $dIdx + 1 ?></span>
                            <span class="cpi-about-div-icon" aria-hidden="true"><i class="bi <?= $divIcons[$dIdx] ?? 'bi-layers' ?>"></i></span>
                        </div>
                        <h3 class="h4 fw-bold mb-2"><?= e($div['title']) ?></h3>
                        <p class="mb-0"><?= e($div['desc']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="cpi-about-scope-box">
            <div class="row mb-4 align-items-end">
                <div class="col-lg-8">
                    <div class="cpi-eyebrow">
                        <span class="cpi-eyebrow-line" aria-hidden="true"></span>
                        <span>SCOPE OF ENGAGEMENT</span>
                    </div>
                    <h3 class="h2 fw-bold mb-0">Our Responsibilities as a Waterproofing &amp; Structural Rehabilitation Consultant</h3>
                </div>
                <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                    <a href="contact.php" class="cpi-btn cpi-btn-primary">
                        <span>Request Technical Advisory</span>
                        <span class="cpi-btn-arrow" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
                    </a>
                </div>
            </div>

            <?php
            $scopeGroups = [
                [
                    'num'   => 'PHASE 01',
                    'title' => 'Design & Specification',
                    'icon'  => 'bi-file-earmark-ruled',
                    'items' => [
                        $consultantResponsibilities[0] ?? '',
                        $consultantResponsibilities[2] ?? '',
                        $consultantResponsibilities[3] ?? '',
                        $consultantResponsibilities[5] ?? '',
                    ],
                ],
                [
                    'num'   => 'PHASE 02',
                    'title' => 'Diagnostics & Quality Audits',
                    'icon'  => 'bi-search',
                    'items' => [
                        $consultantResponsibilities[1] ?? '',
                        $consultantResponsibilities[4] ?? '',
                        $consultantResponsibilities[6] ?? '',
                        $consultantResponsibilities[7] ?? '',
                    ],
                ],
                [
                    'num'   => 'PHASE 03',
                    'title' => 'Supervision & Governance',
                    'icon'  => 'bi-clipboard2-check',
                    'items' => [
                        $consultantResponsibilities[8] ?? '',
                        $consultantResponsibilities[9] ?? '',
                        $consultantResponsibilities[10] ?? '',
                        $consultantResponsibilities[11] ?? '',
                    ],
                ],
            ];
            ?>

            <div class="row g-4">
                <?php foreach ($scopeGroups as $group): ?>
                    <div class="col-lg-4">
                        <div class="cpi-scope-group-card h-100">
                            <div class="cpi-scope-group-head">
                                <div>
                                    <span class="cpi-scope-phase"><?= e($group['num']) ?></span>
                                    <h4 class="h5 fw-bold text-white mb-0"><?= e($group['title']) ?></h4>
                                </div>
                                <span class="cpi-scope-group-icon" aria-hidden="true"><i class="bi <?= e($group['icon']) ?>"></i></span>
                            </div>
                            <ul class="list-unstyled cpi-scope-list mb-0">
                                <?php foreach ($group['items'] as $item): ?>
                                    <?php if ($item !== ''): ?>
                                        <li>
                                            <i class="bi bi-check2-circle" aria-hidden="true"></i>
                                            <span><?= e($item) ?></span>
                                        </li>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </ul>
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
