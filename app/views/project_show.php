<?php partial('banner', ['t' => $p['title'], 'sub' => $p['short'], 'crumbs' => [['Portfolio', url('portfolio')], [$p['title']]]]); ?>
<section class="section">
    <div class="container detail-grid">
        <article class="detail-main">
            <div class="detail-img" data-r><?= cover($p) ?></div>
            <div class="prose lead" data-r><?= $p['body'] ?></div>
        </article>
        <aside class="detail-side">
            <div class="side-card" data-r="right">
                <h3>Project info</h3>
                <dl class="info">
                    <?php if ($p['category']): ?><div><dt>Category</dt><dd><?= e($p['category']) ?></dd></div><?php endif; ?>
                    <?php if ($p['client']): ?><div><dt>Client</dt><dd><?= e($p['client']) ?></dd></div><?php endif; ?>
                    <?php if ($p['year']): ?><div><dt>Year</dt><dd><?= e($p['year']) ?></dd></div><?php endif; ?>
                    <?php if ($p['status']): ?><div><dt>Status</dt><dd><?= e($p['status']) ?></dd></div><?php endif; ?>
                </dl>
                <?php if ($p['tech']): ?><ul class="chips"><?php foreach (array_filter(array_map('trim', explode(',', $p['tech']))) as $t): ?><li><?= e($t) ?></li><?php endforeach; ?></ul><?php endif; ?>
                <?php if ($p['url']): ?><a class="btn btn-dark btn-block magnetic" href="<?= e($p['url']) ?>" target="_blank" rel="noopener"><span>Visit live website</span><i class="fas fa-arrow-up-right-from-square"></i></a><?php endif; ?>
            </div>
            <div class="side-card dark" data-r="right">
                <h3>Want something similar?</h3><p>Let us build it for your business.</p>
                <a href="<?= e(url('contact?subject=' . rawurlencode('Project like ' . $p['title']))) ?>" class="btn btn-primary btn-block magnetic"><span>Start your project</span><i class="fas fa-arrow-right"></i></a>
            </div>
        </aside>
    </div>
</section>
<?php if ($more): ?>
<section class="section section-white"><div class="container">
    <?php partial('head', ['eyebrow' => 'Keep exploring', 'title' => 'More *projects*', 'sub' => '']); ?>
    <div class="proj-grid"><?php foreach ($more as $o) partial('project_card', ['p' => $o]); ?></div>
</div></section>
<?php endif; ?>
<?php partial('cta'); ?>
