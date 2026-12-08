<?php include __DIR__ . '/_fields.php'; $k = $E['key']; ?>
<form class="box form" method="post" enctype="multipart/form-data" action="<?= e(admin_url('e/' . $k . ($id === '' ? '/new' : '/' . $id))) ?>">
    <?= csrf_field() ?>
    <div class="fields">
    <?php foreach (entity_fields($E) as $f): admin_field($f, $row[$f['name']] ?? ''); endforeach; ?>
    <?php if (isset($E['slug_from'])): ?>
        <div class="field"><label for="f_slug">Web address (slug)</label><input type="text" id="f_slug" name="slug" value="<?= e($row['slug'] ?? '') ?>" placeholder="Leave empty to create automatically"><small>Used in the page link. Letters, numbers and dashes only.</small></div>
    <?php endif; ?>
    </div>
    <div class="form-foot">
        <a class="btn btn-ghost" href="<?= e(admin_url('e/' . $k)) ?>">Cancel</a>
        <button class="btn btn-primary" type="submit"><i class="fas fa-floppy-disk"></i> Save <?= e($E['one']) ?></button>
    </div>
</form>
