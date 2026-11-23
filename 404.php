<?php
declare(strict_types=1);
require __DIR__ . '/includes/config.php';

http_response_code(404);
$_SERVER['SCRIPT_NAME'] = '/404.php'; // keep nav state neutral when served via ErrorDocument

$page = [
    'title'       => 'Page not found',
    'description' => "This page doesn't exist. Head back to the Loriva AI home page.",
    'path'        => '404',
    'orb'         => true,
    'noindex'     => true,
];
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>

<section class="container notfound" aria-labelledby="page-title">
  <div class="hero__copy">
    <?= sectionLabel('Error 404') ?>
    <?= displayTitle("This line's *not connected.*", 'h1', 'display-hero', 'page-title') ?>
    <p class="sub prose">The page you're looking for has moved or never existed. Loriva AI is still listening on the main line.</p>
    <div class="btn-row">
      <?= button('Back to home', '/', 'primary', [], true) ?>
      <?= button('Book a Demo', 'book-demo', 'secondary') ?>
    </div>
  </div>
  <!-- The orb, "listening": gentle ripple when WebGL runs, slow pulse on the poster otherwise. -->
  <div class="orb orb--listening" data-orb data-orb-energy="1">
    <img class="orb__poster" src="<?= e(url('assets/img/orb-poster.svg')) ?>" alt="" width="420" height="420">
    <div class="orb__shadow" aria-hidden="true"></div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
