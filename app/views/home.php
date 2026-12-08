<?php
$sec = function (string $k) { return setting_on('show_' . $k); };
$hasImgFirst = !empty($slides) && media_url($slides[0]['image']) !== '';
?>
<!-- ============ HERO ============ -->
<section class="hero<?= $hasImgFirst ? ' img-mode' : '' ?>" id="home" style="--overlay:<?= max(0, min(90, (int)setting('hero_overlay'))) / 100 ?>" aria-roledescription="carousel" aria-label="Featured">
    <div class="hero-bg" aria-hidden="true"><span class="hg hg1"></span><span class="hg hg2"></span><span class="hero-grid-lines"></span></div>
    <div class="hero-stage">
    <?php foreach ($slides as $i => $s): $img = media_url($s['image']); ?>
        <div class="hero-slide<?= $i === 0 ? ' active' : '' ?><?= $img ? ' has-img' : '' ?>" data-slide="<?= $i ?>" aria-roledescription="slide" aria-label="<?= $i + 1 ?> of <?= count($slides) ?>">
            <?php if ($img): ?><div class="hero-media"><img src="<?= e($img) ?>" alt="" class="hero-img" <?= $i === 0 ? 'fetchpriority="high"' : 'loading="lazy"' ?> decoding="async"></div><div class="hero-shade"></div><?php endif; ?>
            <div class="container hero-grid">
                <div class="hero-copy">
                    <?php if ($s['chip']): ?><span class="hero-chip"><i></i><?= e($s['chip']) ?></span><?php endif; ?>
                    <<?= $i === 0 ? 'h1' : 'h2' ?> class="hero-title"><?= accent($s['title']) ?></<?= $i === 0 ? 'h1' : 'h2' ?>>
                    <?php if ($s['intro']): ?><p class="hero-intro"><?= e($s['intro']) ?></p><?php endif; ?>
                    <div class="hero-actions">
                        <?php if ($s['btn1_text']): ?><a href="<?= e(link_url($s['btn1_url'])) ?>" class="btn btn-primary btn-lg magnetic"><span><?= e($s['btn1_text']) ?></span><i class="fas fa-arrow-right"></i></a><?php endif; ?>
                        <?php if ($s['btn2_text']): ?><a href="<?= e(link_url($s['btn2_url'])) ?>" class="btn btn-ghost-light btn-lg"><span><?= e($s['btn2_text']) ?></span></a><?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
    </div>

    <div class="hero-visual" aria-hidden="true">
        <div class="hv-scene" id="hvScene">
            <span class="hv-orb o1"></span><span class="hv-orb o2"></span>
            <div class="hv-window">
                <div class="hv-bar"><i></i><i></i><i></i><span><?= e(preg_replace('#^https?://#', '', rtrim(abs_url(), '/'))) ?></span></div>
                <div class="hv-body">
                    <div class="hv-side"><b></b><b></b><b></b><b></b><b></b></div>
                    <div class="hv-code">
                        <p><em class="k">class</em> <em class="c">Project</em> <em class="k">extends</em> <em class="c">Model</em></p>
                        <p>{</p>
                        <p class="in1"><em class="k">public function</em> <em class="f">launch</em>()</p>
                        <p class="in1">{</p>
                        <p class="in2"><em class="k">return</em> <em class="v">$this</em>-&gt;<em class="f">design</em>()</p>
                        <p class="in3">-&gt;<em class="f">build</em>()-&gt;<em class="f">secure</em>()</p>
                        <p class="in3">-&gt;<em class="f">deploy</em>(<em class="s">'live'</em>);</p>
                        <p class="in1">}</p>
                        <p>}</p>
                        <span class="hv-caret"></span>
                    </div>
                </div>
            </div>
            <div class="hv-float f1"><i class="fas fa-bolt"></i><span>Lightning fast</span></div>
            <div class="hv-float f2"><i class="fas fa-shield-halved"></i><span>Secure by default</span></div>
            <div class="hv-float f3"><i class="fas fa-mobile-screen"></i><span>Mobile first</span></div>
            <div class="hv-tags"><span>Laravel</span><span>Angular</span><span>WordPress</span></div>
        </div>
    </div>

    <?php if (count($slides) > 1): ?>
    <div class="hero-ctrl"><div class="container hero-ctrl-in">
        <div class="hero-count"><b id="heroNow">01</b><span>/ <?= str_pad((string)count($slides), 2, '0', STR_PAD_LEFT) ?></span></div>
        <div class="hero-dots" role="tablist">
            <?php foreach ($slides as $i => $s): ?><button type="button" class="hero-dot<?= $i === 0 ? ' active' : '' ?>" data-go="<?= $i ?>" aria-label="Slide <?= $i + 1 ?>"><span></span></button><?php endforeach; ?>
        </div>
        <div class="hero-arrows"><button type="button" data-step="-1" aria-label="Previous"><i class="fas fa-arrow-left"></i></button><button type="button" data-step="1" aria-label="Next"><i class="fas fa-arrow-right"></i></button></div>
    </div></div>
    <?php endif; ?>
