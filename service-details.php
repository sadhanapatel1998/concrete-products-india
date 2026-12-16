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
                <div class="mb-4 rounded-2 overflow-hidden border">
                    <img src="<?= e($service['image']) ?>" alt="<?= e($service['title']) ?>" class="w-100" width="800" height="600">
                </div>

                <h2 class="cpi-subheading mb-3">Technical Overview</h2>
                <p><?= e($service['overview']) ?></p>

                <?php if (!empty($service['challenges'])): ?>
                    <h3 class="h4 mt-5 mb-3">Common Challenges Addressed</h3>
                    <ul class="cpi-check-list">
                        <?php foreach ($service['challenges'] as $ch): ?>
                            <li><i class="bi bi-exclamation-diamond" aria-hidden="true"></i><span><?= e($ch) ?></span></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <?php if (!empty($service['scope'])): ?>
                    <h3 class="h4 mt-5 mb-3">Scope of Consultancy</h3>
                    <ul class="cpi-check-list">
                        <?php foreach ($service['scope'] as $sc): ?>
                            <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span><?= e($sc) ?></span></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <?php if (!empty($service['approach'])): ?>
                    <h3 class="h4 mt-5 mb-3">Our Engineering Approach</h3>
                    <div class="row g-3">
                        <?php foreach ($service['approach'] as $idx => $ap): ?>
                            <div class="col-md-6">
                                <div class="p-3 bg-light border rounded-2 h-100">
                                    <span class="cpi-eyebrow-sm d-block mb-1">Step 0<?= $idx + 1 ?></span>
                                    <p class="small mb-0 text-dark"><?= e($ap) ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($service['benefits'])): ?>
                    <h3 class="h4 mt-5 mb-3">Key Benefits</h3>
                    <ul class="cpi-check-list">
                        <?php foreach ($service['benefits'] as $ben): ?>
                            <li><i class="bi bi-shield-check" aria-hidden="true"></i><span><?= e($ben) ?></span></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <?php if (!empty($service['applications'])): ?>
                    <h3 class="h4 mt-5 mb-3">Areas of Application</h3>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($service['applications'] as $app): ?>
                            <span class="badge text-bg-light border px-3 py-2 fw-semibold"><?= e($app) ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($service['faqs'])): ?>
                    <h3 class="h4 mt-5 mb-3">Frequently Asked Questions</h3>
                    <div class="accordion" id="serviceFaq">
                        <?php foreach ($service['faqs'] as $fIdx => $faq): ?>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button <?= $fIdx > 0 ? 'collapsed' : '' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faq-<?= $fIdx ?>">
                                        <?= e($faq['q']) ?>
                                    </button>
                                </h4>
                                <div id="faq-<?= $fIdx ?>" class="accordion-collapse collapse <?= $fIdx === 0 ? 'show' : '' ?>" data-bs-parent="#serviceFaq">
                                    <div class="accordion-body small"><?= e($faq['a']) ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="mt-5 p-4 bg-light border rounded-2 d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <h4 class="h5 mb-1">Discuss <?= e($service['title']) ?> for Your Project</h4>
                        <p class="small mb-0">Request an independent technical consultation with CPI.</p>
                    </div>
                    <a href="contact.php?service=<?= e($service['slug']) ?>#consultation-form" class="cpi-btn cpi-btn-primary">Enquire Now</a>
                </div>
            </div>

            <!-- Sticky Desktop Sidebar -->
            <div class="col-lg-4">
                <aside class="cpi-sidebar-sticky">
                    <div class="cpi-sidebar-box">
                        <h3 class="h5 mb-3">All Consultancy Services</h3>
                        <ul class="cpi-sidebar-nav">
                            <?php foreach ($servicesList as $svcItem): ?>
                                <li>
                                    <a href="service-details.php?slug=<?= e($svcItem['slug']) ?>" class="<?= $svcItem['slug'] === $service['slug'] ? 'is-active' : '' ?>">
                                        <span><?= e($svcItem['title']) ?></span>
                                        <i class="bi bi-chevron-right small" aria-hidden="true"></i>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="cpi-sidebar-box">
                        <h4 class="h6 text-uppercase text-primary mb-2">Company Credentials</h4>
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
        <h2 class="cpi-subheading mb-4">Related Consultancy Services</h2>
        <div class="row g-4">
            <?php foreach ($relatedServices as $rel): ?>
                <div class="col-md-4">
                    <div class="p-4 bg-white border rounded-2 h-100">
                        <span class="cpi-eyebrow-sm"><?= e($rel['number']) ?></span>
                        <h3 class="h5 mt-2"><?= e($rel['title']) ?></h3>
                        <p class="small"><?= e($rel['summary']) ?></p>
                        <a href="service-details.php?slug=<?= e($rel['slug']) ?>" class="cpi-btn-link">Explore Service <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require __DIR__ . '/includes/layout.php';
?>
