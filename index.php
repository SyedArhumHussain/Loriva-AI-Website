<?php
/**
 * Home page. Section numbers match the build brief (§5.x).
 * CUSTOMIZE copy here; shared content (stats, features, steps…) lives in includes/content.php.
 */
declare(strict_types=1);
require __DIR__ . '/includes/config.php';

$page = [
    'title'       => '',
    'description' => 'Loriva AI answers every call, books and reschedules appointments, sends reminders and recovers no-shows for dental and specialty clinics. HIPAA-aware, with clinical questions handed to your staff.',
    'path'        => '',
];
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>

<!-- 5.1 Hero: centered copy, then the demo dashboard -->
<section class="hero" aria-labelledby="hero-title">
  <div class="container">
    <div class="hero__copy">
      <p class="eyebrow">Answering, Booking, and Patient Reminders</p>
      <?= displayTitle('The AI Front Desk for Dental and Specialty Clinics', 'h1', 'display-hero hero__title', 'hero-title') ?>
      <p class="sub hero__sub">Loriva AI answers your clinic's phone line, books appointments against live provider availability, and sends reminders by SMS. Clinical and urgent calls go to your staff with a short summary, so every patient reaches the right person.</p>
      <div class="btn-row hero__actions">
        <?= button('Hear a Sample Call', 'how-it-works#sample-call-transcript', 'secondary', ['data-open-sample' => '', 'aria-haspopup' => 'dialog']) ?>
        <?= button('Book a Demo', 'book-demo', 'primary', [], true) ?>
      </div>

      <!-- Rotating lines. CUSTOMIZE in includes/content.php ($HERO_LINES). Pauses on hover/focus. -->
      <div class="rotator" data-rotator data-interval="3200" tabindex="0" aria-label="Loriva AI in short (pauses on hover or focus)">
        <span class="rotator__bar" aria-hidden="true"></span>
        <span class="rotator__viewport">
          <span class="rotator__text" aria-live="polite" data-rotator-text><?= e($HERO_LINES[0]) ?></span>
        </span>
        <template data-rotator-lines><?= e(json_encode($HERO_LINES, JSON_UNESCAPED_UNICODE)) ?></template>
      </div>
    </div>

    <?php require __DIR__ . '/includes/dashboard-demo.php'; ?>
  </div>
</section>

<!-- 5.2 Proof points — CUSTOMIZE in includes/content.php ($PROOF_POINTS) -->
<section class="section section--tight" aria-label="Results">
  <div class="container">
    <div class="proof-strip" data-reveal-group>
      <?php foreach ($PROOF_POINTS as $p): ?>
        <?= proofPoint($p['label'], $p['value'], $p['caption'], $p['icon']) ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 5.3 What Loriva does -->
<section class="section" aria-labelledby="does-title">
  <div class="container">
    <header class="section__head" data-reveal>
      <?= sectionLabel('Calls, Bookings, and Reminders') ?>
      <h2 class="display" id="does-title">Front Desk Support for Every Patient Call</h2>
      <p class="prose">Loriva AI handles scheduling, reminders, and routine questions in one conversation. Your front desk team spends less time on the phone and more time with the patients in the clinic.</p>
    </header>
    <div class="feature-grid" data-reveal-group>
      <?php foreach ($FEATURES as $f): ?>
      <article class="card card--line">
        <span class="icon-tile"><?= icon($f['icon']) ?></span>
        <h3 class="card__title"><?= e($f['title']) ?></h3>
        <p class="card__text"><?= e($f['text']) ?></p>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Without / with Loriva AI — CUSTOMIZE in includes/content.php ($COMPARISON) -->
<section class="section" aria-labelledby="compare-title">
  <div class="container">
    <header class="section__head" data-reveal>
      <?= sectionLabel('Fewer Tasks for Your Front Desk') ?>
      <h2 class="display" id="compare-title">Take the Routine Work Out of Patient Scheduling</h2>
      <p class="prose">Answering calls, booking visits, and confirming appointments shouldn't depend on who is free to pick up the phone. Loriva AI handles these tasks from the same line your patients already call.</p>
    </header>
    <div class="compare" data-reveal>
      <div class="compare__col">
        <p class="compare__tag"><?= icon('close', 14) ?>Without Loriva AI</p>
        <ul class="compare__list" role="list">
          <?php foreach ($COMPARISON['without'] as $line): ?>
          <li><span class="compare__icon"><?= icon('close', 12) ?></span><?= e($line) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div class="compare__col compare__col--with">
        <p class="compare__tag"><?= icon('check', 14) ?>With Loriva AI</p>
        <ul class="compare__list" role="list">
          <?php foreach ($COMPARISON['with'] as $line): ?>
          <li><span class="compare__icon"><?= icon('check', 12) ?></span><?= e($line) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- 5.4 Safe-by-design escalation -->
