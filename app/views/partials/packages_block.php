<?php /* $packages  — tabs by category */
$cats = [];
foreach ($packages as $pk) $cats[$pk['category'] ?: 'Packages'][] = $pk;
$first = true; $n = 0; ?>
<div class="pk-wrap">
    <?php if (count($cats) > 1): ?>
    <div class="tabs" role="tablist" data-r>
        <?php $first = true; foreach ($cats as $c => $_): ?><button type="button" role="tab" class="tab<?= $first ? ' active' : '' ?>" data-tab="pk<?= $n++ ?>"><?= e($c) ?></button><?php $first = false; endforeach; ?>
    </div>
    <?php endif; ?>
    <?php $first = true; $n = 0; foreach ($cats as $c => $list): ?>
    <div class="pk-panel<?= $first ? ' active' : '' ?>" id="pk<?= $n++ ?>">
        <div class="pk-grid" data-n="<?= count($list) ?>"><?php foreach ($list as $pk) partial('package_card', ['pk' => $pk]); ?></div>
    </div>
    <?php $first = false; endforeach; ?>
</div>
