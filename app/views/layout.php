<?php
global $CFG;
$site = setting('site_name');
$desc = !empty($meta_desc) ? $meta_desc : setting('site_description');
$ogimg = !empty($og_image) ? media_url($og_image) : media_url(setting('og_image'));
if ($ogimg && !preg_match('#^https?://#', $ogimg)) $ogimg = site_origin() . $ogimg;
$canon = abs_url(ltrim($GLOBALS['REQ_PATH'], '/'));
$fav = media_url(setting('favicon'));
$logoL = media_url(setting('logo_light')); $logoD = media_url(setting('logo_dark'));
$anim = setting_on('animations'); $smooth = setting_on('smooth_scroll');
$nav = nav_items();
$svc_nav = rows('services');
$user = site_user();
$flashes = take_flash();
$bodyClass = $body_class ?? 'page-inner';
function logo_html(string $l, string $d, string $site, string $cls = ''): string {
    if ($l === '' && $d === '') return '<span class="wordmark ' . $cls . '"><span class="wm-mark">FK</span><span class="wm-text">' . e($site) . '</span></span>';
    $o = '';
    if ($l !== '') $o .= '<img src="' . e($l) . '" alt="' . e($site) . '" class="logo-l" width="170" height="48">';
    if ($d !== '') $o .= '<img src="' . e($d) . '" alt="' . e($site) . '" class="logo-d" width="170" height="48">';
    elseif ($l !== '') $o .= '<img src="' . e($l) . '" alt="" aria-hidden="true" class="logo-d" width="170" height="48">';
    return '<span class="logoimg ' . $cls . '">' . $o . '</span>';
}
?><!DOCTYPE html>
<html lang="en" class="<?= $anim ? 'anim' : '' ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($title ?? $site) ?></title>
<meta name="description" content="<?= e(excerpt($desc, 170)) ?>">
<?php if (setting('meta_keywords')): ?><meta name="keywords" content="<?= e(setting('meta_keywords')) ?>"><?php endif; ?>
<?php if (setting('google_verification')): ?><meta name="google-site-verification" content="<?= e(setting('google_verification')) ?>"><?php endif; ?>
<meta name="theme-color" content="<?= e(setting('color_ink')) ?>">
<link rel="canonical" href="<?= e($canon) ?>">
<meta property="og:type" content="<?= e($og_type ?? 'website') ?>"><meta property="og:site_name" content="<?= e($site) ?>"><meta property="og:title" content="<?= e($title ?? $site) ?>"><meta property="og:description" content="<?= e(excerpt($desc, 200)) ?>"><meta property="og:url" content="<?= e($canon) ?>">
<?php if ($ogimg): ?><meta property="og:image" content="<?= e($ogimg) ?>"><meta name="twitter:image" content="<?= e($ogimg) ?>"><?php endif; ?>
<meta name="twitter:card" content="summary_large_image">
<?php if ($fav): ?><link rel="icon" href="<?= e($fav) ?>"><?php else: ?><link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='16' fill='%235b3df5'/%3E%3Ctext x='32' y='43' font-family='Arial' font-weight='800' font-size='28' text-anchor='middle' fill='white'%3EFK%3C/text%3E%3C/svg%3E"><?php endif; ?>
<script>document.documentElement.className+=' js';window.__mf=setTimeout(function(){document.documentElement.classList.add('motion-fallback')},4000);</script>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,600;12..96,700;12..96,800&family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@400;500&family=Hind+Siliguri:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="<?= e(asset('css/site.css')) ?>">
<style>:root{--primary:<?= e(setting('color_primary')) ?>;--accent:<?= e(setting('color_accent')) ?>;--ink:<?= e(setting('color_ink')) ?>}</style>
<script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@type' => 'Organization', 'name' => $site, 'url' => abs_url(), 'email' => setting('contact_email'), 'telephone' => setting('contact_phone'), 'address' => setting('contact_address')], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<?= setting('head_code') ?>
</head>
<body class="<?= e($bodyClass) ?>" data-hero-sec="<?= (int)setting('hero_seconds') ?: 6 ?>">
<a class="skip" href="#main">Skip to content</a>
<div class="progress-bar" id="progressBar" aria-hidden="true"></div>

