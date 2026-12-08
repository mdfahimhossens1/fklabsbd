<form class="box upload-box" method="post" enctype="multipart/form-data" action="<?= e(admin_url('media')) ?>">
    <?= csrf_field() ?>
    <div><h2>Upload images</h2><p class="muted">JPG, PNG, WEBP, GIF or AVIF, up to 10 MB each. Large photos are resized automatically.</p></div>
    <div class="row-gap"><input type="file" name="files[]" accept="image/*" multiple required><button class="btn btn-primary" type="submit"><i class="fas fa-upload"></i> Upload</button></div>
</form>
<div class="media-grid">
<?php if (!$rows): ?><p class="empty box">No images uploaded yet.</p><?php endif; ?>
<?php foreach ($rows as $m): ?>
    <figure class="media-item">
        <img src="<?= e(media_url($m['path'])) ?>" alt="" loading="lazy">
        <figcaption>
            <input type="text" readonly value="<?= e($m['path']) ?>" onclick="this.select()" title="Click to select the path">
            <div class="row-gap">
                <button type="button" class="ib" data-copy="<?= e(abs_url($m['path'])) ?>" title="Copy full URL"><i class="fas fa-copy"></i></button>
                <form method="post" action="<?= e(admin_url('media/' . $m['id'] . '/delete')) ?>" onsubmit="return confirm('Delete this image? Any page using it will show a blank space.')"><?= csrf_field() ?><button class="ib danger" type="submit"><i class="fas fa-trash"></i></button></form>
            </div>
        </figcaption>
    </figure>
<?php endforeach; ?>
</div>
