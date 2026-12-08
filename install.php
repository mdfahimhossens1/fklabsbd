<?php
/* One-time web installer.  Open  https://your-domain.com/install.php  once, fill the form, done. */
define('ROOT', __DIR__);
define('APP', ROOT . '/app');
mb_internal_encoding('UTF-8');
date_default_timezone_set('Asia/Dhaka');
require APP . '/helpers.php';
require APP . '/db.php';
require APP . '/schema.php';
require APP . '/seed.php';
require APP . '/install_lib.php';

session_name('fkl_install');
session_start();

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
$installed = is_file(APP . '/config.php');
$error = null; $done = null;

if (!$installed && ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (!hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['_token'] ?? ''))) { $error = 'Session expired. Please reload the page.'; }
    else {
        $driver = ($_POST['driver'] ?? 'mysql') === 'sqlite' ? 'sqlite' : 'mysql';
        $path = trim($_POST['admin_path'] ?? '', "/ \t");
        $adm = ['name' => trim($_POST['admin_name'] ?? ''), 'email' => trim($_POST['admin_email'] ?? ''), 'password' => (string)($_POST['admin_password'] ?? '')];
        if (!preg_match('/^[a-zA-Z0-9\-_]{6,40}$/', $path) || in_array(strtolower($path), ['admin', 'login', 'assets', 'uploads', 'app', 'install', 'contact', 'about'], true)) $error = 'Admin address must be 6–40 letters, numbers, - or _ (and not a common word like "admin").';
        elseif (!filter_var($adm['email'], FILTER_VALIDATE_EMAIL) || strlen($adm['password']) < 8 || $adm['name'] === '') $error = 'Please enter the admin name, a valid email and a password of at least 8 characters.';
        else {
            if ($driver === 'sqlite') {
                @mkdir(APP . '/storage', 0755, true);
                $db = ['driver' => 'sqlite', 'path' => 'app/storage/fklabs.sqlite'];
            } else {
                $db = ['driver' => 'mysql', 'host' => trim($_POST['db_host'] ?? 'localhost'), 'port' => (int)($_POST['db_port'] ?? 3306) ?: 3306, 'name' => trim($_POST['db_name'] ?? ''), 'user' => trim($_POST['db_user'] ?? ''), 'pass' => (string)($_POST['db_pass'] ?? '')];
                if ($db['name'] === '' || $db['user'] === '') $error = 'Please enter the database name and user.';
            }
            if (!$error && run_install($db, $path, $adm, $error)) {
                $proto = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
                $b = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
                $site = $proto . '://' . $_SERVER['HTTP_HOST'] . $b . '/';
                $done = ['site' => $site, 'admin' => $site . $path, 'email' => $adm['email'], 'password' => $adm['password']];
            }
        }
    }
}
if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));

