<?php partial('banner', ['t' => setting('about_page_title'), 'sub' => setting('about_page_sub'), 'crumbs' => [['About']]]); ?>

<section class="section">
    <div class="container story-grid">
        <div class="story-copy">
            <?php partial('head', ['eyebrow' => 'Our story', 'title' => setting('about_story_title'), 'sub' => '', 'align' => 'left']); ?>
            <div class="prose lead" data-r><?= paras(setting('about_story')) ?></div>
        </div>
        <div class="story-visual" data-r="right">
            <?php $si = media_url(setting('about_story_image')); ?>
            <?php if ($si): ?><div class="about-photo"><img src="<?= e($si) ?>" alt="" loading="lazy"></div>
            <?php else: ?>
            <div class="about-panel tall"><span class="ap-grid"></span>
                <?php foreach (array_slice($team, 0, 2) as $k => $m): ?>
                    <a href="<?= e(url('team/' . $m['slug'])) ?>" class="ap-person p<?= $k + 1 ?>"><div class="ap-av"><?= avatar($m) ?></div><div><b><?= e($m['name']) ?></b><small><?= e(trim(explode('·', $m['role'])[count(explode('·', $m['role'])) - 1])) ?></small></div></a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php if ($stats): ?>
<section class="stats-strip flat"><div class="container"><ul class="stats" data-r>
    <?php foreach ($stats as $s): ?><li class="stat"><span class="stat-ic"><i class="<?= e(icon_class($s['icon'])) ?>"></i></span><span class="stat-tx"><strong><span data-count="<?= e(preg_replace('/\D/', '', $s['number']) ?: 0) ?>"><?= e($s['number']) ?></span><em><?= e($s['suffix']) ?></em></strong><small><?= e($s['label']) ?></small></span></li><?php endforeach; ?>
</ul></div></section>
<?php endif; ?>

<section class="section">
    <div class="container mv-grid">
        <div class="mv" data-r><span class="mv-ic"><i class="fas fa-bullseye"></i></span><h3><?= e(setting('about_mission_title')) ?></h3><p><?= e(setting('about_mission')) ?></p></div>
        <div class="mv dark" data-r><span class="mv-ic"><i class="fas fa-eye"></i></span><h3><?= e(setting('about_vision_title')) ?></h3><p><?= e(setting('about_vision')) ?></p></div>
    </div>
</section>

<section class="section section-white">
    <div class="container">
        <?php partial('head', ['eyebrow' => 'What we stand for', 'title' => 'Our *values*', 'sub' => '']); ?>
        <div class="val-grid" data-stagger>
            <?php foreach (lines(setting('about_values')) as $i => $l): $p = array_map('trim', explode('|', $l)); ?>
            <div class="val" data-r><span class="val-ic"><i class="<?= e(icon_class($p[2] ?? 'fa-star')) ?>"></i></span><h3><?= e($p[0]) ?></h3><p><?= e($p[1] ?? '') ?></p></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php if ($team): ?>
<section class="section section-dark">
    <div class="dark-glow g2" aria-hidden="true"></div>
    <div class="container">
        <?php partial('head', ['eyebrow' => setting('team_eyebrow'), 'title' => setting('team_title'), 'sub' => setting('team_sub'), 'dark' => 1]); ?>
        <div class="tm-grid" data-n="<?= count($team) ?>"><?php foreach ($team as $m) partial('team_card', ['m' => $m]); ?></div>
    </div>
</section>
<?php endif; ?>

<?php if ($steps): ?>
<section class="section">
    <div class="container">
        <?php partial('head', ['eyebrow' => setting('process_eyebrow'), 'title' => setting('process_title'), 'sub' => setting('process_sub')]); ?>
        <ol class="steps" style="--n:<?= count($steps) ?>"><span class="steps-line" aria-hidden="true"><b></b></span>
            <?php foreach ($steps as $i => $s): ?><li class="step" data-r><span class="step-no"><?= $i + 1 ?></span><span class="step-ic"><i class="<?= e(icon_class($s['icon'])) ?>"></i></span><h3><?= e($s['title']) ?></h3><p><?= e($s['text']) ?></p></li><?php endforeach; ?>
        </ol>
    </div>
</section>
<?php endif; ?>
<?php partial('cta'); ?>