</section>

<?php if ($sec('stats') && $stats): ?>
<!-- ============ STATS ============ -->
<section class="stats-strip">
    <div class="container">
        <ul class="stats" data-r>
            <?php foreach ($stats as $s): ?>
            <li class="stat">
                <span class="stat-ic"><i class="<?= e(icon_class($s['icon'])) ?>"></i></span>
                <span class="stat-tx"><strong><span data-count="<?= e(preg_replace('/\D/', '', $s['number']) ?: 0) ?>"><?= e($s['number']) ?></span><em><?= e($s['suffix']) ?></em></strong><small><?= e($s['label']) ?></small></span>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
<?php endif; ?>

<?php if ($sec('marquee') && $services): ?>
<div class="ribbon" aria-hidden="true">
    <div class="ribbon-track">
        <?php for ($r = 0; $r < 2; $r++): ?><div class="ribbon-set"><?php foreach ($services as $s): ?><span><?= e($s['title']) ?></span><i class="fas fa-asterisk"></i><?php endforeach; ?></div><?php endfor; ?>
    </div>
</div>
<?php endif; ?>

<?php if ($sec('about')): ?>
<!-- ============ ABOUT ============ -->
<section class="section" id="about">
    <div class="container about-grid">
        <div class="about-visual" data-r="left">
            <?php $ai = media_url(setting('about_image')); ?>
            <?php if ($ai): ?>
                <div class="about-photo"><img src="<?= e($ai) ?>" alt="<?= e($site ?? setting('site_name')) ?>" loading="lazy"></div>
            <?php else: ?>
                <div class="about-panel">
                    <span class="ap-grid"></span>
                    <?php foreach (array_slice($team, 0, 2) as $k => $m): ?>
                        <div class="ap-person p<?= $k + 1 ?>"><div class="ap-av"><?= avatar($m) ?></div><div><b><?= e($m['name']) ?></b><small><?= e(trim(explode('·', $m['role'])[count(explode('·', $m['role'])) - 1])) ?></small></div></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <div class="spin-badge" aria-hidden="true">
                <svg viewBox="0 0 120 120"><defs><path id="circ" d="M60,60 m-44,0 a44,44 0 1,1 88,0 a44,44 0 1,1 -88,0"/></defs><text><textPath href="#circ" startOffset="0"><?= e(strtoupper(setting('site_name'))) ?> · WEB STUDIO · <?= e(strtoupper(explode(',', setting('contact_address'))[0])) ?> · </textPath></text></svg>
                <i class="fas fa-code"></i>
            </div>
        </div>
        <div class="about-copy">
            <?php partial('head', ['eyebrow' => setting('about_eyebrow'), 'title' => setting('about_title'), 'sub' => '', 'align' => 'left']); ?>
            <div class="prose" data-r><?= paras(setting('about_text')) ?></div>
            <ul class="checks" data-r><?php foreach (lines(setting('about_points')) as $pt): ?><li><i class="fas fa-check"></i><?= e($pt) ?></li><?php endforeach; ?></ul>
            <a href="<?= e(url('about')) ?>" class="btn btn-dark magnetic" data-r><span><?= e(setting('about_btn')) ?></span><i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($sec('services') && $services): ?>
