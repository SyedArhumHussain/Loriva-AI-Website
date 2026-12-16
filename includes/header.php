<?php
/**
 * Announcement banner + sticky navigation + mobile sheet.
 * Active state comes from current_page() (the script name).
 */
declare(strict_types=1);

$active = current_page();
?>
<body data-page="<?= e($active) ?>" data-orb-src="<?= e(asset('js/hero-orb.js')) ?>" data-three-src="<?= e($LORIVA['cdn']['three']) ?>">
<a class="skip-link" href="#main">Skip to content</a>

<!-- Announcement banner — CUSTOMIZE copy/link -->
<div class="banner">
  <a class="banner__link" href="<?= e(url('book-demo')) ?>">Now booking pilots with dental &amp; specialty clinics <span aria-hidden="true">→</span></a>
</div>

<header class="site-header" data-header>
  <nav class="nav container" aria-label="Primary">
    <a class="nav__brand" href="<?= e(url()) ?>" aria-label="Loriva AI home"><?= logo() ?></a>

    <ul class="nav__links" role="list">
      <?php foreach ($LORIVA['nav'] as $item): $isActive = $item['id'] === $active; ?>
      <li><a class="nav__link<?= $isActive ? ' is-active' : '' ?>" href="<?= e(url($item['href'])) ?>"<?= $isActive ? ' aria-current="page"' : '' ?>><?= e($item['label']) ?></a></li>
      <?php endforeach; ?>
    </ul>

    <div class="nav__actions">
      <?= button('Hear a Sample Call', 'how-it-works#sample-call-transcript', 'secondary', ['class' => 'btn--sm', 'data-open-sample' => '', 'aria-haspopup' => 'dialog']) ?>
      <?= button('Book a Demo', 'book-demo', 'primary', ['class' => 'btn--sm'], true) ?>
      <button class="nav__toggle" type="button" aria-expanded="false" aria-controls="mobile-menu" aria-label="Open menu" data-menu-open>
        <?= icon('menu') ?>
      </button>
    </div>
  </nav>
</header>

<!-- Mobile sheet: focus is trapped while open; Esc closes it. -->
<div class="sheet" id="mobile-menu" role="dialog" aria-modal="true" aria-label="Menu" hidden data-menu>
  <div class="sheet__top">
    <a class="nav__brand" href="<?= e(url()) ?>" aria-label="Loriva AI home"><?= logo() ?></a>
    <button class="icon-btn" type="button" aria-label="Close menu" data-menu-close><?= icon('close') ?></button>
  </div>
  <ul class="sheet__links" role="list">
    <li><a class="sheet__link" href="<?= e(url()) ?>"<?= $active === 'index' ? ' aria-current="page"' : '' ?>>Home</a></li>
    <?php foreach ($LORIVA['nav'] as $item): ?>
    <li><a class="sheet__link" href="<?= e(url($item['href'])) ?>"<?= $item['id'] === $active ? ' aria-current="page"' : '' ?>><?= e($item['label']) ?></a></li>
    <?php endforeach; ?>
  </ul>
  <div class="sheet__actions">
    <?= button('Book a Demo', 'book-demo', 'primary', [], true) ?>
  </div>
</div>

<main id="main" tabindex="-1">
