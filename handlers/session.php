<?php
/**
 * Issues a CSRF token for the "Let's talk" pop-up and starts its time-to-submit timer.
 * Called by assets/js/lead-modal.js when the pop-up opens. GET only, JSON, no caching.
 */
declare(strict_types=1);

require dirname(__DIR__) . '/includes/config.php';
require dirname(__DIR__) . '/includes/forms.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') {
    header('Allow: GET');
    http_response_code(405);
    echo json_encode(['ok' => false]);
    exit;
}

$token = csrf_token();
form_started('lead');
echo json_encode(['ok' => true, 'csrf' => $token]);
