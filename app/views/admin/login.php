<div class="login-wrap">
    <div class="login-art">
        <span class="mark big">FK</span>
        <h2><?= e(setting('site_name')) ?></h2>
        <p>Manage every page, image, price and message of your website from one place.</p>
    </div>
    <form class="login-card" method="post" action="<?= e(admin_url('login')) ?>">
        <?= csrf_field() ?>
        <h1>Admin sign in</h1>
        <p class="muted">Authorised access only.</p>
        <?php foreach (take_flash() as [$ft, $fm]): ?><div class="alert err"><i class="fas fa-circle-exclamation"></i> <?= e($fm) ?></div><?php endforeach; ?>
        <div class="field"><label for="email">Email</label><input type="email" id="email" name="email" required autofocus autocomplete="username"></div>
        <div class="field"><label for="password">Password</label><input type="password" id="password" name="password" required autocomplete="current-password"></div>
        <button class="btn btn-primary block" type="submit">Sign in <i class="fas fa-arrow-right"></i></button>
    </form>
</div>
