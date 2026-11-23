<?php
/**
 * Demo request handler (POST only).
 *
 * Security: CSRF token (session), honeypot, minimum time-to-submit, per-session + per-IP
 * rate limit, server-side validation with length limits, header-injection safe mail.
 * Responds with JSON for fetch() submits and a redirect + flash for no-JS submits.
 *
 * Mail transport is chosen by MAIL_DRIVER in .env:
 *   sendgrid  SendGrid v3 API (SENDGRID_API_KEY)
 *   smtp      PHPMailer over SMTP (composer require phpmailer/phpmailer; SMTP_* keys)
 *   log       write to storage/demo-requests.log (local development only)
 * Credentials always come from .env, never from code.
 */
declare(strict_types=1);

require dirname(__DIR__) . '/includes/config.php';
require dirname(__DIR__) . '/includes/forms.php';

$wantsJson = str_contains((string) ($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json')
    || ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch';

/** Send the response in the right shape and stop. */
function respond(bool $ok, string $message, array $errors = [], array $old = [], int $status = 200): never
{
    global $wantsJson;
    $csrf = csrf_rotate();
    if ($wantsJson) {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        echo json_encode(['ok' => $ok, 'message' => $message, 'errors' => (object) $errors, 'csrf' => $csrf]);
        exit;
    }
    flash_set('demo', [
        'type' => $ok ? 'success' : 'error',
        'message' => $message,
        'errors' => $errors,
        'old' => $ok ? [] : $old,
    ]);
    header('Location: ' . url('book-demo'), true, 303);
    exit;
}

// --- Method --------------------------------------------------------------
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Method Not Allowed';
    exit;
}

loriva_session();

// --- CSRF ----------------------------------------------------------------
if (!csrf_valid($_POST['csrf_token'] ?? null)) {
    respond(false, 'Your session expired. Please submit the form again.', [], [], 419);
}

// --- Spam checks ---------------------------------------------------------
$successMessage = "Thanks! We've received your request and will reply within one business day.";
if (trim((string) ($_POST['website'] ?? '')) !== '') {
    respond(true, $successMessage); // honeypot: pretend success, send nothing
}
$formType = ($_POST['form'] ?? 'demo') === 'lead' ? 'lead' : 'demo';
if (form_too_fast($formType)) {
    respond(false, 'That was very quick. Please review your details and submit again.', [], [], 422);
}

// --- Validate & sanitize -------------------------------------------------
$allowedSpecialties = ['Dental', 'Dermatology', 'Med-Spa', 'Physical Therapy', 'Other'];
$allowedLocations   = ['1', '2–5', '6–20', '21+'];
$allowedIntents     = ['demo' => 'Book a demo', 'pricing' => 'Request pricing', 'expert' => 'Talk to an expert', 'assessment' => 'Free assessment'];

$clean = static function (string $key, int $max): string {
    $v = (string) ($_POST[$key] ?? '');
    $v = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $v) ?? '';   // strip control chars (keep \n in message)
    $v = trim($v);
    return mb_substr($v, 0, $max);
};
$oneLine = static fn (string $v): string => trim(preg_replace('/\s+/u', ' ', $v) ?? '');

$errors = [];

