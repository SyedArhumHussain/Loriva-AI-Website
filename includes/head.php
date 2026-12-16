<?php
/**
 * <head> for every page. Before including, set:
 *   $page = [
 *     'title'       => 'Page title',          // "— Loriva AI" is appended
 *     'description' => 'Meta description',
 *     'path'        => 'how-it-works',         // canonical path ('' = home)
 *     'orb'         => true,                   // load hero-orb.js (Three.js) on this page
 *     'noindex'     => false,
 *   ];
 */
declare(strict_types=1);

$page = array_merge([
    'title' => '', 'description' => $LORIVA['description'], 'path' => '',
    'orb' => false, 'noindex' => false,
], $page ?? []);

$fullTitle = $page['title'] === ''
    ? $LORIVA['name'] . ' — ' . $LORIVA['tagline']
    : $page['title'] . ' — ' . $LORIVA['name'];
$canonical = absolute_url($page['path']);
$ogImage   = absolute_url('assets/img/og-image.png');

$jsonLd = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Organization',
            '@id'   => absolute_url('#organization'),
            'name'  => $LORIVA['name'],
            'url'   => absolute_url(),
            'logo'  => absolute_url('assets/img/logo.png'),
            'email' => $LORIVA['email'],
            'description' => $LORIVA['description'],
        ],
        [
            '@type' => 'SoftwareApplication',
            'name'  => $LORIVA['name'],
            'applicationCategory' => 'BusinessApplication',
            'operatingSystem' => 'Web, Telephony',
            'description' => 'HIPAA-aware AI voice agent that answers calls, books appointments, sends reminders and recovers no-shows for dental and specialty clinics.',
            'publisher' => ['@id' => absolute_url('#organization')],
        ],
    ],
];
?><!doctype html>
<html lang="en" class="no-js">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title><?= e($fullTitle) ?></title>
  <meta name="description" content="<?= e($page['description']) ?>">
  <link rel="canonical" href="<?= e($canonical) ?>">
  <?php if ($page['noindex']): ?><meta name="robots" content="noindex, follow"><?php endif; ?>
  <meta name="theme-color" content="#FFFFFF">

  <!-- Open Graph / Twitter -->
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="<?= e($LORIVA['name']) ?>">
  <meta property="og:title" content="<?= e($fullTitle) ?>">
  <meta property="og:description" content="<?= e($page['description']) ?>">
  <meta property="og:url" content="<?= e($canonical) ?>">
  <meta property="og:image" content="<?= e($ogImage) ?>">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= e($fullTitle) ?>">
  <meta name="twitter:description" content="<?= e($page['description']) ?>">
  <meta name="twitter:image" content="<?= e($ogImage) ?>">

  <link rel="icon" href="<?= e(url('assets/img/favicon-32.png')) ?>" type="image/png" sizes="32x32">
  <link rel="icon" href="<?= e(url('assets/img/icon-192.png')) ?>" type="image/png" sizes="192x192">
  <link rel="apple-touch-icon" href="<?= e(url('assets/img/apple-touch-icon.png')) ?>">

  <!-- Fonts: Libre Caslon Text (display), Geist + Geist Mono (UI). display=swap keeps text visible. -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600&family=Geist+Mono:wght@400;500&family=Libre+Caslon+Text:ital,wght@0,400;1,400&display=swap">

  <link rel="stylesheet" href="<?= e(asset('css/tokens.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/base.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/components.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/sections.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/footer.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/lead.css')) ?>">

  <?php if ($page['orb']): ?>
  <link rel="preload" as="image" href="<?= e(url('assets/img/orb-poster.svg')) ?>" type="image/svg+xml">
  <link rel="modulepreload" href="<?= e($LORIVA['cdn']['three']) ?>" crossorigin>
  <?php endif; ?>

  <!-- GSAP (deferred). The site works without it; animations simply don't run. -->
  <script defer src="<?= e($LORIVA['cdn']['gsap']) ?>" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script defer src="<?= e($LORIVA['cdn']['scrolltrigger']) ?>" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script type="module" src="<?= e(asset('js/main.js')) ?>"></script>

  <script type="application/ld+json"><?= json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
</head>
