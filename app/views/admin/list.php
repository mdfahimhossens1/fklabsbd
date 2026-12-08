<?php $k = $E['key']; ?>
<div class="bar">
    <?php if (!empty($E['help'])): ?><p class="help"><i class="fas fa-circle-info"></i> <?= e($E['help']) ?></p><?php else: ?><span></span><?php endif; ?>
    <a class="btn btn-primary" href="<?= e(admin_url('e/' . $k . '/new')) ?>"><i class="fas fa-plus"></i> Add <?= e($E['one']) ?></a>
</div>
<div class="box nopad">
<?php if (!$rows): ?>
    <p class="empty">Nothing here yet. Click “Add <?= e($E['one']) ?>” to create the first one.</p>
<?php else: ?>
<div class="table-wrap"><table class="tbl">
    <thead><tr><?php foreach ($E['list'] as $c): ?><th><?= e($c[1]) ?></th><?php endforeach; ?><th class="r">Actions</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
        <tr>
        <?php foreach ($E['list'] as $c): $v = $r[$c[0]] ?? ''; $t = $c[2] ?? 'text'; ?>
            <td>
            <?php if ($t === 'image'): ?>
                <?php if ($v !== ''): ?><img class="thumb" src="<?= e(media_url($v)) ?>" alt=""><?php else: ?><span class="thumb none"><i class="fas fa-image"></i></span><?php endif; ?>
            <?php elseif ($t === 'bool'): ?>
                <?php if (empty($E['nocommon']) && $c[0] === 'active'): ?>
                    <form method="post" action="<?= e(admin_url('e/' . $k . '/' . $r['id'] . '/toggle')) ?>"><?= csrf_field() ?><button class="tag <?= $v ? 'on' : 'off' ?>" type="submit" title="Click to switch"><?= $v ? 'Live' : 'Hidden' ?></button></form>
                <?php else: ?><span class="tag <?= $v ? 'on' : 'off' ?>"><?= $v ? 'Yes' : 'No' ?></span><?php endif; ?>
            <?php elseif ($t === 'status'): ?>
                <form method="post" action="<?= e(admin_url('e/' . $k . '/' . $r['id'] . '/toggle')) ?>"><?= csrf_field() ?><button class="tag <?= $v === 'published' ? 'on' : 'off' ?>" type="submit" title="Click to switch"><?= $v === 'published' ? 'Published' : 'Draft' ?></button></form>
            <?php elseif ($t === 'date'): ?><?= e(fmt_date($v)) ?>
            <?php else: ?><span class="clip"><?= e(excerpt((string)$v, 90)) ?></span><?php endif; ?>
            </td>
        <?php endforeach; ?>
            <td class="r act">
                <?php if (!empty($E['view']) && isset($r['slug'])): ?><a class="ib" href="<?= e(url(ltrim($E['view'], '/') . $r['slug'])) ?>" target="_blank" rel="noopener" title="View on website"><i class="fas fa-eye"></i></a><?php endif; ?>
                <a class="ib" href="<?= e(admin_url('e/' . $k . '/' . $r['id'])) ?>" title="Edit"><i class="fas fa-pen"></i></a>
                <form method="post" action="<?= e(admin_url('e/' . $k . '/' . $r['id'] . '/delete')) ?>" onsubmit="return confirm('Delete this <?= e($E['one']) ?>? This cannot be undone.')"><?= csrf_field() ?><button class="ib danger" type="submit" title="Delete"><i class="fas fa-trash"></i></button></form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table></div>
<?php endif; ?>
</div>
