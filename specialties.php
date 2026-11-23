<?php
declare(strict_types=1);
require __DIR__ . '/includes/config.php';

$page = [
    'title'       => 'Specialties',
    'description' => 'Loriva AI workflows for dental, dermatology, med-spa and physical therapy clinics: recalls, visit routing, package rebooking and plan-of-care scheduling.',
    'path'        => 'specialties',
];
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>

<section class="page-hero" aria-labelledby="page-title">
  <div class="container page-hero__inner">
    <?= sectionLabel('Specialties') ?>
    <?= displayTitle('Built for the way *your clinic* books.', 'h1', 'display-hero', 'page-title') ?>
    <p class="sub prose">Each specialty has its own visit types, recall cycles and red flags. Loriva AI is configured for yours, and it always hands clinical calls to your staff.</p>
    <nav aria-label="Specialties on this page">
      <ul class="btn-row" role="list">
        <?php foreach ($SPECIALTIES as $s): ?>
        <li><a class="btn btn--ghost" href="#<?= e($s['id']) ?>"><?= e($s['name']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </nav>
  </div>
</section>

<div class="container">
  <?php foreach ($SPECIALTIES as $s): ?>
  <section class="spec-section" id="<?= e($s['id']) ?>" aria-labelledby="<?= e($s['id']) ?>-title">
    <div class="spec-section__head" data-reveal>
      <span class="icon-tile"><?= icon($s['icon']) ?></span>
      <h2 class="h-lg" id="<?= e($s['id']) ?>-title"><?= e($s['name']) ?></h2>
      <p class="sub"><?= e($s['use']) ?></p>
      <p class="prose"><?= e($s['intro']) ?></p>
    </div>
    <div class="spec-lists" data-reveal>
      <div class="card card--mist">
        <h3 class="label">Workflows</h3>
        <ul class="checklist" role="list">
          <?php foreach ($s['workflows'] as $w): ?>
          <li><?= icon('check-circle', 22) ?><?= e($w) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div class="card card--mist">
        <h3 class="label">Typical calls</h3>
        <ul class="calls" role="list">
          <?php foreach ($s['calls'] as $c): ?>
          <li><?= e($c) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </section>
  <?php endforeach; ?>
</div>

<section class="section cta-band" aria-labelledby="cta-title">
  <div class="container">
    <div class="card card--mist card--lg" data-reveal>
      <h2 class="display" id="cta-title">Don't see your specialty? <em class="signature">Ask us.</em></h2>
      <div class="btn-row"><?= button('Book a Demo', 'book-demo', 'primary', [], true) ?></div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
