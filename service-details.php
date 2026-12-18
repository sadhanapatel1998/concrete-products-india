<?php
require_once __DIR__ . '/includes/data.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/services-data.php';
require_once __DIR__ . '/includes/systems-data.php';

$slug = $_GET['slug'] ?? '';
$service = findBySlug($servicesList, $slug);

if (!$service) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$pageTitle = $service['title'];
$pageDescription = $service['summary'];
$activePage = "services";
$pageCanonicalPath = "service-details.php?slug=" . urlencode($service['slug']);

$bannerEyebrow = "CONSULTANCY SERVICE // " . $service['number'];
$bannerTitle   = $service['title'];
$bannerDesc    = $service['intro'];
$breadcrumbs   = [
    ['label' => 'Consultancy Services', 'url' => 'services.php'],
    ['label' => $service['title'], 'url' => ''],
];

$relatedServices = getRelatedItems($servicesList, $service['slug'], 3);

ob_start();
require __DIR__ . '/includes/page-banner.php';
?>

<section class="cpi-section">
    <div class="container-xxl">
        <div class="row g-5">
            <!-- Main Content -->
            <div class="col-lg-8">
                <div class="cpi-svc-detail-media mb-4">
                    <img src="<?= e($service['image']) ?>" alt="<?= e($service['title']) ?>" width="800" height="600">
                    <span class="cpi-svc-detail-badge">SERVICE // <?= e($service['number']) ?></span>
                </div>

                <?php if (!empty($service['intro'])): ?>
                    <div class="cpi-svc-lead-box mb-4">
                        <p class="mb-0"><?= e($service['intro']) ?></p>
                    </div>
                <?php endif; ?>

                <div class="cpi-svc-overview mb-5">
                    <div class="cpi-eyebrow">
                        <span class="cpi-eyebrow-line" aria-hidden="true"></span>
                        <span>TECHNICAL OVERVIEW</span>
                    </div>
                    <h2 class="cpi-subheading mb-3">Engineering Context &amp; Advisory Role</h2>
                    <p class="mb-0"><?= e($service['overview']) ?></p>
                </div>

                <?php if (!empty($service['challenges']) || !empty($service['scope'])): ?>
                    <div class="row g-4 mb-5">
                        <?php if (!empty($service['challenges'])): ?>
                            <div class="col-md-6">
                                <div class="cpi-svc-compare-card is-challenges h-100">
                                    <div class="cpi-svc-compare-head">
                                        <span class="cpi-svc-compare-icon" aria-hidden="true"><i class="bi bi-exclamation-diamond"></i></span>
                                        <h3 class="h5 fw-bold mb-0">Common Challenges</h3>
                                    </div>
                                    <ul class="cpi-svc-compare-list mb-0">
                                        <?php foreach ($service['challenges'] as $ch): ?>
                                            <li><i class="bi bi-dot" aria-hidden="true"></i><span><?= e($ch) ?></span></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($service['scope'])): ?>
                            <div class="col-md-6">
                                <div class="cpi-svc-compare-card is-scope h-100">
                                    <div class="cpi-svc-compare-head">
                                        <span class="cpi-svc-compare-icon" aria-hidden="true"><i class="bi bi-check2-circle"></i></span>
                                        <h3 class="h5 fw-bold mb-0">Scope of Consultancy</h3>
                                    </div>
                                    <ul class="cpi-svc-compare-list mb-0">
                                        <?php foreach ($service['scope'] as $sc): ?>
                                            <li><i class="bi bi-check2" aria-hidden="true"></i><span><?= e($sc) ?></span></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($service['approach'])): ?>
                    <div class="mb-5">
                        <div class="cpi-eyebrow">
                            <span class="cpi-eyebrow-line" aria-hidden="true"></span>
                            <span>METHODOLOGY</span>
                        </div>
                        <h3 class="h4 fw-bold mb-3">Our Engineering Approach</h3>
                        <div class="row g-3">
                            <?php foreach ($service['approach'] as $idx => $ap): ?>
                                <div class="col-md-6">
                                    <div class="cpi-svc-step-card h-100">
                                        <span class="cpi-svc-step-num">STEP 0<?= $idx + 1 ?></span>
                                        <p class="small mb-0"><?= e($ap) ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($service['benefits'])): ?>
                    <div class="mb-5">
                        <h3 class="h4 fw-bold mb-3">Key Benefits</h3>
                        <div class="row g-3">
                            <?php foreach ($service['benefits'] as $ben): ?>
                                <div class="col-md-6">
                                    <div class="cpi-svc-benefit-item h-100">
                                        <i class="bi bi-shield-check" aria-hidden="true"></i>
                                        <span><?= e($ben) ?></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($service['applications'])): ?>
                    <div class="mb-5">
                        <h3 class="h4 fw-bold mb-3">Areas of Application</h3>
                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach ($service['applications'] as $app): ?>
                                <span class="cpi-svc-app-pill">
                                    <i class="bi bi-building-check" aria-hidden="true"></i>
                                    <span><?= e($app) ?></span>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($service['faqs'])): ?>
                    <div class="mb-5">
                        <h3 class="h4 fw-bold mb-3">Frequently Asked Questions</h3>
                        <div class="accordion cpi-faq-accordion" id="serviceFaq">
                            <?php foreach ($service['faqs'] as $fIdx => $faq): ?>
                                <div class="accordion-item">
                                    <h4 class="accordion-header">
                                        <button class="accordion-button <?= $fIdx > 0 ? 'collapsed' : '' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faq-<?= $fIdx ?>">
                                            <?= e($faq['q']) ?>
                                        </button>
                                    </h4>
                                    <div id="faq-<?= $fIdx ?>" class="accordion-collapse collapse <?= $fIdx === 0 ? 'show' : '' ?>" data-bs-parent="#serviceFaq">
                                        <div class="accordion-body"><?= e($faq['a']) ?></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="cpi-svc-cta-banner d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <span class="cpi-eyebrow-sm d-block mb-1">INDEPENDENT TECHNICAL ADVISORY</span>
                        <h4 class="h5 text-white mb-1">Discuss <?= e($service['title']) ?> for Your Project</h4>
                        <p class="small text-white-50 mb-0">Request a vendor-neutral engineering review with CPI.</p>
                    </div>
                    <a href="contact.php?service=<?= e($service['slug']) ?>#consultation-form" class="cpi-btn cpi-btn-accent">
                        <span>Enquire Now</span>
                        <span class="cpi-btn-arrow" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
                    </a>
                </div>
            </div>

            <!-- Sticky Desktop Sidebar -->
            <div class="col-lg-4">
                <aside class="cpi-sidebar-sticky">
                    <div class="cpi-sidebar-box">
                        <h3 class="h5 fw-bold mb-3">All Consultancy Services</h3>
                        <ul class="cpi-sidebar-nav">
                            <?php foreach ($servicesList as $svcItem): ?>
                                <li>
                                    <a href="service-details.php?slug=<?= e($svcItem['slug']) ?>" class="<?= $svcItem['slug'] === $service['slug'] ? 'is-active' : '' ?>">
                                        <span class="d-inline-flex align-items-center gap-2">
                                            <span class="cpi-sidebar-num"><?= e($svcItem['number']) ?></span>
                                            <span><?= e($svcItem['title']) ?></span>
                                        </span>
                                        <i class="bi bi-chevron-right small" aria-hidden="true"></i>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        
                    </div>

                    <div class="cpi-sidebar-box">
                        <h4 class="h6 text-uppercase text-primary fw-bold mb-2">Company Credentials</h4>
                        <p class="small mb-3">Download our company profile overview for project teams and tender committees.</p>
                        <a href="<?= e($siteConfig['company_profile_url']) ?>" class="cpi-btn cpi-btn-outline-dark w-100 justify-content-center" download>
                            <i class="bi bi-file-earmark-arrow-down" aria-hidden="true"></i>
                            <span><?= e($siteConfig['company_profile_label']) ?></span>
                        </a>
                    </div>

                    <div class="cpi-sidebar-advice">
                        <span class="cpi-mega-tag">Need Expert Advice?</span>
                        <h4 class="h5 mt-2">Speak with a Technical Advisor</h4>
                        <p class="small text-white-50 mb-4">Get objective guidance on specifications, system selection, or active leakage issues.</p>
                        <div class="d-grid gap-2">
                            <a href="<?= e(formatTelHref($siteConfig['phone_href'])) ?>" class="cpi-btn cpi-btn-accent justify-content-center">
                                <i class="bi bi-telephone" aria-hidden="true"></i>
                                <span>Call Now</span>
                            </a>
                            <a href="contact.php?service=<?= e($service['slug']) ?>#consultation-form" class="cpi-btn cpi-btn-outline-light justify-content-center">
                                <span>Send Enquiry</span>
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</section>

