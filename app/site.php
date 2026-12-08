<?php
/* Public pages */

function rows(string $table, string $order = 'sort_order ASC, id ASC', int $limit = 0, string $where = 'active = 1', array $p = []): array
{
    $sql = "SELECT * FROM $table" . ($where ? " WHERE $where" : '') . " ORDER BY $order" . ($limit ? ' LIMIT ' . (int)$limit : '');
    return DB::all($sql, $p);
}
function published_posts(int $limit = 0, int $offset = 0, string $cat = ''): array
{
    $where = "status = 'published' AND active = 1 AND published_at <= ?"; $p = [date('Y-m-d H:i:s')];
    if ($cat !== '') { $where .= ' AND category = ?'; $p[] = $cat; }
    $sql = "SELECT * FROM posts WHERE $where ORDER BY published_at DESC, id DESC" . ($limit ? " LIMIT $limit OFFSET $offset" : '');
    return DB::all($sql, $p);
}
function count_posts(string $cat = ''): int
{
    $where = "status = 'published' AND active = 1 AND published_at <= ?"; $p = [date('Y-m-d H:i:s')];
    if ($cat !== '') { $where .= ' AND category = ?'; $p[] = $cat; }
    return (int)DB::val("SELECT COUNT(*) FROM posts WHERE $where", $p);
}
function services_all(): array { return rows('services'); }

function page_home(): void
{
    $d = [
        'title' => setting('site_name') . ' | ' . setting('site_tagline'),
        'body_class' => 'page-home',
        'slides' => rows('hero_slides'),
        'stats' => rows('stats'),
        'services' => services_all(),
        'why' => rows('why_us'),
        'steps' => rows('process_steps'),
        'projects' => rows('projects', 'featured DESC, sort_order ASC, id ASC', 6),
        'packages' => rows('packages'),
        'team' => rows('team'),
        'testimonials' => rows('testimonials'),
        'clients' => rows('clients'),
        'tech' => rows('tech'),
        'faqs' => rows('faqs'),
        'posts' => published_posts(3),
    ];
    view('home', $d);
}

function page_about(): void
{
    view('about', ['title' => 'About us | ' . setting('site_name'), 'meta_desc' => setting('about_mission'),
        'team' => rows('team'), 'steps' => rows('process_steps'), 'stats' => rows('stats')]);
}

function page_team(): void
{
    view('team', ['title' => 'Our team | ' . setting('site_name'), 'team' => rows('team')]);
}
function page_team_show(string $slug): void
{
    $m = DB::row('SELECT * FROM team WHERE slug = ? AND active = 1', [$slug]);
    if (!$m) not_found();
    $others = rows('team', 'sort_order ASC, id ASC', 0, 'active = 1 AND id <> ?', [(int)$m['id']]);
    view('team_show', ['title' => $m['name'] . ' | ' . setting('site_name'), 'meta_desc' => $m['short'], 'm' => $m, 'others' => $others, 'og_image' => $m['photo']]);
}

function page_services(): void
{
    view('services', ['title' => 'Services | ' . setting('site_name'), 'services' => services_all(), 'steps' => rows('process_steps'), 'faqs' => rows('faqs')]);
}
function page_service_show(string $slug): void
{
    $s = DB::row('SELECT * FROM services WHERE slug = ? AND active = 1', [$slug]);
    if (!$s) not_found();
    view('service_show', ['title' => $s['title'] . ' | ' . setting('site_name'), 'meta_desc' => $s['short'], 's' => $s,
        'others' => rows('services', 'sort_order ASC, id ASC', 0, 'active = 1 AND id <> ?', [(int)$s['id']]),
        'packages' => rows('packages', 'sort_order ASC, id ASC', 3), 'og_image' => $s['image']]);
}

function page_packages(): void
{
    view('packages', ['title' => 'Packages & pricing | ' . setting('site_name'), 'packages' => rows('packages'), 'faqs' => rows('faqs')]);
}

function page_portfolio(): void
{
    $p = rows('projects', 'featured DESC, sort_order ASC, id ASC');
    $cats = [];
    foreach ($p as $r) if ($r['category'] !== '') $cats[$r['category']] = true;
    view('portfolio', ['title' => 'Portfolio | ' . setting('site_name'), 'projects' => $p, 'cats' => array_keys($cats)]);
}
function page_project_show(string $slug): void
{
    $p = DB::row('SELECT * FROM projects WHERE slug = ? AND active = 1', [$slug]);
    if (!$p) not_found();
    $more = rows('projects', 'sort_order ASC, id ASC', 3, 'active = 1 AND id <> ?', [(int)$p['id']]);
    view('project_show', ['title' => $p['title'] . ' | ' . setting('site_name'), 'meta_desc' => $p['short'], 'p' => $p, 'more' => $more, 'og_image' => $p['image']]);
}

