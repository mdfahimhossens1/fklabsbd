<div class="cards">
    <a class="stat-card" href="<?= e(admin_url('messages')) ?>"><i class="fas fa-inbox"></i><b><?= $counts['messages'] ?></b><span>New messages</span></a>
    <a class="stat-card" href="<?= e(admin_url('users')) ?>"><i class="fas fa-user-group"></i><b><?= $counts['users'] ?></b><span>Registered users</span></a>
    <a class="stat-card" href="<?= e(admin_url('e/projects')) ?>"><i class="fas fa-briefcase"></i><b><?= $counts['projects'] ?></b><span>Projects</span></a>
    <a class="stat-card" href="<?= e(admin_url('e/services')) ?>"><i class="fas fa-layer-group"></i><b><?= $counts['services'] ?></b><span>Services</span></a>
    <a class="stat-card" href="<?= e(admin_url('e/packages')) ?>"><i class="fas fa-tags"></i><b><?= $counts['packages'] ?></b><span>Packages</span></a>
    <a class="stat-card" href="<?= e(admin_url('e/posts')) ?>"><i class="fas fa-newspaper"></i><b><?= $counts['posts'] ?></b><span>Blog posts</span></a>
</div>

<div class="grid2">
    <section class="box">
        <div class="box-h"><h2>Latest messages</h2><a href="<?= e(admin_url('messages')) ?>">View all</a></div>
        <?php if (!$recent): ?><p class="empty">No messages yet. They will appear here when visitors use your contact form.</p><?php else: ?>
        <ul class="msg-list">
            <?php foreach ($recent as $m): ?>
                <li class="<?= $m['is_read'] ? '' : 'unread' ?>"><a href="<?= e(admin_url('messages/' . $m['id'])) ?>"><b><?= e($m['name']) ?></b><span><?= e($m['subject'] ?: excerpt($m['message'], 70)) ?></span><time><?= e(fmt_date($m['created_at'], 'M j, H:i')) ?></time></a></li>
            <?php endforeach; ?>
        </ul><?php endif; ?>
    </section>
    <section class="box">
        <div class="box-h"><h2>Quick actions</h2></div>
        <div class="quick">
            <a href="<?= e(admin_url('settings/general')) ?>"><i class="fas fa-gear"></i> Logo & site name</a>
            <a href="<?= e(admin_url('e/hero_slides')) ?>"><i class="fas fa-images"></i> Hero slider</a>
            <a href="<?= e(admin_url('e/team')) ?>"><i class="fas fa-users"></i> Team photos & profiles</a>
            <a href="<?= e(admin_url('e/projects/new')) ?>"><i class="fas fa-plus"></i> Add a project</a>
            <a href="<?= e(admin_url('e/packages')) ?>"><i class="fas fa-tags"></i> Edit prices</a>
            <a href="<?= e(admin_url('e/posts/new')) ?>"><i class="fas fa-pen"></i> Write a blog post</a>
            <a href="<?= e(admin_url('settings/contact')) ?>"><i class="fas fa-address-book"></i> Contact details</a>
            <a href="<?= e(admin_url('media')) ?>"><i class="fas fa-photo-film"></i> Upload images</a>
        </div>
        <p class="hint"><i class="fas fa-lock"></i> Your admin address is private and is not linked anywhere on the website. Bookmark it: <code><?= e(admin_url()) ?></code></p>
    </section>
</div>
