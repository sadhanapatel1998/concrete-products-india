<?php
/**
 * Concrete Products India (CPI) — Shared Helper Functions
 */

/**
 * Escape HTML safely for output.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Generate or retrieve CSRF token for forms.
 */
function getCsrfToken(): string
{
    if (empty($_SESSION['cpi_csrf_token'])) {
        $_SESSION['cpi_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['cpi_csrf_token'];
}

/**
 * Verify CSRF token using constant-time comparison.
 */
function verifyCsrfToken(?string $token): bool
{
    if (empty($_SESSION['cpi_csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['cpi_csrf_token'], $token);
}

/**
 * Find an item in an array by its 'slug' key.
 */
function findBySlug(array $items, string $slug): ?array
{
    $cleanSlug = trim($slug);
    foreach ($items as $item) {
        if (isset($item['slug']) && $item['slug'] === $cleanSlug) {
            return $item;
        }
    }
    return null;
}

/**
 * Return related items excluding the current slug.
 */
function getRelatedItems(array $items, string $currentSlug, int $limit = 3): array
{
    $filtered = array_values(array_filter($items, function ($item) use ($currentSlug) {
        return ($item['slug'] ?? '') !== $currentSlug;
    }));
    return array_slice($filtered, 0, $limit);
}

/**
 * Format tel: href safely.
 */
function formatTelHref(string $number): string
{
    return 'tel:' . preg_replace('/[^+\d]/', '', $number);
}

/**
 * Build canonical URL if site_url is configured.
 */
function getCanonicalUrl(array $siteConfig, string $path = ''): string
{
    if (empty($siteConfig['site_url'])) {
        return '';
    }
    $base = rtrim($siteConfig['site_url'], '/');
    $cleanPath = ltrim($path, '/');
    return $cleanPath !== '' ? $base . '/' . $cleanPath : $base . '/';
}
