<?php
/**
 * Loriva AI — shared content.
 *
 * CUSTOMIZE: almost all marketing copy that appears on more than one page lives here,
 * so you can edit wording, stats, integrations and testimonials in one place.
 *
 * Copy rules (brief §10): calm, plain English. Say "HIPAA-aware", never "HIPAA certified"
 * or "HIPAA compliant". No medical advice, no guaranteed outcomes.
 */

declare(strict_types=1);

/* ------------------------------------------------------------------
 * PROOF POINTS (home page stat row) — CUSTOMIZE
 * These are published as fact, so keep each one backed by measured pilot data.
 * Numeric values count up on scroll; commas and +/%/s suffixes are kept.
 * ------------------------------------------------------------------ */
$PROOF_POINTS = [
    ['value' => '99.2%',   'label' => 'LIVE CALLS ANSWERED',  'caption' => 'of inbound calls',            'icon' => 'phone-in'],
    ['value' => '1.8s',    'label' => 'FASTEST RESPONSE',     'caption' => 'average answer time',         'icon' => 'bolt'],
    ['value' => '12,400+', 'label' => 'APPOINTMENTS SECURED', 'caption' => 'bookings completed',          'icon' => 'calendar'],
    ['value' => '38%',     'label' => 'NO-SHOWS RECOVERED',   'caption' => 'through proactive outreach',  'icon' => 'refresh'],
];

/* What Loriva does (home §5.3) */
$FEATURES = [
    ['icon' => 'phone-in', 'title' => 'Answers every call',    'text' => 'Instant pickup, 24/7, with no IVR maze.'],
    ['icon' => 'calendar', 'title' => 'Books & reschedules',   'text' => 'Live provider availability, with no double-booking.'],
    ['icon' => 'chat',     'title' => 'Handles routine questions', 'text' => 'Hours, location, prep instructions and policies.'],
    ['icon' => 'bell',     'title' => 'Sends reminders',       'text' => 'SMS and email confirmations and reminders.'],
    ['icon' => 'refresh',  'title' => 'Recovers no-shows',     'text' => 'Automatic outreach to rebook missed appointments.'],
    ['icon' => 'shield',   'title' => 'Insurance & intake, with strict controls', 'text' => 'Benefits checks and pre-visit intake with minimum-necessary data handling.'],
];

/* Call flow (home §5.5, expanded on how-it-works). 'detail' only shows on how-it-works. */
$CALL_STEPS = [
    ['icon' => 'phone-in', 'title' => 'Call Received',
     'text' => 'A patient calls your clinic number. Loriva AI answers immediately: no hold time, no IVR maze.',
     'detail' => 'Calls route through your existing number. You choose when Loriva AI answers: after hours, during overflow, or always.'],
    ['icon' => 'wave', 'title' => 'Warm Greeting',
     'text' => "The AI introduces itself as your clinic's virtual receptionist and confirms the patient's reason for calling.",
     'detail' => 'The greeting, voice and clinic name are configured per location. Callers can ask for a person at any point.'],
    ['icon' => 'user', 'title' => 'Doctor & Visit Selection',
     'text' => 'The patient chooses their preferred provider and visit type in conversation. Insurance and contact details are collected.',
     'detail' => 'Only the fields your clinic marks as required are collected. Nothing clinical is asked or interpreted.'],
    ['icon' => 'calendar', 'title' => 'Real-Time Slot Verification',
     'text' => "Loriva AI checks live provider availability. The slot is locked the moment it's selected, so double-booking can't happen.",
     'detail' => 'Slots are held with a short lock while the caller confirms, then written to the booking record.'],
    ['icon' => 'queue', 'title' => 'Queue Position Assigned',
     'text' => 'The patient receives their queue number and estimated wait context. The booking is recorded in real time.',
     'detail' => 'Queue context is optional and can be turned off for clinics that do not run a walk-in or same-day queue.'],
    ['icon' => 'sms', 'title' => 'SMS Confirmation Sent',
     'text' => 'A summary SMS goes out right after the call with the date, time, provider and clinic contact details.',
     'detail' => 'Message templates are editable. Reminders follow on the schedule you set.'],
    ['icon' => 'dashboard', 'title' => 'Clinic Dashboard Updated',
     'text' => 'Your team sees the new booking in the live clinic dashboard, ready for review with full call context and intake data.',
     'detail' => 'Every call has a transcript and summary, visible only to roles you grant access.'],
];

