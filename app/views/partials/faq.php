<?php /* $faqs */ ?>
<div class="faq" data-r>
<?php foreach ($faqs as $i => $f): ?>
    <details class="faq-item"<?= $i === 0 ? ' open' : '' ?>><summary><span><?= e($f['question']) ?></span><i class="fas fa-plus"></i></summary><div class="faq-a"><p><?= nl2br(e($f['answer'])) ?></p></div></details>
<?php endforeach; ?>
</div>
