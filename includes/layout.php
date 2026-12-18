<?php
/**
 * Concrete Products India (CPI) — Common HTML5 Document Layout
 */
global $siteConfig;

$fullTitle = isset($pageTitle) && $pageTitle !== ''
    ? $pageTitle . ' | ' . $siteConfig['company_name'] . ' (CPI)'
    : $siteConfig['company_name'] . ' — ' . $siteConfig['tagline'];

$metaDesc = $pageDescription ?? 'Independent waterproofing consultancy in New Delhi, India offering system selection, technical specifications, leakage investigation, and quality supervision.';
$metaKeywords = $pageKeywords ?? 'Waterproofing Consultant in India, Waterproofing Consultant in Delhi NCR, Waterproofing Consultancy Services, Independent Waterproofing Consultant, Waterproofing Technical Consultant, Basement Waterproofing Consultant, Waterproofing Specification Consultant, Waterproofing Failure Analysis, Waterproofing Material Consultant, Waterproofing Project Consultant';
$metaOgImage = $ogImage ?? $siteConfig['default_og_image'];
$canonicalUrl = getCanonicalUrl($siteConfig, $pageCanonicalPath ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($fullTitle) ?></title>
    <meta name="description" content="<?= e($metaDesc) ?>">
    <meta name="keywords" content="<?= e($metaKeywords) ?>">
    <meta name="author" content="<?= e($siteConfig['company_name']) ?>">
    <meta name="robots" content="index, follow">
    <?php if ($canonicalUrl !== ''): ?>
        <link rel="canonical" href="<?= e($canonicalUrl) ?>">
    <?php endif; ?>

    <!-- Open Graph -->
    <meta property="og:type" content="<?= e($ogType ?? 'website') ?>">
    <meta property="og:title" content="<?= e($fullTitle) ?>">
    <meta property="og:description" content="<?= e($metaDesc) ?>">
    <meta property="og:image" content="<?= e($metaOgImage) ?>">
    <meta property="og:locale" content="en_IN">
    <meta property="og:site_name" content="<?= e($siteConfig['company_name']) ?>">
    <?php if ($canonicalUrl !== ''): ?>
        <meta property="og:url" content="<?= e($canonicalUrl) ?>">
    <?php endif; ?>

        <!-- Standard Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/favicon/favicon.ico">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/favicon/favicon-16x16.png">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/favicon/favicon-32x32.png">
    <link rel="apple-touch-icon" sizes="180x180" href="assets/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="192x192" href="assets/favicon/android-chrome-192x192.png">
    <link rel="icon" type="image/png" sizes="512x512" href="assets/favicon/android-chrome-512x512.png">
    <link rel="manifest" href="assets/favicon/site.webmanifest">

    <!-- Google Fonts: Manrope (Headings) & DM Sans (Body) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..500&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">

    <!-- Vendor CSS (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/glightbox@3.3.0/dist/css/glightbox.min.css" rel="stylesheet">

    <!-- CPI Custom Styles -->
    <link href="assets/css/style.css?v=<?= filemtime(__DIR__ . '/../assets/css/style.css') ?>" rel="stylesheet">
    <link href="assets/css/animations.css?v=<?= filemtime(__DIR__ . '/../assets/css/animations.css') ?>" rel="stylesheet">
    <link href="assets/css/responsive.css?v=<?= filemtime(__DIR__ . '/../assets/css/responsive.css') ?>" rel="stylesheet">

    <!-- Organisation Structured Data (Verified Details Only) -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "ProfessionalService",
        "name": <?= json_encode($siteConfig['company_name']) ?>,
        "description": <?= json_encode($siteConfig['industry']) ?>,
        "telephone": <?= json_encode($siteConfig['phone_href']) ?>,
        "email": <?= json_encode($siteConfig['email']) ?>,
        "areaServed": ["India", "Delhi NCR"],
        "openingHours": "Mo-Sa 09:30-18:30",
        "founder": {
            "@type": "Person",
            "name": <?= json_encode($siteConfig['founder_name']) ?>
        },
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "C 140, Maharana Pratap Enclave, Rani Bagh Road, Pitampura",
            "addressLocality": "New Delhi",
            "addressRegion": "Delhi",
            "postalCode": "110034",
            "addressCountry": "IN"
        }
    }
    </script>
    <?php if (!empty($breadcrumbs) && is_array($breadcrumbs)):
        $crumbItems = [['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'index.php']];
        $pos = 2;
        foreach ($breadcrumbs as $bc) {
            $entry = ['@type' => 'ListItem', 'position' => $pos++, 'name' => $bc['label']];
            if (!empty($bc['url'])) {
                $entry['item'] = $bc['url'];
            }
            $crumbItems[] = $entry;
        }
    ?>
        <script type="application/ld+json"><?= json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $crumbItems,
        ], JSON_UNESCAPED_SLASHES) ?></script>
    <?php endif; ?>
    <?php if (!empty($pageSchemaJson)): ?>
        <script type="application/ld+json"><?= $pageSchemaJson ?></script>
    <?php endif; ?>
</head>
<body class="cpi-body">

<?php require __DIR__ . '/header.php'; ?>

<main id="main-content">
    <?= $content ?? '' ?>
</main>

<?php require __DIR__ . '/footer.php'; ?>

<!-- Vendor JS (Deferred) -->
<script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/glightbox@3.3.0/dist/js/glightbox.min.js"></script>

<!-- CPI Custom Scripts -->
<script defer src="assets/js/main.js"></script>
<script defer src="assets/js/animations.js"></script>
<script defer src="assets/js/sliders.js"></script>
<script defer src="assets/js/forms.js"></script>
</body>
</html>
