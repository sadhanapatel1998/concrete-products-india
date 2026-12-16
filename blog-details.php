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

$relatedArticles = getRelatedItems($blogsList, $article['slug'], 3);

ob_start();
require __DIR__ . '/includes/page-banner.php';
?>

<section class="cpi-section">
    <div class="container-xxl">
        <div class="row g-5">
            <div class="col-lg-8">
                <?php if (($article['review_status'] ?? '') === 'pending_review'): ?>
                    <div class="alert alert-light border-start border-4 border-info small mb-4">
                        <strong>In Review:</strong> Technical article drafted for client review prior to formal publication.
                    </div>
                <?php endif; ?>

                <div class="d-flex flex-wrap gap-3 text-muted small mb-4 pb-3 border-bottom">
                    <span><i class="bi bi-folder2 me-1"></i><?= e($article['category']) ?></span>
                    <span><i class="bi bi-clock me-1"></i><?= e($article['read_time']) ?></span>
                    <span><i class="bi bi-calendar3 me-1"></i><?= e($article['date']) ?></span>
                </div>

                <div class="mb-4 rounded-2 overflow-hidden border">
                    <img src="<?= e($article['image']) ?>" alt="<?= e($article['title']) ?>" class="w-100" width="1200" height="700">
                </div>

                <?php if (count($article['sections']) > 1): ?>
                    <nav class="p-4 bg-light border rounded-2 mb-4" aria-label="Table of Contents">
                        <strong class="d-block text-dark mb-2">In This Article</strong>
                        <ol class="mb-0 small">
                            <?php foreach ($article['sections'] as $sec): ?>
                                <li class="mb-1"><a href="#<?= e($sec['id']) ?>"><?= e($sec['heading']) ?></a></li>
                            <?php endforeach; ?>
                        </ol>
                    </nav>
                <?php endif; ?>

                <?php foreach ($article['sections'] as $sec): ?>
                    <section id="<?= e($sec['id']) ?>" class="mb-4">
                        <h2 class="h4 mb-2"><?= e($sec['heading']) ?></h2>
                        <p><?= e($sec['body']) ?></p>
                    </section>
                <?php endforeach; ?>

                <!-- Share Bar -->
                <div class="mt-5 pt-4 border-top d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <span class="fw-bold text-dark small">Share This Article:</span>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="cpiCopyLinkBtn">
                            <i class="bi bi-link-45deg me-1"></i>Copy Link
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <aside class="cpi-sidebar-sticky">
                    <div class="cpi-sidebar-box">
                        <h3 class="h5 mb-3">Related Articles</h3>
                        <ul class="cpi-sidebar-nav">
                            <?php foreach ($relatedArticles as $rel): ?>
                                <li>
                                    <a href="blog-details.php?slug=<?= e($rel['slug']) ?>">
                                        <span><?= e($rel['title']) ?></span>
                                        <i class="bi bi-arrow-right small"></i>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="cpi-sidebar-advice">
                        <span class="cpi-mega-tag">Technical Advisory</span>
                        <h4 class="h5 mt-2">Need Project-Specific Guidance?</h4>
                        <p class="small text-white-50 mb-3">Book a consultation with CPI for design review, system selection, or leakage investigation.</p>
                        <a href="contact.php#consultation-form" class="cpi-btn cpi-btn-accent w-100 justify-content-center">Book Consultation</a>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require __DIR__ . '/includes/layout.php';
?>