/* Specialties (home §5.6 + specialties.php) */
$SPECIALTIES = [
    [
        'id' => 'dental', 'name' => 'Dental', 'icon' => 'tooth',
        'use' => 'Hygiene recalls and emergency triage to staff.',
        'intro' => 'Dental front desks juggle recalls, new-patient calls and urgent pain calls at the same time. Loriva AI takes the routine volume so your team can focus on the chair.',
        'workflows' => ['Six-month hygiene recall outreach', 'New-patient booking with insurance capture', 'Rescheduling and cancellation backfill', 'Pain or swelling calls routed straight to staff'],
        'calls' => ['"Can I move my cleaning to next week?"', '"Do you take my insurance?"', '"I chipped a tooth and it hurts." → transferred to staff'],
    ],
    [
        'id' => 'dermatology', 'name' => 'Dermatology', 'icon' => 'drop',
        'use' => 'Cosmetic vs. medical visit routing.',
        'intro' => 'Dermatology schedules mix medical and cosmetic visits with very different lengths and providers. Loriva AI asks the right scheduling questions and books the correct visit type.',
        'workflows' => ['Medical vs. cosmetic visit-type routing', 'Annual skin-check scheduling', 'Procedure prep instructions on request', 'Questions about a changing mole routed to staff'],
        'calls' => ['"I want to book a skin check."', '"What should I do before my procedure?"', '"A spot on my arm has changed." → transferred to staff'],
    ],
    [
        'id' => 'med-spa', 'name' => 'Med-Spas', 'icon' => 'sparkle',
        'use' => 'Consult bookings and package rebooking.',
        'intro' => 'Med-spa revenue depends on consults and repeat visits. Loriva AI books consults, rebooks package sessions and answers policy questions in a calm, on-brand voice.',
        'workflows' => ['Consultation booking by service and provider', 'Package and series rebooking', 'Deposit and cancellation policy questions', 'Post-treatment concerns routed to staff'],
        'calls' => ['"I\'d like a consult for laser treatment."', '"When is my next session in the package?"', '"My skin is reacting after treatment." → transferred to staff'],
    ],
    [
        'id' => 'physical-therapy', 'name' => 'Physical Therapy', 'icon' => 'activity',
        'use' => 'Plan-of-care visit scheduling.',
        'intro' => 'PT patients often need a series of visits over several weeks. Loriva AI schedules plan-of-care visits, fills cancellations and keeps patients on track with reminders.',
        'workflows' => ['Recurring plan-of-care visit scheduling', 'Cancellation backfill from a waitlist', 'Referral intake (non-clinical fields only)', 'Questions about pain or injury routed to staff'],
        'calls' => ['"Can I book my next three sessions?"', '"I need to move Thursday\'s visit."', '"My knee is worse since last session." → transferred to staff'],
    ],
];

/* Technology stack (home §5.7 + technology.php) — CUSTOMIZE vendor names to match your deployment */
$TECH_STACK = [
    ['icon' => 'phone',    'mono' => 'VOICE',   'title' => 'Voice Infrastructure', 'vendor' => 'Twilio',            'text' => 'Carrier-grade call routing.'],
    ['icon' => 'mic',      'mono' => 'STT',     'title' => 'Speech-to-Text',       'vendor' => 'Whisper via Groq',   'text' => 'Optimized for low-latency recognition.'],
    ['icon' => 'speaker',  'mono' => 'TTS',     'title' => 'Text-to-Speech',       'vendor' => 'ElevenLabs',         'text' => 'Natural, clinic-appropriate voice.'],
    ['icon' => 'cpu',      'mono' => 'LLM',     'title' => 'AI Orchestration',     'vendor' => 'LLM + Redis',        'text' => 'LLM-driven conversation with session memory via Redis.'],
    ['icon' => 'database', 'mono' => 'DB',      'title' => 'Booking Storage',      'vendor' => 'PostgreSQL',         'text' => 'Structured, auditable appointment records.'],
    ['icon' => 'mail',     'mono' => 'NOTIFY',  'title' => 'Notifications',        'vendor' => 'Twilio SMS + SendGrid', 'text' => 'Immediate confirmations by SMS and email.'],
];

