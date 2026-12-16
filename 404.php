<?php
if (http_response_code() === 200) {
    http_response_code(404);
}
$pageTitle = "Page Not Found (404)";
$pageDescription = "The requested page or technical resource could not be found on Concrete Products India.";
$activePage = "";

require_once __DIR__ . '/includes/data.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/services-data.php';
require_once __DIR__ . '/includes/systems-data.php';

ob_start();
?>

<section class="cpi-section text-center">
    <div class="container-xxl" style="max-width: 680px;">
        <div class="cpi-eyebrow justify-content-center">
            <span class="cpi-eyebrow-line" aria-hidden="true"></span>
            <span>ERROR 404</span>
        </div>
        <h1 class="cpi-section-title">Page or Resource Not Found</h1>
        <p class="cpi-lead mx-auto mb-4">
            The page, service, system profile, project, or article you requested is unavailable or the URL slug is invalid.
        </p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
            <a href="index.php" class="cpi-btn cpi-btn-primary">Return to Homepage</a>
            <a href="services.php" class="cpi-btn cpi-btn-outline-dark">Explore Services</a>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require __DIR__ . '/includes/layout.php';
?>
