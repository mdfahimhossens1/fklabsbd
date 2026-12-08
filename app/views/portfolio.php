<?php partial('banner', ['t' => setting('portfolio_page_title'), 'sub' => setting('portfolio_page_sub'), 'crumbs' => [['Portfolio']]]); ?>
<section class="section">
    <div class="container">
        <?php if (!$projects): ?><p class="empty">Projects will appear here soon.</p><?php else: ?>
        <?php if (count($cats) > 1): ?>
        <div class="tabs filters" role="tablist" data-r>
            <button type="button" class="tab active" data-filter="*">All</button>
            <?php foreach ($cats as $c): ?><button type="button" class="tab" data-filter="<?= e(mb_strtolower($c)) ?>"><?= e($c) ?></button><?php endforeach; ?>
        </div>
        <?php endif; ?>
        <div class="proj-grid" id="projGrid"><?php foreach ($projects as $p) partial('project_card', ['p' => $p]); ?></div>
        <?php endif; ?>
    </div>
</section>
<?php partial('cta'); ?>
