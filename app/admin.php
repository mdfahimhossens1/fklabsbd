<?php
/* Admin panel controllers */

function entities(): array { static $e = null; if ($e === null) $e = require APP . '/entities.php'; return $e; }
function entity_or_404(string $k): array { $all = entities(); if (!isset($all[$k])) not_found(); return $all[$k] + ['key' => $k]; }

function admin_guard(): array
{
    $a = admin_user();
    if (!$a) redirect(admin_url('login'));
    return $a;
}
function aview(string $name, array $d = []): void
{
    $d['admin'] = admin_user();
    view('admin/' . $name, $d, 'admin/layout');
}

/* ---------- login ---------- */
function admin_login_form(): void
{
    if (admin_user()) redirect(admin_url());
    view('admin/login', ['title' => 'Admin login'], 'admin/bare');
}
function admin_login(): void
{
    csrf_check();
    $email = mb_strtolower(input('email'));
    if (throttle_count('admin_login') >= 6) { flash('error', 'Too many failed attempts. Please wait 15 minutes.'); redirect(admin_url('login')); }
    $a = DB::row('SELECT * FROM admins WHERE email = ?', [$email]);
    if (!$a || !password_verify((string)($_POST['password'] ?? ''), $a['password'])) {
        throttle_hit('admin_login');
        flash('error', 'Incorrect email or password.');
        redirect(admin_url('login'));
    }
    throttle_clear('admin_login');
    session_regenerate_id(true);
    $_SESSION['admin_id'] = (int)$a['id'];
    redirect(admin_url());
}
function admin_logout(): void
{
    csrf_check();
    unset($_SESSION['admin_id']);
    session_regenerate_id(true);
    redirect(admin_url('login'));
}

/* ---------- dashboard ---------- */
function admin_dashboard(): void
{
    admin_guard();
    $c = [];
    foreach (['messages' => 'is_read = 0', 'users' => '', 'projects' => '', 'services' => '', 'posts' => '', 'packages' => ''] as $t => $w) {
        $c[$t] = (int)DB::val("SELECT COUNT(*) FROM $t" . ($w ? " WHERE $w" : ''));
    }
    aview('dashboard', ['title' => 'Dashboard', 'counts' => $c, 'recent' => DB::all('SELECT * FROM messages ORDER BY id DESC LIMIT 6')]);
}

/* ---------- settings ---------- */
function admin_settings_form(string $group): void
{
    admin_guard();
    $defs = settings_defs();
    if (!isset($defs[$group])) not_found();
    aview('settings', ['title' => $defs[$group]['label'], 'group' => $group, 'def' => $defs[$group]]);
}
function admin_settings_save(string $group): void
{
    admin_guard(); csrf_check();
    $defs = settings_defs();
    if (!isset($defs[$group])) not_found();
    $errors = [];
    foreach ($defs[$group]['fields'] as $f) {
        [$key, , $type] = $f;
        if ($type === 'bool') { save_setting($key, isset($_POST[$key]) ? '1' : '0'); continue; }
        if ($type === 'image') {
            $cur = setting($key);
            if (!empty($_FILES['file_' . $key]['name'])) {
                [$ok, $r] = save_upload($_FILES['file_' . $key]);
                if ($ok === false) $errors[] = $f[1] . ': ' . $r; elseif ($ok) save_setting($key, $r);
            } elseif (isset($_POST['remove_' . $key])) save_setting($key, '');
            elseif (input('url_' . $key) !== '') save_setting($key, input('url_' . $key));
            continue;
        }
        if ($type === 'number') { save_setting($key, (string)(int)($_POST[$key] ?? 0)); continue; }
        $v = (string)($_POST[$key] ?? '');
        $v = str_replace("\r\n", "\n", $type === 'textarea' || $type === 'lines' ? $v : trim($v));
        if ($type === 'color' && !preg_match('/^#[0-9a-fA-F]{6}$/', $v)) $v = setting_defaults()[$key];
        save_setting($key, $v);
    }
    settings_all(true);
    foreach ($errors as $x) flash('error', $x);
    flash('success', 'Settings saved.');
    redirect(admin_url('settings/' . $group));
}

