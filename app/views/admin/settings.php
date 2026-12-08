<?php include __DIR__ . '/_fields.php'; ?>
<form class="box form" method="post" enctype="multipart/form-data" action="<?= e(admin_url('settings/' . $group)) ?>">
    <?= csrf_field() ?>
    <div class="fields">
    <?php foreach ($def['fields'] as $f):
        $fld = ['name' => $f[0], 'label' => $f[1], 'type' => $f[2], 'help' => $f[4] ?? ''];
        if ($f[2] === 'bool' || $f[2] === 'number' || $f[2] === 'color') $fld['half'] = 1;
        if ($f[2] === 'text' && in_array(substr($f[0], -6), ['eyebrow', '_title'], true)) $fld['half'] = 1;
        admin_field($fld, setting($f[0]));
    endforeach; ?>
    </div>
    <div class="form-foot"><span></span><button class="btn btn-primary" type="submit"><i class="fas fa-floppy-disk"></i> Save settings</button></div>
</form>
