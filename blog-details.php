<?php
require_once __DIR__ . '/includes/data.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/services-data.php';
require_once __DIR__ . '/includes/systems-data.php';
require_once __DIR__ . '/includes/blogs-data.php';

$slug = $_GET['slug'] ?? '';
$article = findBySlug($blogsList, $slug);

if (!$article) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$pageTitle = $article['title'];
$pageDescription = $article['excerpt'];
$activePage = "blogs";
$ogType = "article";
$pageCanonicalPath = "blog-details.php?slug=" . urlencode($article['slug']);

// Article Structured Data (only when published; kept minimal for review)
$pageSchemaJson = json_encode([
    '@context' => 'https://schema.org',
    '@type'    => 'Article',
    'headline' => $article['title'],
    'description' => $article['excerpt'],
    'author'   => ['@type' => 'Organization', 'name' => $siteConfig['company_name']],
], JSON_UNESCAPED_SLASHES);

$bannerEyebrow = strtoupper($article['category']);
$bannerTitle   = $article['title'];
$bannerDesc    = $article['excerpt'];
$breadcrumbs   = [
    ['label' => 'Knowledge Centre', 'url' => 'blogs.php'],
    ['label' => $article['title'], 'url' => ''],
];

$relatedArticles = array_values(getRelatedItems($blogsList, $article['slug'], 3));

ob_start();
require __DIR__ . '/includes/page-banner.php';
?>

