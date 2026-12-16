<?php
$pageTitle = "Privacy Policy";
$pageDescription = "Privacy Policy for Concrete Products India (CPI) website enquiries and communications.";
$activePage = "";
$pageCanonicalPath = "privacy-policy.php";

require_once __DIR__ . '/includes/data.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/services-data.php';
require_once __DIR__ . '/includes/systems-data.php';

$bannerEyebrow = "LEGAL & PRIVACY";
$bannerTitle   = "Privacy Policy";
$bannerDesc    = "How Concrete Products India handles consultation enquiries and submitted project information.";
$breadcrumbs   = [['label' => 'Privacy Policy', 'url' => '']];

ob_start();
require __DIR__ . '/includes/page-banner.php';
?>

<section class="cpi-section">
    <div class="container-xxl" style="max-width: 900px;">
        <h2 class="h4 mb-3">1. Information We Collect</h2>
        <p>When you submit a technical consultation enquiry on this website, we collect the contact and project details you provide—such as your name, organisation, phone number, email address, project location, building type, and project description.</p>

        <h2 class="h4 mt-4 mb-3">2. How We Use Information</h2>
        <p>Submitted information is used solely to respond to your consultancy enquiry, understand project requirements, and schedule technical discussions. We do not sell, rent, or trade your contact details to third-party marketers.</p>

        <h2 class="h4 mt-4 mb-3">3. Data Security &amp; Retention</h2>
        <p>We apply reasonable technical and administrative safeguards to protect submitted enquiry data. Information is retained only as long as necessary to address your request or fulfil professional obligations.</p>

        <h2 class="h4 mt-4 mb-3">4. Contact for Privacy Requests</h2>
        <p>To request correction or deletion of your enquiry details, contact <?= e($siteConfig['company_name']) ?> at <?= e($siteConfig['email']) ?>.</p>
    </div>
</section>

<?php
$content = ob_get_clean();
require __DIR__ . '/includes/layout.php';
?>
