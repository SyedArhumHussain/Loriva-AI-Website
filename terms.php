<?php
/**
 * Terms of Service — PLACEHOLDER TEMPLATE. Have counsel review and replace before launch.
 */
declare(strict_types=1);
require __DIR__ . '/includes/config.php';

$page = [
    'title'       => 'Terms of Service',
    'description' => 'Terms that apply to your use of the Loriva AI website.',
    'path'        => 'terms',
];
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>

<section class="page-hero" aria-labelledby="page-title">
  <div class="container page-hero__inner">
    <?= sectionLabel('Legal') ?>
    <h1 class="display-hero" id="page-title">Terms of Service</h1>
    <p class="legal__meta">Last updated: [Month DD, YYYY]</p>
  </div>
</section>

<section class="section section--first" aria-label="Terms text">
  <div class="container">
    <article class="legal">
      <p class="legal__notice">Placeholder text. This template is not legal advice. Replace it with terms reviewed by your counsel before launch.</p>

      <h2>1. About these terms</h2>
      <p>These terms govern your use of the Loriva AI website. Use of the Loriva AI service by clinics is governed by a separate customer agreement.</p>

      <h2>2. Use of the website</h2>
      <p>You may use this website to learn about Loriva AI and to contact us. You agree not to misuse it, including by attempting to gain unauthorized access, interfering with its operation or submitting automated requests.</p>

      <h2>3. No medical advice</h2>
      <p>Nothing on this website is medical advice. Loriva AI is a scheduling and patient-access tool. It does not diagnose, treat or give clinical guidance, and it routes clinical questions to clinic staff.</p>

      <h2>4. Content and trademarks</h2>
      <p>Website content is owned by Loriva AI or its licensors. Third-party names and trademarks belong to their respective owners and are used for identification only.</p>

      <h2>5. Placeholder figures</h2>
      <p>Statistics and testimonials marked as placeholders are illustrative and do not describe actual results.</p>

      <h2>6. Disclaimers</h2>
      <p>The website is provided "as is". To the extent permitted by law, we disclaim warranties of any kind regarding the website.</p>

      <h2>7. Limitation of liability</h2>
      <p>To the extent permitted by law, Loriva AI is not liable for indirect or consequential losses arising from your use of the website.</p>

      <h2>8. Governing law</h2>
      <p>These terms are governed by the laws of [Jurisdiction].</p>

      <h2>9. Contact</h2>
      <p>Questions about these terms: <a href="mailto:<?= e($LORIVA['email']) ?>"><?= e($LORIVA['email']) ?></a>.</p>
    </article>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
