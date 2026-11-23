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
    'orb'         => true,
];
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>

<!-- 5.1 Hero -->
<section class="hero" aria-labelledby="hero-title">
  <div class="container hero__grid">
    <div class="hero__copy">
      <p class="hero__eyebrow">Voice agent <span aria-hidden="true">·</span> Medical clinics</p>
      <?= displayTitle('AI voice agent for *medical clinics.*', 'h1', 'display-hero hero__title', 'hero-title') ?>

      <!-- Rotating lines. CUSTOMIZE in includes/content.php ($HERO_LINES). Pauses on hover/focus. -->
      <div class="rotator" data-rotator data-interval="3200" tabindex="0" aria-label="Loriva AI in short (pauses on hover or focus)">
        <span class="rotator__bar" aria-hidden="true"></span>
        <span class="rotator__viewport">
          <span class="rotator__text" aria-live="polite" data-rotator-text><?= e($HERO_LINES[0]) ?></span>
        </span>
        <template data-rotator-lines><?= e(json_encode($HERO_LINES, JSON_UNESCAPED_UNICODE)) ?></template>
      </div>

      <p class="sub hero__sub">Loriva AI answers calls, books appointments, sends reminders and recovers no-shows, while escalating clinical and urgent cases to your staff.</p>
      <div class="btn-row">
        <?= button('Book a Demo', 'book-demo', 'primary', ['data-orb-trigger' => ''], true) ?>
        <?= button('Hear a Sample Call', 'how-it-works#sample-call-transcript', 'secondary', ['data-open-sample' => '', 'data-orb-trigger' => '', 'aria-haspopup' => 'dialog']) ?>
      </div>
      <p class="hero__trust">No hold times <span aria-hidden="true">·</span> Escalates to humans <span aria-hidden="true">·</span> Strict data controls</p>
    </div>

    <div class="orb" data-orb>
      <img class="orb__poster" src="<?= e(url('assets/img/orb-poster.svg')) ?>" alt="" width="480" height="480" fetchpriority="high">
      <div class="orb__shadow" aria-hidden="true"></div>
      <div class="chips" data-chips role="group" aria-label="Example call with Loriva AI">
        <p class="chip chip--teal">Hi! You've reached Bright Smile Dental 👋</p>
        <p class="chip chip--status"><span class="dot" aria-hidden="true"></span>Checking Dr. Patel's availability…</p>
        <p class="chip chip--lg">Tuesday at 10:30 AM works. Shall I confirm?</p>
      </div>
    </div>
  </div>
</section>

<!-- 5.2 Proof points — CUSTOMIZE in includes/content.php ($PROOF_POINTS) -->
<section class="section" aria-label="Results">
  <div class="container">
    <div class="proof-row">
      <?php foreach ($PROOF_POINTS as $p): ?>
        <?= statCard($p['label'], $p['value'], $p['caption'], $p['icon']) ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 5.3 What Loriva does -->
<section class="section" aria-labelledby="does-title">
  <div class="container">
    <header class="section__head" data-reveal>
      <?= sectionLabel('What it does') ?>
      <h2 class="display" id="does-title">Every patient call, <em class="signature">handled.</em></h2>
    </header>
    <div class="feature-grid" data-reveal-group>
      <?php foreach ($FEATURES as $f): ?>
      <article class="card card--mist tilt" data-tilt>
        <span class="tilt__glare" aria-hidden="true"></span>
        <span class="icon-tile"><?= icon($f['icon']) ?></span>
        <h3 class="card__title"><?= e($f['title']) ?></h3>
        <p class="card__text"><?= e($f['text']) ?></p>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 5.4 Safe-by-design escalation -->
<section class="section" aria-labelledby="handoff-title">
  <div class="container">
    <div class="card card--mist card--lg handoff" data-reveal>
      <div class="handoff__copy">
        <?= sectionLabel('Safe by design') ?>
        <h2 class="display" id="handoff-title">Knows when to <em class="signature">hand off.</em></h2>
        <div class="prose">
          <p>Loriva AI escalates clinical questions, emergencies and ambiguous cases to your staff immediately, with a short summary so no one has to ask the patient twice.</p>
        </div>
        <p class="handoff__never"><?= icon('shield', 18) ?>Loriva AI never gives medical advice.</p>
      </div>
      <?= escalationDiagram() ?>
    </div>
  </div>
