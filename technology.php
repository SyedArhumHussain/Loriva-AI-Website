<?php
declare(strict_types=1);
require __DIR__ . '/includes/config.php';

$page = [
    'title'       => 'Technology & Integrations',
    'description' => 'The Loriva AI stack: carrier-grade voice, low-latency speech recognition, natural text-to-speech, LLM orchestration and auditable booking storage. Plus the integrations your clinic already uses.',
    'path'        => 'technology',
];
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>

<section class="page-hero" aria-labelledby="page-title">
  <div class="container page-hero__inner">
    <?= sectionLabel('Technology') ?>
    <?= displayTitle('Production-Grade Technology Built for Healthcare Calls', 'h1', 'display-hero', 'page-title') ?>
    <p class="sub prose">Every component is chosen for low latency, clear audio and an auditable record of what happened on each call.</p>
  </div>
</section>

<section class="section band-dark" aria-labelledby="stack-title">
  <div class="container">
    <header class="section__head" data-reveal>
      <?= sectionLabel('The Stack') ?>
      <h2 class="display" id="stack-title">Six Layers Working in One Conversation</h2>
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

<section class="section" aria-labelledby="arch-title">
  <div class="container">
    <header class="section__head" data-reveal>
      <?= sectionLabel('Architecture') ?>
      <h2 class="display" id="arch-title">How a Call Moves Through the System</h2>
      <p class="prose">Audio streams in, becomes text, is understood, and a spoken reply streams back. Bookings, messages and dashboard updates happen alongside, and the staff hand-off path is always open.</p>
    </header>
    <figure class="card card--mist card--lg arch" data-reveal>
      <svg viewBox="0 0 960 320" role="img" aria-labelledby="archTitle archDesc">
        <title id="archTitle">Loriva AI architecture</title>
        <desc id="archDesc">A caller connects through Twilio phone lines and LiveKit real-time voice. Speech is transcribed by Whisper and Deepgram, interpreted by the LLM orchestrator with Redis session memory, and answered through Cartesia and ElevenLabs text-to-speech. The orchestrator writes bookings to PostgreSQL on Supabase, sends SMS and email notifications, updates the clinic dashboard, and can transfer the call to staff.</desc>
        <!-- connectors -->
        <path class="arch__line arch__flow" d="M170 72 H210 M360 72 H400 M550 72 H590 M740 72 H780"/>
        <path class="arch__line arch__line--dash" d="M855 104 C 855 160, 285 160, 285 104"/>
        <path class="arch__line" d="M665 104 C 665 180, 475 170, 475 228"/>
        <path class="arch__line" d="M665 104 V 228"/>
        <path class="arch__line" d="M665 104 C 665 180, 855 170, 855 228"/>
        <path class="arch__line arch__line--dash" d="M665 104 C 665 200, 285 190, 285 228"/>
        <text class="arch__sub" x="570" y="150">audio reply</text>
        <!-- top row -->
        <rect class="arch__box" x="20" y="40" width="150" height="64" rx="20"/>
        <text class="arch__title" x="95" y="70">Caller</text><text class="arch__sub" x="95" y="88">clinic number</text>
        <rect class="arch__box" x="210" y="40" width="150" height="64" rx="20"/>
        <text class="arch__title" x="285" y="70">Voice</text><text class="arch__sub" x="285" y="88">LiveKit · Twilio</text>
        <rect class="arch__box" x="400" y="40" width="150" height="64" rx="20"/>
        <text class="arch__title" x="475" y="70">Speech-to-Text</text><text class="arch__sub" x="475" y="88">Whisper · Deepgram</text>
        <rect class="arch__box arch__box--dark" x="590" y="40" width="150" height="64" rx="20"/>
        <text class="arch__title arch__dark-text" x="665" y="70">Orchestrator</text><text class="arch__sub arch__dark-text" x="665" y="88">LLM · Redis</text>
        <rect class="arch__box" x="780" y="40" width="150" height="64" rx="20"/>
        <text class="arch__title" x="855" y="70">Text-to-Speech</text><text class="arch__sub" x="855" y="88">Cartesia · ElevenLabs</text>
        <!-- bottom row -->
        <rect class="arch__box arch__box--accent" x="210" y="228" width="150" height="64" rx="20"/>
        <text class="arch__title" x="285" y="258">Staff hand-off</text><text class="arch__sub" x="285" y="276">warm transfer</text>
        <rect class="arch__box" x="400" y="228" width="150" height="64" rx="20"/>
        <text class="arch__title" x="475" y="258">Bookings</text><text class="arch__sub" x="475" y="276">PostgreSQL · Supabase</text>
        <rect class="arch__box" x="590" y="228" width="150" height="64" rx="20"/>
        <text class="arch__title" x="665" y="258">Notifications</text><text class="arch__sub" x="665" y="276">SMS · email</text>
        <rect class="arch__box" x="780" y="228" width="150" height="64" rx="20"/>
        <text class="arch__title" x="855" y="258">Clinic dashboard</text><text class="arch__sub" x="855" y="276">live updates</text>
      </svg>
    </figure>
  </div>
</section>

<section class="section" id="integrations" aria-labelledby="int-title">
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

<!-- CUSTOMIZE: replace the remaining bracketed values (uptime, failover) with measured numbers before launch -->
<section class="section" aria-labelledby="ops-title">
  <div class="container">
    <header class="section__head" data-reveal>
      <?= sectionLabel('Reliability') ?>
      <h2 class="display" id="ops-title">Uptime and Response Times</h2>
    </header>
    <div class="notes">
      <?= statCard('Target Uptime', '[XX.X]%', 'Monthly availability target for the call path.', 'bolt') ?>
      <?= statCard('Response Latency', '900ms', 'Median time from end of caller speech to first audio reply.', 'clock') ?>
      <?= statCard('Failover', '[X]s', 'Time to route to voicemail or staff if a component is unavailable.', 'route') ?>
    </div>
    <p class="fine">Uptime and failover are placeholder values. Published figures will come from production monitoring.</p>
  </div>
</section>

<section class="section cta-band" aria-labelledby="cta-title">
  <div class="container">
    <div class="card card--mist card--lg" data-reveal>
      <h2 class="display" id="cta-title">Talk to Us About Your Setup</h2>
      <div class="btn-row"><?= button('Book a Demo', 'book-demo', 'primary', [], true) ?></div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
