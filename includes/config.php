<?php
/**
 * Loriva AI — global configuration.
 *
 * Every page includes this file first. It:
 *   1. loads environment variables from /.env (never commit that file),
 *   2. defines site-wide settings (name, email, navigation),
 *   3. sends security headers (mirrors .htaccess so nginx / php -S get them too),
 *   4. exposes small helpers: env(), url(), asset(), e(), current_page().
 *
 * CUSTOMIZE: site name, contact email, nav items and footer links live in $LORIVA below.
 */

declare(strict_types=1);

define('LORIVA_ROOT', dirname(__DIR__));

/* ------------------------------------------------------------------
 * .env loader (KEY=value per line, # comments, optional quotes)
 * ------------------------------------------------------------------ */
function loriva_load_env(string $file): void
{
    if (!is_readable($file)) {
        return;
    }
    foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }
        [$key, $value] = array_map('trim', explode('=', $line, 2));
        if (preg_match('/^(["\'])(.*)\1$/', $value, $m)) {
            $value = $m[2];
        }
        if ($key !== '' && getenv($key) === false) {
            putenv("$key=$value");
            $_ENV[$key] = $value;
        }
    }
}
loriva_load_env(LORIVA_ROOT . '/.env');

function env(string $key, ?string $default = null): ?string
{
    $value = $_ENV[$key] ?? getenv($key);
    return ($value === false || $value === '') ? $default : (string) $value;
}

/* ------------------------------------------------------------------
 * Site settings — CUSTOMIZE
 * ------------------------------------------------------------------ */
global $LORIVA; // stays global even if this file is included from inside a function
$LORIVA = [
    'name'        => 'Loriva AI',
    'tagline'     => 'Your Front Desk, Always On.',
    'description' => 'Loriva AI is a HIPAA-aware AI voice agent for dental and specialty clinics. It answers every call, books appointments, sends reminders and hands clinical questions to your staff.',
    'email'       => env('CONTACT_EMAIL', 'hello@loriva.ai'),
    // Absolute base URL used for canonical, OG and sitemap. No trailing slash.
    'base_url'    => rtrim(env('APP_URL', 'https://loriva.ai'), '/'),
    // Sub-folder the site is served from ('' when at domain root, e.g. '/loriva-ai').
    'base_path'   => rtrim(env('APP_BASE_PATH', ''), '/'),
    'env'         => env('APP_ENV', 'production'),

    // Primary navigation. 'id' matches the PHP file name (without .php) for active state.
    'nav' => [
        ['id' => 'how-it-works', 'label' => 'How It Works', 'href' => 'how-it-works'],
        ['id' => 'specialties',  'label' => 'Specialties',  'href' => 'specialties'],
        ['id' => 'technology',   'label' => 'Technology',   'href' => 'technology'],
        ['id' => 'security',     'label' => 'Security',     'href' => 'security'],
        ['id' => 'integrations', 'label' => 'Integrations', 'href' => 'technology#integrations'],
    ],

    // "Let's talk" pop-up (includes/lead-modal.php) — CUSTOMIZE
    'lead_modal' => [
        'auto_open'  => true,   // open once per visit when someone lands on the site
        'delay_ms'   => 1200,   // wait before opening
        'slot_start' => '09:00',// first bookable time (visitor's local time)
        'slot_end'   => '17:00',// last slot starts 30 min before this
        'days_ahead' => 45,     // how far ahead visitors can pick a date
        // Optional Cal.com link, e.g. "loriva/30min". Shows an "Open in Cal.com" link when set.
        'cal_link'   => env('CAL_LINK', ''),
    ],

    // Footer link columns — CUSTOMIZE
    'footer_columns' => [
        'Product' => [
            ['How It Works', 'how-it-works'],
            ['Technology', 'technology'],
            ['Integrations', 'technology#integrations'],
            ['Book a Demo', 'book-demo'],
        ],
        'Specialties' => [
            ['Dental', 'specialties#dental'],
            ['Dermatology', 'specialties#dermatology'],
            ['Med-Spas', 'specialties#med-spa'],
            ['Physical Therapy', 'specialties#physical-therapy'],
        ],
        'Company' => [
            ['Security', 'security'],
            ['Contact', 'mailto:hello@loriva.ai'],
            ['Pilot program', 'book-demo'],
        ],
        'Resources' => [
            ['FAQ', 'how-it-works#faq'],
            ['Privacy Policy', 'privacy'],
            ['Terms of Service', 'terms'],
        ],
    ],

    // Social links — CUSTOMIZE (leave '#' until profiles exist)
    'social' => [
        ['label' => 'Loriva AI on LinkedIn', 'icon' => 'linkedin', 'href' => '#'],
        ['label' => 'Loriva AI on X',        'icon' => 'x',        'href' => '#'],
        ['label' => 'Loriva AI on YouTube',  'icon' => 'youtube',  'href' => '#'],
    ],

    // Third-party CDN versions (pinned). Update together with the CSP below.
    'cdn' => [
        'gsap'          => 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js',
        'scrolltrigger' => 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js',
        'three'         => 'https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.module.js',
    ],
];

/* ------------------------------------------------------------------
 * Helpers
 * ------------------------------------------------------------------ */

/** HTML-escape for output. Use on every dynamic value. */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Site-relative URL for a clean path ('' = home). Leaves absolute, mailto and # links alone. */
function url(string $path = ''): string
{
    global $LORIVA;
    if ($path === '#' || preg_match('#^(https?:|mailto:|tel:|\#)#', $path)) {
        return $path;
    }
    return $LORIVA['base_path'] . '/' . ltrim($path, '/');
}

/** Absolute URL (canonical, OG, sitemap). */
function absolute_url(string $path = ''): string
{
    global $LORIVA;
    return $LORIVA['base_url'] . '/' . ltrim($path, '/');
}

/** Versioned asset URL for cache-busting (mtime). */
function asset(string $path): string
{
    $file = LORIVA_ROOT . '/assets/' . ltrim($path, '/');
    $v = is_file($file) ? (string) filemtime($file) : '1';
    return url('assets/' . ltrim($path, '/')) . '?v=' . $v;
}

/** Current page id from the script name (index, how-it-works, …). */
function current_page(): string
{
    return basename((string) ($_SERVER['SCRIPT_NAME'] ?? 'index.php'), '.php');
}

/** Session with hardened cookie flags — started lazily (forms only). */
function loriva_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    session_name('loriva_sid');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

/* ------------------------------------------------------------------
 * Security headers (also set in .htaccess; Apache's `Header always set` wins there)
 * ------------------------------------------------------------------ */
function loriva_security_headers(): void
{
    if (headers_sent()) {
        return;
    }
    $csp = implode('; ', [
        "default-src 'self'",
        "script-src 'self' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com",
        "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com",
        "font-src 'self' https://fonts.gstatic.com",
        "img-src 'self' data:",
        "media-src 'self'",
        "connect-src 'self'",
        "object-src 'none'",
        "base-uri 'self'",
        "form-action 'self'",
        "frame-ancestors 'none'",
    ]);
    header('Content-Security-Policy: ' . $csp);
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=(), interest-cohort=()');
    header('X-Frame-Options: DENY');
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
    }
}
loriva_security_headers();

require_once __DIR__ . '/components.php';
require_once __DIR__ . '/content.php';
