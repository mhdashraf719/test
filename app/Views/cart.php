<?php
/**
 * Shopping bag page.
 *
 * @var list<array{product: array<string, mixed>, quantity: int, line_total: int}> $lines
 * @var int                                                                       $subtotal
 * @var bool                                                                      $hasStockIssue
 * @var list<array<string, mixed>>                                                $featured
 * @var Config\Store                                                              $store
 */
$this->extend('layouts/main');
$this->section('content');

$freeShipping = store_shipping_cost('standard', $subtotal);
$remaining    = max(0, $store->freeShippingThreshold - $subtotal);
$count        = array_sum(array_column($lines, 'quantity'));
?>
<section class="page-head page-head--compact">
    <div class="container page-head__inner">
        <nav class="breadcrumbs" aria-label="Breadcrumbs">
            <a href="<?= base_url('/') ?>">Home</a>
            <span aria-hidden="true">/</span>
            <span>Your bag</span>
        </nav>
        <h1 class="page-title">Your bag</h1>
        <p class="page-head__sub"><?= $count === 0 ? 'Your bag is waiting for something lovely.' : $count . ' ' . ($count === 1 ? 'piece' : 'pieces') . ' chosen with care.' ?></p>
    </div>
</section>

<section class="section section--listing">
    <div class="container">
        <?php if ($lines === []): ?>
            <div class="empty-state">
                <span class="empty-state__icon"><?= store_icon('bag') ?></span>
                <h2>Your bag is empty</h2>
                <p>Explore the collection and add a piece you love.</p>
                <div class="empty-state__actions">
                    <a class="btn btn--wine" href="<?= base_url('shop') ?>">Shop the collection <?= store_icon('arrow-right', 'icon') ?></a>
                </div>
            </div>

            <?php if ($featured !== []): ?>
                <div class="section section--flush">
                    <header class="section-head">
                        <div>
                            <p class="eyebrow"><span class="eyebrow__line"></span> Start here</p>
                            <h2 class="section-title">A few favourites</h2>
                        </div>
                    </header>
                    <div class="product-grid product-grid--three">
                        <?php foreach ($featured as $product): ?>
                            <?= view('partials/product_card', ['product' => $product, 'returnTo' => 'cart']) ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <?php if ($hasStockIssue): ?>
                <div class="notice notice--warning" role="alert">
                    <?= store_icon('alert', 'icon') ?>
                    <p>One or more pieces in your bag have less stock than you asked for. Please reduce the quantity before checkout.</p>
                </div>
            <?php endif; ?>

            <div class="cart-layout">
                <div class="cart-lines">
                    <?php foreach ($lines as $line): $p = $line['product']; $max = min(10, (int) $p['stock']); $lowStock = $line['quantity'] > (int) $p['stock']; ?>
                        <article class="cart-line<?= $lowStock ? ' cart-line--issue' : '' ?>">
                            <a class="cart-line__media" href="<?= base_url('product/' . $p['slug']) ?>">
                                <img src="<?= esc(store_product_image($p['image']), 'attr') ?>" alt="<?= esc($p['name'], 'attr') ?>" width="220" height="275" loading="lazy">
                            </a>
                            <div class="cart-line__info">
                                <p class="cart-line__category"><?= esc($store->categories[$p['category']]['name'] ?? 'Piece') ?></p>
                                <h2 class="cart-line__name"><a href="<?= base_url('product/' . $p['slug']) ?>"><?= esc($p['name']) ?></a></h2>
                                <p class="cart-line__unit"><?= store_money((int) $p['price']) ?> each</p>
                                <?php if ($lowStock): ?>
                                    <p class="cart-line__warning"><?= store_icon('alert', 'icon') ?> Only <?= (int) $p['stock'] ?> in stock. Please reduce the quantity.</p>
                                <?php elseif ((int) $p['stock'] <= 5): ?>
                                    <p class="cart-line__low">Only <?= (int) $p['stock'] ?> left</p>
                                <?php endif; ?>

                                <div class="cart-line__actions">
                                    <form class="qty qty--sm" action="<?= base_url('cart/update') ?>" method="post" data-qty>
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
                                        <button class="qty__btn" type="button" aria-label="Decrease quantity of <?= esc($p['name'], 'attr') ?>" data-qty-minus><?= store_icon('minus', 'icon') ?></button>
                                        <label class="sr-only" for="qty-<?= (int) $p['id'] ?>">Quantity</label>
                                        <input class="qty__input" id="qty-<?= (int) $p['id'] ?>" type="number" name="quantity" value="<?= (int) $line['quantity'] ?>" min="1" max="<?= max(1, $max) ?>" inputmode="numeric" data-qty-input>
                                        <button class="qty__btn" type="button" aria-label="Increase quantity of <?= esc($p['name'], 'attr') ?>" data-qty-plus><?= store_icon('plus', 'icon') ?></button>
                                        <button class="btn btn--ghost btn--sm" type="submit">Update</button>
                                    </form>
                                    <form action="<?= base_url('cart/remove') ?>" method="post">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
                                        <button class="link-btn" type="submit"><?= store_icon('trash', 'icon') ?> Remove</button>
                                    </form>
                                </div>
                            </div>
                            <div class="cart-line__total">
                                <span class="cart-line__total-label">Line total</span>
                                <span class="price__now"><?= store_money((int) $line['line_total']) ?></span>
                            </div>
                        </article>
                    <?php endforeach; ?>

                    <div class="cart-continue">
                        <a class="text-link" href="<?= base_url('shop') ?>"><?= store_icon('arrow-right', 'icon') ?> Continue shopping</a>
                    </div>
                </div>

                <aside class="cart-summary" aria-label="Order summary">
                    <h2 class="cart-summary__title">Order summary</h2>

                    <dl class="summary-list">
                        <div>
                            <dt>Subtotal</dt>
                            <dd><?= store_money($subtotal) ?></dd>
                        </div>
                        <div>
                            <dt>Standard shipping</dt>
                            <dd><?= $freeShipping === 0 ? 'Free' : store_money($freeShipping) ?></dd>
                        </div>
                    </dl>

                    <?php if ($remaining > 0): ?>
                        <div class="ship-progress">
                            <p>Add <strong><?= store_money($remaining) ?></strong> more for free standard shipping.</p>
                            <div class="ship-progress__track" aria-hidden="true">
                                <span class="ship-progress__bar" style="width: <?= min(100, (int) round($subtotal / $store->freeShippingThreshold * 100)) ?>%"></span>
                            </div>
                        </div>
                    <?php else: ?>
                        <p class="ship-progress__done"><?= store_icon('check', 'icon') ?> Your standard shipping is free.</p>
                    <?php endif; ?>

                    <div class="cart-summary__total">
                        <span>Estimated total</span>
                        <strong><?= store_money($subtotal + $freeShipping) ?></strong>
                    </div>
                    <p class="cart-summary__note">Shipping is confirmed at checkout. This is a demo store — no real payment is taken.</p>

                    <?php if ($hasStockIssue): ?>
                        <button class="btn btn--wine btn--full" type="button" disabled>Update your bag first</button>
                    <?php else: ?>
                        <a class="btn btn--wine btn--full" href="<?= base_url('checkout') ?>">
                            <?= store_icon('lock', 'icon') ?> Checkout
                        </a>
                    <?php endif; ?>
                    <a class="btn btn--ghost btn--full" href="<?= base_url('shop') ?>">Continue shopping</a>
                </aside>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php $this->endSection(); ?>
