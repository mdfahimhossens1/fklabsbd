<?php http_response_code(404); ?>
<section class="e404">
    <div class="container">
        <span class="e404-no">404</span>
        <h1>This page <em>wandered off</em></h1>
        <p>The page you are looking for does not exist or has been moved.</p>
        <a class="btn btn-primary btn-lg" href="<?= e(url()) ?>"><span>Back to home</span><i class="fas fa-arrow-right"></i></a>
    </div>
</section>
