<?php /* $eyebrow, $title, $sub, $align (left|center), $dark */ $align = $align ?? 'center'; ?>
<div class="sec-head <?= e($align) ?><?= !empty($dark) ? ' on-dark' : '' ?>">
    <?php if (!empty($eyebrow)): ?><span class="eyebrow" data-r><i></i><?= e($eyebrow) ?></span><?php endif; ?>
    <h2 class="sec-title split"><?= accent($title) ?></h2>
    <?php if (!empty($sub)): ?><p class="sec-sub" data-r><?= e($sub) ?></p><?php endif; ?>
</div>
