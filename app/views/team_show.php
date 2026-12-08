<?php
$skills = []; foreach (lines($m['skills']) as $l) { $p = array_map('trim', explode('|', $l)); $skills[] = [$p[0], max(0, min(100, (int)($p[1] ?? 80)))]; }
$exp = []; foreach (lines($m['experience']) as $l) { $exp[] = array_pad(array_map('trim', explode('|', $l)), 4, ''); }
$edu = []; foreach (lines($m['education']) as $l) { $edu[] = array_pad(array_map('trim', explode('|', $l)), 3, ''); }
$ach = lines($m['achievements']);
partial('banner', ['t' => $m['name'], 'sub' => $m['role'], 'crumbs' => [['Team', url('team')], [$m['name']]]]);
?>
<section class="section">
    <div class="container prof-grid">
        <aside class="prof-side">
            <div class="prof-photo" data-r="left"><?= avatar($m, 'photo', 'name') ?></div>
            <div class="prof-card" data-r="left">
                <h3>Contact</h3>
                <ul class="prof-contact">
                    <?php if ($m['email']): ?><li><i class="fas fa-envelope"></i><a href="mailto:<?= e($m['email']) ?>"><?= e($m['email']) ?></a></li><?php endif; ?>
                    <?php if ($m['phone']): ?><li><i class="fas fa-phone"></i><a href="tel:<?= e(preg_replace('/[^\d+]/', '', $m['phone'])) ?>"><?= e($m['phone']) ?></a></li><?php endif; ?>
                    <?php if ($m['location']): ?><li><i class="fas fa-location-dot"></i><span><?= e($m['location']) ?></span></li><?php endif; ?>
                    <?php if ($m['website']): ?><li><i class="fas fa-globe"></i><a href="<?= e($m['website']) ?>" target="_blank" rel="noopener"><?= e(preg_replace('#^https?://#', '', rtrim($m['website'], '/'))) ?></a></li><?php endif; ?>
                </ul>
                <ul class="social sm dark">
                    <?php foreach (['github' => 'fab fa-github', 'linkedin' => 'fab fa-linkedin-in', 'facebook' => 'fab fa-facebook-f', 'website' => 'fas fa-globe'] as $k => $ic): if ($m[$k]): ?><li><a href="<?= e($m[$k]) ?>" target="_blank" rel="noopener" aria-label="<?= e(ucfirst($k)) ?>"><i class="<?= $ic ?>"></i></a></li><?php endif; endforeach; ?>
                </ul>
                <a class="btn btn-primary btn-block magnetic" href="<?= e(url('contact?subject=' . rawurlencode('Project enquiry for ' . $m['name']))) ?>"><span>Hire <?= e(explode(' ', preg_replace('/^(Md\.?|Mr\.?)\s+/i', '', $m['name']))[0]) ?></span><i class="fas fa-arrow-right"></i></a>
            </div>
        </aside>
        <div class="prof-main">
            <span class="eyebrow" data-r><i></i><?= e($m['role']) ?></span>
            <h2 class="sec-title split">About <em><?= e(explode(' ', preg_replace('/^(Md\.?|Mr\.?)\s+/i', '', $m['name']))[0]) ?></em></h2>
            <div class="prose lead" data-r><?= paras($m['bio']) ?></div>

            <?php if ($ach): ?><ul class="ach" data-r><?php foreach ($ach as $a): ?><li><i class="fas fa-trophy"></i><?= e($a) ?></li><?php endforeach; ?></ul><?php endif; ?>

            <?php if ($skills): ?>
            <h3 class="blk-title" data-r>Skills</h3>
            <div class="skills"><?php foreach ($skills as $s): ?>
                <div class="skill" data-r><div class="skill-h"><span><?= e($s[0]) ?></span><b><?= $s[1] ?>%</b></div><div class="skill-bar"><i style="--w:<?= $s[1] ?>%"></i></div></div>
            <?php endforeach; ?></div>
            <?php endif; ?>

            <?php if ($exp): ?>
            <h3 class="blk-title" data-r>Experience</h3>
            <ol class="tl"><?php foreach ($exp as $x): ?>
                <li data-r><span class="tl-dot"></span><time><?= e($x[0]) ?></time><h4><?= e($x[1]) ?><?php if ($x[2]): ?> <small>· <?= e($x[2]) ?></small><?php endif; ?></h4><?php if ($x[3]): ?><p><?= e($x[3]) ?></p><?php endif; ?></li>
            <?php endforeach; ?></ol>
            <?php endif; ?>

            <?php if ($edu): ?>
            <h3 class="blk-title" data-r>Education</h3>
            <ol class="tl"><?php foreach ($edu as $x): ?>
                <li data-r><span class="tl-dot"></span><time><?= e($x[0]) ?></time><h4><?= e($x[1]) ?></h4><?php if ($x[2]): ?><p><?= e($x[2]) ?></p><?php endif; ?></li>
            <?php endforeach; ?></ol>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php if ($others): ?>
<section class="section section-white"><div class="container">
    <?php partial('head', ['eyebrow' => 'Also on the team', 'title' => 'Meet the *other founder*', 'sub' => '']); ?>
    <div class="tm-grid light" data-n="<?= count($others) ?>"><?php foreach ($others as $o) partial('team_card', ['m' => $o]); ?></div>
</div></section>
<?php endif; ?>
<?php partial('cta'); ?>
