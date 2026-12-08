<?php
/* Small helper library used by every page */

function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

function base(): string {
    static $b = null;
    if ($b === null) {
        $d = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
        $b = ($d === '/' || $d === '.' || $d === '') ? '' : rtrim($d, '/');
    }
    return $b;
}
function url(string $p = ''): string { return base() . '/' . ltrim($p, '/'); }
function is_https(): bool {
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
        || (($_SERVER['SERVER_PORT'] ?? '') == 443);
}
function site_origin(): string { return (is_https() ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost'); }
function abs_url(string $p = ''): string { return site_origin() . url($p); }
function asset(string $p): string { $f = ROOT . '/assets/' . $p; return url('assets/' . $p) . (is_file($f) ? '?v=' . filemtime($f) : ''); }
function media_url($p): string {
    $p = trim((string)$p);
    if ($p === '') return '';
    if (preg_match('#^(https?:)?//#i', $p)) return $p;
    return url($p);
}
function icon_class(string $v): string {
    $v = trim(preg_replace('/[^a-z0-9\- ]/i', '', $v));
    if ($v === '') return 'fas fa-circle';
    return strpos($v, ' ') === false ? 'fas ' . $v : $v;
}
function admin_url(string $p = ''): string { global $CFG; return url(trim($CFG['admin_path'], '/') . ($p !== '' ? '/' . ltrim($p, '/') : '')); }

/* ---------- settings ---------- */
function settings_defs(): array { static $d = null; if ($d === null) $d = require APP . '/settings_def.php'; return $d; }
function setting_defaults(): array {
    static $m = null;
    if ($m === null) { $m = []; foreach (settings_defs() as $g) foreach ($g['fields'] as $f) $m[$f[0]] = $f[3] ?? ''; }
    return $m;
}
function settings_all(bool $reload = false): array {
    static $c = null;
    if ($c === null || $reload) {
        $c = [];
        try { foreach (DB::all('SELECT k, v FROM settings') as $r) $c[$r['k']] = $r['v']; } catch (Throwable $e) {}
    }
    return $c;
}
function setting(string $k, $default = null): string {
    $all = settings_all();
    if (array_key_exists($k, $all) && $all[$k] !== null) return (string)$all[$k];
    $d = setting_defaults();
    return (string)($d[$k] ?? ($default ?? ''));
}
function setting_on(string $k): bool { return setting($k) === '1'; }
function save_setting(string $k, string $v): void {
    $ex = DB::val('SELECT COUNT(*) FROM settings WHERE k = ?', [$k]);
    if ($ex) DB::q('UPDATE settings SET v = ? WHERE k = ?', [$v, $k]);
    else DB::q('INSERT INTO settings (k, v) VALUES (?, ?)', [$k, $v]);
}

/* ---------- text helpers ---------- */
function accent(string $t): string {            // "Hello *world*" -> Hello <em>world</em>
    $t = e($t);
    $t = preg_replace('/\*(.+?)\*/s', '<em>$1</em>', $t);
    return nl2br($t, false);
}
function lines($text): array {
    $out = [];
    foreach (preg_split('/\r\n|\r|\n/', (string)$text) as $l) { $l = trim($l); if ($l !== '') $out[] = $l; }
    return $out;
}
function paras($text): string {
    $o = '';
    foreach (preg_split('/\r?\n\s*\r?\n/', trim((string)$text)) as $p) { $p = trim($p); if ($p !== '') $o .= '<p>' . nl2br(e($p), false) . '</p>'; }
    return $o;
}
function slugify(string $s): string {
    $s = mb_strtolower(trim($s), 'UTF-8');
    $s = preg_replace('/[^\p{L}\p{N}]+/u', '-', $s);
    $s = trim($s, '-');
    return $s !== '' ? mb_substr($s, 0, 80) : 'item-' . substr(bin2hex(random_bytes(3)), 0, 6);
}
function unique_slug(string $table, string $base, int $ignoreId = 0): string {
    $slug = $base; $i = 2;
    while (DB::val("SELECT COUNT(*) FROM $table WHERE slug = ? AND id <> ?", [$slug, $ignoreId])) { $slug = $base . '-' . $i++; }
    return $slug;
}
function excerpt(string $html, int $n = 150): string {
    $t = trim(preg_replace('/\s+/', ' ', strip_tags($html)));
    return mb_strlen($t) > $n ? rtrim(mb_substr($t, 0, $n)) . '…' : $t;
}
function fmt_date($d, string $f = 'M j, Y'): string { $t = strtotime((string)$d); return $t ? date($f, $t) : ''; }
function initials(string $n): string {
    $w = preg_split('/\s+/', trim(preg_replace('/[^\p{L}\p{N} ]+/u', '', $n)));
    $o = '';
    foreach (array_slice($w, 0, 2) as $x) $o .= mb_strtoupper(mb_substr($x, 0, 1));
    return $o ?: '•';
}
function hue(string $seed): int { return crc32($seed) % 360; }
function reading_time(string $html): int { return max(1, (int)ceil(str_word_count(strip_tags($html)) / 200)); }

/* ---------- request / session ---------- */
function is_post(): bool { return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST'; }
function input(string $k, $d = ''): string { return isset($_POST[$k]) ? trim((string)$_POST[$k]) : (isset($_GET[$k]) ? trim((string)$_GET[$k]) : $d); }
function redirect(string $to): void { header('Location: ' . $to); exit; }
function flash(string $type, string $msg): void { $_SESSION['flash'][] = [$type, $msg]; }
function take_flash(): array { $f = $_SESSION['flash'] ?? []; unset($_SESSION['flash']); return $f; }
function old(string $k, $d = '') { return $_SESSION['old'][$k] ?? $d; }
function keep_old(array $d): void { $_SESSION['old'] = $d; }
function clear_old(): void { unset($_SESSION['old']); }
function csrf_token(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(24)); return $_SESSION['csrf']; }
function csrf_field(): string { return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">'; }
function csrf_check(): void {
    $t = $_POST['_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    if (!is_string($t) || !hash_equals($_SESSION['csrf'] ?? '', $t)) {
        http_response_code(419);
        exit('<h1>Session expired</h1><p>Please go back, refresh the page and try again.</p>');
    }
}
function client_ip(): string { return substr((string)($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'), 0, 45); }
function json_out($d, int $code = 200): void { http_response_code($code); header('Content-Type: application/json; charset=utf-8'); echo json_encode($d); exit; }

function throttle_count(string $scope, int $minutes = 15): int {
    return (int)DB::val('SELECT COUNT(*) FROM login_attempts WHERE ip = ? AND scope = ? AND created_at > ?', [client_ip(), $scope, date('Y-m-d H:i:s', time() - $minutes * 60)]);
}
function throttle_hit(string $scope): void { DB::insert('login_attempts', ['ip' => client_ip(), 'scope' => $scope, 'created_at' => date('Y-m-d H:i:s')]); }
function throttle_clear(string $scope): void { DB::q('DELETE FROM login_attempts WHERE ip = ? AND scope = ?', [client_ip(), $scope]); }

/* ---------- auth ---------- */
function admin_user(): ?array {
    static $u = false;
    if ($u === false) { $u = !empty($_SESSION['admin_id']) ? DB::row('SELECT * FROM admins WHERE id = ?', [(int)$_SESSION['admin_id']]) : null; }
    return $u ?: null;
}
function site_user(): ?array {
    static $u = false;
    if ($u === false) { $u = !empty($_SESSION['user_id']) ? DB::row('SELECT * FROM users WHERE id = ? AND status = 1', [(int)$_SESSION['user_id']]) : null; }
    return $u ?: null;
}

/* ---------- uploads ---------- */
function save_upload(array $f, int $maxW = 2200): array {   // returns [status(null|true|false), path|error]
    if (!isset($f['error']) || $f['error'] === UPLOAD_ERR_NO_FILE) return [null, null];
    if ($f['error'] !== UPLOAD_ERR_OK) return [false, 'Upload failed (error ' . $f['error'] . '). The file may be larger than the server limit.'];
    if ($f['size'] > 10 * 1024 * 1024) return [false, 'Image is larger than 10 MB.'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    $map = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif', 'image/avif' => 'avif'];
    if (!isset($map[$mime])) return [false, 'Only JPG, PNG, WEBP, GIF or AVIF images are allowed.'];
    if ($mime !== 'image/avif' && !@getimagesize($f['tmp_name'])) return [false, 'This file is not a valid image.'];
    $dir = 'uploads/' . date('Y/m');
    if (!is_dir(ROOT . '/' . $dir) && !@mkdir(ROOT . '/' . $dir, 0755, true)) return [false, 'Could not create the uploads folder. Check folder permissions.'];
    $name = bin2hex(random_bytes(8)) . '.' . $map[$mime];
    $dest = ROOT . '/' . $dir . '/' . $name;
    if (!@move_uploaded_file($f['tmp_name'], $dest)) return [false, 'Could not save the uploaded file.'];
    @chmod($dest, 0644);
    // downscale very large photos
    if (function_exists('imagecreatefromstring') && in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
        $info = @getimagesize($dest);
        if ($info && $info[0] > $maxW) {
            $im = @imagecreatefromstring((string)file_get_contents($dest));
            if ($im) {
                $new = imagescale($im, $maxW);
                if ($new) {
                    if ($mime === 'image/png') { imagealphablending($new, false); imagesavealpha($new, true); imagepng($new, $dest, 7); }
                    elseif ($mime === 'image/webp' && function_exists('imagewebp')) imagewebp($new, $dest, 86);
                    else imagejpeg($new, $dest, 86);
                    imagedestroy($new);
                }
                imagedestroy($im);
            }
        }
    }
    $path = $dir . '/' . $name;
    DB::insert('media', ['path' => $path, 'name' => mb_substr((string)$f['name'], 0, 190), 'size' => (int)filesize($dest), 'created_at' => date('Y-m-d H:i:s')]);
    return [true, $path];
}
function delete_upload_file(?string $path): void {
    $path = (string)$path;
    if ($path !== '' && strpos($path, 'uploads/') === 0 && strpos($path, '..') === false) {
        $f = ROOT . '/' . $path;
        if (is_file($f)) @unlink($f);
        DB::q('DELETE FROM media WHERE path = ?', [$path]);
    }
}

/* ---------- mail ---------- */
function send_mail(string $to, string $subject, string $body, string $replyTo = ''): bool {
    if ($to === '' || !function_exists('mail')) return false;
    $host = preg_replace('/^www\./', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
    $host = preg_replace('/:\d+$/', '', $host);
    $h = "From: " . setting('site_name') . " <no-reply@{$host}>\r\nMIME-Version: 1.0\r\nContent-Type: text/plain; charset=UTF-8\r\n";
    if ($replyTo !== '' && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) $h .= "Reply-To: $replyTo\r\n";
    try { return @mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, $h); } catch (Throwable $e) { return false; }
}

/* ---------- rendering ---------- */
function view(string $name, array $d = [], string $layout = 'layout'): void {
    extract($d, EXTR_SKIP);
    ob_start();
    include APP . '/views/' . $name . '.php';
    $content = ob_get_clean();
    include APP . '/views/' . $layout . '.php';
}
function partial(string $name, array $d = []): void { extract($d, EXTR_SKIP); include APP . '/views/partials/' . $name . '.php'; }
function not_found(): void {
    http_response_code(404);
    view('404', ['title' => 'Page not found']);
    exit;
}
function nav_items(): array {
    $o = [];
    foreach (lines(setting('nav_menu')) as $l) {
        $p = array_map('trim', explode('|', $l, 2));
        $o[] = ['label' => $p[0], 'url' => $p[1] ?? '/'];
    }
    return $o;
}
function link_url(string $u): string {
    $u = trim($u);
    if ($u === '' || $u === '#') return '#';
    if (preg_match('#^(https?:|mailto:|tel:|//)#i', $u)) return $u;
    return url($u);
}
function is_active_path(string $u): bool {
    $cur = $GLOBALS['REQ_PATH'] ?? '/';
    $u = '/' . trim(preg_replace('#^https?://[^/]+#', '', $u), '/');
    if ($u === '/') return $cur === '/';
    return $cur === $u || strpos($cur, $u . '/') === 0 || ($u === '/portfolio' && strpos($cur, '/project/') === 0) || ($u === '/services' && strpos($cur, '/service/') === 0) || ($u === '/blog' && strpos($cur, '/blog/') === 0) || ($u === '/team' && strpos($cur, '/team/') === 0);
}
function social_links(): array {
    $o = [];
    $map = ['facebook' => ['Facebook', 'fab fa-facebook-f'], 'linkedin' => ['LinkedIn', 'fab fa-linkedin-in'], 'github' => ['GitHub', 'fab fa-github'], 'instagram' => ['Instagram', 'fab fa-instagram'], 'youtube' => ['YouTube', 'fab fa-youtube'], 'x' => ['X', 'fab fa-x-twitter']];
    foreach ($map as $k => $m) { $v = setting('social_' . $k); if ($v !== '') $o[] = ['label' => $m[0], 'icon' => $m[1], 'url' => $v]; }
    return $o;
}
function cover(array $row, string $imgKey = 'image', string $titleKey = 'title', string $cls = ''): string {
    $src = media_url($row[$imgKey] ?? '');
    $title = (string)($row[$titleKey] ?? '');
    if ($src !== '') return '<img src="' . e($src) . '" alt="' . e($title) . '" loading="lazy" decoding="async" class="' . e($cls) . '">';
    return '<div class="ph ' . e($cls) . '" style="--h:' . hue($title . ($row['id'] ?? '')) . '"><span>' . e(initials($title)) . '</span></div>';
}
function avatar(array $row, string $key = 'photo', string $nameKey = 'name', string $cls = ''): string {
    $src = media_url($row[$key] ?? '');
    $name = (string)($row[$nameKey] ?? '');
    if ($src !== '') return '<img src="' . e($src) . '" alt="' . e($name) . '" loading="lazy" decoding="async" class="' . e($cls) . '">';
    return '<div class="ph ph-person ' . e($cls) . '" style="--h:' . hue($name) . '"><span>' . e(initials($name)) . '</span></div>';
}
function paginate(int $total, int $per, int $page): array {
    $pages = max(1, (int)ceil($total / $per));
    $page = max(1, min($page, $pages));
    return ['page' => $page, 'pages' => $pages, 'offset' => ($page - 1) * $per, 'per' => $per, 'total' => $total];
}
function page_url(int $p): string {
    $q = $_GET; $q['page'] = $p; if ($p <= 1) unset($q['page']);
    return strtok($_SERVER['REQUEST_URI'], '?') . ($q ? '?' . http_build_query($q) : '');
}
