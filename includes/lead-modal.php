<?php
/**
 * "Let's talk" pop-up: contact form (left) + 30-minute demo time picker (right).
 *
 * - Opens automatically once per visit (config: $LORIVA['lead_modal']) and whenever a
 *   "Book a Demo" link is clicked. Without JS it never shows; /book-demo still works.
 * - The CSRF token is fetched from handlers/session.php when the pop-up opens, so pages
 *   don't need to start a session just to render.
 * - Submits to handlers/demo-request.php (form=lead). The picked time is sent as a
 *   preferred slot; your team confirms it by email.
 * - No patient information is collected.
 *
 * CUSTOMIZE: copy below, intents, country codes; slot hours in includes/config.php.
 */
declare(strict_types=1);

$lead = $LORIVA['lead_modal'];
$intents = [
    'demo'       => 'Book a demo',
    'pricing'    => 'Request pricing',
    'expert'     => 'Talk to an expert',
    'assessment' => 'Free assessment',
];
// Country calling codes — CUSTOMIZE order (first = default)
$countryCodes = [
    '+1'   => ['US', 'United States / Canada'],
    '+44'  => ['UK', 'United Kingdom'],
    '+61'  => ['AU', 'Australia'],
    '+971' => ['AE', 'United Arab Emirates'],
    '+966' => ['SA', 'Saudi Arabia'],
    '+92'  => ['PK', 'Pakistan'],
    '+91'  => ['IN', 'India'],
];
?>
<dialog class="lead" id="lead-modal" aria-labelledby="lead-title" data-lead
  data-session-url="<?= e(url('handlers/session.php')) ?>"
  data-auto-open="<?= $lead['auto_open'] && current_page() !== 'book-demo' ? '1' : '0' ?>"
  data-delay="<?= (int) $lead['delay_ms'] ?>"
  data-slot-start="<?= e($lead['slot_start']) ?>"
  data-slot-end="<?= e($lead['slot_end']) ?>"
  data-days-ahead="<?= (int) $lead['days_ahead'] ?>">

  <button class="icon-btn lead__close" type="button" aria-label="Close" data-lead-close><?= icon('close', 20) ?></button>

  <div class="lead__grid">
    <!-- Left: contact form -->
    <div class="lead__aside">
      <p class="label">Let's Talk</p>
      <h2 class="lead__title" id="lead-title">See What Loriva AI Can Do for Your Clinic</h2>
      <p class="lead__intro">Leave your details and we'll get in touch, or pick a time on the calendar.</p>

      <form class="lead__form" method="post" action="<?= e(url('handlers/demo-request.php')) ?>" data-lead-form novalidate>
        <input type="hidden" name="form" value="lead">
        <input type="hidden" name="csrf_token" value="" data-lead-csrf>
        <input type="hidden" name="slot" value="" data-lead-slot>
        <input type="hidden" name="tz" value="" data-lead-tz>
        <div class="hp" aria-hidden="true">
          <label for="lead-website">Website</label>
          <input type="text" id="lead-website" name="website" tabindex="-1" autocomplete="off">
        </div>

        <fieldset class="lead__intents">
          <legend class="field__label">I would like to</legend>
          <div class="pills">
            <?php $first = true; foreach ($intents as $value => $label): ?>
            <label class="pill">
              <input type="radio" name="intent" value="<?= e($value) ?>"<?= $first ? ' checked' : '' ?>>
              <span><?= e($label) ?></span>
            </label>
            <?php $first = false; endforeach; ?>
          </div>
        </fieldset>

        <div class="field">
          <label class="field__label" for="lead-name">Name <span class="req" aria-hidden="true">*</span></label>
          <input class="field__input" id="lead-name" name="name" type="text" autocomplete="name" placeholder="Your full name" required maxlength="100">
        </div>
        <div class="field">
          <label class="field__label" for="lead-email">Email <span class="req" aria-hidden="true">*</span></label>
          <input class="field__input" id="lead-email" name="email" type="email" autocomplete="email" placeholder="you@clinic.com" required maxlength="254">
        </div>
        <div class="field">
          <label class="field__label" for="lead-phone">Phone number <span class="req" aria-hidden="true">*</span></label>
          <div class="phone">
            <label class="visually-hidden" for="lead-cc">Country code</label>
            <select class="field__input phone__cc" id="lead-cc" name="country_code" autocomplete="tel-country-code">
              <?php foreach ($countryCodes as $code => [$short, $country]): ?>
              <option value="<?= e($code) ?>" title="<?= e($country) ?>"><?= e($short) ?> <?= e($code) ?></option>
              <?php endforeach; ?>
            </select>
            <input class="field__input" id="lead-phone" name="phone" type="tel" autocomplete="tel-national" inputmode="tel" placeholder="Phone number" required maxlength="20">
          </div>
        </div>

        <p class="lead__picked" data-lead-picked hidden>
          <?= icon('calendar', 18) ?>
          <span data-lead-picked-text></span>
          <button type="button" class="lead__picked-clear" data-lead-clear aria-label="Clear selected time"><?= icon('close', 16) ?></button>
        </p>

        <div class="form__status" role="status" tabindex="-1" data-form-status hidden></div>

        <button class="btn btn--primary lead__submit" type="submit">
          <span class="btn__label" data-lead-submit-label>Request a call back</span>
        </button>
        <p class="lead__fine"><span class="req" aria-hidden="true">*</span> Required. We only use these details to contact you about Loriva AI. Please don't include any patient information.</p>
      </form>

      <div class="lead__done" data-lead-done hidden tabindex="-1">
        <span class="lead__done-icon"><?= icon('check', 28) ?></span>
        <h3 class="h-sm">Thanks, we've got it.</h3>
        <p data-lead-done-text>We'll be in touch within one business day.</p>
        <button class="btn btn--secondary" type="button" data-lead-close>Close</button>
      </div>
    </div>

    <!-- Right: demo time picker -->
    <div class="lead__booking">
      <div class="lead__booking-head">
        <span class="icon-tile"><?= icon('calendar') ?></span>
        <div>
          <h3 class="lead__booking-title">Book a 30-Minute Demo</h3>
          <p class="lead__booking-sub">Pick a time that works for you, and we'll walk through your clinic's calls live.</p>
        </div>
        <?php if ($lead['cal_link'] !== ''): ?>
        <a class="lead__cal-link" href="https://cal.com/<?= e($lead['cal_link']) ?>" target="_blank" rel="noopener">Open in Cal.com <?= icon('arrow-up', 16) ?></a>
        <?php endif; ?>
      </div>

      <div class="lead__meta">
        <span><?= icon('clock', 18) ?>30 min</span>
        <span><?= icon('phone', 18) ?>Video or phone call</span>
        <span><?= icon('pin', 18) ?><span data-lead-tz-label>Your local time</span></span>
      </div>

      <div class="lead__picker">
        <div class="cal" data-cal>
          <div class="cal__head">
            <p class="cal__month" aria-live="polite" data-cal-month></p>
            <div class="cal__nav">
              <button class="cal__arrow" type="button" aria-label="Previous month" data-cal-prev><?= icon('chevron-left', 18) ?></button>
              <button class="cal__arrow" type="button" aria-label="Next month" data-cal-next><?= icon('chevron-right', 18) ?></button>
            </div>
          </div>
          <div class="cal__weekdays" aria-hidden="true">
            <span>Sun</span><span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span>
          </div>
          <div class="cal__grid" role="group" aria-label="Choose a date" data-cal-grid></div>
        </div>

        <div class="slots">
          <div class="slots__head">
            <p class="slots__day" data-slots-day>Pick a date</p>
            <div class="seg" role="group" aria-label="Time format">
              <button type="button" class="seg__btn" aria-pressed="true" data-hour-format="12">12h</button>
              <button type="button" class="seg__btn" aria-pressed="false" data-hour-format="24">24h</button>
            </div>
          </div>
          <div class="slots__list" role="list" data-slots></div>
        </div>
      </div>
    </div>
  </div>
</dialog>
