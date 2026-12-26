<?php
require_once __DIR__ . '/includes/data.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/services-data.php';
require_once __DIR__ . '/includes/systems-data.php';
require_once __DIR__ . '/includes/projects-data.php';

$slug = $_GET['slug'] ?? '';
$project = findBySlug($projectsList, $slug);

if (!$project) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$pageTitle = $project['title'];
$pageDescription = $project['title'] . ' — ' . $project['location'] . ' (' . $project['category_label'] . ') project case study.';
$activePage = "projects";
$pageCanonicalPath = "project-details.php?slug=" . urlencode($project['slug']);

$bannerEyebrow = "PROJECT CASE STUDY // " . strtoupper($project['category_label']);
$bannerTitle   = $project['title'];
$bannerDesc    = $project['location'] . ' — ' . $project['technical_focus'];
$breadcrumbs   = [
    ['label' => 'Projects', 'url' => 'projects.php'],
    ['label' => $project['title'], 'url' => ''],
];

$relatedProjects = array_values(getRelatedItems($projectsList, $project['slug'], 3));

ob_start();
require __DIR__ . '/includes/page-banner.php';
?>

<section class="cpi-section">
    <div class="container-xxl">
        <?php if ($project['approval_status'] !== 'approved'): ?>
            <div class="alert alert-warning border-start border-4 border-warning mb-4">
                <strong>Draft Case Study (Pending Client Approval):</strong> This project is listed from the project brief. Specific scope, CPI's exact role, technical challenge, and verified outcomes are intentionally withheld until formally approved and supplied by the client.
            </div>
        <?php endif; ?>

        <div class="row g-5">
            <div class="col-lg-8">
                <div class="cpi-svc-detail-media mb-4">
                    <img src="<?= e($project['image']) ?>" alt="<?= e($project['title']) ?>" width="1200" height="800">
                    <span class="cpi-svc-detail-badge"><?= e(strtoupper($project['category_label'])) ?> // CASE STUDY</span>
                </div>

                <div class="cpi-svc-lead-box mb-4">
                    <div class="d-flex flex-wrap align-items-center gap-3 small text-primary fw-bold mb-1">
                        <span><i class="bi bi-geo-alt me-1" aria-hidden="true"></i><?= e($project['location']) ?></span>
                    </div>
                    <p class="mb-0"><?= e($project['technical_focus']) ?></p>
                </div>

                <?php if (!empty($project['overview'])): ?>
                    <div class="mb-4">
                        <div class="cpi-eyebrow">
                            <span class="cpi-eyebrow-line" aria-hidden="true"></span>
                            <span>PROJECT OVERVIEW</span>
                        </div>
                        <h2 class="cpi-subheading mb-3">Scope &amp; Structural Context</h2>
                        <p class="mb-0"><?= e($project['overview']) ?></p>
                    </div>
                <?php endif; ?>

                <?php if (!empty($project['cpi_role'])): ?>
                    <div class="cpi-svc-benefit-item mb-4">
                        <i class="bi bi-person-badge" aria-hidden="true"></i>
                        <div>
                            <strong class="d-block text-dark mb-1">CPI's Role &amp; Mandate</strong>
                            <span><?= e($project['cpi_role']) ?></span>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($project['challenge']) || !empty($project['investigation'])): ?>
                    <div class="row g-4 mb-4">
                        <?php if (!empty($project['challenge'])): ?>
                            <div class="<?= !empty($project['investigation']) ? 'col-md-6' : 'col-12' ?>">
                                <div class="cpi-svc-compare-card is-challenges h-100">
                                    <div class="cpi-svc-compare-head">
                                        <span class="cpi-svc-compare-icon" aria-hidden="true"><i class="bi bi-exclamation-diamond"></i></span>
                                        <h3 class="h5 fw-bold mb-0">Technical Challenge</h3>
                                    </div>
                                    <div class="p-3 p-md-4 small text-secondary" style="line-height: 1.6;">
                                        <?= e($project['challenge']) ?>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($project['investigation'])): ?>
                            <div class="<?= !empty($project['challenge']) ? 'col-md-6' : 'col-12' ?>">
                                <div class="cpi-svc-compare-card is-scope h-100">
                                    <div class="cpi-svc-compare-head">
                                        <span class="cpi-svc-compare-icon" aria-hidden="true"><i class="bi bi-search"></i></span>
                                        <h3 class="h5 fw-bold mb-0">Investigation</h3>
                                    </div>
                                    <div class="p-3 p-md-4 small text-secondary" style="line-height: 1.6;">
                                        <?= e($project['investigation']) ?>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($project['recommended_system'])): ?>
                    <div class="cpi-svc-step-card mb-4">
                        <span class="cpi-svc-step-num">RECOMMENDED SYSTEM</span>
                        <p class="mb-0 small"><?= e($project['recommended_system']) ?></p>
                    </div>
                <?php endif; ?>

                <?php if (!empty($project['technical_approach'])): ?>
                    <div class="cpi-svc-step-card mb-4">
                        <span class="cpi-svc-step-num">TECHNICAL APPROACH</span>
                        <p class="mb-0 small"><?= e($project['technical_approach']) ?></p>
                    </div>
                <?php endif; ?>

                <?php if (!empty($project['outcome'])): ?>
                    <div class="cpi-svc-benefit-item mb-4">
                        <i class="bi bi-award" aria-hidden="true"></i>
                        <div>
                            <strong class="d-block text-dark mb-1">Verified Project Outcome</strong>
                            <span><?= e($project['outcome']) ?></span>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($project['videos'])): ?>
                    <div class="mt-5 mb-4">
                        <div class="cpi-eyebrow">
                            <span class="cpi-eyebrow-line" aria-hidden="true"></span>
                            <span>SITE DOCUMENTATION</span>
                        </div>
                        <h3 class="h4 fw-bold mb-3">Project Videos &amp; Field Footage</h3>
                        <div class="row g-3">
                            <?php foreach ($project['videos'] as $vIdx => $vidPath): ?>
                                <div class="col-6 col-md-4">
                                    <div class="cpi-proj-video-card h-100">
                                        <div class="cpi-proj-video-wrap">
                                            <video controls playsinline preload="metadata" class="w-100">
                                                <source src="<?= e($vidPath) ?>">
                                                Your browser does not support HTML5 video playback.
                                            </video>
                                        </div>
                                        <div class="cpi-proj-video-caption">
                                            <span class="cpi-proj-video-tag">CLIP <?= sprintf('%02d', $vIdx + 1) ?></span>
                                            <span><?= e(ucwords(str_replace(['-', '_'], ' ', pathinfo($vidPath, PATHINFO_FILENAME)))) ?></span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($project['gallery'])): ?>
                    <div class="mt-5 mb-4">
                        <div class="cpi-eyebrow">
                            <span class="cpi-eyebrow-line" aria-hidden="true"></span>
                            <span>PHOTOGRAPHIC RECORD</span>
                        </div>
                        <h3 class="h4 fw-bold mb-3">Project Gallery (<?= count($project['gallery']) ?> Photos)</h3>
                        <div class="row g-3">
                            <?php foreach ($project['gallery'] as $gIdx => $img): ?>
                                <div class="col-6 col-md-4">
                                    <a href="<?= e($img) ?>" class="glightbox cpi-proj-gallery-item" data-gallery="project-gallery">
                                        <img src="<?= e($img) ?>" alt="<?= e($project['title']) ?> site photo <?= $gIdx + 1 ?>" loading="lazy">
                                        <span class="cpi-proj-gallery-zoom" aria-hidden="true"><i class="bi bi-arrows-fullscreen"></i></span>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="cpi-svc-cta-banner mt-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <span class="cpi-eyebrow-sm d-block mb-1">PROJECT ADVISORY</span>
                        <h3 class="h5 text-white fw-bold mb-1">Planning a Similar Structure or Rehabilitation?</h3>
                        <p class="small text-white-50 mb-0">Consult CPI for independent specifications, diagnostics, and quality supervision.</p>
                    </div>
                    <a href="contact.php#consultation-form" class="cpi-btn cpi-btn-accent">
                        <span>Discuss Your Project</span>
                        <span class="cpi-btn-arrow" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
                    </a>
                </div>
            </div>

            <div class="col-lg-4">
                <aside class="cpi-sidebar-sticky">
                    <div class="cpi-sidebar-box">
                        <h3 class="h5 fw-bold mb-3">Project Information</h3>
                        <dl class="cpi-ind-spec-list mb-0">
                            <div class="cpi-ind-spec-item">
                                <dt>Project</dt>
                                <dd class="fw-semibold"><?= e($project['title']) ?></dd>
                            </div>
                            <div class="cpi-ind-spec-item">
                                <dt>Location</dt>
                                <dd><?= e($project['location']) ?></dd>
                            </div>
                            <div class="cpi-ind-spec-item">
                                <dt>Industry</dt>
                                <dd><?= e($project['category_label']) ?></dd>
                            </div>
                            <div class="cpi-ind-spec-item">
                                <dt>Status</dt>
                                <dd><?= $project['approval_status'] === 'approved' ? 'Approved Case Study' : 'Draft — Pending Approval' ?></dd>
                            </div>
                        </dl>
                    </div>

                    <div class="cpi-sidebar-advice">
                        <span class="cpi-mega-tag">Consultancy Enquiry</span>
                        <h4 class="h5 mt-2">Have a Similar Structure?</h4>
                        <p class="small text-white-50 mb-4">Discuss your project requirements with our technical team.</p>
                        <div class="d-grid gap-2">
                            <a href="<?= e(formatTelHref($siteConfig['phone_href'])) ?>" class="cpi-btn cpi-btn-accent justify-content-center">
                                <i class="bi bi-telephone" aria-hidden="true"></i>
                                <span>Call Now</span>
                            </a>
                            <a href="contact.php#consultation-form" class="cpi-btn cpi-btn-outline-light justify-content-center">
                                <span>Request Consultation</span>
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
                    <span>PORTFOLIO</span>
                </div>
                <h2 class="cpi-subheading mb-0">Related Projects</h2>
            </div>
            <div class="col-lg-4 text-lg-end mt-2 mt-lg-0">
                <a href="projects.php" class="cpi-btn-link">View All Projects <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>
        </div>
        <div class="row g-4 cpi-projects-grid">
            <?php foreach ($relatedProjects as $rIdx => $rel): ?>
                <div class="col-md-4">
                    <article class="cpi-project-card cpi-proj-page-card h-100 d-flex flex-column">
                        <div class="cpi-project-media">
                            <img src="<?= e($rel['image']) ?>" alt="<?= e($rel['title']) ?>" width="1200" height="800" loading="lazy">
                            <span class="cpi-project-badge"><?= e($rel['category_label']) ?></span>
                            <span class="cpi-proj-num-tag"><?= sprintf('%02d', $rIdx + 1) ?></span>
                        </div>
                        <div class="cpi-project-body flex-grow-1 d-flex flex-column">
                            <div class="cpi-project-loc"><i class="bi bi-geo-alt me-1" aria-hidden="true"></i><?= e($rel['location']) ?></div>
                            <h3 class="h5 fw-bold mb-2">
                                <a href="project-details.php?slug=<?= e($rel['slug']) ?>" class="text-decoration-none text-reset">
                                    <?= e($rel['title']) ?>
                                </a>
                            </h3>
                            <p class="small flex-grow-1 mb-3"><?= e($rel['technical_focus']) ?></p>
                            <a href="project-details.php?slug=<?= e($rel['slug']) ?>" class="cpi-service-cta mt-auto">
                                <span>View Case Study</span>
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
