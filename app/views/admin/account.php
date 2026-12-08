<form class="box form narrow" method="post" action="<?= e(admin_url('account')) ?>" autocomplete="off">
    <?= csrf_field() ?>
    <div class="fields">
        <div class="field half"><label>Name</label><input type="text" name="name" value="<?= e($admin['name']) ?>" required></div>
        <div class="field half"><label>Login email</label><input type="email" name="email" value="<?= e($admin['email']) ?>" required></div>
        <div class="field full"><h3 class="sub">Change password</h3><small>Leave these empty if you do not want to change your password.</small></div>
        <div class="field"><label>Current password</label><input type="password" name="current_password" autocomplete="current-password"></div>
        <div class="field half"><label>New password</label><input type="password" name="new_password" minlength="8" autocomplete="new-password"></div>
        <div class="field half"><label>Repeat new password</label><input type="password" name="new_password2" minlength="8" autocomplete="new-password"></div>
    </div>
    <div class="form-foot"><span></span><button class="btn btn-primary" type="submit"><i class="fas fa-floppy-disk"></i> Save account</button></div>
</form>
