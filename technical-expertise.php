<?php
$pageTitle = "Technical Expertise & Waterproofing Systems";
$pageDescription = "Educational technical overview of 9 waterproofing system families advised by Concrete Products India: PU, acrylic, cementitious, sheet membranes, crystalline, and grouting.";
$activePage = "expertise";
$pageCanonicalPath = "technical-expertise.php";

require_once __DIR__ . '/includes/data.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/services-data.php';
require_once __DIR__ . '/includes/systems-data.php';

$bannerEyebrow = "TECHNICAL EXPERTISE";
$bannerTitle   = "Waterproofing Systems & Engineering Technologies";
$bannerDesc    = "Unbiased technical profiles covering performance characteristics, suitable structural zones, limitations, and quality assessment criteria.";
$breadcrumbs   = [['label' => 'Technical Expertise', 'url' => '']];

ob_start();
require __DIR__ . '/includes/page-banner.php';
?>

<section class="cpi-section">
    <div class="container-xxl">
        <div class="row g-4">
            <?php foreach ($systemsList as $sys): ?>
                <div class="col-md-6 col-lg-4">
                    <article class="cpi-service-card">
                        <div class="cpi-service-media">
                            <img src="<?= e($sys['image']) ?>" alt="<?= e($sys['title']) ?>" width="800" height="600" loading="lazy">
                            <span class="cpi-service-num"><?= e($sys['number']) ?></span>
                        </div>
                        <div class="cpi-service-body">
                            <span class="cpi-blog-cat"><?= e($sys['category']) ?></span>
                            <h2 class="h4"><?= e($sys['title']) ?></h2>
                            <p><?= e($sys['summary']) ?></p>
                            <a href="system-details.php?slug=<?= e($sys['slug']) ?>" class="cpi-btn-link mt-auto">
                                <span>Inspect Technical Profile</span>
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
