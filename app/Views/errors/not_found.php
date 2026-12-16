<?php
/**
 * Custom 404 page.
 */
$this->extend('layouts/main');
$this->section('content');
?>
<section class="section section--confirm">
    <div class="container container--narrow">
        <div class="empty-state empty-state--page">
            <span class="empty-state__icon"><?= store_icon('search') ?></span>
            <p class="eyebrow eyebrow--center">Error 404</p>
            <h1 class="page-title">We could not find that page</h1>
            <p>The page may have moved, or the link may be wrong. Try the shop or go back home.</p>
            <div class="empty-state__actions">
                <a class="btn btn--wine" href="<?= base_url('shop') ?>">Shop the collection <?= store_icon('arrow-right', 'icon') ?></a>
                <a class="btn btn--ghost" href="<?= base_url('/') ?>">Back to home</a>
            </div>
        </div>
    </div>
</section>
<?php $this->endSection(); ?>
