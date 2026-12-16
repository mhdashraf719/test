<?php
/**
 * Product card for grids.
 *
 * @var array<string, mixed> $product
 * @var string|null          $returnTo
 */
$returnTo = $returnTo ?? 'shop';
$onSale   = $product['compare_at_price'] !== null && (int) $product['compare_at_price'] > (int) $product['price'];
$soldOut  = (int) $product['stock'] <= 0;
$url      = base_url('product/' . $product['slug']);
?>
<article class="product-card reveal" data-product-card>
    <a class="product-card__media" href="<?= esc($url, 'attr') ?>" aria-label="<?= esc($product['name'], 'attr') ?>">
        <img src="<?= esc(store_product_image($product['image']), 'attr') ?>"
             alt="<?= esc($product['name'], 'attr') ?>"
             width="700" height="875" loading="lazy" decoding="async">
        <?php if (! empty($product['badge']) || $onSale || $soldOut): ?>
            <div class="product-card__badges">
                <?php if ($soldOut): ?>
                    <span class="pill pill--soldout">Sold out</span>
                <?php else: ?>
                    <?php if (! empty($product['badge'])): ?>
                        <span class="pill pill--light"><?= esc($product['badge']) ?></span>
                    <?php endif; ?>
                    <?php if ($onSale): ?>
                        <span class="pill pill--sale">Save <?= store_money((int) $product['compare_at_price'] - (int) $product['price']) ?></span>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        <?php if ($soldOut): ?>
            <span class="product-card__soldout">Sold out</span>
        <?php endif; ?>
    </a>

    <div class="product-card__body">
        <div class="product-card__meta">
            <span class="rating-inline">
                <?= store_icon('star', 'icon icon--star') ?>
                <span><?= number_format((float) $product['rating'], 1) ?></span>
                <span class="rating-inline__count">(<?= (int) $product['reviews_count'] ?>)</span>
            </span>
        </div>
        <h3 class="product-card__name">
            <a href="<?= esc($url, 'attr') ?>"><?= esc($product['name']) ?></a>
        </h3>
        <p class="product-card__tagline"><?= esc($product['tagline']) ?></p>
        <div class="product-card__foot">
            <span class="price<?= $onSale ? ' price--sale' : '' ?>">
                <span class="price__now"><?= store_money((int) $product['price']) ?></span>
                <?php if ($onSale): ?>
                    <span class="price__was"><?= store_money((int) $product['compare_at_price']) ?></span>
                <?php endif; ?>
            </span>
            <?php if ($soldOut): ?>
                <span class="card-add card-add--disabled">Sold out</span>
            <?php else: ?>
                <form class="card-add-form" action="<?= base_url('cart/add') ?>" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                    <input type="hidden" name="quantity" value="1">
                    <input type="hidden" name="return" value="<?= esc($returnTo, 'attr') ?>">
                    <button class="card-add" type="submit" aria-label="Add <?= esc($product['name'], 'attr') ?> to your bag">
                        <?= store_icon('plus', 'icon') ?>
                        <span>Add</span>
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</article>