function page_blog(): void
{
    $cat = input('category');
    $per = 9;
    $pg = paginate(count_posts($cat), $per, (int)input('page', '1'));
    $cats = array_column(DB::all("SELECT DISTINCT category FROM posts WHERE status = 'published' AND active = 1 AND category <> '' ORDER BY category"), 'category');
    view('blog', ['title' => 'Blog | ' . setting('site_name'), 'posts' => published_posts($per, $pg['offset'], $cat), 'pg' => $pg, 'cats' => $cats, 'cat' => $cat]);
}
function page_post_show(string $slug): void
{
    $p = DB::row("SELECT * FROM posts WHERE slug = ? AND status = 'published' AND active = 1 AND published_at <= ?", [$slug, date('Y-m-d H:i:s')]);
    if (!$p) not_found();
    $more = DB::all("SELECT * FROM posts WHERE status = 'published' AND active = 1 AND published_at <= ? AND id <> ? ORDER BY published_at DESC LIMIT 3", [date('Y-m-d H:i:s'), (int)$p['id']]);
    view('post_show', ['title' => $p['title'] . ' | ' . setting('site_name'), 'meta_desc' => $p['excerpt'] ?: excerpt($p['body']), 'p' => $p, 'more' => $more, 'og_image' => $p['image'], 'og_type' => 'article']);
}

function page_static(string $slug): void
{
    $p = DB::row('SELECT * FROM pages WHERE slug = ? AND active = 1', [$slug]);
    if (!$p) not_found();
    view('page', ['title' => $p['title'] . ' | ' . setting('site_name'), 'p' => $p]);
}

function page_contact(): void
{
    $u = site_user();
    view('contact', [
        'title' => 'Contact us | ' . setting('site_name'),
        'services' => services_all(), 'packages' => rows('packages'),
        'pre_package' => input('package'), 'pre_service' => input('service'),
        'prefill' => ['name' => $u['name'] ?? '', 'email' => $u['email'] ?? '', 'phone' => $u['phone'] ?? ''],
    ]);
}

function contact_submit(): void
{
    csrf_check();
    $f = ['name' => input('name'), 'email' => input('email'), 'phone' => input('phone'), 'service' => input('service'), 'package' => input('package'), 'budget' => input('budget'), 'subject' => input('subject'), 'message' => input('message')];
    keep_old($f);
    if (input('company_site') !== '') { clear_old(); flash('success', 'Thank you! We received your message.'); redirect(url('contact')); }   // honeypot
    $ts = (int)input('_ts', '0');
    if ($ts && time() - $ts < 3) { flash('error', 'That was a bit too fast. Please try again.'); redirect(url('contact')); }
    $err = [];
    if (mb_strlen($f['name']) < 2) $err[] = 'Please enter your name.';
    if (!filter_var($f['email'], FILTER_VALIDATE_EMAIL)) $err[] = 'Please enter a valid email address.';
    if (mb_strlen($f['message']) < 10) $err[] = 'Please write a few more words about your project.';
    if (throttle_count('contact', 30) >= 6) $err[] = 'Too many messages in a short time. Please try again later.';
    if ($err) { foreach ($err as $x) flash('error', $x); redirect(url('contact')); }
    foreach (['name' => 120, 'email' => 190, 'phone' => 40, 'service' => 150, 'package' => 150, 'budget' => 80, 'subject' => 190, 'message' => 5000] as $k => $n) $f[$k] = mb_substr($f[$k], 0, $n);
    $u = site_user();
    DB::insert('messages', $f + ['user_id' => $u ? (int)$u['id'] : 0, 'ip' => client_ip(), 'is_read' => 0, 'created_at' => date('Y-m-d H:i:s')]);
    throttle_hit('contact');
    $to = setting('notify_email');
    if ($to !== '') {
        $body = "New enquiry from " . setting('site_name') . " website\n\nName: {$f['name']}\nEmail: {$f['email']}\nPhone: {$f['phone']}\nService: {$f['service']}\nPackage: {$f['package']}\nBudget: {$f['budget']}\nSubject: {$f['subject']}\n\n{$f['message']}\n";
        send_mail($to, 'New enquiry: ' . ($f['subject'] ?: $f['name']), $body, $f['email']);
    }
    clear_old();
    flash('success', 'Thank you, ' . $f['name'] . '! Your message is on its way to us. We will reply within one working day.');
    redirect(url('contact'));
}

function page_sitemap(): void
{
    header('Content-Type: application/xml; charset=utf-8');
    $u = ['/', '/about', '/services', '/packages', '/portfolio', '/team', '/blog', '/contact'];
    foreach (DB::all('SELECT slug FROM services WHERE active = 1') as $r) $u[] = '/service/' . $r['slug'];
    foreach (DB::all('SELECT slug FROM projects WHERE active = 1') as $r) $u[] = '/project/' . $r['slug'];
    foreach (DB::all('SELECT slug FROM team WHERE active = 1') as $r) $u[] = '/team/' . $r['slug'];
    foreach (DB::all("SELECT slug FROM posts WHERE status = 'published' AND active = 1") as $r) $u[] = '/blog/' . $r['slug'];
    foreach (DB::all('SELECT slug FROM pages WHERE active = 1') as $r) $u[] = '/page/' . $r['slug'];
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach ($u as $x) echo '<url><loc>' . e(abs_url($x)) . '</loc></url>' . "\n";
    echo '</urlset>';
}
function page_robots(): void
{
    header('Content-Type: text/plain; charset=utf-8');
    global $CFG;
    echo "User-agent: *\nDisallow: /" . trim($CFG['admin_path'], '/') . "/\nDisallow: /account\nSitemap: " . abs_url('sitemap.xml') . "\n";
}
