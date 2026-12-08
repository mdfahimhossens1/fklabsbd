<?php /* $m */ $skills = array_slice(lines($m['skills']), 0, 4); ?>
<article class="tm" data-r data-cursor="Profile">
    <a class="tm-photo" href="<?= e(url('team/' . $m['slug'])) ?>" aria-label="<?= e($m['name']) ?>"><?= avatar($m, 'photo', 'name') ?><span class="tm-role-badge"><?= e($m['role']) ?></span></a>
    <div class="tm-body">
        <h3><a href="<?= e(url('team/' . $m['slug'])) ?>"><?= e($m['name']) ?></a></h3>
        <p><?= e($m['short']) ?></p>
        <?php if ($skills): ?><ul class="chips"><?php foreach ($skills as $s): ?><li><?= e(explode('|', $s)[0]) ?></li><?php endforeach; ?></ul><?php endif; ?>
        <div class="tm-foot">
            <ul class="social sm">
                <?php foreach (['github' => 'fab fa-github', 'linkedin' => 'fab fa-linkedin-in', 'facebook' => 'fab fa-facebook-f', 'website' => 'fas fa-globe'] as $k => $ic): if ($m[$k]): ?><li><a href="<?= e($m[$k]) ?>" target="_blank" rel="noopener" aria-label="<?= e(ucfirst($k)) ?>"><i class="<?= $ic ?>"></i></a></li><?php endif; endforeach; ?>
            </ul>
            <a class="link-arrow" href="<?= e(url('team/' . $m['slug'])) ?>">View profile <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</article>
