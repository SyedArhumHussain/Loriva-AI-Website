<?php
/**
 * Development router for PHP's built-in server (mirrors .htaccess clean URLs):
 *   php -S localhost:8000 router.php
 * Not used in production.
 */
declare(strict_types=1);

$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
$root = __DIR__;

// Block private paths
if (preg_match('#^/(includes|storage|vendor)(/|$)|/\.|^/(composer\.(json|lock)|README\.md|router\.php|\.env)#', $path)) {
    http_response_code(403);
    exit('Forbidden');
}

// Static files
if ($path !== '/' && is_file($root . $path) && !str_ends_with($path, '.php')) {
    return false;
}

$file = null;
$clean = trim($path, '/');
if ($path === '/sitemap.xml') {
    $file = 'sitemap.php';
} elseif ($path === '/') {
    $file = 'index.php';
} elseif (str_starts_with($clean, 'handlers/') && is_file("$root/$clean")) {
    $file = $clean;
} elseif (preg_match('/^[A-Za-z0-9\-]+$/', $clean) && is_file("$root/$clean.php")) {
    $file = "$clean.php";
} elseif (preg_match('/^([A-Za-z0-9\-]+)\.php$/', $clean, $m) && is_file("$root/$clean")) {
    header('Location: /' . ($m[1] === 'index' ? '' : $m[1]), true, 301);
    return true;
} else {
    $file = '404.php';
}

// Include at top level so page variables behave exactly as under Apache.
$_SERVER['SCRIPT_NAME'] = '/' . $file;
$_SERVER['SCRIPT_FILENAME'] = $root . '/' . $file;
require $root . '/' . $file;
return true;