<section class="cpi-section">
    <div class="container-xxl">
        <div class="row g-5">
            <div class="col-lg-8">
                <?php if (($article['review_status'] ?? '') === 'pending_review'): ?>
                    <div class="alert alert-light border-start border-2 border-info small mb-4">
                        <strong>In Review:</strong> Technical article drafted for client review prior to formal publication.
                    </div>
                <?php endif; ?>

                <div class="d-flex flex-wrap align-items-center gap-3 small mb-4 pb-3 border-bottom">
                    <span class="cpi-form-badge"><?= e($article['category']) ?></span>
                    <span class="text-muted"><i class="bi bi-clock text-primary me-1" aria-hidden="true"></i><?= e($article['read_time']) ?></span>
                    <span class="text-muted"><i class="bi bi-calendar3 text-primary me-1" aria-hidden="true"></i><?= e($article['date']) ?></span>
                </div>

                <div class="cpi-svc-detail-media mb-4">
                    <img src="<?= e($article['image']) ?>" alt="<?= e($article['title']) ?>" width="1200" height="700">
                    <span class="cpi-svc-detail-badge"><?= e(strtoupper($article['category'])) ?></span>
                </div>

                <?php if (!empty($article['excerpt'])): ?>
                    <div class="cpi-svc-lead-box mb-4">
                        <p class="mb-0"><?= e($article['excerpt']) ?></p>
                    </div>
                <?php endif; ?>

                <?php if (count($article['sections']) > 1): ?>
                    <nav class="cpi-blog-toc mb-5" aria-label="Table of Contents">
                        <div class="cpi-blog-toc-head">
                            <i class="bi bi-list-nested" aria-hidden="true"></i>
                            <span>In This Technical Brief</span>
                        </div>
                        <ol class="cpi-blog-toc-list mb-0">
                            <?php foreach ($article['sections'] as $sIdx => $sec): ?>
                                <li>
                                    <a href="#<?= e($sec['id']) ?>">
                                        <span class="cpi-blog-toc-num"><?= sprintf('%02d', $sIdx + 1) ?></span>
                                        <span><?= e($sec['heading']) ?></span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    </nav>
                <?php endif; ?>

                <div class="cpi-blog-article-body">
                    <?php foreach ($article['sections'] as $sIdx => $sec): ?>
                        <section id="<?= e($sec['id']) ?>" class="cpi-blog-section-block mb-4 pb-4 border-bottom">
                            <span class="cpi-eyebrow-sm d-block mb-1">SECTION <?= sprintf('%02d', $sIdx + 1) ?></span>
                            <h2 class="h4 fw-bold mb-2"><?= e($sec['heading']) ?></h2>
                            <p class="mb-0"><?= e($sec['body']) ?></p>
                        </section>
                    <?php endforeach; ?>
                </div>

                <!-- Share Bar -->
                <div class="mt-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="fw-bold text-dark small">Share This Brief:</span>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="cpiCopyLinkBtn">
                            <i class="bi bi-link-45deg me-1" aria-hidden="true"></i>Copy Link
                        </button>
                    </div>
                    <a href="blogs.php" class="cpi-btn-link small">
                        <i class="bi bi-arrow-left" aria-hidden="true"></i>
                        <span>Back to Knowledge Centre</span>
                    </a>
                </div>

                <div class="cpi-svc-cta-banner mt-5 d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <span class="cpi-eyebrow-sm d-block mb-1">INDEPENDENT ADVISORY</span>
                        <h3 class="h5 text-white fw-bold mb-1">Need Project-Specific Waterproofing Guidance?</h3>
                        <p class="small text-white-50 mb-0">Consult CPI for design-stage reviews, material comparisons, or leakage diagnostics.</p>
                    </div>
                    <a href="contact.php#consultation-form" class="cpi-btn cpi-btn-accent">
                        <span>Book Consultation</span>
                        <span class="cpi-btn-arrow" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
                    </a>
                </div>
            </div>

            <div class="col-lg-4">
                <aside class="cpi-sidebar-sticky">
                    <div class="cpi-sidebar-box">
                        <h3 class="h5 fw-bold mb-3">Related Articles</h3>
                        <ul class="cpi-sidebar-nav">
                            <?php foreach ($relatedArticles as $rIdx => $rel): ?>
                                <li>
                                    <a href="blog-details.php?slug=<?= e($rel['slug']) ?>">
                                        <span class="d-inline-flex align-items-center gap-2">
                                            <span class="cpi-sidebar-num d-none"><?= sprintf('%02d', $rIdx + 1) ?></span>
                                            <span><?= e($rel['title']) ?></span>
                                        </span>
                                        <i class="bi bi-arrow-right small" aria-hidden="true"></i>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="cpi-sidebar-advice">
                        <span class="cpi-mega-tag">Technical Advisory</span>
                        <h4 class="h5 mt-2">Need Project-Specific Guidance?</h4>
                        <p class="small text-white-50 mb-4">Book a consultation with CPI for design review, system selection, or leakage investigation.</p>
                        <div class="d-grid gap-2">
                            <a href="<?= e(formatTelHref($siteConfig['phone_href'])) ?>" class="cpi-btn cpi-btn-accent justify-content-center">
                                <i class="bi bi-telephone" aria-hidden="true"></i>
                                <span>Call Now</span>
                            </a>
                            <a href="contact.php#consultation-form" class="cpi-btn cpi-btn-outline-light justify-content-center">
                                <span>Book Consultation</span>
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($relatedArticles)): ?>
    <section class="cpi-section cpi-section-light">
        <div class="container-xxl">
            <div class="row mb-4 align-items-end">
                <div class="col-lg-8">
                    <div class="cpi-eyebrow">
                        <span class="cpi-eyebrow-line" aria-hidden="true"></span>
                        <span>CONTINUE READING</span>
                    </div>
                    <h2 class="cpi-subheading mb-0">More From the Knowledge Centre</h2>
                </div>
                <div class="col-lg-4 text-lg-end mt-2 mt-lg-0">
                    <a href="blogs.php" class="cpi-btn-link">All Technical Articles <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                </div>
            </div>
            <div class="row g-4 align-items-stretch">
                <?php foreach ($relatedArticles as $rIdx => $rel): ?>
                    <div class="col-md-4">
                        <article class="cpi-blog-card">
                            <div class="cpi-blog-media">
                                <img src="<?= e($rel['image']) ?>" alt="<?= e($rel['title']) ?>" width="1200" height="700" loading="lazy">
                                <span class="cpi-blog-num">0<?= $rIdx + 1 ?></span>
                                <span class="cpi-blog-time"><i class="bi bi-clock me-1" aria-hidden="true"></i><?= e($rel['read_time']) ?></span>
                            </div>
                            <div class="cpi-blog-body">
                                <span class="cpi-blog-cat"><?= e($rel['category']) ?></span>
                                <h3 class="h5 fw-bold mb-3 flex-grow-1">
                                    <a href="blog-details.php?slug=<?= e($rel['slug']) ?>" class="text-decoration-none text-reset">
                                        <?= e($rel['title']) ?>
                                    </a>
                                </h3>
                                <a href="blog-details.php?slug=<?= e($rel['slug']) ?>" class="cpi-service-cta mt-auto">
                                    <span>Read Technical Brief</span>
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
