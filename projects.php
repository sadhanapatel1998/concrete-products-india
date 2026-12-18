<?php
$pageTitle = "Projects & Case Studies";
$pageDescription = "Landmark government, institutional, commercial, and residential waterproofing consultancy case studies across India—including Delhi High Court, Raj Bhawan Patna, Rashtrapati Bhawan, GGSIPU, Delhi Secretariat, and Signature Global.";
$pageKeywords = "Government project waterproofing consultant, Basement waterproofing consultant, Roof waterproofing consultancy, Waterproofing project consultant, Waterproofing failure analysis, Waterproofing consultant in Delhi NCR";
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

<?php
// Compute category counts dynamically for filter badges
$catCounts = ['all' => count($projectsList)];
foreach ($projectsList as $p) {
    $c = $p['category'];
    $catCounts[$c] = ($catCounts[$c] ?? 0) + 1;
}
?>

<section class="cpi-section cpi-section-light">
    <div class="container-xxl">
        <div class="row mb-4 align-items-end">
            <div class="col-lg-7">
                <div class="cpi-eyebrow">
                    <span class="cpi-eyebrow-line" aria-hidden="true"></span>
                    <span>PORTFOLIO &amp; CASE STUDIES</span>
                </div>
                <h2 class="cpi-section-title mb-2">Documented Consultancy Portfolio</h2>
                <p class="mb-0 text-muted">Waterproofing consultancy, specification design, BOQ preparation, and supervision assignments across government, institutional, and private developments.</p>
            </div>
            <div class="col-lg-5 text-lg-end mt-3 mt-lg-0">
                <span class="cpi-proj-total-pill">
                    <i class="bi bi-building-check me-1" aria-hidden="true"></i>
                    <?= count($projectsList) ?> Case Studies &bull; <?= count($govtBoqPortfolio) ?> Govt/PSU BOQs
                </span>
            </div>
        </div>

        <!-- Category Filters -->
        <div class="cpi-proj-filter-bar mb-4" id="cpiProjectFilters" role="group" aria-label="Filter projects by category">
            <?php foreach ($projectCategories as $catKey => $catLabel): ?>
                <button type="button"
                        class="cpi-proj-filter-btn <?= $catKey === 'all' ? 'is-active' : '' ?>"
                        data-filter="<?= e($catKey) ?>">
                    <span><?= e($catLabel) ?></span>
                    <span class="cpi-proj-filter-count"><?= (int)($catCounts[$catKey] ?? 0) ?></span>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="row g-4 cpi-projects-grid" id="cpiProjectsGrid">
            <?php foreach ($projectsList as $pIdx => $proj): ?>
                <div class="col-md-6 col-lg-4 cpi-project-col" data-category="<?= e($proj['category']) ?>">
                    <article class="cpi-project-card cpi-proj-page-card h-100 d-flex flex-column">
                        <div class="cpi-project-media">
                            <img src="<?= e($proj['image']) ?>" alt="<?= e($proj['title']) ?>" width="1200" height="800" loading="lazy">
                            <span class="cpi-project-badge"><?= e($proj['category_label']) ?></span>
                            <span class="cpi-proj-num-tag"><?= sprintf('%02d', $pIdx + 1) ?></span>
                            <?php if ($proj['approval_status'] !== 'approved'): ?>
                                <span class="cpi-project-draft-tag">Draft — Pending Approval</span>
                            <?php endif; ?>
                        </div>
                        <div class="cpi-project-body flex-grow-1 d-flex flex-column">
                            <div class="cpi-project-loc"><i class="bi bi-geo-alt me-1" aria-hidden="true"></i><?= e($proj['location']) ?></div>
                            <h3 class="h5 fw-bold mb-2">
                                <a href="project-details.php?slug=<?= e($proj['slug']) ?>" class="text-decoration-none text-reset">
                                    <?= e($proj['title']) ?>
                                </a>
                            </h3>
                            <p class="small flex-grow-1 mb-3"><?= e($proj['technical_focus']) ?></p>
                            <a href="project-details.php?slug=<?= e($proj['slug']) ?>" class="cpi-service-cta mt-auto">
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

<!-- 20-Project Prestigious Government & Institutional Specification/BOQ Portfolio -->
<section class="cpi-section">
    <div class="container-xxl">
        <div class="row mb-4 align-items-end">
            <div class="col-lg-8">
                <div class="cpi-eyebrow">
                    <span class="cpi-eyebrow-line" aria-hidden="true"></span>
                    <span>SPECIFICATION &amp; BOQ ADVISORY</span>
                </div>
                <h2 class="cpi-section-title mb-2">Prestigious Government &amp; Institutional Projects</h2>
                <p class="mb-0 text-muted">Projects where Mr. R. Pankaj Mathur acted as Waterproofing Consultant in finalising technical specifications and BOQs.</p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <span class="cpi-form-badge"><?= count($govtBoqPortfolio) ?> VERIFIED ASSIGNMENTS</span>
            </div>
        </div>

        <div class="cpi-gov-table-wrap table-responsive">
            <table class="table cpi-gov-table align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col" style="width: 82px;">Sr. No.</th>
                        <th scope="col">Project Name</th>
                        <th scope="col">Type of Waterproofing / Scope</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($govtBoqPortfolio as $row): ?>
                        <tr>
                            <td><span class="cpi-gov-sr"><?= sprintf('%02d', (int)$row['sr']) ?></span></td>
                            <td class="fw-bold text-dark"><?= e($row['project']) ?></td>
                            <td class="text-secondary"><?= e($row['scope']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="cpi-svc-cta-banner mt-5 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="cpi-eyebrow-sm d-block mb-1">PROJECT CONSULTANCY</span>
                <h3 class="h4 text-white fw-bold mb-1">Need Independent Specifications or Leakage Diagnostics?</h3>
                <p class="small text-white-50 mb-0">Partner with CPI for vendor-neutral waterproofing design, BOQ review, and site quality supervision.</p>
            </div>
            <a href="contact.php#consultation-form" class="cpi-btn cpi-btn-accent">
                <span>Discuss Your Project</span>
                <span class="cpi-btn-arrow" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
            </a>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require __DIR__ . '/includes/layout.php';
?>