/* ---------- generic CRUD ---------- */
function entity_fields(array $E): array
{
    $f = $E['fields'];
    if (empty($E['nocommon'])) { $f[] = F('sort_order', 'Display order', 'number', ['half' => 1, 'help' => 'Smaller numbers appear first.']); $f[] = F('active', 'Visible on website', 'bool', ['half' => 1]); }
    return $f;
}
function admin_list(string $entity): void
{
    admin_guard();
    $E = entity_or_404($entity);
    $rows = DB::all('SELECT * FROM ' . $E['table'] . ' ORDER BY ' . ($E['order'] ?? 'sort_order ASC, id ASC') . ' LIMIT 500');
    aview('list', ['title' => $E['label'], 'E' => $E, 'rows' => $rows]);
}
function admin_form(string $entity, string $id = ''): void
{
    admin_guard();
    $E = entity_or_404($entity);
    $row = null;
    if ($id !== '') { $row = DB::row('SELECT * FROM ' . $E['table'] . ' WHERE id = ?', [(int)$id]); if (!$row) not_found(); }
    if (!$row) {
        $row = [];
        foreach (entity_fields($E) as $f) $row[$f['name']] = in_array($f['name'], ['active'], true) ? 1 : ($f['name'] === 'sort_order' ? ((int)DB::val('SELECT COALESCE(MAX(sort_order),0) FROM ' . $E['table']) + 1) : '');
        if ($entity === 'posts') { $row['published_at'] = date('Y-m-d H:i:s'); $row['status'] = 'published'; $row['author'] = setting('site_name'); }
        if ($entity === 'projects') $row['status'] = 'Completed';
        if ($entity === 'testimonials') $row['rating'] = 5;
    }
    if (!empty($_SESSION['old_admin'])) { $row = array_merge($row, $_SESSION['old_admin']); unset($_SESSION['old_admin']); }
    aview('form', ['title' => ($id === '' ? 'Add ' : 'Edit ') . $E['one'], 'E' => $E, 'row' => $row, 'id' => $id]);
}
function admin_save(string $entity, string $id = ''): void
{
    admin_guard(); csrf_check();
    $E = entity_or_404($entity);
    $id = $id === '' ? 0 : (int)$id;
    $old = $id ? DB::row('SELECT * FROM ' . $E['table'] . ' WHERE id = ?', [$id]) : null;
    if ($id && !$old) not_found();
    $data = []; $err = [];
    foreach (entity_fields($E) as $f) {
        $n = $f['name']; $t = $f['type'];
        if ($t === 'bool') { $data[$n] = isset($_POST[$n]) ? 1 : 0; continue; }
        if ($t === 'number') { $data[$n] = (int)($_POST[$n] ?? 0); continue; }
        if ($t === 'image') {
            $data[$n] = $old[$n] ?? '';
            if (!empty($_FILES['file_' . $n]['name'])) {
                [$ok, $r] = save_upload($_FILES['file_' . $n]);
                if ($ok === false) $err[] = $f['label'] . ': ' . $r; elseif ($ok) $data[$n] = $r;
            } elseif (isset($_POST['remove_' . $n])) $data[$n] = '';
            elseif (input('url_' . $n) !== '') $data[$n] = input('url_' . $n);
            continue;
        }
        if ($t === 'datetime') { $v = input($n); $ts = $v ? strtotime(str_replace('T', ' ', $v)) : time(); $data[$n] = date('Y-m-d H:i:s', $ts ?: time()); continue; }
        $v = (string)($_POST[$n] ?? '');
        $v = ($t === 'rich' || $t === 'textarea' || $t === 'lines') ? str_replace("\r\n", "\n", $v) : trim($v);
        if ($t === 'icon') $v = trim(preg_replace('/[^a-z0-9\- ]/i', '', $v));
        if (!empty($f['req']) && trim($v) === '') $err[] = $f['label'] . ' is required.';
        $data[$n] = $v;
    }
    if (isset($E['slug_from'])) {
        $s = slugify(input('slug') !== '' ? input('slug') : (string)($data[$E['slug_from']] ?? ''));
        $data['slug'] = unique_slug($E['table'], $s, $id);
    }
    if ($err) {
        foreach ($err as $x) flash('error', $x);
        $_SESSION['old_admin'] = array_diff_key($data, ['image' => 1, 'photo' => 1, 'logo' => 1]);
        redirect(admin_url('e/' . $entity . ($id ? '/' . $id : '/new')));
    }
    if ($id) DB::update($E['table'], $data, 'id = ?', [$id]);
    else $id = DB::insert($E['table'], $data);
    flash('success', ucfirst($E['one']) . ' saved.');
    redirect(admin_url('e/' . $entity));
}
function admin_delete(string $entity, string $id): void
{
    admin_guard(); csrf_check();
    $E = entity_or_404($entity);
    DB::delete($E['table'], 'id = ?', [(int)$id]);
    flash('success', ucfirst($E['one']) . ' deleted.');
    redirect(admin_url('e/' . $entity));
}
function admin_toggle(string $entity, string $id): void
{
    admin_guard(); csrf_check();
    $E = entity_or_404($entity);
    if ($entity === 'posts') DB::q("UPDATE posts SET status = CASE WHEN status = 'published' THEN 'draft' ELSE 'published' END WHERE id = ?", [(int)$id]);
    elseif (empty($E['nocommon'])) DB::q('UPDATE ' . $E['table'] . ' SET active = 1 - active WHERE id = ?', [(int)$id]);
    redirect(admin_url('e/' . $entity));
}

