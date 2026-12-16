<?php
/**
 * Demo dashboard shown under the home hero: an HTML/CSS mock of the clinic's
 * front-desk view, not a screenshot, so it stays crisp and themeable.
 *
 * Everything here is SAMPLE data. Callers are shown as "New patient" /
 * "Existing patient" with masked numbers. Never put real names or other
 * patient details in this mock.
 * CUSTOMIZE: the arrays below.
 */
declare(strict_types=1);

$demoKpis = [
    ['icon' => 'phone-in', 'label' => 'Calls answered', 'value' => '128', 'note' => 'Today'],
    ['icon' => 'calendar', 'label' => 'Appointments booked', 'value' => '46', 'note' => 'Today'],
    ['icon' => 'handoff',  'label' => 'Sent to staff', 'value' => '7', 'note' => 'With summary'],
    ['icon' => 'clock',    'label' => 'Avg. pickup', 'value' => '<1 s', 'note' => 'All lines'],
];

// status: booked | moved | staff | reminder
$demoCalls = [
    ['who' => 'New patient',      'num' => '••• 0142', 'reason' => 'Cleaning & exam',  'time' => '10:31', 'status' => 'booked',   'tag' => 'Booked'],
    ['who' => 'Existing patient', 'num' => '••• 0163', 'reason' => 'Move Thursday visit', 'time' => '10:24', 'status' => 'moved',    'tag' => 'Rescheduled'],
    ['who' => 'Existing patient', 'num' => '••• 0107', 'reason' => 'Tooth pain question', 'time' => '10:18', 'status' => 'staff',    'tag' => 'Sent to staff'],
    ['who' => 'New patient',      'num' => '••• 0188', 'reason' => 'Skin check',       'time' => '10:09', 'status' => 'booked',   'tag' => 'Booked'],
    ['who' => 'Existing patient', 'num' => '••• 0125', 'reason' => 'Reminder reply',   'time' => '09:57', 'status' => 'reminder', 'tag' => 'Confirmed'],
];

$demoNav = [
    'Front desk' => [['dashboard', 'Overview', true], ['phone', 'Live calls', false], ['calendar', 'Bookings', false], ['clock', 'Call history', false]],
    'Clinic'     => [['users', 'Providers', false], ['handoff', 'Escalations', false], ['bell', 'Reminders', false], ['key', 'Settings', false]],
];
?>
<figure class="demo" data-reveal>
  <figcaption class="visually-hidden">
    Example of the Loriva AI clinic dashboard with sample data: calls answered today, appointments booked,
    calls sent to staff, a list of recent calls, and a live call where Loriva AI holds a Tuesday 10:30 AM slot.
  </figcaption>

  <div class="demo__frame" aria-hidden="true">
    <div class="demo__bar">
      <span class="demo__dots"><i></i><i></i><i></i></span>
      <span class="demo__url"><?= icon('lock', 12) ?>app.loriva.ai/front-desk</span>
      <span class="demo__bar-end"></span>
    </div>

    <div class="demo__app">
      <!-- Sidebar -->
      <aside class="demo__side">
        <span class="demo__brand"><?= logo('light') ?></span>
        <?php foreach ($demoNav as $group => $items): ?>
        <p class="demo__group"><?= e($group) ?></p>
        <ul class="demo__nav">
          <?php foreach ($items as [$ic, $label, $on]): ?>
          <li class="<?= $on ? 'is-on' : '' ?>"><?= icon($ic, 15) ?><?= e($label) ?></li>
          <?php endforeach; ?>
        </ul>
        <?php endforeach; ?>
        <div class="demo__line">
          <span class="demo__live-dot"></span>
          <span><b>Main line</b>Answering · 2 calls live</span>
        </div>
      </aside>

      <!-- Main -->
      <div class="demo__main">
        <div class="demo__head">
          <div>
            <p class="demo__title">Overview</p>
            <p class="demo__sub">Bright Smile Dental · Today</p>
          </div>
          <div class="demo__head-end">
            <span class="demo__pill"><span class="demo__live-dot"></span>Live</span>
            <span class="demo__avatar">FD</span>
          </div>
        </div>

        <div class="demo__kpis">
          <?php foreach ($demoKpis as $k): ?>
          <div class="demo__kpi">
            <span class="demo__kpi-icon"><?= icon($k['icon'], 15) ?></span>
            <span class="demo__kpi-label"><?= e($k['label']) ?></span>
            <span class="demo__kpi-value"><?= e($k['value']) ?></span>
            <span class="demo__kpi-note"><?= e($k['note']) ?></span>
          </div>
          <?php endforeach; ?>
        </div>

        <div class="demo__cols">
          <!-- Recent calls -->
          <section class="demo__panel">
            <div class="demo__panel-head">
              <p>Recent calls</p>
              <span class="demo__tabs"><b>All</b><span>Booked</span><span>Staff</span></span>
            </div>
            <ul class="demo__calls">
              <?php foreach ($demoCalls as $c): ?>
              <li>
                <span class="demo__call-icon demo__call-icon--<?= e($c['status']) ?>"><?= icon($c['status'] === 'staff' ? 'handoff' : 'phone-in', 14) ?></span>
                <span class="demo__call-who"><b><?= e($c['who']) ?></b><?= e($c['num']) ?> · <?= e($c['reason']) ?></span>
                <span class="demo__tag demo__tag--<?= e($c['status']) ?>"><?= e($c['tag']) ?></span>
                <span class="demo__time"><?= e($c['time']) ?></span>
              </li>
              <?php endforeach; ?>
            </ul>
          </section>

          <!-- Live call -->
          <section class="demo__panel demo__panel--live">
            <div class="demo__panel-head">
              <p>Live call</p>
              <span class="demo__timer">02:14</span>
            </div>
            <div class="demo__caller">
              <span class="demo__avatar demo__avatar--soft"><?= icon('user', 15) ?></span>
              <span><b>New patient</b>••• 0142 · Cleaning &amp; exam</span>
              <span class="demo__wave"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></span>
            </div>
            <ul class="demo__chat">
              <li class="demo__msg demo__msg--ai">Hi, you've reached Bright Smile Dental. How can I help?</li>
              <li class="demo__msg">I'd like to book a cleaning next week.</li>
              <li class="demo__msg demo__msg--ai">Dr. Patel has Tuesday at 10:30 AM. Shall I confirm?</li>
            </ul>
            <div class="demo__slot">
              <?= icon('calendar', 16) ?>
              <span><b>Slot held · Tue 10:30 AM</b>Dr. Patel · Hygiene, 60 min</span>
            </div>
            <div class="demo__actions">
              <span class="demo__btn">Listen</span>
              <span class="demo__btn demo__btn--solid">Take over</span>
            </div>
          </section>
        </div>
      </div>
    </div>
  </div>

  <!-- Floating confirmation card -->
  <div class="demo__toast" aria-hidden="true">
    <span class="demo__toast-icon"><?= icon('sms', 16) ?></span>
    <span><b>Booking confirmed</b>SMS sent to patient · 10:31 AM</span>
  </div>
</figure>
