<?php /* $t (title with *accent*), $sub, $crumbs = [[label,url],...] */
$bimg = media_url(setting('banner_image')); ?>
<section class="banner">
    <div class="banner-bg" aria-hidden="true"<?= $bimg ? ' style="--bimg:url(\'' . e($bimg) . '\')"' : '' ?>></div>
    <div class="container banner-inner">
        <ol class="crumbs"><li><a href="<?= e(url()) ?>">Home</a></li><?php foreach (($crumbs ?? []) as $c): ?><li><?= !empty($c[1]) ? '<a href="' . e($c[1]) . '">' . e($c[0]) . '</a>' : '<span aria-current="page">' . e($c[0]) . '</span>' ?></li><?php endforeach; ?></ol>
        <h1 class="banner-title split"><?= accent($t) ?></h1>
        <?php if (!empty($sub)): ?><p class="banner-sub" data-r><?= e($sub) ?></p><?php endif; ?>
    </div>
</section>
