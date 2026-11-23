<?php
/**
 * Site footer + the global "Hear a Sample Call" dialog + the "Let's talk" pop-up.
 * The faint waveform floor is drawn by assets/js/footer.js, pauses off-screen and is
 * disabled under prefers-reduced-motion.
 */
declare(strict_types=1);
?>
</main>

<footer class="footer" data-footer>
  <!-- Faint waveform floor (footer.js). Hidden under reduced motion. -->
  <div class="footer__ambient" aria-hidden="true">
    <div class="footer__floor"><canvas class="footer__wave" data-footer-wave></canvas></div>
  </div>

  <div class="container footer__inner">
    <div class="footer__top">
      <div class="footer__about">
        <a class="footer__logo" href="<?= e(url()) ?>" aria-label="Loriva AI home"><?= logo('light') ?></a>
        <p class="footer__desc">An AI voice agent for dental and specialty clinics. It answers every call, books and reminds, and hands clinical questions to your staff with full context.</p>
        <a class="footer__mail" href="mailto:<?= e($LORIVA['email']) ?>"><?= icon('mail', 18) ?><?= e($LORIVA['email']) ?></a>
      </div>

      <div class="footer__cta">
        <h2 class="footer__cta-title">See Loriva AI on your clinic's phone line.</h2>
        <p class="footer__cta-text">30 minutes, built around your visit types and call volume.</p>
        <?= button('Book a Demo', 'book-demo', 'light', [], true) ?>
      </div>
    </div>

    <nav class="footer__columns" aria-label="Footer">
      <?php foreach ($LORIVA['footer_columns'] as $heading => $links): ?>
      <div class="footer__col">
        <h3 class="footer__col-title"><?= e($heading) ?></h3>
        <ul role="list">
          <?php foreach ($links as [$label, $href]): ?>
          <li><a href="<?= e(url($href)) ?>"><?= e($label) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php endforeach; ?>
    </nav>

    <ul class="footer__trust" role="list" aria-label="Data controls">
      <li><?= icon('shield', 16) ?>HIPAA-aware data controls</li>
      <li><?= icon('lock', 16) ?>Encryption in transit and at rest</li>
      <li><?= icon('key', 16) ?>Role-based access</li>
      <li><?= icon('file', 16) ?>Audit logs</li>
      <li><?= icon('check', 16) ?>BAA available on request</li>
    </ul>

    <div class="footer__bottom">
      <p class="footer__legal">
        <span>© <?= date('Y') ?> Loriva AI. All rights reserved.</span>
        <a href="<?= e(url('privacy')) ?>">Privacy Policy</a>
        <a href="<?= e(url('terms')) ?>">Terms of Service</a>
      </p>
      <ul class="footer__social" role="list">
        <?php foreach ($LORIVA['social'] as $s): ?>
        <li><a href="<?= e($s['href']) ?>" aria-label="<?= e($s['label']) ?>"<?= $s['href'] !== '#' ? ' rel="noopener" target="_blank"' : '' ?>><?= icon($s['icon'], 20) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</footer>

<!-- Sample call dialog: native <dialog> gives focus containment + Esc to close. -->
<dialog class="modal" id="sample-call" aria-labelledby="sample-title" data-sample-dialog>
  <div class="modal__head">
    <div>
      <p class="label">Sample call</p>
      <h2 class="modal__title" id="sample-title">A routine booking, start to finish</h2>
    </div>
    <button class="icon-btn" type="button" aria-label="Close sample call" data-sample-close><?= icon('close') ?></button>
  </div>
  <div class="player" data-player>
    <!-- CUSTOMIZE: drop a recording at assets/audio/sample-call.mp3 -->
    <audio preload="none" src="<?= e(url('assets/audio/sample-call.mp3')) ?>" data-audio></audio>
    <button class="player__play" type="button" aria-label="Play sample call" data-play><?= icon('play', 20, 'icon icon--play') ?><?= icon('pause', 20, 'icon icon--pause') ?></button>
    <div class="player__track">
      <input class="player__seek" type="range" min="0" max="100" value="0" step="0.1" aria-label="Seek" data-seek>
      <p class="player__time"><span data-time-current>0:00</span> / <span data-time-total>0:00</span></p>
    </div>
  </div>
  <p class="player__note" data-audio-note hidden>Audio sample coming soon. The transcript below shows the full call.</p>
  <h3 class="modal__sub">Transcript</h3>
  <ol class="transcript" role="list">
    <li><b>Loriva AI</b><span>Hi! You've reached Bright Smile Dental. I'm the clinic's virtual receptionist. How can I help today?</span></li>
    <li><b>Caller</b><span>Hi, I'd like to book a cleaning with Dr. Patel.</span></li>
    <li><b>Loriva AI</b><span>Happy to help. Let me check Dr. Patel's availability… I have Tuesday at 10:30 AM or Thursday at 2:00 PM.</span></li>
    <li><b>Caller</b><span>Tuesday works.</span></li>
    <li><b>Loriva AI</b><span>Tuesday at 10:30 AM works. Shall I confirm? I'll just need your name, date of birth and the best number for a text confirmation.</span></li>
    <li><b>Caller</b><span>Yes, please.</span></li>
    <li><b>Loriva AI</b><span>You're all set. A confirmation text is on its way. If anything clinical comes up before your visit, I can connect you with our team.</span></li>
  </ol>
  <p class="modal__fine">Fictional clinic and caller. Loriva AI never gives medical advice.</p>
</dialog>

<?php require __DIR__ . '/lead-modal.php'; ?>

</body>
</html>
