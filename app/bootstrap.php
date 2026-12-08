<?php
define('APP', ROOT . '/app');
mb_internal_encoding('UTF-8');
date_default_timezone_set('Asia/Dhaka');

require APP . '/helpers.php';
require APP . '/db.php';
require APP . '/schema.php';

$cfgFile = APP . '/config.php';
if (!is_file($cfgFile)) {
    header('Location: ' . base() . '/install.php');
    exit;
}
$CFG = require $cfgFile;

error_reporting(E_ALL);
ini_set('display_errors', !empty($CFG['debug']) ? '1' : '0');
ini_set('log_errors', '1');

session_name('fkl_sid');
session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'secure' => is_https(), 'httponly' => true, 'samesite' => 'Lax']);
ini_set('session.use_strict_mode', '1');
session_start();

try {
    DB::connect($CFG['db']);
} catch (Throwable $e) {
    http_response_code(500);
    exit('<h1>Database connection failed</h1><p>Please check the database details in <code>app/config.php</code>.</p>');
}

header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');

require APP . '/router.php';
require APP . '/site.php';
require APP . '/auth.php';
require APP . '/admin.php';
require APP . '/routes.php';

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$b = base();
if ($b !== '' && strpos($path, $b) === 0) $path = substr($path, strlen($b));
$path = '/' . trim(rawurldecode($path), '/');
$GLOBALS['REQ_PATH'] = $path;
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

try {
    $ap = '/' . trim($CFG['admin_path'], '/');
    if ($path === $ap || strpos($path, $ap . '/') === 0) {
        $sub = '/' . trim(substr($path, strlen($ap)), '/');
        $GLOBALS['IS_ADMIN'] = true;
        dispatch($ADMIN_ROUTES, $method, $sub);
    } else {
        dispatch($ROUTES, $method, $path);
    }
} catch (Throwable $e) {
    error_log('[FKLabs] ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
    http_response_code(500);
    if (!empty($CFG['debug'])) { echo '<pre>' . e($e) . '</pre>'; }
    else { echo '<h1>Something went wrong</h1><p>Please try again in a moment.</p>'; }
}