if ($formType === 'lead') {
    // "Let's talk" pop-up: name, email, phone (+ code), intent, optional preferred slot.
    $data = [
        'name'         => $oneLine($clean('name', 100)),
        'email'        => $oneLine($clean('email', 254)),
        'country_code' => $oneLine($clean('country_code', 5)),
        'phone'        => $oneLine($clean('phone', 20)),
        'intent'       => $oneLine($clean('intent', 20)),
        'slot'         => $oneLine($clean('slot', 40)),
        'tz'           => $oneLine($clean('tz', 64)),
    ];
    if (mb_strlen($data['name']) < 2) {
        $errors['name'] = 'Please enter your name.';
    }
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email.';
    }
    if (!preg_match('/^\+\d{1,4}$/', $data['country_code'])) {
        $errors['country_code'] = 'Please choose a country code.';
    }
    $digits = preg_replace('/\D/', '', $data['phone']) ?? '';
    if (!preg_match('/^[0-9().\-\s]{6,20}$/', $data['phone']) || strlen($digits) < 6 || strlen($digits) > 15) {
        $errors['phone'] = 'Please enter a valid phone number.';
    }
    if (!isset($allowedIntents[$data['intent']])) {
        $data['intent'] = 'demo';
    }
    $data['slot_readable'] = '';
    if ($data['slot'] !== '') {
        $slot = DateTimeImmutable::createFromFormat(DATE_ATOM, $data['slot']);
        $now = new DateTimeImmutable();
        if (!$slot || $slot < $now || $slot > $now->modify('+90 days')) {
            $errors['slot'] = 'Please pick another time.';
        } else {
            $tz = in_array($data['tz'], DateTimeZone::listIdentifiers(), true) ? $data['tz'] : '';
            $local = $tz !== '' ? $slot->setTimezone(new DateTimeZone($tz)) : $slot;
            $data['slot_readable'] = $local->format('l, j F Y, g:i A') . ($tz !== '' ? " ({$tz})" : ' (UTC' . $slot->format('P') . ')')
                . ' / ' . $slot->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d H:i') . ' UTC';
        }
    }
    if ($errors) {
        respond(false, isset($errors['slot']) && count($errors) === 1 ? 'That time is no longer available. Please pick another.' : 'Please check the highlighted fields.', $errors, $data, 422);
    }
} else {
    // Full demo form on /book-demo
    $data = [
        'name'      => $oneLine($clean('name', 100)),
        'email'     => $oneLine($clean('email', 254)),
        'clinic'    => $oneLine($clean('clinic', 150)),
        'specialty' => $oneLine($clean('specialty', 40)),
        'locations' => $oneLine($clean('locations', 10)),
        'phone'     => $oneLine($clean('phone', 30)),
        'message'   => $clean('message', 2000),
    ];
    if (mb_strlen($data['name']) < 2) {
        $errors['name'] = 'Please enter your name.';
    }
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid work email.';
    }
    if (mb_strlen($data['clinic']) < 2) {
        $errors['clinic'] = 'Please enter your clinic name.';
    }
    if (!in_array($data['specialty'], $allowedSpecialties, true)) {
        $errors['specialty'] = 'Please choose a specialty.';
    }
    if (!in_array($data['locations'], $allowedLocations, true)) {
        $errors['locations'] = 'Please choose the number of locations.';
    }
    if ($data['phone'] !== '' && !preg_match('/^[0-9+().\-\s]{7,30}$/', $data['phone'])) {
        $errors['phone'] = 'Please enter a valid phone number, or leave it blank.';
    }
    if ($errors) {
        respond(false, 'Please check the highlighted fields.', $errors, $data, 422);
    }
}

// Rate limit counts only valid submissions, so people fixing typos aren't locked out.
if (!rate_limit_allow('demo')) {
    respond(false, 'Too many requests. Please try again later or email ' . $LORIVA['email'] . '.', [], [], 429);
}

// --- Send ----------------------------------------------------------------
if ($formType === 'lead') {
    $subject = $allowedIntents[$data['intent']] . ': ' . mb_substr($data['name'], 0, 80)
        . ($data['slot_readable'] !== '' ? ' (time requested)' : '');
    $body = implode("\n", [
        'New Loriva AI enquiry (website pop-up)',
        '',
        'Request:   ' . $allowedIntents[$data['intent']],
        'Name:      ' . $data['name'],
        'Email:     ' . $data['email'],
        'Phone:     ' . $data['country_code'] . ' ' . $data['phone'],
        'Preferred: ' . ($data['slot_readable'] ?: 'No time picked, please call back'),
        '',
        'Submitted: ' . gmdate('Y-m-d H:i:s') . ' UTC',
    ]);
    $successMessage = $data['slot_readable'] !== ''
        ? "Thanks! We'll email you to confirm your demo time within one business day."
        : "Thanks! We'll call you back within one business day.";
} else {
    $subject = 'Demo request: ' . mb_substr($data['clinic'], 0, 80) . ' (' . $data['specialty'] . ')';
    $body = implode("\n", [
        'New Loriva AI demo request',
        '',
        'Name:      ' . $data['name'],
        'Email:     ' . $data['email'],
        'Clinic:    ' . $data['clinic'],
        'Specialty: ' . $data['specialty'],
        'Locations: ' . $data['locations'],
        'Phone:     ' . ($data['phone'] ?: '—'),
        '',
        'Message:',
        $data['message'] !== '' ? $data['message'] : '—',
        '',
        'Submitted: ' . gmdate('Y-m-d H:i:s') . ' UTC',
    ]);
}

