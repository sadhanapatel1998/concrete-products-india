<?php
$pageTitle = "Knowledge Centre";
$pageDescription = "Technical articles and engineering guides on waterproofing consultancy, basement waterproofing, PU vs cementitious systems, and failure diagnostics.";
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

<section class="cpi-section">
    <div class="container-xxl">
        <div class="alert alert-light border-start border-4 border-info small mb-4">
            <strong>Editorial Review Status:</strong> Newly drafted technical articles carry <em>Review</em> status until final approval by <?= e($siteConfig['founder_name']) ?>.
        </div>

        <!-- Search & Category Filter -->
        <div class="row g-3 align-items-center mb-4">
            <div class="col-lg-5">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search" aria-hidden="true"></i></span>
                    <input type="search" id="cpiBlogSearch" class="form-control cpi-input" placeholder="Search technical articles..." aria-label="Search technical articles">
                </div>
            </div>
            <div class="col-lg-7">
                <div class="d-flex flex-wrap gap-2" id="cpiBlogFilters">
                    <?php foreach ($blogCategories as $idx => $cat): ?>
                        <button type="button"
                                class="cpi-hotspot-pill <?= $idx === 0 ? 'is-active' : '' ?>"
                                data-blog-cat="<?= e($cat) ?>">
                            <?= e($cat) ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="row g-4" id="cpiBlogsGrid">
            <?php foreach ($blogsList as $post): ?>
                <div class="col-md-6 col-lg-4 cpi-blog-col"
                     data-category="<?= e($post['category']) ?>"
                     data-search="<?= e(strtolower($post['title'] . ' ' . $post['excerpt'] . ' ' . $post['category'])) ?>">
                    <article class="cpi-blog-card">
                        <div class="cpi-blog-media">
                            <img src="<?= e($post['image']) ?>" alt="<?= e($post['title']) ?>" width="1200" height="700" loading="lazy">
                        </div>
                        <div class="cpi-blog-body">
                            <span class="cpi-blog-cat"><?= e($post['category']) ?></span>
                            <h2 class="h5 mb-2"><?= e($post['title']) ?></h2>
                            <p class="small flex-grow-1"><?= e($post['excerpt']) ?></p>
                            <div class="d-flex justify-content-between align-items-center pt-2 border-top small">
                                <span class="text-muted"><?= e($post['read_time']) ?></span>
                                <a href="blog-details.php?slug=<?= e($post['slug']) ?>" class="cpi-btn-link">Read Article <i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
        <p id="cpiBlogEmpty" class="text-center text-muted py-5 d-none">No matching articles found. Try clearing your search or category filter.</p>
    </div>
</section>

<?php
$content = ob_get_clean();
require __DIR__ . '/includes/layout.php';
?>
