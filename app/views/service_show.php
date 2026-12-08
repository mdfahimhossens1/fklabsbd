<?php partial('banner', ['t' => $s['title'], 'sub' => $s['short'], 'crumbs' => [['Services', url('services')], [$s['title']]]]); ?>
<section class="section">
    <div class="container detail-grid">
        <article class="detail-main">
            <?php if (media_url($s['image'])): ?><div class="detail-img" data-r><img src="<?= e(media_url($s['image'])) ?>" alt="<?= e($s['title']) ?>"></div><?php endif; ?>
            <div class="prose lead" data-r><?= $s['body'] ?></div>
            <?php if (lines($s['features'])): ?>
            <h3 class="blk-title" data-r>What is included</h3>
            <ul class="feat-grid" data-stagger><?php foreach (lines($s['features']) as $f): ?><li data-r><i class="fas fa-check"></i><?= e($f) ?></li><?php endforeach; ?></ul>
            <?php endif; ?>
        </article>
        <aside class="detail-side">
            <div class="side-card dark" data-r="right">
                <h3>Interested in <?= e($s['title']) ?>?</h3>
                <p>Tell us what you need and get a clear quote within one working day.</p>
                <a href="<?= e(url('contact?service=' . rawurlencode($s['title']))) ?>" class="btn btn-primary btn-block magnetic"><span>Get a free quote</span><i class="fas fa-arrow-right"></i></a>
                <?php if (setting('contact_phone')): ?><a class="side-phone" href="tel:<?= e(preg_replace('/[^\d+]/', '', setting('contact_phone'))) ?>"><i class="fas fa-phone"></i><?= e(setting('contact_phone')) ?></a><?php endif; ?>
            </div>
            <div class="side-card" data-r="right">
                <h3>Other services</h3>
                <ul class="side-links"><?php foreach ($others as $o): ?><li><a href="<?= e(url('service/' . $o['slug'])) ?>"><i class="<?= e(icon_class($o['icon'])) ?>"></i><?= e($o['title']) ?><i class="fas fa-arrow-right"></i></a></li><?php endforeach; ?></ul>
            </div>
        </aside>
    </div>
</section>
<?php partial('cta'); ?>
