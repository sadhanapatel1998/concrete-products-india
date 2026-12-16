<?php
$pageTitle = "Projects & Case Studies";
$pageDescription = "Selected landmark projects and case studies referenced by Concrete Products India across government, institutional, commercial, and residential sectors.";
$activePage = "projects";
$pageCanonicalPath = "projects.php";

require_once __DIR__ . '/includes/data.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/services-data.php';
require_once __DIR__ . '/includes/systems-data.php';
require_once __DIR__ . '/includes/projects-data.php';

$bannerEyebrow = "PORTFOLIO & CASE STUDIES";
$bannerTitle   = "Projects & Engineering References";
$bannerDesc    = "Explore project references across government, institutional, residential, and commercial developments.";
$breadcrumbs   = [['label' => 'Projects', 'url' => '']];

ob_start();
require __DIR__ . '/includes/page-banner.php';
?>

<section class="cpi-section">
    <div class="container-xxl">
        <div class="alert alert-light border-start border-4 border-info small mb-4">
            <strong>Case Study Verification Status:</strong> Projects listed below are referenced from the supplied brief and remain in <em>Draft — Pending Approval</em> status until CPI's exact role, scope, and approved project photography are confirmed by the client.
        </div>

        <!-- Category Filters -->
        <div class="d-flex flex-wrap gap-2 mb-4" id="cpiProjectFilters" role="group" aria-label="Filter projects by category">
            <?php foreach ($projectCategories as $catKey => $catLabel): ?>
                <button type="button"
                        class="cpi-hotspot-pill <?= $catKey === 'all' ? 'is-active' : '' ?>"
                        data-filter="<?= e($catKey) ?>">
                    <?= e($catLabel) ?>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="row g-4" id="cpiProjectsGrid">
            <?php foreach ($projectsList as $proj): ?>
                <div class="col-md-6 col-lg-4 cpi-project-col" data-category="<?= e($proj['category']) ?>">
                    <article class="cpi-project-card h-100 d-flex flex-column">
                        <div class="cpi-project-media">
                            <img src="<?= e($proj['image']) ?>" alt="<?= e($proj['title']) ?>" width="1200" height="800" loading="lazy">
                            <span class="cpi-project-badge"><?= e($proj['category_label']) ?></span>
                            <?php if ($proj['approval_status'] !== 'approved'): ?>
                                <span class="cpi-project-draft-tag">Draft — Pending Approval</span>
                            <?php endif; ?>
                        </div>
                        <div class="cpi-project-body flex-grow-1 d-flex flex-column">
                            <div class="cpi-project-loc"><i class="bi bi-geo-alt me-1" aria-hidden="true"></i><?= e($proj['location']) ?></div>
                            <h2 class="h5 mb-2"><?= e($proj['title']) ?></h2>
                            <p class="small flex-grow-1"><?= e($proj['technical_focus']) ?></p>
                            <a href="project-details.php?slug=<?= e($proj['slug']) ?>" class="cpi-btn-link">
                                <span>View Case Study</span>
                                <i class="bi bi-arrow-right" aria-hidden="true"></i>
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
