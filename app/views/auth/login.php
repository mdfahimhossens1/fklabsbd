<?php $body_class = 'page-light'; ?>
<section class="auth">
    <div class="auth-art" aria-hidden="true"><span class="hg hg1"></span><span class="hg hg2"></span><div><h2>Welcome <em>back</em></h2><p>Log in to follow your enquiries and manage your details.</p></div></div>
    <form class="auth-card" method="post" action="<?= e(url('login')) ?>">
        <?= csrf_field() ?><input type="hidden" name="next" value="<?= e($next) ?>">
        <h1>Log in</h1><p class="muted-p">Use the email and password you registered with.</p>
        <label class="fld"><span>Email</span><input type="email" name="email" value="<?= e(old('email')) ?>" required autofocus autocomplete="username"></label>
        <label class="fld"><span>Password</span><input type="password" name="password" required autocomplete="current-password"></label>
        <button class="btn btn-primary btn-lg btn-block" type="submit"><span>Log in</span><i class="fas fa-arrow-right"></i></button>
        <?php clear_old(); if (setting_on('allow_registration')): ?><p class="auth-alt">New here? <a href="<?= e(url('register')) ?>">Create an account</a></p><?php endif; ?>
    </form>
</section>