<section class="cpi-section cpi-section-light">
    <div class="container-xxl">
        <div class="row mb-4 align-items-end">
            <div class="col-lg-8">
                <div class="cpi-eyebrow">
                    <span class="cpi-eyebrow-line" aria-hidden="true"></span>
                    <span>EXPLORE MORE</span>
                </div>
                <h2 class="cpi-subheading mb-0">Related Consultancy Services</h2>
            </div>
            <div class="col-lg-4 text-lg-end mt-2 mt-lg-0">
                <a href="services.php" class="cpi-btn-link">View All Services <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>
        </div>
        <div class="row g-4">
            <?php foreach (array_values($relatedServices) as $rIdx => $rel): ?>
                <div class="col-md-4">
                    <article class="cpi-rel-svc-card cpi-div-tone-<?= $rIdx + 1 ?> h-100">
                        <div class="cpi-rel-svc-media">
                            <img src="<?= e($rel['image']) ?>" alt="<?= e($rel['title']) ?>" width="800" height="600" loading="lazy">
                            <span class="cpi-rel-svc-badge"><?= e($rel['number']) ?></span>
                            <span class="cpi-rel-svc-icon" aria-hidden="true"><i class="bi <?= e($rel['icon']) ?>"></i></span>
                        </div>
                        <div class="cpi-rel-svc-body">
                            <h3 class="h5 fw-bold mb-2"><?= e($rel['title']) ?></h3>
                            <p class="small flex-grow-1 mb-3"><?= e($rel['summary']) ?></p>
                            <a href="service-details.php?slug=<?= e($rel['slug']) ?>" class="cpi-service-cta mt-auto">
                                <span>Explore Service</span>
                                <span class="cpi-service-cta-arrow" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
                            </a>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require __DIR__ . '/includes/layout.php';
?>
