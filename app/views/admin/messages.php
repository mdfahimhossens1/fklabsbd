<div class="box nopad">
<?php if (!$rows): ?><p class="empty">No messages yet.</p><?php else: ?>
<div class="table-wrap"><table class="tbl">
    <thead><tr><th></th><th>From</th><th>Subject / message</th><th>Service</th><th>Received</th><th class="r">Actions</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $m): ?>
        <tr class="<?= $m['is_read'] ? '' : 'unread-row' ?>">
            <td><?php if (!$m['is_read']): ?><span class="dot"></span><?php endif; ?></td>
            <td><a href="<?= e(admin_url('messages/' . $m['id'])) ?>"><b><?= e($m['name']) ?></b></a><br><small><?= e($m['email']) ?></small></td>
            <td><span class="clip"><?= e($m['subject'] ?: excerpt($m['message'], 90)) ?></span></td>
            <td><?= e($m['package'] ?: $m['service']) ?></td>
            <td><?= e(fmt_date($m['created_at'], 'M j, Y H:i')) ?></td>
            <td class="r act">
                <a class="ib" href="<?= e(admin_url('messages/' . $m['id'])) ?>" title="Open"><i class="fas fa-eye"></i></a>
                <form method="post" action="<?= e(admin_url('messages/' . $m['id'] . '/delete')) ?>" onsubmit="return confirm('Delete this message?')"><?= csrf_field() ?><button class="ib danger" type="submit"><i class="fas fa-trash"></i></button></form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table></div>
<?php endif; ?>
</div>
