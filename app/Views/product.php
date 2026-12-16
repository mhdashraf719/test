<?php
/**
 * Product detail page.
 *
 * @var array<string, mixed>       $product
 * @var list<array<string, mixed>> $related
 * @var string                     $returnTo
 * @var Config\Store               $store
 */
$this->extend('layouts/main');
$this->section('content');

$onSale   = $product['compare_at_price'] !== null && (int) $product['compare_at_price'] > (int) $product['price'];
$stock    = (int) $product['stock'];
$soldOut  = $stock <= 0;
$maxQty   = min(10, $stock);
$category = $store->categories[$product['category']] ?? ['name' => 'Collection'];
$detailLines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $product['details']))));
$url = base_url('product/' . $product['slug']);
?>
<section class="section section--product">
    <div class="container">
        <nav class="breadcrumbs" aria-label="Breadcrumbs">
            <a href="<?= base_url('/') ?>">Home</a>
            <span aria-hidden="true">/</span>
            <a href="<?= base_url('shop') ?>">Shop</a>
            <span aria-hidden="true">/</span>
            <a href="<?= base_url('shop?category=' . rawurlencode($product['category'])) ?>"><?= esc($category['name']) ?></a>
            <span aria-hidden="true">/</span>
            <span aria-current="page"><?= esc($product['name']) ?></span>
        </nav>

        <div class="product-detail">
            <div class="product-gallery reveal">
                <div class="product-gallery__frame">
                    <img src="<?= esc(store_product_image($product['image']), 'attr') ?>" alt="<?= esc($product['name'], 'attr') ?>" width="900" height="1125" fetchpriority="high">
                    <?php if (! empty($product['badge']) && ! $soldOut): ?>
                        <div class="product-card__badges">
                            <span class="pill pill--light"><?= esc($product['badge']) ?></span>
                            <?php if ($onSale): ?>
                                <span class="pill pill--sale">Save <?= store_money((int) $product['compare_at_price'] - (int) $product['price']) ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <p class="product-gallery__note"><?= store_icon('sparkle', 'icon') ?> Hand-checked before it ships</p>
            </div>

            <div class="product-info">
                <p class="eyebrow"><span class="eyebrow__line"></span> <?= esc($category['name']) ?></p>
                <h1 class="product-info__title"><?= esc($product['name']) ?></h1>

                <div class="product-info__rating">
                    <span class="rating-inline">
                        <?= store_icon('star', 'icon icon--star') ?>
                        <span><?= number_format((float) $product['rating'], 1) ?></span>
                        <span class="rating-inline__count">(<?= (int) $product['reviews_count'] ?> reviews)</span>
                    </span>
                </div>

                <div class="product-info__price price<?= $onSale ? ' price--sale' : '' ?>">
                    <span class="price__now"><?= store_money((int) $product['price']) ?></span>
                    <?php if ($onSale): ?>
                        <span class="price__was"><?= store_money((int) $product['compare_at_price']) ?></span>
                        <span class="price__save">Save <?= store_money((int) $product['compare_at_price'] - (int) $product['price']) ?></span>
                    <?php endif; ?>
                </div>

                <p class="product-info__tagline"><?= esc($product['tagline']) ?></p>
                <p class="product-info__description"><?= esc($product['description']) ?></p>

                <div class="product-info__stock<?= $soldOut ? ' is-out' : '' ?>">
                    <?php if ($soldOut): ?>
                        <?= store_icon('alert', 'icon') ?> Sold out — back soon
                    <?php elseif ($stock <= 5): ?>
                        <?= store_icon('alert', 'icon') ?> Only <?= $stock ?> left
                    <?php else: ?>
                        <?= store_icon('check', 'icon') ?> In stock, ready to ship
                    <?php endif; ?>
                </div>

                <?php if ($soldOut): ?>
                    <button class="btn btn--wine btn--full" type="button" disabled>Sold out</button>
                <?php else: ?>
                    <form class="product-buy" action="<?= base_url('cart/add') ?>" method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                        <input type="hidden" name="return" value="<?= esc($returnTo, 'attr') ?>">

                        <div class="qty" data-qty>
                            <button class="qty__btn" type="button" aria-label="Decrease quantity" data-qty-minus><?= store_icon('minus', 'icon') ?></button>
                            <label class="sr-only" for="qtyInput">Quantity</label>
                            <input class="qty__input" id="qtyInput" type="number" name="quantity" value="1" min="1" max="<?= $maxQty ?>" inputmode="numeric" data-qty-input>
                            <button class="qty__btn" type="button" aria-label="Increase quantity" data-qty-plus><?= store_icon('plus', 'icon') ?></button>
                        </div>

                        <button class="btn btn--wine btn--grow" type="submit">
                            <?= store_icon('bag', 'icon') ?>
                            Add to bag — <?= store_money((int) $product['price']) ?>
                        </button>
                    </form>
                <?php endif; ?>

                <ul class="product-perks">
                    <li><?= store_icon('truck', 'icon') ?><span>Free standard shipping over <?= store_money($store->freeShippingThreshold) ?></span></li>
                    <li><?= store_icon('return', 'icon') ?><span>14-day returns on unworn pieces</span></li>
                    <li><?= store_icon('shield', 'icon') ?><span>Secure demo checkout — no real payment taken</span></li>
                </ul>

                <div class="product-details">
                    <h2 class="product-details__title">Details &amp; care</h2>
                    <ul class="product-details__list">
                        <?php foreach ($detailLines as $line): ?>
                            <li><?= store_icon('check', 'icon') ?><span><?= esc($line) ?></span></li>
                        <?php endforeach; ?>
                    </ul>
                    <p class="product-details__help">Questions about fit or fabric? <a href="mailto:<?= esc($store->supportEmail, 'attr') ?>">Email our team</a> or read the <a href="<?= base_url('pages/size-guide') ?>">size guide</a>.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if ($related !== []): ?>
    <section class="section section--sand section--related">
        <div class="container">
            <header class="section-head">
                <div>
                    <p class="eyebrow"><span class="eyebrow__line"></span> You may also like</p>
                    <h2 class="section-title">Complete the look</h2>
                </div>
                <div class="section-head__aside">
                    <a class="text-link" href="<?= base_url('shop') ?>">Shop all pieces <?= store_icon('arrow-right', 'icon') ?></a>
                </div>
            </header>
            <div class="product-grid product-grid--four">
                <?php foreach ($related as $item): ?>
                    <?= view('partials/product_card', ['product' => $item, 'returnTo' => $returnTo]) ?>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>
<?php $this->endSection(); ?>