$sent = send_demo_mail($subject, $body, $data['email'], $data['name']);
if (!$sent) {
    error_log('[loriva] demo request mail failed for clinic=' . $data['clinic']);
    respond(false, 'We could not send your request just now. Please try again or email ' . $LORIVA['email'] . '.', [], $data, 502);
}

respond(true, $successMessage);

/* ======================================================================== */

function send_demo_mail(string $subject, string $body, string $replyTo, string $replyName): bool
{
    $to       = env('MAIL_TO', 'hello@loriva.ai');
    $from     = env('MAIL_FROM', 'no-reply@loriva.ai');
    $fromName = env('MAIL_FROM_NAME', 'Loriva AI Website');
    // Header-injection guard (values are already single-line, this is belt and braces).
    $subject   = str_replace(["\r", "\n"], ' ', $subject);
    $replyName = str_replace(["\r", "\n", '"'], ' ', $replyName);

    switch (env('MAIL_DRIVER', 'log')) {
        case 'sendgrid':
            $key = env('SENDGRID_API_KEY');
            if (!$key) {
                return false;
            }
            $payload = json_encode([
                'personalizations' => [['to' => [['email' => $to]]]],
                'from'     => ['email' => $from, 'name' => $fromName],
                'reply_to' => ['email' => $replyTo, 'name' => $replyName],
                'subject'  => $subject,
                'content'  => [['type' => 'text/plain', 'value' => $body]],
            ]);
            $ctx = stream_context_create(['http' => [
                'method'  => 'POST',
                'header'  => "Authorization: Bearer {$key}\r\nContent-Type: application/json\r\n",
                'content' => $payload,
                'timeout' => 10,
                'ignore_errors' => true,
            ]]);
            $result = @file_get_contents('https://api.sendgrid.com/v3/mail/send', false, $ctx);
            $statusLine = $http_response_header[0] ?? '';
            return $result !== false && preg_match('#\s2\d\d\s#', $statusLine) === 1;

        case 'smtp':
            $autoload = LORIVA_ROOT . '/vendor/autoload.php';
            if (!is_file($autoload)) {
                error_log('[loriva] MAIL_DRIVER=smtp but PHPMailer is not installed (composer install).');
                return false;
            }
            require_once $autoload;
            try {
                $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
                $mail->isSMTP();
                $mail->Host       = (string) env('SMTP_HOST');
                $mail->Port       = (int) env('SMTP_PORT', '587');
                $mail->SMTPAuth   = true;
                $mail->Username   = (string) env('SMTP_USER');
                $mail->Password   = (string) env('SMTP_PASS');
                $mail->SMTPSecure = env('SMTP_SECURE', 'tls');
                $mail->CharSet    = 'UTF-8';
                $mail->setFrom($from, $fromName);
                $mail->addAddress($to);
                $mail->addReplyTo($replyTo, $replyName);
                $mail->Subject = $subject;
                $mail->Body    = $body;
                return $mail->send();
            } catch (\Throwable $e) {
                error_log('[loriva] SMTP error: ' . $e->getMessage());
                return false;
            }

        case 'log':
        default:
            $dir = LORIVA_ROOT . '/storage';
            return @file_put_contents($dir . '/demo-requests.log', "=== {$subject}\n{$body}\n\n", FILE_APPEND | LOCK_EX) !== false;
    }
}
