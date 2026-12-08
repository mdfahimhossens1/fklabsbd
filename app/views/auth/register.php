<?php $body_class = 'page-light'; ?>
<section class="auth">
    <div class="auth-art" aria-hidden="true"><span class="hg hg1"></span><span class="hg hg2"></span><div><h2>Join <em><?= e(setting('site_name')) ?></em></h2><p>Create a free account to send enquiries faster and keep track of your projects with us.</p></div></div>
    <form class="auth-card" method="post" action="<?= e(url('register')) ?>">
        <?= csrf_field() ?>
        <div class="hp" aria-hidden="true"><label>Leave empty<input type="text" name="company_site" tabindex="-1" autocomplete="off"></label></div>
        <h1>Create account</h1><p class="muted-p">It takes less than a minute.</p>
        <label class="fld"><span>Full name</span><input type="text" name="name" value="<?= e(old('name')) ?>" required autocomplete="name"></label>
        <label class="fld"><span>Email</span><input type="email" name="email" value="<?= e(old('email')) ?>" required autocomplete="email"></label>
        <label class="fld"><span>Phone (optional)</span><input type="text" name="phone" value="<?= e(old('phone')) ?>" autocomplete="tel"></label>
        <div class="fgrid"><label class="fld"><span>Password</span><input type="password" name="password" minlength="8" required autocomplete="new-password"></label>
        <label class="fld"><span>Repeat password</span><input type="password" name="password2" minlength="8" required autocomplete="new-password"></label></div>
        <button class="btn btn-primary btn-lg btn-block" type="submit"><span>Create account</span><i class="fas fa-arrow-right"></i></button>
        <?php clear_old(); ?><p class="auth-alt">Already registered? <a href="<?= e(url('login')) ?>">Log in</a></p>
    </form>
</section>
