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

$relatedProjects = getRelatedItems($projectsList, $project['slug'], 3);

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
                <div class="mb-4 rounded-2 overflow-hidden border">
                    <img src="<?= e($project['image']) ?>" alt="<?= e($project['title']) ?>" class="w-100" width="1200" height="800">
                </div>

                <?php if (!empty($project['overview'])): ?>
                    <h2 class="cpi-subheading mb-3">Project Overview</h2>
                    <p><?= e($project['overview']) ?></p>
                <?php endif; ?>

                <?php if (!empty($project['cpi_role'])): ?>
                    <h3 class="h4 mt-4 mb-2">CPI's Role</h3>
                    <p><?= e($project['cpi_role']) ?></p>
                <?php endif; ?>

                <?php if (!empty($project['challenge'])): ?>
                    <h3 class="h4 mt-4 mb-2">Technical Challenge</h3>
                    <p><?= e($project['challenge']) ?></p>
                <?php endif; ?>

                <?php if (!empty($project['investigation'])): ?>
                    <h3 class="h4 mt-4 mb-2">Investigation</h3>
                    <p><?= e($project['investigation']) ?></p>
                <?php endif; ?>

                <?php if (!empty($project['recommended_system'])): ?>
                    <h3 class="h4 mt-4 mb-2">Recommended System</h3>
                    <p><?= e($project['recommended_system']) ?></p>
                <?php endif; ?>

                <?php if (!empty($project['technical_approach'])): ?>
                    <h3 class="h4 mt-4 mb-2">Technical Approach</h3>
                    <p><?= e($project['technical_approach']) ?></p>
                <?php endif; ?>

                <?php if (!empty($project['outcome'])): ?>
                    <h3 class="h4 mt-4 mb-2">Verified Project Outcome</h3>
                    <p><?= e($project['outcome']) ?></p>
                <?php endif; ?>

                <?php if (!empty($project['gallery'])): ?>
                    <h3 class="h4 mt-5 mb-3">Project Gallery</h3>
                    <div class="row g-3">
                        <?php foreach ($project['gallery'] as $img): ?>
                            <div class="col-sm-6 col-md-4">
                                <a href="<?= e($img) ?>" class="glightbox d-block border rounded-2 overflow-hidden" data-gallery="project-gallery">
                                    <img src="<?= e($img) ?>" alt="<?= e($project['title']) ?> photo" class="w-100">
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="col-lg-4">
                <aside class="cpi-sidebar-sticky">
                    <div class="cpi-sidebar-box">
                        <h3 class="h5 mb-3">Project Information</h3>
                        <dl class="row mb-0 small">
                            <dt class="col-4 text-muted">Project</dt>
                            <dd class="col-8 fw-semibold text-dark"><?= e($project['title']) ?></dd>
                            <dt class="col-4 text-muted">Location</dt>
                            <dd class="col-8"><?= e($project['location']) ?></dd>
                            <dt class="col-4 text-muted">Industry</dt>
                            <dd class="col-8"><?= e($project['category_label']) ?></dd>
                            <dt class="col-4 text-muted">Status</dt>
                            <dd class="col-8"><?= $project['approval_status'] === 'approved' ? 'Approved Case Study' : 'Draft — Pending Approval' ?></dd>
                        </dl>
                    </div>

                    <div class="cpi-sidebar-advice">
                        <span class="cpi-mega-tag">Consultancy Enquiry</span>
                        <h4 class="h5 mt-2">Have a Similar Structure?</h4>
                        <p class="small text-white-50 mb-3">Discuss your project requirements with our technical team.</p>
                        <a href="contact.php#consultation-form" class="cpi-btn cpi-btn-accent w-100 justify-content-center">Request Consultation</a>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</section>

<section class="cpi-section cpi-section-light">
    <div class="container-xxl">
        <h2 class="cpi-subheading mb-4">Related Projects</h2>
        <div class="row g-4">
            <?php foreach ($relatedProjects as $rel): ?>
                <div class="col-md-4">
                    <div class="cpi-project-card h-100">
                        <div class="cpi-project-body">
                            <div class="cpi-project-loc"><?= e($rel['location']) ?></div>
                            <h3 class="h5"><?= e($rel['title']) ?></h3>
                            <a href="project-details.php?slug=<?= e($rel['slug']) ?>" class="cpi-btn-link">View Case Study <i class="bi bi-arrow-right"></i></a>
                        </div>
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
