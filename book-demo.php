<?php
declare(strict_types=1);
require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/forms.php';

// Session-backed CSRF token + render timestamp (time-to-submit check).
$csrf = csrf_token();
form_started('demo');
$flash  = flash_get('demo') ?? [];
$old    = $flash['old'] ?? [];
$errors = $flash['errors'] ?? [];

// CUSTOMIZE: specialty and location options (must match handlers/demo-request.php)
$specialties = ['Dental', 'Dermatology', 'Med-Spa', 'Physical Therapy', 'Other'];
$locations   = ['1', '2–5', '6–20', '21+'];

$page = [
    'title'       => 'Book a Demo',
    'description' => 'Book a Loriva AI demo. See how the AI voice agent answers calls, books appointments and hands clinical questions to your staff.',
    'path'        => 'book-demo',
];
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';

/** Field helper: value + error state from the no-JS flash. */
$val = fn (string $k): string => e((string) ($old[$k] ?? ''));
$err = function (string $k) use ($errors): string {
    return isset($errors[$k]) ? '<p class="field__error" id="' . e($k) . '-error">' . e($errors[$k]) . '</p>' : '';
};
$invalid = fn (string $k): string => isset($errors[$k]) ? ' aria-invalid="true" aria-describedby="' . e($k) . '-error"' : '';
$cls = fn (string $k): string => isset($errors[$k]) ? ' has-error' : '';
?>

<section class="page-hero" aria-labelledby="page-title">
  <div class="container page-hero__inner">
    <?= sectionLabel('Book a Demo') ?>
    <?= displayTitle('See Loriva AI Answer Calls for Your Clinic', 'h1', 'display-hero', 'page-title') ?>
    <p class="sub prose">Tell us a little about your clinic. We'll set up a short call and show Loriva AI working with your visit types.</p>
  </div>
</section>

<section class="section" aria-label="Demo request">
  <div class="container demo-layout">
    <form class="card form" method="post" action="<?= e(url('handlers/demo-request.php')) ?>" data-demo-form>
      <div class="form__status<?= !empty($flash['type']) ? ' form__status--' . e($flash['type']) : '' ?>" role="status" tabindex="-1" data-form-status<?= empty($flash['message']) ? ' hidden' : '' ?>><?= e($flash['message'] ?? '') ?></div>

      <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
      <!-- Honeypot: humans never see or fill this -->
      <div class="hp" aria-hidden="true">
        <label for="website">Website</label>
        <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
      </div>

      <div class="form__row form__row--2">
        <div class="field<?= $cls('name') ?>">
          <label class="field__label" for="name">Full name</label>
          <input class="field__input" id="name" name="name" type="text" autocomplete="name" required maxlength="100" value="<?= $val('name') ?>"<?= $invalid('name') ?>>
          <?= $err('name') ?>
        </div>
        <div class="field<?= $cls('email') ?>">
          <label class="field__label" for="email">Work email</label>
          <input class="field__input" id="email" name="email" type="email" autocomplete="email" required maxlength="254" value="<?= $val('email') ?>"<?= $invalid('email') ?>>
          <?= $err('email') ?>
        </div>
      </div>

      <div class="field<?= $cls('clinic') ?>">
        <label class="field__label" for="clinic">Clinic name</label>
        <input class="field__input" id="clinic" name="clinic" type="text" autocomplete="organization" required maxlength="150" value="<?= $val('clinic') ?>"<?= $invalid('clinic') ?>>
        <?= $err('clinic') ?>
      </div>

      <div class="form__row form__row--2">
        <div class="field<?= $cls('specialty') ?>">
          <label class="field__label" for="specialty">Specialty</label>
          <select class="field__input" id="specialty" name="specialty" required<?= $invalid('specialty') ?>>
            <option value="">Select a specialty</option>
            <?php foreach ($specialties as $s): ?>
            <option value="<?= e($s) ?>"<?= ($old['specialty'] ?? '') === $s ? ' selected' : '' ?>><?= e($s) ?></option>
            <?php endforeach; ?>
          </select>
          <?= $err('specialty') ?>
        </div>
        <div class="field<?= $cls('locations') ?>">
          <label class="field__label" for="locations">Number of locations</label>
          <select class="field__input" id="locations" name="locations" required<?= $invalid('locations') ?>>
            <option value="">Select</option>
            <?php foreach ($locations as $l): ?>
            <option value="<?= e($l) ?>"<?= ($old['locations'] ?? '') === $l ? ' selected' : '' ?>><?= e($l) ?></option>
            <?php endforeach; ?>
          </select>
          <?= $err('locations') ?>
        </div>
      </div>

      <div class="field<?= $cls('phone') ?>">
        <label class="field__label" for="phone">Phone <span class="opt">(optional)</span></label>
        <input class="field__input" id="phone" name="phone" type="tel" autocomplete="tel" maxlength="30" value="<?= $val('phone') ?>"<?= $invalid('phone') ?>>
        <?= $err('phone') ?>
      </div>

      <div class="field<?= $cls('message') ?>">
        <label class="field__label" for="message">What would you like to see? <span class="opt">(optional)</span></label>
        <textarea class="field__input" id="message" name="message" maxlength="2000" aria-describedby="message-hint<?= isset($errors['message']) ? ' message-error' : '' ?>"<?= isset($errors['message']) ? ' aria-invalid="true"' : '' ?> data-hint="message-hint"><?= $val('message') ?></textarea>
        <p class="field__hint" id="message-hint">Up to 2,000 characters.</p>
        <?= $err('message') ?>
      </div>

      <p class="form__phi"><?= icon('shield', 20) ?><span><strong>Please don't include any patient information.</strong> This form is for clinic and contact details only. We never need patient names, dates of birth or health details to set up a demo.</span></p>

      <div>
        <?= button('Request a Demo', '', 'primary', ['type' => 'submit'], true) ?>
      </div>
      <p class="field__hint">By submitting, you agree to our <a href="<?= e(url('privacy')) ?>">Privacy Policy</a>.</p>
    </form>

    <aside aria-labelledby="expect-title">
      <?= sectionLabel('What to Expect') ?>
      <h2 class="h" id="expect-title">Your demo, step by step</h2>
      <ol class="expect mt-6" role="list">
        <li><div><b>A reply within one business day</b><span>We'll confirm a time that suits your front desk.</span></div></li>
        <li><div><b>A 30-minute call</b><span>We walk through your call volume, visit types and current phone setup.</span></div></li>
        <li><div><b>A live sample call</b><span>Hear Loriva AI book, reschedule and hand off a clinical question.</span></div></li>
        <li><div><b>A pilot plan</b><span>If it's a fit, we outline integrations, escalation rules and timelines.</span></div></li>
      </ol>
      <div class="card card--mist mt-8">
        <p class="label">Prefer Email?</p>
        <p class="mt-2"><a href="mailto:<?= e($LORIVA['email']) ?>"><?= e($LORIVA['email']) ?></a></p>
      </div>
    </aside>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
