<?php partial('banner', ['t' => setting('team_page_title'), 'sub' => setting('team_page_sub'), 'crumbs' => [['About', url('about')], ['Team']]]); ?>
<section class="section">
    <div class="container">
        <p class="lead-center" data-r><?= e(setting('team_page_intro')) ?></p>
        <?php if (!$team): ?><p class="empty">Team profiles will appear here soon.</p><?php endif; ?>
        <div class="tm-grid light" data-n="<?= count($team) ?>"><?php foreach ($team as $m) partial('team_card', ['m' => $m]); ?></div>
    </div>
</section>
<?php partial('cta'); ?>
