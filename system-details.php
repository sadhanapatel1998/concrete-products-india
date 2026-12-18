<?php
require_once __DIR__ . '/includes/data.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/services-data.php';
require_once __DIR__ . '/includes/systems-data.php';

$slug = $_GET['slug'] ?? '';
$system = findBySlug($systemsList, $slug);

if (!$system) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$pageTitle = $system['title'];
$pageDescription = $system['summary'];
$activePage = "expertise";
$pageCanonicalPath = "system-details.php?slug=" . urlencode($system['slug']);

$bannerEyebrow = "SYSTEM PROFILE // " . $system['number'];
$bannerTitle   = $system['title'];
$bannerDesc    = $system['summary'];
$breadcrumbs   = [
    ['label' => 'Technical Expertise', 'url' => 'technical-expertise.php'],
    ['label' => $system['title'], 'url' => ''],
];

$relatedSystems = array_values(getRelatedItems($systemsList, $system['slug'], 3));

ob_start();
require __DIR__ . '/includes/page-banner.php';
?>

<section class="cpi-section">
    <div class="container-xxl">
        <div class="row g-5">
            <div class="col-lg-8">
                <?php if (($system['review_status'] ?? '') === 'pending_review'): ?>
                    <div class="alert alert-light border-start border-2 border-info small mb-4">
                        <strong>Technical Review Notice:</strong> Educational system profile prepared for client technical sign-off prior to final publication.
                    </div>
                <?php endif; ?>

                <div class="cpi-svc-detail-media mb-4">
                    <img src="<?= e($system['image']) ?>" alt="<?= e($system['title']) ?>" width="800" height="600">
                    <span class="cpi-svc-detail-badge">SYSTEM // <?= e($system['number']) ?></span>
                </div>

                <?php if (!empty($system['summary'])): ?>
                    <div class="cpi-svc-lead-box mb-4">
                        <p class="mb-0"><?= e($system['summary']) ?></p>
                    </div>
                <?php endif; ?>

                <div class="mb-5">
                    <div class="cpi-eyebrow">
                        <span class="cpi-eyebrow-line" aria-hidden="true"></span>
                        <span>SYSTEM PROFILE</span>
                    </div>
                    <h2 class="cpi-subheading mb-3">System Overview &amp; Engineering Behaviour</h2>
                    <p class="mb-0"><?= e($system['overview']) ?></p>
                </div>

                <?php if (!empty($system['applications'])): ?>
                    <div class="mb-5">
                        <h3 class="h4 fw-bold mb-3">Suitable Applications</h3>
                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach ($system['applications'] as $app): ?>
                                <span class="cpi-svc-app-pill">
                                    <i class="bi bi-building-check" aria-hidden="true"></i>
                                    <span><?= e($app) ?></span>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="row g-4 mb-5">
                    <div class="col-md-6">
                        <div class="cpi-svc-compare-card is-scope h-100">
                            <div class="cpi-svc-compare-head">
                                <span class="cpi-svc-compare-icon" aria-hidden="true"><i class="bi bi-check2-circle"></i></span>
                                <h3 class="h5 fw-bold mb-0">Technical Advantages</h3>
                            </div>
                            <ul class="cpi-svc-compare-list mb-0">
                                <?php foreach ($system['advantages'] as $adv): ?>
                                    <li><i class="bi bi-check2" aria-hidden="true"></i><span><?= e($adv) ?></span></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="cpi-svc-compare-card is-challenges h-100">
                            <div class="cpi-svc-compare-head">
                                <span class="cpi-svc-compare-icon" aria-hidden="true"><i class="bi bi-exclamation-diamond"></i></span>
                                <h3 class="h5 fw-bold mb-0">Limitations &amp; Constraints</h3>
                            </div>
                            <ul class="cpi-svc-compare-list mb-0">
                                <?php foreach ($system['limitations'] as $lim): ?>
                                    <li><i class="bi bi-dot" aria-hidden="true"></i><span><?= e($lim) ?></span></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>

                <?php if (!empty($system['selection_considerations'])): ?>
                    <div class="mb-5">
                        <div class="cpi-eyebrow">
                            <span class="cpi-eyebrow-line" aria-hidden="true"></span>
                            <span>SPECIFICATION GUIDE</span>
                        </div>
                        <h3 class="h4 fw-bold mb-3">Selection Considerations</h3>
                        <div class="row g-3">
                            <?php foreach ($system['selection_considerations'] as $sIdx => $sel): ?>
                                <div class="col-md-6">
                                    <div class="cpi-svc-step-card h-100">
                                        <span class="cpi-svc-step-num">CRITERIA 0<?= $sIdx + 1 ?></span>
                                        <p class="small mb-0"><?= e($sel) ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($system['qa_considerations'])): ?>
                    <div class="mb-5">
                        <h3 class="h4 fw-bold mb-3">Quality Assessment Considerations</h3>
                        <div class="row g-3">
                            <?php foreach ($system['qa_considerations'] as $qa): ?>
                                <div class="col-md-6">
                                    <div class="cpi-svc-benefit-item h-100">
                                        <i class="bi bi-clipboard2-check" aria-hidden="true"></i>
                                        <span><?= e($qa) ?></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="cpi-svc-cta-banner d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <span class="cpi-eyebrow-sm d-block mb-1">SYSTEM EVALUATION</span>
                        <h4 class="h5 text-white fw-bold mb-1">Evaluating <?= e($system['title']) ?> for a Project?</h4>
                        <p class="small text-white-50 mb-0">Request an independent system comparison and specification review.</p>
                    </div>
                    <a href="contact.php#consultation-form" class="cpi-btn cpi-btn-accent">
                        <span>Consult CPI</span>
                        <span class="cpi-btn-arrow" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
                    </a>
                </div>
            </div>

            <div class="col-lg-4">
                <aside class="cpi-sidebar-sticky">
                    <div class="cpi-sidebar-box">
                        <h3 class="h5 fw-bold mb-3">All Waterproofing Systems</h3>
                        <ul class="cpi-sidebar-nav">
                            <?php foreach ($systemsList as $sysItem): ?>
                                <li>
                                    <a href="system-details.php?slug=<?= e($sysItem['slug']) ?>" class="<?= $sysItem['slug'] === $system['slug'] ? 'is-active' : '' ?>">
                                        <span class="d-inline-flex align-items-center gap-2">
                                            <span class="cpi-sidebar-num"><?= e($sysItem['number']) ?></span>
                                            <span><?= e($sysItem['short_title']) ?></span>
                                        </span>
                                        <i class="bi bi-chevron-right small" aria-hidden="true"></i>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <?php if (!empty($system['related_services'])): ?>
                        <div class="cpi-sidebar-box">
                            <h4 class="h6 text-uppercase text-primary fw-bold mb-3">Related Consultancy Services</h4>
                            <ul class="cpi-sidebar-nav">
                                <?php foreach ($system['related_services'] as $rSlug):
                                    $rSvc = findBySlug($servicesList, $rSlug);
                                    if ($rSvc): ?>
                                        <li>
                                            <a href="service-details.php?slug=<?= e($rSvc['slug']) ?>">
                                                <span class="d-inline-flex align-items-center gap-2">
                                                    <span class="cpi-sidebar-num"><?= e($rSvc['number']) ?></span>
                                                    <span><?= e($rSvc['title']) ?></span>
                                                </span>
                                                <i class="bi bi-arrow-right small" aria-hidden="true"></i>
                                            </a>
                                        </li>
                                    <?php endif;
                                endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <div class="cpi-sidebar-advice">
                        <span class="cpi-mega-tag">Need Expert Advice?</span>
                        <h4 class="h5 mt-2">Speak with a Technical Advisor</h4>
                        <p class="small text-white-50 mb-4">Get objective guidance on system selection, compatibility, and specification detailing.</p>
                        <div class="d-grid gap-2">
                            <a href="<?= e(formatTelHref($siteConfig['phone_href'])) ?>" class="cpi-btn cpi-btn-accent justify-content-center">
                                <i class="bi bi-telephone" aria-hidden="true"></i>
                                <span>Call Now</span>
                            </a>
                            <a href="contact.php#consultation-form" class="cpi-btn cpi-btn-outline-light justify-content-center">
                                <span>Send Enquiry</span>
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($relatedSystems)): ?>
    <section class="cpi-section cpi-section-light">
        <div class="container-xxl">
            <div class="row mb-4 align-items-end">
                <div class="col-lg-8">
                    <div class="cpi-eyebrow">
                        <span class="cpi-eyebrow-line" aria-hidden="true"></span>
                        <span>TECHNICAL EXPERTISE</span>
                    </div>
                    <h2 class="cpi-subheading mb-0">Related Waterproofing Systems</h2>
                </div>
                <div class="col-lg-4 text-lg-end mt-2 mt-lg-0">
                    <a href="technical-expertise.php" class="cpi-btn-link">View All Systems <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                </div>
            </div>
            <div class="row g-4">
                <?php foreach ($relatedSystems as $rIdx => $relSys): ?>
                    <div class="col-md-4">
                        <article class="cpi-rel-svc-card cpi-div-tone-<?= $rIdx + 1 ?> h-100">
                            <div class="cpi-rel-svc-media">
                                <img src="<?= e($relSys['image']) ?>" alt="<?= e($relSys['title']) ?>" width="800" height="600" loading="lazy">
                                <span class="cpi-rel-svc-badge"><?= e($relSys['number']) ?></span>
                                <span class="cpi-rel-svc-icon" aria-hidden="true"><i class="bi <?= e($relSys['icon'] ?? 'bi-layers') ?>"></i></span>
                            </div>
                            <div class="cpi-rel-svc-body">
                                <h3 class="h5 fw-bold mb-2"><?= e($relSys['title']) ?></h3>
                                <p class="small flex-grow-1 mb-3"><?= e($relSys['summary']) ?></p>
                                <a href="system-details.php?slug=<?= e($relSys['slug']) ?>" class="cpi-service-cta mt-auto">
                                    <span>Explore System</span>
                                    <span class="cpi-service-cta-arrow" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
                                </a>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php
$content = ob_get_clean();
require __DIR__ . '/includes/layout.php';
?>
