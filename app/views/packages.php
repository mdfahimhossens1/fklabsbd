<?php partial('banner', ['t' => setting('packages_page_title'), 'sub' => setting('packages_page_sub'), 'crumbs' => [['Packages']]]); ?>
<section class="section">
    <div class="container">
        <?php if (!$packages): ?><p class="empty">Packages will appear here soon.</p><?php else: partial('packages_block', ['packages' => $packages]); endif; ?>
        <p class="pk-note" data-r><?= e(setting('packages_note')) ?></p>
        <ul class="incl" data-stagger>
            <li data-r><i class="fas fa-mobile-screen"></i><b>Mobile-first</b><span>Looks perfect on every screen</span></li>
            <li data-r><i class="fas fa-magnifying-glass-chart"></i><b>SEO-ready</b><span>Clean markup and fast loading</span></li>
            <li data-r><i class="fas fa-shield-halved"></i><b>Secure</b><span>Best-practice protection built in</span></li>
            <li data-r><i class="fas fa-key"></i><b>You own it</b><span>Source code and content are yours</span></li>
        </ul>
    </div>
</section>
<?php if ($faqs): ?>
<section class="section section-white"><div class="container faq-grid">
    <div class="faq-side"><?php partial('head', ['eyebrow' => setting('faq_eyebrow'), 'title' => setting('faq_title'), 'sub' => setting('faq_sub'), 'align' => 'left']); ?></div>
    <?php partial('faq', ['faqs' => $faqs]); ?>
</div></section>
<?php endif; ?>
<?php partial('cta'); ?>
