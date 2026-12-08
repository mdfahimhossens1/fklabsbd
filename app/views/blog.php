<?php partial('banner', ['t' => setting('blog_page_title'), 'sub' => setting('blog_page_sub'), 'crumbs' => [['Blog']]]); ?>
<section class="section">
    <div class="container">
        <?php if ($cats): ?>
        <div class="tabs" data-r>
            <a class="tab<?= $cat === '' ? ' active' : '' ?>" href="<?= e(url('blog')) ?>">All</a>
            <?php foreach ($cats as $c): ?><a class="tab<?= $cat === $c ? ' active' : '' ?>" href="<?= e(url('blog?category=' . rawurlencode($c))) ?>"><?= e($c) ?></a><?php endforeach; ?>
        </div>
        <?php endif; ?>
        <?php if (!$posts): ?><p class="empty">No articles yet. Check back soon.</p><?php endif; ?>
        <div class="post-grid" data-stagger><?php foreach ($posts as $p) partial('post_card', ['p' => $p]); ?></div>
        <?php if ($pg['pages'] > 1): ?>
        <nav class="pager" aria-label="Pagination">
            <?php for ($i = 1; $i <= $pg['pages']; $i++): ?><a href="<?= e(page_url($i)) ?>" class="<?= $i === $pg['page'] ? 'active' : '' ?>"><?= $i ?></a><?php endfor; ?>
        </nav>
        <?php endif; ?>
    </div>
</section>
<?php partial('cta'); ?>