</section>

<!-- 5.5 Call flow (signature 3D section) -->
<section class="section flow-section" aria-labelledby="flow-title">
  <div class="container">
    <header class="section__head" data-reveal>
      <?= sectionLabel('Call flow') ?>
      <h2 class="display" id="flow-title">From first ring to <em class="signature">confirmed booking.</em></h2>
      <p class="prose">A structured, conversational flow aligned to real clinical workflows.</p>
    </header>
    <?= callFlow($CALL_STEPS) ?>
  </div>
</section>

<!-- 5.6 Specialties -->
<section class="section" aria-labelledby="spec-title">
  <div class="container">
    <header class="section__head" data-reveal>
      <?= sectionLabel('Specialties') ?>
      <h2 class="display" id="spec-title">Built for specialty <em class="signature">clinics.</em></h2>
    </header>
    <div class="spec-grid" data-reveal-group>
      <?php foreach ($SPECIALTIES as $s): ?>
      <article class="card card--mist tilt spec-card" data-tilt>
        <span class="tilt__glare" aria-hidden="true"></span>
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
        <p class="spec-card__call"><span class="label">Typical call</span><?= e($s['calls'][0]) ?></p>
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
      <?= sectionLabel('Technology') ?>
      <h2 class="display" id="tech-title">Production-grade, <em class="signature">built for healthcare voice.</em></h2>
    </header>
    <p class="pipeline-labels" aria-label="Call pipeline: caller, speech-to-text, language model, text-to-speech, booking">
      <b>Caller</b> → STT → LLM → TTS → <b>Booking</b>
    </p>
    <div class="tech-grid" data-reveal-group>
      <?php foreach ($TECH_STACK as $t): ?>
      <article class="tech-tile tilt" data-tilt>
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
      <h2 class="display" id="int-title">Connects to the tools your clinic <em class="signature">already uses.</em></h2>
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
      <?= sectionLabel('Security & data controls') ?>
      <h2 class="display" id="sec-title">Patient trust, <em class="signature">engineered in.</em></h2>
      <p class="prose">Loriva AI is HIPAA-aware by design. It collects only what a booking needs and keeps every action on the record.</p>
      <?= button('Read about security', 'security', 'secondary', [], true) ?>
    </div>
    <ul class="checklist" role="list" data-reveal-group>
      <?php foreach ($SECURITY_POINTS as $point): ?>
      <li><?= icon('check-circle', 22) ?><?= e($point) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<!-- 5.10 Testimonials -->
<section class="section" aria-labelledby="quotes-title">
  <div class="container">
    <header class="section__head" data-reveal>
      <?= sectionLabel('From the front desk') ?>
      <h2 class="display" id="quotes-title">What clinic teams <em class="signature">tell us.</em></h2>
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
    <?php if ($TESTIMONIALS_ARE_SAMPLES): ?>
    <!-- Remove by setting $TESTIMONIALS_ARE_SAMPLES = false once real, approved quotes are in place -->
    <p class="fine">Sample quotes. Quotes from our pilot clinics will appear here once they've approved them.</p>
    <?php endif; ?>
  </div>
</section>

<!-- 5.11 Final CTA -->
<section class="section cta-band" aria-labelledby="cta-title">
  <div class="container">
    <div class="card card--mist card--lg" data-reveal>
      <h2 class="display" id="cta-title">Never miss <em class="signature">another patient call.</em></h2>
      <div class="btn-row">
        <?= button('Book a Demo', 'book-demo', 'primary', [], true) ?>
        <?= button('Hear a Sample Call', 'how-it-works#sample-call-transcript', 'secondary', ['data-open-sample' => '', 'aria-haspopup' => 'dialog']) ?>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