<!-- ============ SERVICES ============ -->
<section class="section section-white" id="services">
    <div class="container">
        <?php partial('head', ['eyebrow' => setting('services_eyebrow'), 'title' => setting('services_title'), 'sub' => setting('services_sub')]); ?>
        <div class="svc-grid" data-stagger>
            <?php foreach ($services as $i => $s): ?>
            <a class="svc tilt" href="<?= e(url('service/' . $s['slug'])) ?>" data-r>
                <span class="svc-no"><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
                <span class="svc-ic"><i class="<?= e(icon_class($s['icon'])) ?>"></i></span>
                <h3><?= e($s['title']) ?></h3>
                <p><?= e($s['short']) ?></p>
                <span class="svc-more">Learn more <i class="fas fa-arrow-right"></i></span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($sec('why') && $why): ?>
<!-- ============ WHY US ============ -->
<section class="section section-dark" id="why">
    <div class="dark-glow" aria-hidden="true"></div>
    <div class="container">
        <?php partial('head', ['eyebrow' => setting('why_eyebrow'), 'title' => setting('why_title'), 'sub' => setting('why_sub'), 'dark' => 1]); ?>
        <div class="why-grid" data-stagger>
            <?php foreach ($why as $i => $w): ?>
            <div class="why" data-r>
                <span class="why-no"><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
                <span class="why-ic"><i class="<?= e(icon_class($w['icon'])) ?>"></i></span>
                <h3><?= e($w['title']) ?></h3>
                <p><?= e($w['text']) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($sec('process') && $steps): ?>
<!-- ============ PROCESS ============ -->
<section class="section" id="process">
    <div class="container">
        <?php partial('head', ['eyebrow' => setting('process_eyebrow'), 'title' => setting('process_title'), 'sub' => setting('process_sub')]); ?>
        <ol class="steps" style="--n:<?= count($steps) ?>">
            <span class="steps-line" aria-hidden="true"><b></b></span>
            <?php foreach ($steps as $i => $s): ?>
            <li class="step" data-r>
                <span class="step-no"><?= $i + 1 ?></span>
                <span class="step-ic"><i class="<?= e(icon_class($s['icon'])) ?>"></i></span>
                <h3><?= e($s['title']) ?></h3>
                <p><?= e($s['text']) ?></p>
            </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>
<?php endif; ?>

<?php if ($sec('projects') && $projects): ?>
<!-- ============ PROJECTS ============ -->
<section class="section section-white" id="projects">
    <div class="container">
        <?php partial('head', ['eyebrow' => setting('projects_eyebrow'), 'title' => setting('projects_title'), 'sub' => setting('projects_sub')]); ?>
        <div class="proj-grid"><?php foreach ($projects as $p) partial('project_card', ['p' => $p]); ?></div>
        <div class="sec-cta" data-r><a href="<?= e(url('portfolio')) ?>" class="btn btn-outline btn-lg magnetic"><span>See all projects</span><i class="fas fa-arrow-right"></i></a></div>
    </div>
</section>
<?php endif; ?>

<?php if ($sec('packages') && $packages): ?>
<!-- ============ PACKAGES ============ -->
<section class="section" id="packages">
    <div class="container">
        <?php partial('head', ['eyebrow' => setting('packages_eyebrow'), 'title' => setting('packages_title'), 'sub' => setting('packages_sub')]); ?>
        <?php partial('packages_block', ['packages' => $packages]); ?>
        <p class="pk-note" data-r><?= e(setting('packages_note')) ?></p>
    </div>
</section>
<?php endif; ?>

<?php if ($sec('team') && $team): ?>
<!-- ============ TEAM ============ -->
<section class="section section-dark" id="team">
    <div class="dark-glow g2" aria-hidden="true"></div>
    <div class="container">
        <?php partial('head', ['eyebrow' => setting('team_eyebrow'), 'title' => setting('team_title'), 'sub' => setting('team_sub'), 'dark' => 1]); ?>
        <div class="tm-grid" data-n="<?= count($team) ?>"><?php foreach ($team as $m) partial('team_card', ['m' => $m]); ?></div>
    </div>