<section class="section" aria-labelledby="handoff-title">
  <div class="container">
    <div class="card card--line card--lg handoff" data-reveal>
      <div class="handoff__copy">
        <?= sectionLabel('Staff Escalation') ?>
        <h2 class="display" id="handoff-title">Clinical Questions Always Go to Your Staff</h2>
        <div class="prose">
          <p>Loriva AI escalates clinical questions, emergencies and ambiguous cases to your staff immediately, with a short summary so no one has to ask the patient twice.</p>
        </div>
        <p class="handoff__never"><?= icon('shield', 18) ?>Loriva AI never gives medical advice.</p>
      </div>
      <?= escalationDiagram() ?>
    </div>
  </div>
</section>

<!-- 5.5 Call flow -->
<section class="section flow-section" aria-labelledby="flow-title">
  <div class="container">
    <header class="section__head" data-reveal>
      <?= sectionLabel('Call Flow') ?>
      <h2 class="display" id="flow-title">From the First Ring to a Confirmed Booking</h2>
      <p class="prose">Each call follows a structured conversation that matches how your clinic already schedules visits, from the greeting to the confirmation text.</p>
    </header>
    <?= callFlow($CALL_STEPS) ?>
  </div>
</section>

<!-- 5.6 Specialties -->
<section class="section" aria-labelledby="spec-title">
  <div class="container">
    <header class="section__head" data-reveal>
      <?= sectionLabel('Dental, Dermatology, Med-Spas, and Physical Therapy') ?>
      <h2 class="display" id="spec-title">Configured for the Way Your Clinic Books</h2>
    </header>
    <div class="spec-grid" data-reveal-group>
      <?php foreach ($SPECIALTIES as $s): ?>
      <article class="card card--line spec-card">
        <div class="spec-card__head">
          <span class="icon-tile"><?= icon($s['icon']) ?></span>
          <h3 class="card__title"><?= e($s['name']) ?></h3>
        </div>
        <p class="card__text"><?= e($s['use']) ?></p>
        <ul class="spec-card__list" role="list">
          <?php foreach (array_slice($s['workflows'], 0, 3) as $w): ?>
          <li><?= icon('check', 16) ?><?= e($w) ?></li>
          <?php endforeach; ?>
        </ul>
        <p class="spec-card__call"><span class="label">Typical Call</span><?= e($s['calls'][0]) ?></p>
        <a class="card__link" href="<?= e(url('specialties#' . $s['id'])) ?>">Learn more<span class="visually-hidden"> about <?= e($s['name']) ?></span> <?= icon('arrow-right', 16) ?></a>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 5.7 Technology (dark band) -->
<section class="section band-dark" aria-labelledby="tech-title">
  <div class="container">
    <header class="section__head" data-reveal>
      <?= sectionLabel('Voice, Speech, and Booking') ?>
      <h2 class="display" id="tech-title">Production-Grade Technology Built for Healthcare Calls</h2>
    </header>
    <p class="pipeline-labels" aria-label="Call pipeline: caller, speech-to-text, language model, text-to-speech, booking">
      <b>Caller</b> → STT → LLM → TTS → <b>Booking</b>
    </p>
    <div class="tech-grid" data-reveal-group>
      <?php foreach ($TECH_STACK as $t): ?>
      <article class="tech-tile">
        <div class="tech-tile__top"><?= icon($t['icon']) ?><span class="mono"><?= e($t['mono']) ?></span></div>
        <h3><?= e($t['title']) ?></h3>
        <p class="tech-tile__vendor"><?= e($t['vendor']) ?></p>
        <p><?= e($t['text']) ?></p>
      </article>
      <?php endforeach; ?>
      <span class="pipeline-line" aria-hidden="true"></span>
    </div>
  </div>
</section>