/* ---------- messages / users ---------- */
function admin_messages(): void
{
    admin_guard();
    aview('messages', ['title' => 'Messages', 'rows' => DB::all('SELECT * FROM messages ORDER BY id DESC LIMIT 300')]);
}
function admin_message_show(string $id): void
{
    admin_guard();
    $m = DB::row('SELECT * FROM messages WHERE id = ?', [(int)$id]);
    if (!$m) not_found();
    DB::update('messages', ['is_read' => 1], 'id = ?', [(int)$id]);
    aview('message', ['title' => 'Message from ' . $m['name'], 'm' => $m]);
}
function admin_message_delete(string $id): void
{
    admin_guard(); csrf_check();
    DB::delete('messages', 'id = ?', [(int)$id]);
    flash('success', 'Message deleted.');
    redirect(admin_url('messages'));
}
function admin_users(): void
{
    admin_guard();
    aview('users', ['title' => 'Registered users', 'rows' => DB::all('SELECT * FROM users ORDER BY id DESC LIMIT 500')]);
}
function admin_user_toggle(string $id): void
{
    admin_guard(); csrf_check();
    DB::q('UPDATE users SET status = 1 - status WHERE id = ?', [(int)$id]);
    redirect(admin_url('users'));
}
function admin_user_delete(string $id): void
{
    admin_guard(); csrf_check();
    DB::delete('users', 'id = ?', [(int)$id]);
    flash('success', 'User deleted.');
    redirect(admin_url('users'));
}

/* ---------- media ---------- */
function admin_media(): void
{
    admin_guard();
    aview('media', ['title' => 'Media library', 'rows' => DB::all('SELECT * FROM media ORDER BY id DESC LIMIT 400')]);
}
function admin_media_upload(): void
{
    admin_guard(); csrf_check();
    $n = 0;
    $files = $_FILES['files'] ?? null;
    if ($files && is_array($files['name'])) {
        foreach ($files['name'] as $i => $nm) {
            $f = ['name' => $nm, 'type' => $files['type'][$i], 'tmp_name' => $files['tmp_name'][$i], 'error' => $files['error'][$i], 'size' => $files['size'][$i]];
            [$ok, $r] = save_upload($f);
            if ($ok === true) $n++; elseif ($ok === false) flash('error', $nm . ': ' . $r);
        }
    }
    if ($n) flash('success', $n . ' image' . ($n > 1 ? 's' : '') . ' uploaded.');
    redirect(admin_url('media'));
}
function admin_media_delete(string $id): void
{
    admin_guard(); csrf_check();
    $m = DB::row('SELECT * FROM media WHERE id = ?', [(int)$id]);
    if ($m) { delete_upload_file($m['path']); DB::delete('media', 'id = ?', [(int)$id]); }
    flash('success', 'Image deleted.');
    redirect(admin_url('media'));
}
function admin_editor_upload(): void
{
    admin_guard(); csrf_check();
    [$ok, $r] = save_upload($_FILES['file'] ?? ['error' => UPLOAD_ERR_NO_FILE]);
    if ($ok === true) json_out(['url' => url($r)]);
    json_out(['error' => $ok === false ? $r : 'No file'], 422);
}

/* ---------- account ---------- */
function admin_account(): void
{
    admin_guard();
    aview('account', ['title' => 'My account']);
}
function admin_account_save(): void
{
    $a = admin_guard(); csrf_check();
    $name = input('name'); $email = mb_strtolower(input('email'));
    if (mb_strlen($name) < 2 || !filter_var($email, FILTER_VALIDATE_EMAIL)) { flash('error', 'Please enter a valid name and email.'); redirect(admin_url('account')); }
    if (DB::val('SELECT COUNT(*) FROM admins WHERE email = ? AND id <> ?', [$email, (int)$a['id']])) { flash('error', 'That email is already used.'); redirect(admin_url('account')); }
    $upd = ['name' => $name, 'email' => $email];
    $new = (string)($_POST['new_password'] ?? '');
    if ($new !== '') {
        if (!password_verify((string)($_POST['current_password'] ?? ''), $a['password'])) { flash('error', 'Current password is incorrect.'); redirect(admin_url('account')); }
        if (strlen($new) < 8) { flash('error', 'New password must be at least 8 characters.'); redirect(admin_url('account')); }
        if ($new !== (string)($_POST['new_password2'] ?? '')) { flash('error', 'The new passwords do not match.'); redirect(admin_url('account')); }
        $upd['password'] = password_hash($new, PASSWORD_DEFAULT);
        $upd['pw_changed'] = 1;
    }
    DB::update('admins', $upd, 'id = ?', [(int)$a['id']]);
    flash('success', 'Account updated.');
    redirect(admin_url('account'));
}
