<?php
partial('banner', ['t' => setting('contact_page_title'), 'sub' => setting('contact_page_sub'), 'crumbs' => [['Contact']]]);
$pre_s = $pre_service; $pre_p = $pre_package;
$v = function ($k) use ($prefill) { return old($k, $prefill[$k] ?? ''); };
$subject = old('subject', input('subject'));
$budgets = ['Under ৳10,000', '৳10,000 – ৳30,000', '৳30,000 – ৳1,00,000', '৳1,00,000+', 'Not sure yet'];
?>
<section class="section">
    <div class="container contact-grid">
        <div class="contact-side" data-r="left">
            <span class="eyebrow"><i></i>Contact</span>
            <h2 class="sec-title">Let us build<br>something <em>great</em></h2>
            <p class="muted-p">Prefer a quick chat? Reach us directly using any of the options below.</p>
            <ul class="ci">
                <?php if (setting('contact_email')): ?><li><span><i class="fas fa-envelope"></i></span><div><small>Email</small><a href="mailto:<?= e(setting('contact_email')) ?>"><?= e(setting('contact_email')) ?></a></div></li><?php endif; ?>
                <?php if (setting('contact_phone')): ?><li><span><i class="fas fa-phone"></i></span><div><small>Phone</small><a href="tel:<?= e(preg_replace('/[^\d+]/', '', setting('contact_phone'))) ?>"><?= e(setting('contact_phone')) ?></a></div></li><?php endif; ?>
                <?php if (setting('contact_whatsapp')): ?><li><span><i class="fab fa-whatsapp"></i></span><div><small>WhatsApp</small><a href="https://wa.me/<?= e(preg_replace('/\D/', '', setting('contact_whatsapp'))) ?>" target="_blank" rel="noopener">Message us now</a></div></li><?php endif; ?>
                <?php if (setting('contact_address')): ?><li><span><i class="fas fa-location-dot"></i></span><div><small>Studio</small><p><?= e(setting('contact_address')) ?></p></div></li><?php endif; ?>
                <?php if (setting('contact_hours')): ?><li><span><i class="far fa-clock"></i></span><div><small>Working hours</small><p><?= e(setting('contact_hours')) ?></p></div></li><?php endif; ?>
            </ul>
            <ul class="social dark"><?php foreach (social_links() as $s): ?><li><a href="<?= e($s['url']) ?>" target="_blank" rel="noopener" aria-label="<?= e($s['label']) ?>"><i class="<?= e($s['icon']) ?>"></i></a></li><?php endforeach; ?></ul>
        </div>
        <form class="cform" method="post" action="<?= e(url('contact')) ?>" data-r="right" novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="_ts" value="<?= time() ?>">
            <div class="hp" aria-hidden="true"><label>Leave this empty<input type="text" name="company_site" tabindex="-1" autocomplete="off"></label></div>
            <h3><?= e(setting('contact_form_title')) ?></h3>
            <p class="muted-p"><?= e(setting('contact_form_text')) ?></p>
            <div class="fgrid">
                <label class="fld"><span>Your name *</span><input type="text" name="name" value="<?= e($v('name')) ?>" required autocomplete="name"></label>
                <label class="fld"><span>Email *</span><input type="email" name="email" value="<?= e($v('email')) ?>" required autocomplete="email"></label>
                <label class="fld"><span>Phone / WhatsApp</span><input type="text" name="phone" value="<?= e($v('phone')) ?>" autocomplete="tel"></label>
                <label class="fld"><span>Budget</span><select name="budget"><option value="">Select a range</option><?php foreach ($budgets as $b): ?><option<?= old('budget') === $b ? ' selected' : '' ?>><?= e($b) ?></option><?php endforeach; ?></select></label>
                <label class="fld"><span>Service you need</span><select name="service"><option value="">Select a service</option><?php foreach ($services as $s): ?><option<?= (old('service', $pre_s) === $s['title']) ? ' selected' : '' ?>><?= e($s['title']) ?></option><?php endforeach; ?></select></label>
                <label class="fld"><span>Package (optional)</span><select name="package"><option value="">Not decided</option><?php foreach ($packages as $pk): ?><option<?= (old('package', $pre_p) === $pk['name']) ? ' selected' : '' ?>><?= e($pk['name']) ?></option><?php endforeach; ?></select></label>
                <label class="fld full"><span>Subject</span><input type="text" name="subject" value="<?= e($subject) ?>"></label>
                <label class="fld full"><span>Tell us about your project *</span><textarea name="message" rows="6" required><?= e(old('message')) ?></textarea></label>
            </div>
            <button class="btn btn-primary btn-lg magnetic" type="submit"><span>Send message</span><i class="fas fa-paper-plane"></i></button>
            <?php clear_old(); ?>
        </form>
    </div>
</section>
<?php if (setting('map_embed')): ?>
<section class="map"><iframe src="<?= e(setting('map_embed')) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Map"></iframe></section>
<?php endif; ?>
