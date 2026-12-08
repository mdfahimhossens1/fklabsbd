<div class="box msg-view">
    <dl class="meta">
        <div><dt>Name</dt><dd><?= e($m['name']) ?></dd></div>
        <div><dt>Email</dt><dd><a href="mailto:<?= e($m['email']) ?>"><?= e($m['email']) ?></a></dd></div>
        <?php if ($m['phone']): ?><div><dt>Phone</dt><dd><a href="tel:<?= e($m['phone']) ?>"><?= e($m['phone']) ?></a></dd></div><?php endif; ?>
        <?php if ($m['service']): ?><div><dt>Service</dt><dd><?= e($m['service']) ?></dd></div><?php endif; ?>
        <?php if ($m['package']): ?><div><dt>Package</dt><dd><?= e($m['package']) ?></dd></div><?php endif; ?>
        <?php if ($m['budget']): ?><div><dt>Budget</dt><dd><?= e($m['budget']) ?></dd></div><?php endif; ?>
        <div><dt>Received</dt><dd><?= e(fmt_date($m['created_at'], 'M j, Y H:i')) ?></dd></div>
        <div><dt>Registered user</dt><dd><?= $m['user_id'] ? 'Yes' : 'No' ?></dd></div>
    </dl>
    <?php if ($m['subject']): ?><h3><?= e($m['subject']) ?></h3><?php endif; ?>
    <div class="msg-body"><?= nl2br(e($m['message'])) ?></div>
    <div class="form-foot">
        <a class="btn btn-ghost" href="<?= e(admin_url('messages')) ?>">Back</a>
        <div class="row-gap">
            <?php if ($m['phone']): ?><a class="btn btn-ghost" href="https://wa.me/<?= e(preg_replace('/\D/', '', $m['phone'])) ?>" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> WhatsApp</a><?php endif; ?>
            <a class="btn btn-primary" href="mailto:<?= e($m['email']) ?>?subject=<?= e(rawurlencode('Re: ' . ($m['subject'] ?: 'Your enquiry'))) ?>"><i class="fas fa-reply"></i> Reply by email</a>
            <form method="post" action="<?= e(admin_url('messages/' . $m['id'] . '/delete')) ?>" onsubmit="return confirm('Delete this message?')"><?= csrf_field() ?><button class="btn btn-danger" type="submit"><i class="fas fa-trash"></i> Delete</button></form>
        </div>
    </div>
</div>
