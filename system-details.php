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

ob_start();
require __DIR__ . '/includes/page-banner.php';
?>

<section class="cpi-section">
    <div class="container-xxl">
        <div class="row g-5">
            <div class="col-lg-8">
                <?php if (($system['review_status'] ?? '') === 'pending_review'): ?>
                    <div class="alert alert-light border-start border-4 border-info small mb-4">
                        <strong>Technical Review Notice:</strong> Educational system profile prepared for client technical sign-off prior to final publication.
                    </div>
                <?php endif; ?>

                <div class="mb-4 rounded-2 overflow-hidden border">
                    <img src="<?= e($system['image']) ?>" alt="<?= e($system['title']) ?>" class="w-100" width="800" height="600">
                </div>

                <h2 class="cpi-subheading mb-3">System Overview</h2>
                <p><?= e($system['overview']) ?></p>

                <h3 class="h4 mt-5 mb-3">Suitable Applications</h3>
                <div class="d-flex flex-wrap gap-2 mb-4">
                    <?php foreach ($system['applications'] as $app): ?>
                        <span class="badge text-bg-light border px-3 py-2 fw-semibold"><?= e($app) ?></span>
                    <?php endforeach; ?>
                </div>

                <div class="row g-4 mt-2">
                    <div class="col-md-6">
                        <div class="p-4 bg-light border rounded-2 h-100">
                            <h3 class="h5 mb-3 text-primary">Technical Advantages</h3>
                            <ul class="cpi-check-list mb-0">
                                <?php foreach ($system['advantages'] as $adv): ?>
                                    <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span><?= e($adv) ?></span></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-4 bg-light border rounded-2 h-100">
                            <h3 class="h5 mb-3 text-dark">Limitations &amp; Constraints</h3>
                            <ul class="cpi-check-list mb-0">
                                <?php foreach ($system['limitations'] as $lim): ?>
                                    <li><i class="bi bi-exclamation-circle text-warning" aria-hidden="true"></i><span><?= e($lim) ?></span></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>

                <h3 class="h4 mt-5 mb-3">Selection Considerations</h3>
                <ul class="cpi-check-list">
                    <?php foreach ($system['selection_considerations'] as $sel): ?>
                        <li><i class="bi bi-sliders" aria-hidden="true"></i><span><?= e($sel) ?></span></li>
                    <?php endforeach; ?>
                </ul>

                <h3 class="h4 mt-5 mb-3">Quality Assessment Considerations</h3>
                <ul class="cpi-check-list">
                    <?php foreach ($system['qa_considerations'] as $qa): ?>
                        <li><i class="bi bi-clipboard2-check" aria-hidden="true"></i><span><?= e($qa) ?></span></li>
                    <?php endforeach; ?>
                </ul>

                <div class="mt-5 p-4 bg-light border rounded-2 d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <h4 class="h5 mb-1">Evaluating <?= e($system['title']) ?> for a Project?</h4>
                        <p class="small mb-0">Request an independent system comparison and specification review.</p>
                    </div>
                    <a href="contact.php#consultation-form" class="cpi-btn cpi-btn-primary">Consult CPI</a>
                </div>
            </div>

            <div class="col-lg-4">
                <aside class="cpi-sidebar-sticky">
                    <div class="cpi-sidebar-box">
                        <h3 class="h5 mb-3">All Waterproofing Systems</h3>
                        <ul class="cpi-sidebar-nav">
                            <?php foreach ($systemsList as $sysItem): ?>
                                <li>
                                    <a href="system-details.php?slug=<?= e($sysItem['slug']) ?>" class="<?= $sysItem['slug'] === $system['slug'] ? 'is-active' : '' ?>">
                                        <span><?= e($sysItem['short_title']) ?></span>
                                        <i class="bi bi-chevron-right small" aria-hidden="true"></i>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <?php if (!empty($system['related_services'])): ?>
                        <div class="cpi-sidebar-box">
                            <h4 class="h6 text-uppercase text-primary mb-3">Related Consultancy Services</h4>
                            <ul class="cpi-sidebar-nav">
                                <?php foreach ($system['related_services'] as $rSlug):
                                    $rSvc = findBySlug($servicesList, $rSlug);
                                    if ($rSvc): ?>
                                        <li>
                                            <a href="service-details.php?slug=<?= e($rSvc['slug']) ?>">
                                                <span><?= e($rSvc['title']) ?></span>
                                                <i class="bi bi-arrow-right small"></i>
                                            </a>
                                        </li>
                                    <?php endif;
                                endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                </aside>
            </div>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require __DIR__ . '/includes/layout.php';
?>
