<?php
/**
 * Shipping & returns page.
 *
 * @var Config\Store $store
 */
$this->extend('layouts/main');
$this->section('content');
?>
<section class="page-head">
    <div class="container page-head__inner">
        <nav class="breadcrumbs" aria-label="Breadcrumbs">
            <a href="<?= base_url('/') ?>">Home</a>
            <span aria-hidden="true">/</span>
            <span>Shipping &amp; returns</span>
        </nav>
        <h1 class="page-title">Shipping &amp; returns</h1>
        <p class="page-head__sub">Simple delivery and a 14-day return window on every order.</p>
    </div>
</section>

<section class="section section--listing">
    <div class="container container--narrow prose">
        <h2>Delivery options</h2>
        <div class="table-wrap">
            <table class="info-table">
                <thead>
                    <tr>
                        <th scope="col">Method</th>
                        <th scope="col">Time</th>
                        <th scope="col">Cost</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($store->shippingMethods as $key => $method): ?>
                        <tr>
                            <td><strong><?= esc($method['label']) ?></strong></td>
                            <td><?= esc($method['eta']) ?></td>
                            <td>
                                <?php if ($key === 'standard'): ?>
                                    <?= store_money($method['price']) ?>, free on orders over <?= store_money($store->freeShippingThreshold) ?>
                                <?php else: ?>
                                    <?= store_money($method['price']) ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p>Orders are packed on working days. You will get a tracking number by email once your parcel leaves our studio. Delivery times are estimates and can change during busy periods.</p>

        <h2>Returns</h2>
        <p>Changed your mind? You have 14 days from delivery to return any unworn piece in its original packaging. Email <a href="mailto:<?= esc($store->supportEmail, 'attr') ?>"><?= esc($store->supportEmail) ?></a> with your order number and we will send you the return steps.</p>
        <ul class="prose-list">
            <li>Pieces must be unworn, unwashed and in original packaging.</li>
            <li>Jewellery must be returned in its cotton pouch.</li>
            <li>Once we receive your return, we refund the item price within 5 working days.</li>
            <li>Return postage is paid by the customer unless the item arrived damaged or incorrect.</li>
        </ul>

        <h2>Damaged or wrong item?</h2>
        <p>If your order arrives damaged or is not what you ordered, email us within 48 hours with a photo and we will make it right at no cost to you.</p>

        <div class="prose-callout">
            <strong>Please note:</strong> this is a demo store. Orders are saved for testing and no real payment or delivery takes place.
        </div>
    </div>
</section>
<?php $this->endSection(); ?>