/* Integrations — text wordmarks only (no official logos unless licensed). CUSTOMIZE */
$INTEGRATIONS = [
    ['name' => 'Epic',                   'type' => 'EHR'],
    ['name' => 'Oracle Health (Cerner)', 'type' => 'EHR'],
    ['name' => 'Twilio',                 'type' => 'Telephony'],
    ['name' => 'Calendly',               'type' => 'Scheduling'],
    ['name' => 'Acuity',                 'type' => 'Scheduling'],
    ['name' => 'Slack',                  'type' => 'Team alerts'],
];

/* Security checklist (home §5.9 + security.php) */
$SECURITY_POINTS = [
    'Encryption in transit and at rest',
    'Role-based access',
    'Audit logs',
    'Minimum-necessary data collection',
    'Configurable data retention',
    'BAA available on request',
];

/* ------------------------------------------------------------------
 * TESTIMONIALS — sample quotes written for layout.
 * Before launch, replace them with real quotes your pilot clinics have approved in
 * writing, then set $TESTIMONIALS_ARE_SAMPLES = false. Publishing invented reviews
 * as real ones is deceptive (and in the US, the FTC treats it as unlawful).
 * To show a real person's photo, add 'photo' => 'assets/img/testimonials/name.webp'
 * (square, at least 160px) and 'name' => 'Their Name' — only with their consent.
 * ------------------------------------------------------------------ */
$TESTIMONIALS_ARE_SAMPLES = true;
$TESTIMONIALS = [
    [
        'quote'  => "Monday mornings used to start with every line on hold before we'd unlocked the door. Now the routine bookings are done before my team sits down, and we get a short list of the calls that actually need us.",
        'role'   => 'Practice Manager',
        'clinic' => 'Two-location dental practice',
        'icon'   => 'tooth',
    ],
    [
        'quote'  => "What won us over was the hand-off. A patient described a mole that had changed, and it didn't try to be clever. It took her details, marked the call urgent and put her straight through to our nurse.",
        'role'   => 'Clinic Director',
        'clinic' => 'Dermatology clinic',
        'icon'   => 'drop',
    ],
    [
        'quote'  => "Package clients used to drift off after the second session. The reminder calls bring plenty of them back, and nobody here has to chase them anymore.",
        'role'   => 'Owner',
        'clinic' => 'Med-spa',
        'icon'   => 'sparkle',
    ],
    [
        'quote'  => "Our patients book eight or ten visits at a time around work and school runs. Loriva sorts out that back-and-forth on the phone, and the front desk just checks the plan.",
        'role'   => 'Front Desk Lead',
        'clinic' => 'Physical therapy clinic',
        'icon'   => 'activity',
    ],
];

/* Hero rotating lines (home page) — CUSTOMIZE */
$HERO_LINES = [
    'Your Front Desk, Always On.',
    'Every Call. Every Booking.',
    'Never Miss a Patient Call.',
    'Book More. Hold Less.',
    'The Voice Your Clinic Trusts.',
    'From Call to Confirmed Visit.',
];

/* FAQ (how-it-works.php) */
$FAQ = [
    ['q' => 'Does Loriva AI give medical advice?', 'a' => 'No. Loriva AI never gives medical advice, diagnoses or treatment guidance. Clinical questions, emergencies and anything unclear are transferred to your staff.'],
    ['q' => 'What happens if a caller asks for a person?', 'a' => 'Loriva AI transfers the call to your staff right away, with a short summary of the conversation so far. If no one is available, it takes a message and flags it for follow-up.'],
    ['q' => 'Does it replace our existing phone number?', 'a' => 'No. Calls are forwarded from your current number. You decide when Loriva AI answers: after hours, during busy periods, or all the time.'],
    ['q' => 'Which scheduling systems does it work with?', 'a' => 'Loriva AI connects to common EHR and scheduling tools. Availability of each integration varies by deployment; we confirm what is supported for your clinic during the demo.'],
    ['q' => 'How is patient data protected?', 'a' => 'Data is encrypted in transit and at rest, access is role-based, every action is logged, and only the minimum necessary information is collected. A BAA is available on request.'],
    ['q' => 'How long does a pilot take to set up?', 'a' => 'Timelines depend on your phone setup and integrations. We walk through a realistic plan for your clinic on the demo call.'],
];
