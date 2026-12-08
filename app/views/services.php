<?php partial('banner', ['t' => setting('services_page_title'), 'sub' => setting('services_page_sub'), 'crumbs' => [['Services']]]); ?>
<section class="section">
    <div class="container">
        <div class="svc-grid" data-stagger>
            <?php foreach ($services as $i => $s): ?>
            <a class="svc tilt" href="<?= e(url('service/' . $s['slug'])) ?>" data-r>
                <span class="svc-no"><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
                <span class="svc-ic"><i class="<?= e(icon_class($s['icon'])) ?>"></i></span>
                <h3><?= e($s['title']) ?></h3><p><?= e($s['short']) ?></p>
                <span class="svc-more">Learn more <i class="fas fa-arrow-right"></i></span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php if ($steps): ?>
<section class="section section-dark"><div class="dark-glow" aria-hidden="true"></div><div class="container">
    <?php partial('head', ['eyebrow' => setting('process_eyebrow'), 'title' => setting('process_title'), 'sub' => setting('process_sub'), 'dark' => 1]); ?>
    <ol class="steps on-dark" style="--n:<?= count($steps) ?>"><span class="steps-line" aria-hidden="true"><b></b></span>
        <?php foreach ($steps as $i => $s): ?><li class="step" data-r><span class="step-no"><?= $i + 1 ?></span><span class="step-ic"><i class="<?= e(icon_class($s['icon'])) ?>"></i></span><h3><?= e($s['title']) ?></h3><p><?= e($s['text']) ?></p></li><?php endforeach; ?>
    </ol>
</div></section>
<?php endif; ?>
<?php if ($faqs): ?>
<section class="section section-white"><div class="container faq-grid">
    <div class="faq-side"><?php partial('head', ['eyebrow' => setting('faq_eyebrow'), 'title' => setting('faq_title'), 'sub' => setting('faq_sub'), 'align' => 'left']); ?></div>
    <?php partial('faq', ['faqs' => $faqs]); ?>
</div></section>
<?php endif; ?>
<?php partial('cta'); ?>
