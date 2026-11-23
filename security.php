<?php
/**
 * Security page. COPY RULE: say "HIPAA-aware". Never "HIPAA certified" or
 * "HIPAA compliant" unless verified by counsel.
 */
declare(strict_types=1);
require __DIR__ . '/includes/config.php';

$page = [
    'title'       => 'Security & Data Controls',
    'description' => 'How Loriva AI protects patient trust: encryption, role-based access, audit logs, minimum-necessary data, configurable retention, a clear escalation policy and a BAA on request.',
    'path'        => 'security',
];
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';

$controls = [
    ['icon' => 'lock',        'title' => 'Encryption in transit and at rest', 'text' => 'Call audio, transcripts and booking records are encrypted on the wire and in storage.'],
    ['icon' => 'key',         'title' => 'Role-based access',                 'text' => 'Staff see only what their role needs. Access is granted and revoked by your clinic admins.'],
    ['icon' => 'file',        'title' => 'Audit logs',                        'text' => 'Every view, edit and export of call data is logged with who, what and when.'],
    ['icon' => 'filter',      'title' => 'Minimum-necessary data',            'text' => 'Loriva AI collects only the fields a booking needs. Clinical details are not requested.'],
    ['icon' => 'trash-clock', 'title' => 'Configurable retention',            'text' => 'Set how long recordings and transcripts are kept, per clinic and per data type.'],
    ['icon' => 'shield',      'title' => 'BAA available on request',          'text' => 'We sign a Business Associate Agreement with clinics that need one.'],
];
?>

<section class="page-hero" aria-labelledby="page-title">
  <div class="container page-hero__inner">
    <?= sectionLabel('Security') ?>
    <?= displayTitle('Patient trust, *engineered in.*', 'h1', 'display-hero', 'page-title') ?>
    <p class="sub prose">Loriva AI is designed with HIPAA-aware data controls. Here is exactly what that means in practice.</p>
  </div>
</section>

<section class="section" aria-labelledby="controls-title">
  <div class="container">
    <header class="section__head" data-reveal>
      <?= sectionLabel('Data controls') ?>
      <h2 class="display" id="controls-title">Controls you can <em class="signature">check.</em></h2>
    </header>
    <div class="feature-grid" data-reveal-group>
      <?php foreach ($controls as $c): ?>
      <article class="card card--mist tilt" data-tilt>
        <span class="tilt__glare" aria-hidden="true"></span>
        <span class="icon-tile"><?= icon($c['icon']) ?></span>
        <h3 class="card__title"><?= e($c['title']) ?></h3>
        <p class="card__text"><?= e($c['text']) ?></p>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CUSTOMIZE: confirm the access model (roles, SSO/MFA) matches the product before launch -->
<section class="section" aria-labelledby="access-title">
  <div class="container split">
    <div class="split__copy" data-reveal>
      <?= sectionLabel('Access model') ?>
      <h2 class="display" id="access-title">The right people, <em class="signature">the right data.</em></h2>
      <p class="prose">Access is organized by role and by location. Admins invite staff, assign roles and can remove access at any time. Support access by our team is off by default and must be granted per request.</p>
    </div>
    <ul class="checklist" role="list" data-reveal-group>
      <li><?= icon('check-circle', 22) ?>Admin: settings, users, retention, exports</li>
      <li><?= icon('check-circle', 22) ?>Front desk: bookings, call summaries, messages</li>
      <li><?= icon('check-circle', 22) ?>Clinical staff: escalated calls and hand-off notes</li>
      <li><?= icon('check-circle', 22) ?>Single sign-on and multi-factor authentication</li>
    </ul>
  </div>
</section>

<!-- CUSTOMIZE: confirm the emergency script with your clinical advisors before launch -->
<section class="section" aria-labelledby="esc-title">
  <div class="container">
    <div class="card card--mist card--lg handoff" data-reveal>
      <div class="handoff__copy">
        <?= sectionLabel('Escalation policy') ?>
        <h2 class="display" id="esc-title">When in doubt, <em class="signature">a person decides.</em></h2>
        <div class="prose">
          <p>Clinical questions, emergencies and ambiguous cases are transferred to your staff immediately. If a caller describes an emergency, Loriva AI tells them to hang up and call emergency services, then alerts your team.</p>
        </div>
        <p class="handoff__never"><?= icon('shield', 18) ?>Loriva AI never gives medical advice.</p>
      </div>
      <?= escalationDiagram() ?>
    </div>
  </div>
</section>

<section class="section" aria-labelledby="review-title">
  <div class="container split">
    <div class="split__copy" data-reveal>
      <?= sectionLabel('Security review') ?>
      <h2 class="display" id="review-title">Running a <em class="signature">vendor review?</em></h2>
      <p class="prose">We are happy to complete your security questionnaire, walk your team through our architecture and share our BAA. Email <a href="mailto:<?= e($LORIVA['email']) ?>?subject=Security%20review"><?= e($LORIVA['email']) ?></a> with “Security review” in the subject.</p>
      <?= button('Request a security review', 'mailto:' . $LORIVA['email'] . '?subject=Security%20review', 'primary', [], true) ?>
    </div>
    <div class="card card--mist" data-reveal>
      <h3 class="label">What we can share</h3>
      <ul class="checklist" role="list">
        <li><?= icon('file', 22) ?>Completed security questionnaires</li>
        <li><?= icon('file', 22) ?>Architecture and data-flow diagrams</li>
        <li><?= icon('file', 22) ?>Sub-processor list</li>
        <li><?= icon('file', 22) ?>Business Associate Agreement</li>
      </ul>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