</section>
<?php endif; ?>

<?php if ($sec('testimonials') && $testimonials): ?>
<!-- ============ TESTIMONIALS ============ -->
<section class="section section-white" id="testimonials">
    <div class="container">
        <?php partial('head', ['eyebrow' => setting('testimonials_eyebrow'), 'title' => setting('testimonials_title'), 'sub' => '']); ?>
        <div class="t-grid" data-stagger>
            <?php foreach ($testimonials as $t): ?>
            <figure class="tcard" data-r>
                <div class="stars"><?php for ($i = 1; $i <= 5; $i++): ?><i class="<?= $i <= (int)$t['rating'] ? 'fas' : 'far' ?> fa-star"></i><?php endfor; ?></div>
                <blockquote><?= e($t['text']) ?></blockquote>
                <figcaption><span class="t-av"><?= avatar($t, 'photo', 'name') ?></span><span><b><?= e($t['name']) ?></b><small><?= e($t['role']) ?></small></span></figcaption>
            </figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($sec('clients') && $clients): ?>
<section class="clients">
    <div class="container"><p class="clients-title" data-r><?= e(setting('clients_title')) ?></p>
        <div class="clients-row" data-r><?php foreach ($clients as $c): $lg = media_url($c['logo']); ?><?php if ($c['url']): ?><a href="<?= e($c['url']) ?>" target="_blank" rel="noopener"><?php endif; ?><?= $lg ? '<img src="' . e($lg) . '" alt="' . e($c['name']) . '" loading="lazy">' : '<span>' . e($c['name']) . '</span>' ?><?php if ($c['url']): ?></a><?php endif; ?><?php endforeach; ?></div>
    </div>
</section>
<?php endif; ?>

<?php if ($sec('tech') && $tech): ?>
<!-- ============ TECH ============ -->
<section class="section tech-sec" id="tech">
    <div class="container"><?php partial('head', ['eyebrow' => setting('tech_eyebrow'), 'title' => setting('tech_title'), 'sub' => '']); ?></div>
    <div class="tech-marquee" aria-label="Technologies we use">
        <div class="tech-track"><?php for ($r = 0; $r < 2; $r++): ?><div class="tech-set"><?php foreach ($tech as $t): ?><span class="tech-item"><i class="<?= e(icon_class($t['icon'])) ?>"></i><?= e($t['name']) ?></span><?php endforeach; ?></div><?php endfor; ?></div>
    </div>
</section>
<?php endif; ?>

<?php if ($sec('faq') && $faqs): ?>
<!-- ============ FAQ ============ -->
<section class="section section-white" id="faq">
    <div class="container faq-grid">
        <div class="faq-side">
            <?php partial('head', ['eyebrow' => setting('faq_eyebrow'), 'title' => setting('faq_title'), 'sub' => setting('faq_sub'), 'align' => 'left']); ?>
            <a href="<?= e(url('contact')) ?>" class="btn btn-dark magnetic" data-r><span>Ask a question</span><i class="fas fa-arrow-right"></i></a>
        </div>
        <?php partial('faq', ['faqs' => $faqs]); ?>
    </div>
</section>
<?php endif; ?>

<?php if ($sec('blog') && $posts): ?>
<!-- ============ BLOG ============ -->
<section class="section" id="blog">
    <div class="container">
        <?php partial('head', ['eyebrow' => setting('blog_eyebrow'), 'title' => setting('blog_title'), 'sub' => setting('blog_sub')]); ?>
        <div class="post-grid" data-stagger><?php foreach ($posts as $p) partial('post_card', ['p' => $p]); ?></div>
        <div class="sec-cta" data-r><a href="<?= e(url('blog')) ?>" class="btn btn-outline btn-lg magnetic"><span>Read all articles</span><i class="fas fa-arrow-right"></i></a></div>
    </div>
</section>
<?php endif; ?>

<?php partial('cta'); ?>
