<?php /* $p */ ?>
<article class="proj" data-cat="<?= e(mb_strtolower($p['category'])) ?>" data-cursor="View" data-r>
    <a class="proj-media" href="<?= e(url('project/' . $p['slug'])) ?>" aria-label="<?= e($p['title']) ?>">
        <?= cover($p) ?>
        <span class="proj-arrow"><i class="fas fa-arrow-up-right-from-square"></i></span>
    </a>
    <div class="proj-body">
        <div class="proj-meta"><?php if ($p['category']): ?><span class="chip"><?= e($p['category']) ?></span><?php endif; ?><?php if ($p['tech']): ?><span class="proj-tech"><?= e(implode(' · ', array_slice(array_map('trim', explode(',', $p['tech'])), 0, 3))) ?></span><?php endif; ?></div>
        <h3><a href="<?= e(url('project/' . $p['slug'])) ?>"><?= e($p['title']) ?></a></h3>
        <?php if ($p['short']): ?><p><?= e($p['short']) ?></p><?php endif; ?>
    </div>
</article>
