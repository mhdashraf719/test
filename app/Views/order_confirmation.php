<?php
/**
 * Order confirmation page.
 *
 * @var array<string, mixed>       $order
 * @var list<array<string, mixed>> $items
 * @var Config\Store               $store
 */
$this->extend('layouts/main');
$this->section('content');

$method = $store->shippingMethods[$order['shipping_method']] ?? ['label' => 'Delivery', 'eta' => ''];
$created = strtotime((string) $order['created_at']);
$placedOn = $created ? date('j M Y, g:i a', $created) : '';
?>
<section class="section section--confirm">
    <div class="container container--narrow">
        <div class="confirm-hero">
            <span class="confirm-hero__icon"><?= store_icon('check') ?></span>
            <p class="eyebrow eyebrow--center">Order confirmed</p>
            <h1 class="page-title">Thank you, <?= esc(strtok($order['customer_name'], ' ') ?: $order['customer_name']) ?>.</h1>
            <p class="page-head__sub">Your order is saved. A confirmation is shown below for your records.</p>
            <p class="confirm-number">Order number <strong><?= esc($order['order_number']) ?></strong></p>
        </div>

        <div class="notice notice--demo" role="note">
            <?= store_icon('lock', 'icon') ?>
            <p><strong>Demo order.</strong> This store does not take real payment, and no email has been sent. Keep this page as your reference.</p>
        </div>

        <div class="confirm-card">
            <div class="confirm-card__head">
                <h2>Order summary</h2>
                <span class="confirm-card__date">Placed <?= esc($placedOn) ?></span>
            </div>

            <ul class="review-lines review-lines--confirm">
                <?php foreach ($items as $item): ?>
                    <li class="review-line">
                        <img src="<?= esc(store_product_image($item['image']), 'attr') ?>" alt="" width="72" height="90" loading="lazy">
                        <div class="review-line__info">
                            <span class="review-line__name"><?= esc($item['product_name']) ?></span>
                            <span class="review-line__meta">Qty <?= (int) $item['quantity'] ?> × <?= store_money((int) $item['price']) ?></span>
                        </div>
                        <span class="review-line__total"><?= store_money((int) $item['line_total']) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>

            <dl class="summary-list">
                <div>
                    <dt>Subtotal</dt>
                    <dd><?= store_money((int) $order['subtotal']) ?></dd>
                </div>
                <div>
                    <dt><?= esc($method['label']) ?><?php if ($method['eta'] !== ''): ?> <small>(<?= esc($method['eta']) ?>)</small><?php endif; ?></dt>
                    <dd><?= (int) $order['shipping_cost'] === 0 ? 'Free' : store_money((int) $order['shipping_cost']) ?></dd>
                </div>
            </dl>

            <div class="cart-summary__total">
                <span>Total paid <small>(demo)</small></span>
                <strong><?= store_money((int) $order['total']) ?></strong>
            </div>
        </div>

        <div class="confirm-grid">
            <div class="confirm-card">
                <h2>Delivery to</h2>
                <address class="confirm-address">
                    <?= esc($order['customer_name']) ?><br>
                    <?= esc($order['address']) ?><?php if (! empty($order['apartment'])): ?><br><?= esc($order['apartment']) ?><?php endif; ?><br>
                    <?= esc($order['city']) ?><?php if (! empty($order['region'])): ?>, <?= esc($order['region']) ?><?php endif; ?> <?= esc($order['postal_code']) ?><br>
                    <?= esc($order['country']) ?>
                </address>
                <p class="confirm-contact"><?= esc($order['email']) ?><br><?= esc($order['phone']) ?></p>
            </div>

            <div class="confirm-card">
                <h2>What happens next</h2>
                <ol class="confirm-steps">
                    <li><strong>We pack your order.</strong> Each piece is checked and wrapped by hand.</li>
                    <li><strong>We send it on its way.</strong> <?= esc($method['label']) ?> takes <?= esc($method['eta'] ?: 'a few business days') ?>.</li>
                    <li><strong>You have 14 days</strong> to return any unworn piece for a refund.</li>
                </ol>
                <?php if (! empty($order['notes'])): ?>
                    <p class="confirm-notes"><strong>Your note:</strong> <?= esc($order['notes']) ?></p>
                <?php endif; ?>
                <p class="confirm-contact">Questions? Email <a href="mailto:<?= esc($store->supportEmail, 'attr') ?>"><?= esc($store->supportEmail) ?></a> and quote <?= esc($order['order_number']) ?>.</p>
            </div>
        </div>

        <div class="confirm-actions">
            <a class="btn btn--wine" href="<?= base_url('shop') ?>">Continue shopping <?= store_icon('arrow-right', 'icon') ?></a>
            <a class="btn btn--ghost" href="<?= base_url('/') ?>">Back to home</a>
        </div>
    </div>
</section>
<?php $this->endSection(); ?>
