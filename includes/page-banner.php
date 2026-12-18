<?php
/**
 * Concrete Products India (CPI) — Reusable Inner Page Banner
 *
 * Expected optional variables:
 *   $bannerEyebrow  (string)
 *   $bannerTitle    (string) - rendered as H1
 *   $bannerDesc     (string)
 *   $bannerImage    (string)
 *   $breadcrumbs    (array of ['label' => ..., 'url' => ...])
 */
$bannerEyebrow = $bannerEyebrow ?? 'CONCRETE PRODUCTS INDIA';
$bannerTitle   = $bannerTitle ?? ($pageTitle ?? 'Engineering Consultancy');
$bannerDesc    = $bannerDesc ?? '';
$bannerImage   = $bannerImage ?? 'assets/images/about/auth-bg.jpg';
$breadcrumbs   = $breadcrumbs ?? [['label' => $bannerTitle, 'url' => '']];
?>
<section class="cpi-page-banner">
    <div class="cpi-page-banner-bg" style="background-image: url('<?= e($bannerImage) ?>');" aria-hidden="true"></div>
    <div class="cpi-page-banner-overlay" aria-hidden="true"></div>
    <div class="cpi-blueprint-grid" aria-hidden="true"></div>

    <div class="container-xxl position-relative">
        <div class="cpi-page-banner-content">
            <nav aria-label="Breadcrumb" class="cpi-breadcrumb-nav">
                <ol class="cpi-breadcrumb">
                    <li><a href="index.php">Home</a></li>
                    <?php foreach ($breadcrumbs as $crumb): ?>
                        <?php if (!empty($crumb['url'])): ?>
                            <li><a href="<?= e($crumb['url']) ?>"><?= e($crumb['label']) ?></a></li>
                        <?php else: ?>
                            <li aria-current="page"><?= e($crumb['label']) ?></li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ol>
            </nav>

            <div class="cpi-eyebrow cpi-eyebrow-light d-none">
                <span class="cpi-eyebrow-line" aria-hidden="true"></span>
                <span><?= e($bannerEyebrow) ?></span>
            </div>

            <h1 class="cpi-page-banner-title"><?= e($bannerTitle) ?></h1>

            <?php if ($bannerDesc !== ''): ?>
                <p class="cpi-page-banner-desc d-none"><?= e($bannerDesc) ?></p>
            <?php endif; ?>
        </div>
    </div>
</section>
