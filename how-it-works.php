<?php
declare(strict_types=1);
require __DIR__ . '/includes/config.php';

$page = [
    'title'       => 'How It Works',
    'description' => 'See how a Loriva AI call works, from first ring to confirmed booking, and how clinical or urgent calls are handed to your staff.',
    'path'        => 'how-it-works',
];
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>

<section class="page-hero" aria-labelledby="page-title">
  <div class="container page-hero__inner">
    <?= sectionLabel('How it works') ?>
    <?= displayTitle('From first ring to *confirmed booking.*', 'h1', 'display-hero', 'page-title') ?>
    <p class="sub prose">Loriva AI follows a structured, conversational flow built around how clinics already schedule. Routine requests are handled end to end. Anything clinical goes to your team.</p>
    <div class="btn-row">
      <?= button('Book a Demo', 'book-demo', 'primary', [], true) ?>
      <?= button('Hear a Sample Call', '#sample-call-transcript', 'secondary', ['data-open-sample' => '', 'aria-haspopup' => 'dialog']) ?>
    </div>
  </div>
</section>

<section class="section flow-section" aria-labelledby="flow-title">
  <div class="container">
    <header class="section__head" data-reveal>
      <?= sectionLabel('Call flow') ?>
      <h2 class="display" id="flow-title">Seven steps, <em class="signature">one calm call.</em></h2>
      <p class="prose">Each step below is a point where your clinic sets the rules: which providers, which visit types, which fields, which messages.</p>
    </header>
    <?= callFlow($CALL_STEPS, true) ?>
  </div>
</section>

<section class="section" aria-labelledby="esc-title">
  <div class="container">
    <div class="card card--mist card--lg handoff" data-reveal>
      <div class="handoff__copy">
        <?= sectionLabel('Escalation logic') ?>
        <h2 class="display" id="esc-title">Routine is handled. <em class="signature">Everything else goes to people.</em></h2>
        <ul class="checklist" role="list">
          <li><?= icon('check-circle', 22) ?>Symptoms, pain, injury or medication questions</li>
          <li><?= icon('check-circle', 22) ?>Anything that sounds urgent or like an emergency</li>
          <li><?= icon('check-circle', 22) ?>Low confidence about what the caller needs</li>
          <li><?= icon('check-circle', 22) ?>A caller who asks for a person, at any point</li>
        </ul>
        <p class="handoff__never"><?= icon('shield', 18) ?>Loriva AI never gives medical advice.</p>
      </div>
      <?= escalationDiagram() ?>
    </div>
  </div>
</section>

<section class="section" id="sample-call-transcript" aria-labelledby="sample-heading">
  <div class="container split">
    <div class="split__copy">
      <?= sectionLabel('Sample call') ?>
      <h2 class="display" id="sample-heading">Hear how it <em class="signature">sounds.</em></h2>
      <p class="prose">A fictional routine booking at a dental clinic. Short sentences, a clear confirmation and an easy path to a person.</p>
      <?= button('Play sample call', '#sample-call-transcript', 'primary', ['data-open-sample' => '', 'aria-haspopup' => 'dialog']) ?>
    </div>
    <ol class="transcript card" role="list">
      <li><b>Loriva AI</b><span>Hi! You've reached Bright Smile Dental. How can I help today?</span></li>
      <li><b>Caller</b><span>I'd like to book a cleaning with Dr. Patel.</span></li>
      <li><b>Loriva AI</b><span>Let me check Dr. Patel's availability… Tuesday at 10:30 AM works. Shall I confirm?</span></li>
      <li><b>Caller</b><span>Yes, please.</span></li>
      <li><b>Loriva AI</b><span>You're all set. A confirmation text is on its way.</span></li>
    </ol>
  </div>
</section>

<section class="section" id="faq" aria-labelledby="faq-title">
  <div class="container split">
    <div class="split__copy">
      <?= sectionLabel('FAQ') ?>
      <h2 class="display" id="faq-title">Questions clinics <em class="signature">ask first.</em></h2>
      <p class="prose">Something else on your mind? Email <a href="mailto:<?= e($LORIVA['email']) ?>"><?= e($LORIVA['email']) ?></a>.</p>
    </div>
    <div class="accordion">
      <?php foreach ($FAQ as $item): ?>
      <details>
        <summary><?= e($item['q']) ?><?= icon('chevron-down', 20) ?></summary>
        <div class="accordion__body"><p><?= e($item['a']) ?></p></div>
      </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section cta-band" aria-labelledby="cta-title">
  <div class="container">
    <div class="card card--mist card--lg" data-reveal>
      <h2 class="display" id="cta-title">See it with <em class="signature">your schedule.</em></h2>
      <div class="btn-row"><?= button('Book a Demo', 'book-demo', 'primary', [], true) ?></div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
