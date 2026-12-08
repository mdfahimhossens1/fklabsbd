<?php partial('banner', ['t' => $p['title'], 'sub' => '', 'crumbs' => [['Blog', url('blog')], [excerpt($p['title'], 40)]]]); ?>
<section class="section">
    <div class="container post-wrap">
        <article class="post-article">
            <div class="post-info" data-r>
                <?php if ($p['category']): ?><span class="chip"><?= e($p['category']) ?></span><?php endif; ?>
                <span><i class="far fa-calendar"></i><?= e(fmt_date($p['published_at'])) ?></span>
                <span><i class="far fa-clock"></i><?= reading_time($p['body']) ?> min read</span>
                <?php if ($p['author']): ?><span><i class="far fa-user"></i><?= e($p['author']) ?></span><?php endif; ?>
            </div>
            <?php if (media_url($p['image'])): ?><div class="detail-img" data-r><img src="<?= e(media_url($p['image'])) ?>" alt="<?= e($p['title']) ?>"></div><?php endif; ?>
            <div class="prose lead article" data-r><?= $p['body'] ?></div>
            <div class="share" data-r><span>Share</span>
                <a href="https://www.facebook.com/sharer/sharer.php?u=<?= e(rawurlencode(abs_url('blog/' . $p['slug']))) ?>" target="_blank" rel="noopener" aria-label="Share on Facebook"><i class="fab fa-facebook-f"></i></a>
                <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= e(rawurlencode(abs_url('blog/' . $p['slug']))) ?>" target="_blank" rel="noopener" aria-label="Share on LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                <a href="https://wa.me/?text=<?= e(rawurlencode($p['title'] . ' ' . abs_url('blog/' . $p['slug']))) ?>" target="_blank" rel="noopener" aria-label="Share on WhatsApp"><i class="fab fa-whatsapp"></i></a>
            </div>
        </article>
    </div>
</section>
<?php if ($more): ?>
<section class="section section-white"><div class="container">
    <?php partial('head', ['eyebrow' => 'Keep reading', 'title' => 'More *articles*', 'sub' => '']); ?>
    <div class="post-grid" data-stagger><?php foreach ($more as $o) partial('post_card', ['p' => $o]); ?></div>
</div></section>
<?php endif; ?>
<?php partial('cta'); ?>
