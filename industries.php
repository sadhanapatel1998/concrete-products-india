<?php
$pageTitle = "Industries & Stakeholders We Serve";
$pageDescription = "Waterproofing consultancy for builders, real estate developers, government departments, PSUs, architects, hospitals, universities, and industrial infrastructure across India.";
$pageKeywords = "Waterproofing consultancy for builders, Government project waterproofing consultant, Waterproofing consultant in India, Waterproofing consultant in Delhi NCR, Structural waterproofing consultant";
$activePage = "industries";
$pageCanonicalPath = "industries.php";

require_once __DIR__ . '/includes/data.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/services-data.php';
require_once __DIR__ . '/includes/systems-data.php';

$bannerEyebrow = "SECTORS & CLIENTS";
$bannerTitle   = "Industries & Stakeholders We Serve";
$bannerDesc    = "Tailored waterproofing engineering across residential developments, public-sector institutions, healthcare, education, and industrial infrastructure.";
$breadcrumbs   = [['label' => 'Industries', 'url' => '']];

ob_start();
require __DIR__ . '/includes/page-banner.php';
?>

<section class="cpi-section cpi-section-light">
    <div class="container-xxl">
        <div class="row mb-5 align-items-end">
            <div class="col-lg-7">
                <div class="cpi-eyebrow">
                    <span class="cpi-eyebrow-line" aria-hidden="true"></span>
                    <span>SECTORS WE ADVISE</span>
                </div>
                <h2 class="cpi-section-title mb-0">Waterproofing Expertise Tailored to Every Asset Class</h2>
            </div>
            <div class="col-lg-5 text-lg-end mt-3 mt-lg-0">
                <p class="text-muted mb-0">Independent specifications, diagnostics, and quality governance for developers, public agencies, and institutional owners.</p>
            </div>
        </div>

        <div class="cpi-ind-jump-wrap mb-5">
            <button type="button" class="cpi-ind-jump-arrow" id="indJumpPrev" aria-label="Scroll sectors left">
                <i class="bi bi-chevron-left" aria-hidden="true"></i>
            </button>
            <div class="cpi-ind-jump-bar" id="indJumpBar">
                <?php foreach ($industriesList as $idx => $ind): ?>
                    <a href="#<?= e($ind['id']) ?>" class="cpi-ind-jump-pill">
                        <span><?= sprintf('%02d', $idx + 1) ?></span>
                        <?= e($ind['title']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
            <button type="button" class="cpi-ind-jump-arrow" id="indJumpNext" aria-label="Scroll sectors right">
                <i class="bi bi-chevron-right" aria-hidden="true"></i>
            </button>
        </div>

        <div class="cpi-ind-editorial-list">
            <?php foreach ($industriesList as $idx => $ind):
                $isReversed = ($idx % 2 === 1);
            ?>
                <article class="cpi-ind-row <?= $isReversed ? 'is-dark' : '' ?>" id="<?= e($ind['id']) ?>">
                    <div class="row g-0 align-items-stretch <?= $isReversed ? 'flex-lg-row-reverse' : '' ?>">
                        <div class="col-lg-5">
                            <div class="cpi-ind-row-media h-100">
                                <img src="<?= e($ind['image']) ?>" alt="<?= e($ind['title']) ?>" width="1200" height="800" loading="lazy">
                                <span class="cpi-ind-row-tag"><?= sprintf('%02d', $idx + 1) ?></span>
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <div class="cpi-ind-row-body h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex align-items-baseline justify-content-between gap-3 mb-2">
                                        <span class="cpi-ind-row-kicker">SECTOR // <?= sprintf('%02d', $idx + 1) ?></span>
                                    </div>
                                    <h2 class="h3 fw-bold mb-2"><?= e($ind['title']) ?></h2>
                                    <p class="cpi-ind-row-short mb-4"><?= e($ind['short']) ?></p>

                                    <dl class="cpi-ind-spec-list mb-0">
                                        <div class="cpi-ind-spec-item">
                                            <dt>Key Challenge</dt>
                                            <dd><?= e($ind['challenges']) ?></dd>
                                        </div>
                                        <div class="cpi-ind-spec-item">
                                            <dt>CPI Advisory</dt>
                                            <dd><?= e($ind['value']) ?></dd>
                                        </div>
                                    </dl>
                                </div>

                                <div class="pt-3 mt-4 border-top d-flex align-items-center justify-content-between">
                                    <a href="contact.php#consultation-form" class="cpi-btn-link">
                                        <span>Discuss This Sector</span>
                                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                    </a>
                                    <span class="small text-muted d-none d-sm-inline">Independent Technical Advisory</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="cpi-svc-cta-banner mt-5 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="cpi-eyebrow-sm d-block mb-1">SECTOR-SPECIFIC ADVISORY</span>
                <h3 class="h4 text-white fw-bold mb-1">Planning or Managing a Complex Asset?</h3>
                <p class="small text-white-50 mb-0">Schedule an independent technical consultation tailored to your building typology and project stage.</p>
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
