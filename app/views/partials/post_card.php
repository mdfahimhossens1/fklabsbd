<?php /* $p */ ?>
<article class="post" data-r data-cursor="Read">
    <a class="post-media" href="<?= e(url('blog/' . $p['slug'])) ?>" aria-label="<?= e($p['title']) ?>"><?= cover($p) ?></a>
    <div class="post-body">
        <div class="post-meta"><?php if ($p['category']): ?><span class="chip"><?= e($p['category']) ?></span><?php endif; ?><time><?= e(fmt_date($p['published_at'])) ?></time></div>
        <h3><a href="<?= e(url('blog/' . $p['slug'])) ?>"><?= e($p['title']) ?></a></h3>
        <p><?= e($p['excerpt'] ?: excerpt($p['body'], 120)) ?></p>
        <a class="link-arrow" href="<?= e(url('blog/' . $p['slug'])) ?>">Read article <i class="fas fa-arrow-right"></i></a>
    </div>
</article>
