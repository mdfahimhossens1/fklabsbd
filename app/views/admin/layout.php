<?php
global $CFG;
$E_all = entities();
$groups = [];
foreach ($E_all as $k => $E) $groups[$E['group']][$k] = $E;
$cur = $GLOBALS['REQ_PATH'];
$ap = '/' . trim($CFG['admin_path'], '/');
$unread = (int)DB::val('SELECT COUNT(*) FROM messages WHERE is_read = 0');
function a_active(string $p): string { $cur = $GLOBALS['REQ_PATH']; $ap = '/' . trim($GLOBALS['CFG']['admin_path'], '/'); $t = $ap . $p; return ($cur === $t || ($p !== '' && strpos($cur, $t . '/') === 0)) ? ' active' : ''; }
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title><?= e($title ?? 'Admin') ?> · <?= e(setting('site_name')) ?> Admin</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Bricolage+Grotesque:wght@600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css">
<link rel="stylesheet" href="<?= e(asset('css/admin.css')) ?>">
</head>
<body>
<div class="shell">
<aside class="side" id="side">
    <a class="side-brand" href="<?= e(admin_url()) ?>"><span class="mark">FK</span><span><?= e(setting('site_name')) ?><small>Admin panel</small></span></a>
    <nav>
         <a class="n<?= $cur === $ap ? ' active' : '' ?>" href="<?= e(admin_url()) ?>"><i class="fas fa-gauge"></i> Dashboard</a>
        <a class="n<?= a_active('/messages') ?>" href="<?= e(admin_url('messages')) ?>"><i class="fas fa-inbox"></i> Messages <?php if ($unread): ?><b class="pill"><?= $unread ?></b><?php endif; ?></a>
        <a class="n<?= a_active('/users') ?>" href="<?= e(admin_url('users')) ?>"><i class="fas fa-user-group"></i> Registered users</a>
        <?php foreach ($groups as $g => $items): ?>
            <div class="n-title"><?= e($g) ?></div>
            <?php foreach ($items as $k => $E): ?>
                <a class="n<?= a_active('/e/' . $k) ?>" href="<?= e(admin_url('e/' . $k)) ?>"><i class="fas <?= e($E['icon']) ?>"></i> <?= e($E['label']) ?></a>
            <?php endforeach; ?>
        <?php endforeach; ?>
        <div class="n-title">Settings</div>
        <?php foreach (settings_defs() as $k => $g): ?>
            <a class="n<?= a_active('/settings/' . $k) ?>" href="<?= e(admin_url('settings/' . $k)) ?>"><i class="fas <?= e($g['icon']) ?>"></i> <?= e($g['label']) ?></a>
        <?php endforeach; ?>
        <div class="n-title">Tools</div>
        <a class="n<?= a_active('/media') ?>" href="<?= e(admin_url('media')) ?>"><i class="fas fa-photo-film"></i> Media library</a>
        <a class="n<?= a_active('/account') ?>" href="<?= e(admin_url('account')) ?>"><i class="fas fa-user-shield"></i> My account</a>
    </nav>
</aside>
<div class="main">
    <header class="top">
        <button class="burger" type="button" id="burger" aria-label="Menu"><i class="fas fa-bars"></i></button>
        <h1><?= e($title ?? '') ?></h1>
        <div class="top-r">
            <a class="btn btn-ghost sm" href="<?= e(url()) ?>" target="_blank" rel="noopener"><i class="fas fa-arrow-up-right-from-square"></i> View website</a>
            <form method="post" action="<?= e(admin_url('logout')) ?>"><?= csrf_field() ?><button class="btn btn-dark sm" type="submit"><i class="fas fa-right-from-bracket"></i> Log out</button></form>
        </div>
    </header>
    <div class="content">
        <?php if ($admin && !(int)$admin['pw_changed']): ?>
            <div class="alert warn"><i class="fas fa-triangle-exclamation"></i> You are still using the default password. <a href="<?= e(admin_url('account')) ?>">Change it now</a> to keep your website safe.</div>
        <?php endif; ?>
        <?php foreach (take_flash() as [$ft, $fm]): ?>
            <div class="alert <?= $ft === 'success' ? 'ok' : 'err' ?>"><i class="fas <?= $ft === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation' ?>"></i> <?= e($fm) ?></div>
        <?php endforeach; ?>
        <?= $content ?>
    </div>
</div>
</div>
<script>window.ADMIN = {csrf: <?= json_encode(csrf_token()) ?>, upload: <?= json_encode(admin_url('upload')) ?>};</script>
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
<script src="<?= e(asset('js/admin.js')) ?>"></script>
</body>
</html>
