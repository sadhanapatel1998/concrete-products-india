<?php
$pageTitle = "Knowledge Centre — Waterproofing Guides";
$pageDescription = "Technical articles on selecting a waterproofing consultant, basement waterproofing mistakes, PU vs cementitious waterproofing, government project specifications, and leakage root-cause analysis.";
$pageKeywords = "Waterproofing consultant in India, Basement waterproofing consultant, PU vs cementitious waterproofing, Waterproofing failure analysis, Roof waterproofing consultancy, Waterproofing consultancy for builders";
$activePage = "blogs";
$pageCanonicalPath = "blogs.php";

require_once __DIR__ . '/includes/data.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/services-data.php';
require_once __DIR__ . '/includes/systems-data.php';
require_once __DIR__ . '/includes/blogs-data.php';

$bannerEyebrow = "KNOWLEDGE CENTRE";
$bannerTitle   = "Technical Articles & Engineering Guidance";
$bannerDesc    = "Practical insights for developers, architects, engineers, and facility teams on waterproofing design, specifications, and failure prevention.";
$breadcrumbs   = [['label' => 'Knowledge Centre', 'url' => '']];

ob_start();
require __DIR__ . '/includes/page-banner.php';
?>

<?php
$featuredSixBlogs = array_slice($blogsList, 0, 6);
$visibleCategories = ['All'];
foreach ($featuredSixBlogs as $bPost) {
    if (!in_array($bPost['category'], $visibleCategories, true)) {
        $visibleCategories[] = $bPost['category'];
    }
}
?>

<section class="cpi-section cpi-section-light">
    <div class="container-xxl">
        <div class="row mb-4 align-items-end">
            <div class="col-lg-8">
                <div class="cpi-eyebrow">
                    <span class="cpi-eyebrow-line" aria-hidden="true"></span>
                    <span>KNOWLEDGE CENTRE</span>
                </div>
                <h2 class="cpi-section-title mb-2">Technical Briefs &amp; Consultancy Insights</h2>
                <p class="mb-0 text-muted">Engineering guidance on waterproofing system selection, government specifications, basement protection, and failure diagnostics. Newly drafted articles carry <em>Review</em> status until final sign-off by <?= e($siteConfig['founder_name']) ?>.</p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <span class="cpi-proj-total-pill">
                    <i class="bi bi-journal-text me-1" aria-hidden="true"></i>
                    <?= count($featuredSixBlogs) ?> Technical Articles
                </span>
            </div>
        </div>

        <!-- Search & Category Filter -->
        <div class="cpi-proj-filter-bar cpi-blog-toolbar mb-4">
            <div class="cpi-blog-search-wrap">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-primary" aria-hidden="true"></i></span>
                    <input type="search" id="cpiBlogSearch" class="form-control cpi-input border-start-0" placeholder="Search technical articles..." aria-label="Search technical articles">
                </div>
            </div>
            <div class="cpi-filter-scroll-row" id="cpiBlogFilters">
                <?php foreach ($visibleCategories as $idx => $cat): ?>
                    <button type="button"
                            class="cpi-proj-filter-btn <?= $idx === 0 ? 'is-active' : '' ?>"
                            data-blog-cat="<?= e($cat) ?>">
                        <span><?= e($cat) ?></span>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="row g-4 align-items-stretch" id="cpiBlogsGrid">
            <?php foreach ($featuredSixBlogs as $idx => $post): ?>
                <div class="col-md-6 col-lg-4 cpi-blog-col"
                     data-category="<?= e($post['category']) ?>"
                     data-search="<?= e(strtolower($post['title'] . ' ' . $post['excerpt'] . ' ' . $post['category'])) ?>">
                    <article class="cpi-blog-card">
                        <div class="cpi-blog-media">
                            <img src="<?= e($post['image']) ?>" alt="<?= e($post['title']) ?>" width="1200" height="700" loading="lazy">
                            <span class="cpi-blog-num">0<?= $idx + 1 ?></span>
                            <span class="cpi-blog-time"><i class="bi bi-clock me-1" aria-hidden="true"></i><?= e($post['read_time']) ?></span>
                        </div>
                        <div class="cpi-blog-body">
                            <span class="cpi-blog-cat"><?= e($post['category']) ?></span>
                            <h2 class="h5 fw-bold mb-2">
                                <a href="blog-details.php?slug=<?= e($post['slug']) ?>" class="text-decoration-none text-reset">
                                    <?= e($post['title']) ?>
                                </a>
                            </h2>
                            <p class="small flex-grow-1 mb-3"><?= e($post['excerpt']) ?></p>
                            <a href="blog-details.php?slug=<?= e($post['slug']) ?>" class="cpi-service-cta mt-auto">
                                <span>Read Technical Brief</span>
                                <span class="cpi-service-cta-arrow" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
                            </a>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
        <p id="cpiBlogEmpty" class="text-center text-muted py-5 d-none">No matching articles found. Try clearing your search or category filter.</p>

        <div class="cpi-svc-cta-banner mt-5 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="cpi-eyebrow-sm d-block mb-1">TECHNICAL ADVISORY</span>
                <h3 class="h4 text-white fw-bold mb-1">Need Specific Guidance on a Waterproofing Challenge?</h3>
                <p class="small text-white-50 mb-0">Consult CPI for independent specification reviews, material comparisons, or leakage diagnostics.</p>
            </div>
            <a href="contact.php#consultation-form" class="cpi-btn cpi-btn-accent">
                <span>Book a Consultation</span>
                <span class="cpi-btn-arrow" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
            </a>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require __DIR__ . '/includes/layout.php';
?>
