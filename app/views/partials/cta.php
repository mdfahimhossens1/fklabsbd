<section class="cta-wrap">
    <div class="container">
        <div class="cta" data-r="zoom">
            <div class="cta-glow" aria-hidden="true"></div>
            <h2 class="cta-title split"><?= accent(setting('cta_title')) ?></h2>
            <p><?= e(setting('cta_text')) ?></p>
            <a href="<?= e(url('contact')) ?>" class="btn btn-light btn-lg magnetic"><span><?= e(setting('cta_btn')) ?></span><i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>