<!-- 5.8 Integrations -->
<section class="section" aria-labelledby="int-title">
  <div class="container">
    <header class="section__head" data-reveal>
      <?= sectionLabel('Integrations') ?>
      <h2 class="display" id="int-title">Connects to the Tools Your Clinic Already Uses</h2>
    </header>
    <ul class="integrations" role="list" data-reveal-group>
      <?php foreach ($INTEGRATIONS as $i): ?>
      <li class="int-tile" tabindex="0">
        <span class="int-tile__name"><?= e($i['name']) ?></span>
        <span class="int-tile__type"><?= e($i['type']) ?></span>
      </li>
      <?php endforeach; ?>
    </ul>
    <p class="fine">Trademarks belong to their respective owners. Availability of each integration varies by deployment.</p>
  </div>
</section>

<!-- 5.9 Security -->
<section class="section" aria-labelledby="sec-title">
  <div class="container split">
    <div class="split__copy" data-reveal>
      <?= sectionLabel('Security and Data Controls') ?>
      <h2 class="display" id="sec-title">HIPAA-Aware Controls for Patient Data</h2>
      <p class="prose">Loriva AI collects only the details a booking needs, limits access by role, and keeps a record of every action taken on each call.</p>
      <?= button('Read about security', 'security', 'secondary', [], true) ?>
    </div>
    <ul class="checklist" role="list" data-reveal-group>
      <?php foreach ($SECURITY_POINTS as $point): ?>
      <li><?= icon('check-circle', 22) ?><?= e($point) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<!-- 5.10 Testimonials: shown only once real, approved quotes are in place.
     Set $TESTIMONIALS_ARE_SAMPLES = false in includes/content.php to show this section. -->
<?php if (!$TESTIMONIALS_ARE_SAMPLES): ?>
<section class="section" aria-labelledby="quotes-title">
  <div class="container">
    <header class="section__head" data-reveal>
      <?= sectionLabel('From the Front Desk') ?>
      <h2 class="display" id="quotes-title">What Clinic Teams Say About Loriva AI</h2>
    </header>
    <div class="carousel" data-carousel role="region" aria-roledescription="carousel" aria-label="Testimonials">
      <div class="carousel__viewport">
        <ul class="carousel__track" role="list">
          <?php foreach ($TESTIMONIALS as $i => $t): ?>
          <li class="carousel__slide" aria-roledescription="slide" aria-label="<?= $i + 1 ?> of <?= count($TESTIMONIALS) ?>">
            <figure class="card quote-card">
              <blockquote><p><?= e($t['quote']) ?></p></blockquote>
              <figcaption class="quote-card__by">
                <?php if (!empty($t['photo'])): ?>
                <img class="quote-card__avatar" src="<?= e(url($t['photo'])) ?>" alt="" width="48" height="48" loading="lazy">
                <?php else: ?>
                <span class="quote-card__avatar quote-card__avatar--icon" aria-hidden="true"><?= icon($t['icon'] ?? 'user', 22) ?></span>
                <?php endif; ?>
                <span>
                  <b><?= e($t['name'] ?? $t['role']) ?></b>
                  <?= e(!empty($t['name']) ? $t['role'] . ', ' . $t['clinic'] : $t['clinic']) ?>
                </span>
              </figcaption>
            </figure>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div class="carousel__controls">
        <button class="icon-btn" type="button" aria-label="Previous testimonial" data-prev><?= icon('chevron-left', 20) ?></button>
        <div class="carousel__dots"></div>
        <button class="icon-btn" type="button" aria-label="Next testimonial" data-next><?= icon('chevron-right', 20) ?></button>
      </div>
      <p class="visually-hidden" aria-live="polite" data-carousel-status></p>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- 5.11 Final CTA -->
<section class="section cta-band" aria-labelledby="cta-title">
  <div class="container">
    <div class="card card--lg cta-card" data-reveal>
      <?= sectionLabel('Getting Started') ?>
      <h2 class="display" id="cta-title">See Loriva AI on Your Clinic's Phone Line</h2>
      <p class="prose">In a 30-minute demo, we walk through your visit types, providers, and call volume, then show Loriva AI booking a routine appointment.</p>
      <div class="btn-row">
        <?= button('Hear a Sample Call', 'how-it-works#sample-call-transcript', 'secondary', ['data-open-sample' => '', 'aria-haspopup' => 'dialog']) ?>
        <?= button('Book a Demo', 'book-demo', 'primary', [], true) ?>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
