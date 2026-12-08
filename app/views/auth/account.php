<?php partial('banner', ['t' => 'My *account*', 'sub' => 'Hello, ' . $u['name'], 'crumbs' => [['Account']]]); ?>
<section class="section">
    <div class="container acct-grid">
        <div class="acct-main">
            <h3 class="blk-title">My enquiries</h3>
            <?php if (!$msgs): ?><p class="empty">You have not sent any enquiries yet. <a href="<?= e(url('contact')) ?>">Start a project</a></p><?php endif; ?>
            <?php foreach ($msgs as $m): ?>
                <article class="enq"><div class="enq-h"><b><?= e($m['subject'] ?: ($m['package'] ?: ($m['service'] ?: 'Project enquiry'))) ?></b><time><?= e(fmt_date($m['created_at'], 'M j, Y')) ?></time></div><p><?= e(excerpt($m['message'], 220)) ?></p><span class="chip">Received</span></article>
            <?php endforeach; ?>
            <a class="btn btn-dark" href="<?= e(url('contact')) ?>"><span>New enquiry</span><i class="fas fa-arrow-right"></i></a>
        </div>
        <aside class="acct-side">
            <form class="side-card" method="post" action="<?= e(url('account')) ?>"><?= csrf_field() ?>
                <h3>Profile</h3>
                <label class="fld"><span>Name</span><input type="text" name="name" value="<?= e($u['name']) ?>" required></label>
                <label class="fld"><span>Email</span><input type="email" value="<?= e($u['email']) ?>" disabled></label>
                <label class="fld"><span>Phone</span><input type="text" name="phone" value="<?= e($u['phone']) ?>"></label>
                <button class="btn btn-primary btn-block" type="submit"><span>Save profile</span></button>
            </form>
            <form class="side-card" method="post" action="<?= e(url('account/password')) ?>"><?= csrf_field() ?>
                <h3>Change password</h3>
                <label class="fld"><span>Current password</span><input type="password" name="current_password" required></label>
                <label class="fld"><span>New password</span><input type="password" name="new_password" minlength="8" required></label>
                <label class="fld"><span>Repeat new password</span><input type="password" name="new_password2" minlength="8" required></label>
                <button class="btn btn-dark btn-block" type="submit"><span>Update password</span></button>
            </form>
            <form method="post" action="<?= e(url('logout')) ?>"><?= csrf_field() ?><button class="btn btn-outline btn-block" type="submit"><span>Log out</span><i class="fas fa-right-from-bracket"></i></button></form>
        </aside>
    </div>
</section>