<header class="site-top" id="header">
    <div class="container nav-inner">
        <a href="<?= e(url()) ?>" class="brand" aria-label="<?= e($site) ?> home"><?= logo_html($logoL, $logoD, $site) ?></a>
        <nav class="main-nav" aria-label="Primary">
            <ul>
            <?php foreach ($nav as $i): $active = is_active_path($i['url']); $isSvc = trim($i['url'], '/') === 'services' && $svc_nav; ?>
                <li class="<?= $active ? 'active ' : '' ?><?= $isSvc ? 'has-sub' : '' ?>">
                    <a href="<?= e(link_url($i['url'])) ?>"><?= e($i['label']) ?><?php if ($isSvc): ?> <i class="fas fa-chevron-down"></i><?php endif; ?></a>
                    <?php if ($isSvc): ?>
                    <ul class="sub">
                        <?php foreach ($svc_nav as $s): ?><li><a href="<?= e(url('service/' . $s['slug'])) ?>"><i class="<?= e(icon_class($s['icon'])) ?>"></i><?= e($s['title']) ?></a></li><?php endforeach; ?>
                    </ul>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
            </ul>
        </nav>
        <div class="nav-actions">
            <?php if (setting_on('allow_registration')): ?>
                <?php if ($user): ?><a class="nav-user" href="<?= e(url('account')) ?>" title="My account"><i class="far fa-user"></i><span><?= e(explode(' ', $user['name'])[0]) ?></span></a>
                <?php else: ?><a class="nav-user" href="<?= e(url('login')) ?>"><i class="far fa-user"></i><span>Login</span></a><?php endif; ?>
            <?php endif; ?>
            <a href="<?= e(link_url(setting('header_cta_url'))) ?>" class="btn btn-primary nav-cta magnetic"><span><?= e(setting('header_cta_text')) ?></span><i class="fas fa-arrow-right"></i></a>
            <button class="hamburger" type="button" id="hamburger" aria-label="Open menu" aria-expanded="false" aria-controls="drawer"><span></span><span></span><span></span></button>
        </div>
    </div>
</header>

<div class="drawer-backdrop" id="drawerBackdrop"></div>
<aside class="drawer" id="drawer" aria-hidden="true">
    <div class="drawer-head"><a href="<?= e(url()) ?>"><?= logo_html($logoL, $logoL ?: $logoD, $site, 'on-dark') ?></a><button type="button" id="drawerClose" aria-label="Close menu"><i class="fas fa-xmark"></i></button></div>
    <ul class="drawer-list">
        <?php foreach ($nav as $i): ?><li><a href="<?= e(link_url($i['url'])) ?>" class="<?= is_active_path($i['url']) ? 'active' : '' ?>"><?= e($i['label']) ?><i class="fas fa-arrow-right"></i></a></li><?php endforeach; ?>
        <?php if (setting_on('allow_registration')): ?>
            <?php if ($user): ?><li><a href="<?= e(url('account')) ?>">My account<i class="fas fa-arrow-right"></i></a></li>
            <?php else: ?><li><a href="<?= e(url('login')) ?>">Login / Register<i class="fas fa-arrow-right"></i></a></li><?php endif; ?>
        <?php endif; ?>
    </ul>
    <div class="drawer-foot">
        <a href="<?= e(link_url(setting('header_cta_url'))) ?>" class="btn btn-primary btn-block"><?= e(setting('header_cta_text')) ?></a>
        <?php if (setting('contact_phone')): ?><a class="drawer-contact" href="tel:<?= e(preg_replace('/[^\d+]/', '', setting('contact_phone'))) ?>"><i class="fas fa-phone"></i><?= e(setting('contact_phone')) ?></a><?php endif; ?>
        <?php if (setting('contact_email')): ?><a class="drawer-contact" href="mailto:<?= e(setting('contact_email')) ?>"><i class="fas fa-envelope"></i><?= e(setting('contact_email')) ?></a><?php endif; ?>
    </div>
</aside>