$checks = [
    ['PHP 7.4 or newer (you have ' . PHP_VERSION . ')', PHP_VERSION_ID >= 70400],
    ['PDO MySQL extension', extension_loaded('pdo_mysql')],
    ['Multibyte string (mbstring)', extension_loaded('mbstring')],
    ['Fileinfo (image uploads)', extension_loaded('fileinfo')],
    ['GD (image resizing)', extension_loaded('gd')],
    ['app/ folder writable', is_writable(APP)],
    ['uploads/ folder writable', is_writable(ROOT . '/uploads') || @mkdir(ROOT . '/uploads', 0755, true)],
];
?><!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex">
<title>Install · FK Labs BD</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Bricolage+Grotesque:wght@700&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box}body{margin:0;font-family:'DM Sans',system-ui,sans-serif;background:#0b0a14;color:#14122a;min-height:100vh;display:grid;place-items:center;padding:30px 14px;background:radial-gradient(800px 500px at 15% 0,#2b1f8a,transparent 60%),#0b0a14}
.card{background:#fff;border-radius:24px;padding:38px;width:min(720px,100%);box-shadow:0 40px 80px -30px #000}
h1{font:700 1.8rem 'Bricolage Grotesque',sans-serif;margin:0 0 4px}p.s{color:#6b6880;margin:0 0 24px}
h2{font:700 1.05rem 'Bricolage Grotesque',sans-serif;margin:26px 0 12px;padding-top:18px;border-top:1px solid #e8e6f2}
.g{display:grid;grid-template-columns:1fr 1fr;gap:14px}label{display:block;font-weight:600;font-size:.86rem;margin-bottom:5px}
input,select{width:100%;padding:.7em .9em;border:1px solid #d6d3e6;border-radius:11px;font:inherit}input:focus,select:focus{outline:0;border-color:#5b3df5;box-shadow:0 0 0 4px rgba(91,61,245,.14)}
small{color:#6b6880;font-size:.8rem;display:block;margin-top:4px}.full{grid-column:1/-1}
button{margin-top:26px;width:100%;background:#5b3df5;color:#fff;border:0;border-radius:12px;padding:.95em;font:700 1rem 'DM Sans',sans-serif;cursor:pointer}button:hover{background:#4529d8}
.chk{list-style:none;padding:0;margin:0 0 6px;display:grid;grid-template-columns:1fr 1fr;gap:6px 14px;font-size:.88rem}.chk li:before{content:'✓ ';color:#14a068;font-weight:700}.chk li.no:before{content:'✕ ';color:#d9372f}
.err{background:#fde8e7;color:#a3231c;padding:12px 16px;border-radius:12px;margin-bottom:18px;font-weight:500}.ok{background:#e4f6ee;color:#0b6b45;padding:12px 16px;border-radius:12px;margin-bottom:18px;font-weight:600}
.cred{background:#f6f5fb;border:1px solid #e4e2ee;border-radius:14px;padding:16px 18px;margin:16px 0;word-break:break-all}.cred b{display:block;font-size:.75rem;text-transform:uppercase;letter-spacing:.08em;color:#6b6880;margin-top:10px}.cred b:first-child{margin-top:0}
a.btn{display:inline-block;margin:6px 8px 0 0;padding:.75em 1.3em;border-radius:11px;background:#5b3df5;color:#fff;text-decoration:none;font-weight:700}a.btn.alt{background:#14122a}
details{margin-top:6px}summary{cursor:pointer;color:#5b3df5;font-weight:600;font-size:.9rem}
@media(max-width:600px){.g{grid-template-columns:1fr}.chk{grid-template-columns:1fr}.card{padding:26px 20px}}
</style></head><body><div class="card">
<?php if ($done): ?>
    <h1>Installation complete 🎉</h1><p class="s">Your agency website is ready.</p>
    <div class="ok">Save the details below. For security this page now locks itself.</div>
    <div class="cred"><b>Website</b><?= h($done['site']) ?><b>Admin panel address (secret, keep private)</b><?= h($done['admin']) ?><b>Admin email</b><?= h($done['email']) ?><b>Admin password</b><?= h($done['password']) ?></div>
    <a class="btn" href="<?= h($done['admin']) ?>">Open admin panel</a><a class="btn alt" href="<?= h($done['site']) ?>">View website</a>
    <p class="s" style="margin-top:22px">Tip: after logging in, go to <b>My account</b> and change the password. You can also delete <code>install.php</code> from the server.</p>
<?php elseif ($installed): ?>
    <h1>Already installed</h1><p class="s">This website is already set up. To run the installer again, delete <code>app/config.php</code> first (this will not delete your database).</p>
    <a class="btn" href="./">Go to website</a>
<?php else: ?>
    <h1>FK Labs BD · Installer</h1><p class="s">Fill in your database details and create your admin login. It takes about a minute.</p>
    <?php if ($error): ?><div class="err"><?= h($error) ?></div><?php endif; ?>
    <ul class="chk"><?php foreach ($checks as $c): ?><li class="<?= $c[1] ? '' : 'no' ?>"><?= h($c[0]) ?></li><?php endforeach; ?></ul>
    <form method="post" autocomplete="off">
        <input type="hidden" name="_token" value="<?= h($_SESSION['csrf']) ?>">
        <h2>1. Database (create an empty MySQL database in cPanel first)</h2>
        <div class="g">
            <div><label>Database name</label><input name="db_name" value="<?= h($_POST['db_name'] ?? '') ?>" placeholder="cpuser_fklabs"></div>
            <div><label>Database user</label><input name="db_user" value="<?= h($_POST['db_user'] ?? '') ?>" placeholder="cpuser_fkuser"></div>
            <div><label>Database password</label><input type="password" name="db_pass"></div>
            <div><label>Host</label><input name="db_host" value="<?= h($_POST['db_host'] ?? 'localhost') ?>"><small>Almost always “localhost” on cPanel.</small></div>
        </div>
        <details><summary>Advanced (port / SQLite)</summary><div class="g" style="margin-top:12px">
            <div><label>Port</label><input name="db_port" value="3306"></div>
            <div><label>Database type</label><select name="driver"><option value="mysql">MySQL / MariaDB (recommended)</option><option value="sqlite">SQLite (testing only)</option></select></div>
        </div></details>
        <h2>2. Admin login</h2>
        <div class="g">
            <div><label>Your name</label><input name="admin_name" value="<?= h($_POST['admin_name'] ?? 'Md. Fahim Hossen') ?>"></div>
            <div><label>Admin email</label><input type="email" name="admin_email" value="<?= h($_POST['admin_email'] ?? 'mdfahimhossen.dev@gmail.com') ?>"></div>
            <div><label>Admin password</label><input name="admin_password" value="<?= h($_POST['admin_password'] ?? 'Fk@Admin#2026') ?>"><small>You can change it later inside the admin panel.</small></div>
            <div><label>Secret admin address</label><input name="admin_path" value="<?= h($_POST['admin_path'] ?? 'fklabs-admin-x7k2') ?>"><small>Your login page will be: yourdomain.com/<b>this-text</b></small></div>
        </div>
        <button type="submit">Install website</button>
    </form>
<?php endif; ?>
</div></body></html>
