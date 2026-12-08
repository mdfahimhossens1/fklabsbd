<div class="box nopad">
<?php if (!$rows): ?><p class="empty">No one has registered yet.</p><?php else: ?>
<div class="table-wrap"><table class="tbl">
    <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Joined</th><th>Status</th><th class="r">Actions</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $u): ?>
        <tr>
            <td><b><?= e($u['name']) ?></b></td><td><?= e($u['email']) ?></td><td><?= e($u['phone']) ?></td><td><?= e(fmt_date($u['created_at'])) ?></td>
            <td><form method="post" action="<?= e(admin_url('users/' . $u['id'] . '/toggle')) ?>"><?= csrf_field() ?><button class="tag <?= $u['status'] ? 'on' : 'off' ?>" type="submit" title="Click to switch"><?= $u['status'] ? 'Active' : 'Blocked' ?></button></form></td>
            <td class="r act"><form method="post" action="<?= e(admin_url('users/' . $u['id'] . '/delete')) ?>" onsubmit="return confirm('Delete this user?')"><?= csrf_field() ?><button class="ib danger" type="submit"><i class="fas fa-trash"></i></button></form></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table></div>
<?php endif; ?>
</div>
