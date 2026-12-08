<?php
/* Visitor (client) accounts: register, login, simple account page */

function safe_next(string $n): string
{
    return ($n !== '' && $n[0] === '/' && substr($n, 0, 2) !== '//') ? $n : url('account');
}

function auth_login_form(): void
{
    if (site_user()) redirect(url('account'));
    view('auth/login', ['title' => 'Log in | ' . setting('site_name'), 'next' => input('next')]);
}
function auth_login(): void
{
    csrf_check();
    $email = mb_strtolower(input('email'));
    keep_old(['email' => $email]);
    if (throttle_count('user_login') >= 8) { flash('error', 'Too many attempts. Please wait 15 minutes and try again.'); redirect(url('login')); }
    $u = DB::row('SELECT * FROM users WHERE email = ?', [$email]);
    if (!$u || !password_verify((string)($_POST['password'] ?? ''), $u['password']) || (int)$u['status'] !== 1) {
        throttle_hit('user_login');
        flash('error', 'Incorrect email or password.');
        redirect(url('login') . (input('next') ? '?next=' . urlencode(input('next')) : ''));
    }
    throttle_clear('user_login');
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int)$u['id'];
    clear_old();
    flash('success', 'Welcome back, ' . $u['name'] . '!');
    redirect(safe_next(input('next')));
}
function auth_register_form(): void
{
    if (!setting_on('allow_registration')) not_found();
    if (site_user()) redirect(url('account'));
    view('auth/register', ['title' => 'Create an account | ' . setting('site_name')]);
}
function auth_register(): void
{
    csrf_check();
    if (!setting_on('allow_registration')) not_found();
    $f = ['name' => input('name'), 'email' => mb_strtolower(input('email')), 'phone' => input('phone')];
    keep_old($f);
    if (input('company_site') !== '') redirect(url('register'));
    $pw = (string)($_POST['password'] ?? '');
    $err = [];
    if (mb_strlen($f['name']) < 2) $err[] = 'Please enter your name.';
    if (!filter_var($f['email'], FILTER_VALIDATE_EMAIL)) $err[] = 'Please enter a valid email address.';
    if (strlen($pw) < 8) $err[] = 'Password must be at least 8 characters.';
    if ($pw !== (string)($_POST['password2'] ?? '')) $err[] = 'The two passwords do not match.';
    if (!$err && DB::val('SELECT COUNT(*) FROM users WHERE email = ?', [$f['email']])) $err[] = 'An account with this email already exists. Try logging in.';
    if (!$err && throttle_count('register', 60) >= 5) $err[] = 'Too many sign-ups from this connection. Please try later.';
    if ($err) { foreach ($err as $x) flash('error', $x); redirect(url('register')); }
    $id = DB::insert('users', ['name' => mb_substr($f['name'], 0, 120), 'email' => $f['email'], 'phone' => mb_substr($f['phone'], 0, 40), 'password' => password_hash($pw, PASSWORD_DEFAULT), 'status' => 1, 'created_at' => date('Y-m-d H:i:s')]);
    throttle_hit('register');
    session_regenerate_id(true);
    $_SESSION['user_id'] = $id;
    clear_old();
    flash('success', 'Your account is ready. Welcome to ' . setting('site_name') . '!');
    redirect(url('account'));
}
function auth_logout(): void
{
    csrf_check();
    unset($_SESSION['user_id']);
    session_regenerate_id(true);
    flash('success', 'You have been logged out.');
    redirect(url());
}
function account_show(): void
{
    $u = site_user();
    if (!$u) redirect(url('login') . '?next=' . urlencode(url('account')));
    $msgs = DB::all('SELECT * FROM messages WHERE user_id = ? OR email = ? ORDER BY id DESC LIMIT 50', [(int)$u['id'], $u['email']]);
    view('auth/account', ['title' => 'My account | ' . setting('site_name'), 'u' => $u, 'msgs' => $msgs]);
}
function account_update(): void
{
    csrf_check();
    $u = site_user();
    if (!$u) redirect(url('login'));
    $name = input('name'); $phone = input('phone');
    if (mb_strlen($name) < 2) { flash('error', 'Please enter your name.'); redirect(url('account')); }
    DB::update('users', ['name' => mb_substr($name, 0, 120), 'phone' => mb_substr($phone, 0, 40)], 'id = ?', [(int)$u['id']]);
    flash('success', 'Profile updated.');
    redirect(url('account'));
}
function account_password(): void
{
    csrf_check();
    $u = site_user();
    if (!$u) redirect(url('login'));
    $new = (string)($_POST['new_password'] ?? '');
    if (!password_verify((string)($_POST['current_password'] ?? ''), $u['password'])) flash('error', 'Your current password is incorrect.');
    elseif (strlen($new) < 8) flash('error', 'New password must be at least 8 characters.');
    elseif ($new !== (string)($_POST['new_password2'] ?? '')) flash('error', 'The new passwords do not match.');
    else { DB::update('users', ['password' => password_hash($new, PASSWORD_DEFAULT)], 'id = ?', [(int)$u['id']]); flash('success', 'Password changed.'); }
    redirect(url('account'));
}
