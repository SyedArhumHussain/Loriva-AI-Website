<?php
/**
 * Form security helpers: CSRF tokens, time-to-submit, rate limiting, flash messages.
 * Used by book-demo.php and handlers/demo-request.php.
 */
declare(strict_types=1);

const DEMO_MIN_SECONDS   = 3;    // minimum time between render and submit (bots are faster)
const DEMO_SESSION_LIMIT = 3;    // submissions per session per window
const DEMO_IP_LIMIT      = 5;    // submissions per IP per window
const DEMO_WINDOW        = 3600; // seconds

function csrf_token(): string
{
    loriva_session();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_rotate(): string
{
    loriva_session();
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}

function csrf_valid(?string $token): bool
{
    loriva_session();
    return is_string($token)
        && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

/** Record when the form was rendered (server-side, so it can't be forged). */
function form_started(string $form): void
{
    loriva_session();
    $_SESSION['form_ts'][$form] = time();
}

function form_too_fast(string $form): bool
{
    $started = $_SESSION['form_ts'][$form] ?? null;
    return $started === null || (time() - (int) $started) < DEMO_MIN_SECONDS;
}

/** Client IP. Only trusts REMOTE_ADDR; set TRUST_PROXY=1 in .env behind a known proxy. */
function client_ip(): string
{
    if (env('TRUST_PROXY') === '1' && !empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $first = trim(explode(',', (string) $_SERVER['HTTP_X_FORWARDED_FOR'])[0]);
        if (filter_var($first, FILTER_VALIDATE_IP)) {
            return $first;
        }
    }
    return (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
}

/**
 * Sliding-window rate limit per session and per IP (file-based, flock-protected).
 * Returns true when the request is allowed (and records it).
 */
function rate_limit_allow(string $bucket): bool
{
    loriva_session();
    $now = time();

    // Per session
    $hits = array_filter($_SESSION['rl'][$bucket] ?? [], fn ($t) => $t > $now - DEMO_WINDOW);
    if (count($hits) >= DEMO_SESSION_LIMIT) {
        return false;
    }

    // Per IP
    $dir = LORIVA_ROOT . '/storage/ratelimit';
    if (!is_dir($dir)) {
        @mkdir($dir, 0750, true);
    }
    $file = $dir . '/' . hash('sha256', $bucket . '|' . client_ip()) . '.json';
    $fh = @fopen($file, 'c+');
    if ($fh) {
        flock($fh, LOCK_EX);
        $ipHits = json_decode((string) stream_get_contents($fh), true) ?: [];
        $ipHits = array_values(array_filter($ipHits, fn ($t) => is_int($t) && $t > $now - DEMO_WINDOW));
        if (count($ipHits) >= DEMO_IP_LIMIT) {
            flock($fh, LOCK_UN);
            fclose($fh);
            return false;
        }
        $ipHits[] = $now;
        ftruncate($fh, 0);
        rewind($fh);
        fwrite($fh, json_encode($ipHits));
        flock($fh, LOCK_UN);
        fclose($fh);
    }

    $hits[] = $now;
    $_SESSION['rl'][$bucket] = array_values($hits);
    return true;
}

/** One-time flash data (no-JS fallback after redirect). */
function flash_set(string $key, array $data): void
{
    loriva_session();
    $_SESSION['flash'][$key] = $data;
}

function flash_get(string $key): ?array
{
    loriva_session();
    $data = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $data;
}
