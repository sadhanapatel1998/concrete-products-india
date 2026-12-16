<?php
$pageTitle = "Industries We Serve";
$pageDescription = "Waterproofing consultancy for real estate developers, government departments, PSUs, architects, hospitals, universities, industrial facilities, and building owners.";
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

<section class="cpi-section">
    <div class="container-xxl">
        <div class="row g-4">
            <?php foreach ($industriesList as $ind): ?>
                <div class="col-md-6">
                    <article class="p-4 border rounded-2 h-100 bg-white d-flex flex-column">
                        <h2 class="h4 mb-2"><?= e($ind['title']) ?></h2>
                        <p class="mb-3"><?= e($ind['short']) ?></p>
                        <div class="mt-auto pt-3 border-top small">
                            <p class="mb-2"><strong class="text-dark">Typical Challenges:</strong> <?= e($ind['challenges']) ?></p>
                            <p class="mb-0"><strong class="text-primary">CPI Value:</strong> <?= e($ind['value']) ?></p>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-5 p-4 p-lg-5 bg-light border rounded-2 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h3 class="h4 mb-1">Planning or Managing a Complex Asset?</h3>
                <p class="mb-0">Schedule an independent technical consultation tailored to your sector.</p>
            </div>
            <a href="contact.php#consultation-form" class="cpi-btn cpi-btn-primary">Discuss Your Project</a>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require __DIR__ . '/includes/layout.php';
?>