<?php if ($flashes): ?>
<div class="toasts" id="toasts">
    <?php foreach ($flashes as [$ft, $fm]): ?><div class="toast <?= $ft === 'success' ? 'ok' : 'err' ?>" role="status"><i class="fas <?= $ft === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation' ?>"></i><span><?= e($fm) ?></span><button type="button" aria-label="Dismiss"><i class="fas fa-xmark"></i></button></div><?php endforeach; ?>
</div>
<?php endif; ?>

<main id="main">
<?= $content ?>
</main>

<?php $flinks = []; foreach (lines(setting('footer_links')) as $l) { $p = array_map('trim', explode('|', $l, 2)); $flinks[] = [$p[0], $p[1] ?? '/']; } ?>
<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div class="f-about">
                <a href="<?= e(url()) ?>" class="footer-brand"><?= logo_html($logoL, $logoL ?: $logoD, $site, 'on-dark') ?></a>
                <p><?= e(setting('footer_tagline')) ?></p>
                <ul class="social">
                    <?php foreach (social_links() as $s): ?><li><a href="<?= e($s['url']) ?>" target="_blank" rel="noopener" aria-label="<?= e($s['label']) ?>"><i class="<?= e($s['icon']) ?>"></i></a></li><?php endforeach; ?>
                    <?php if (setting('contact_whatsapp')): ?><li><a href="https://wa.me/<?= e(preg_replace('/\D/', '', setting('contact_whatsapp'))) ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a></li><?php endif; ?>
                </ul>
            </div>
            <div><h3>Explore</h3><ul class="f-links"><?php foreach ($flinks as $l): ?><li><a href="<?= e(link_url($l[1])) ?>"><?= e($l[0]) ?></a></li><?php endforeach; ?></ul></div>
            <div><h3>Services</h3><ul class="f-links"><?php foreach ($svc_nav as $s): ?><li><a href="<?= e(url('service/' . $s['slug'])) ?>"><?= e($s['title']) ?></a></li><?php endforeach; ?></ul></div>
            <div class="f-contact">
                <h3>Get in touch</h3>
                <ul>
                    <?php if (setting('contact_email')): ?><li><i class="fas fa-envelope"></i><a href="mailto:<?= e(setting('contact_email')) ?>"><?= e(setting('contact_email')) ?></a></li><?php endif; ?>
                    <?php if (setting('contact_phone')): ?><li><i class="fas fa-phone"></i><a href="tel:<?= e(preg_replace('/[^\d+]/', '', setting('contact_phone'))) ?>"><?= e(setting('contact_phone')) ?></a></li><?php endif; ?>
                    <?php if (setting('contact_address')): ?><li><i class="fas fa-location-dot"></i><span><?= e(setting('contact_address')) ?></span></li><?php endif; ?>
                    <?php if (setting('contact_hours')): ?><li><i class="far fa-clock"></i><span><?= e(setting('contact_hours')) ?></span></li><?php endif; ?>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <span><?= e(str_replace('{year}', date('Y'), setting('footer_copyright'))) ?></span>
            <a href="#header" class="to-top" id="toTop">Back to top <i class="fas fa-arrow-up"></i></a>
        </div>
    </div>
    <?php if (setting('footer_big_text')): ?><div class="footer-giant" aria-hidden="true"><?= e(setting('footer_big_text')) ?></div><?php endif; ?>
</footer>

<?php if (setting_on('whatsapp_float') && setting('contact_whatsapp')): ?>
<a class="wa-float" href="https://wa.me/<?= e(preg_replace('/\D/', '', setting('contact_whatsapp'))) ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"><i class="fab fa-whatsapp"></i></a>
<?php endif; ?>
<div class="cursor" id="cursor" aria-hidden="true"><span></span></div>

<?php if ($anim): ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js" defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js" defer></script>
<?php if ($smooth): ?><script src="https://cdn.jsdelivr.net/npm/lenis@1.1.13/dist/lenis.min.js" defer></script><?php endif; ?>
<?php endif; ?>
<script src="<?= e(asset('js/site.js')) ?>" defer></script>
<?= setting('body_code') ?>
</body>
</html>
