<?php /* $pk */ $feat = (int)$pk['featured'] === 1; ?>
<article class="pk<?= $feat ? ' pk-feat' : '' ?> tilt" data-r>
    <?php if ($pk['badge']): ?><span class="pk-badge"><?= e($pk['badge']) ?></span><?php endif; ?>
    <h3><?= e($pk['name']) ?></h3>
    <?php if ($pk['tagline']): ?><p class="pk-tag"><?= e($pk['tagline']) ?></p><?php endif; ?>
    <div class="pk-price"><b><?= e($pk['price']) ?></b><?php if ($pk['period']): ?><span><?= e($pk['period']) ?></span><?php endif; ?></div>
    <ul class="pk-list"><?php foreach (lines($pk['features']) as $f): ?><li><i class="fas fa-check"></i><?= e($f) ?></li><?php endforeach; ?></ul>
    <a class="btn <?= $feat ? 'btn-primary' : 'btn-outline' ?> btn-block" href="<?= e(url('contact?package=' . rawurlencode($pk['name']))) ?>"><span><?= e($pk['cta_text'] ?: 'Get started') ?></span><i class="fas fa-arrow-right"></i></a>
</article>
