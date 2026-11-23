<?php
/**
 * Privacy Policy — PLACEHOLDER TEMPLATE. Have counsel review and replace before launch.
 */
declare(strict_types=1);
require __DIR__ . '/includes/config.php';

$page = [
    'title'       => 'Privacy Policy',
    'description' => 'How Loriva AI collects, uses and protects information on this website and in our service.',
    'path'        => 'privacy',
];
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>

<section class="page-hero" aria-labelledby="page-title">
  <div class="container page-hero__inner">
    <?= sectionLabel('Legal') ?>
    <h1 class="display-hero" id="page-title">Privacy Policy</h1>
    <p class="legal__meta">Last updated: [Month DD, YYYY]</p>
  </div>
</section>

<section class="section section--first" aria-label="Policy text">
  <div class="container">
    <article class="legal">
      <p class="legal__notice">Placeholder text. This template is not legal advice. Replace it with a policy reviewed by your counsel before launch.</p>

      <h2>1. Who we are</h2>
      <p>Loriva AI ("we", "us") provides an AI voice agent for dental and specialty clinics. This policy explains how we handle information collected through this website. Information we process on behalf of clinics through our service is governed by our agreements with those clinics, including any Business Associate Agreement.</p>

      <h2>2. Information we collect on this website</h2>
      <ul>
        <li><strong>Demo requests:</strong> name, work email, clinic name, specialty, number of locations, optional phone number and message.</li>
        <li><strong>Technical data:</strong> IP address, browser type and pages visited, used for security and to keep the site working.</li>
      </ul>
      <p>We do not ask for, and you should not submit, any patient information through this website.</p>

      <h2>3. How we use it</h2>
      <ul>
        <li>To respond to your demo request and arrange a call.</li>
        <li>To protect the website from abuse, such as spam and automated submissions.</li>
        <li>To understand, in aggregate, how the website is used.</li>
      </ul>

      <h2>4. Sharing</h2>
      <p>We share information only with service providers that help us run the website and respond to you (for example, email delivery), under contracts that limit their use of it. We do not sell personal information.</p>

      <h2>5. Retention</h2>
      <p>We keep demo request information for [X] months after our last contact with you, unless a longer period is required by law.</p>

      <h2>6. Your choices</h2>
      <p>You can ask us to access, correct or delete the information you submitted by emailing <a href="mailto:<?= e($LORIVA['email']) ?>"><?= e($LORIVA['email']) ?></a>.</p>

      <h2>7. Security</h2>
      <p>We use encryption in transit, access controls and logging to protect information. No system is perfectly secure, and we work to improve our safeguards continually.</p>

      <h2>8. Changes</h2>
      <p>We will post any changes on this page and update the date above.</p>

      <h2>9. Contact</h2>
      <p>[Company legal name], [Address]. Email: <a href="mailto:<?= e($LORIVA['email']) ?>"><?= e($LORIVA['email']) ?></a>.</p>
    </article>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
