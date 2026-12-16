<?php
/**
 * Home page.
 *
 * @var list<array<string, mixed>> $featured
 * @var array<string, int>         $categoryCounts
 * @var int                        $productCount
 * @var Config\Store               $store
 */
$pick = $featured[0] ?? null;
$this->extend('layouts/main');
$this->section('content');
?>
<section class="hero">
    <div class="hero__pattern" aria-hidden="true"></div>
    <div class="container hero__inner">
        <div class="hero__content">
            <p class="eyebrow eyebrow--light"><span class="eyebrow__line"></span> The new season edit</p>
            <h1 class="hero__title">Heirlooms for <em>every day</em></h1>
            <p class="hero__copy">Hand-finished kurtas, floaty dresses, woven bags and keepsake jewellery. Small batches, chosen with care, made to be worn and loved for years.</p>
            <div class="hero__actions">
                <a class="btn btn--gold" href="<?= base_url('shop') ?>">
                    Shop the collection
                    <?= store_icon('arrow-right', 'icon') ?>
                </a>
                <a class="btn btn--ghost-light" href="#story">Our story</a>
            </div>
            <ul class="hero__notes">
                <li><?= store_icon('truck', 'icon') ?> Free standard shipping over <?= store_money($store->freeShippingThreshold) ?></li>
                <li><?= store_icon('return', 'icon') ?> 14-day returns</li>
                <li><?= store_icon('sparkle', 'icon') ?> <?= (int) $productCount ?> pieces in stock</li>
            </ul>
        </div>

        <div class="hero__visual">
            <div class="hero__frame">
                <img src="<?= esc(store_product_image('hero.jpg'), 'attr') ?>" alt="Model wearing a red saree with gold jewellery" width="880" height="1100" fetchpriority="high">
            </div>
            <div class="hero__seal" aria-hidden="true">
                <svg viewBox="0 0 120 120" width="120" height="120">
                    <defs>
                        <path id="sealCircle" d="M60,60 m-44,0 a44,44 0 1,1 88,0 a44,44 0 1,1 -88,0"></path>
                    </defs>
                    <text>
                        <textPath href="#sealCircle" startOffset="0%">NICKY COLLECTIONS · BY NISRINA · </textPath>
                    </text>
                </svg>
                <span class="hero__seal-mark">N</span>
            </div>
            <?php if ($pick): ?>
                <a class="hero__card" href="<?= base_url('product/' . $pick['slug']) ?>">
                    <span class="hero__card-label">Editor’s pick</span>
                    <span class="hero__card-name"><?= esc($pick['name']) ?></span>
                    <span class="hero__card-price"><?= store_money((int) $pick['price']) ?> <span aria-hidden="true">→</span></span>
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="perks" aria-label="Store benefits">
    <div class="container perks__grid">
        <div class="perk reveal">
            <span class="perk__icon"><?= store_icon('truck') ?></span>
            <div>
                <h2 class="perk__title">Complimentary shipping</h2>
                <p>Free standard delivery on orders over <?= store_money($store->freeShippingThreshold) ?>.</p>
            </div>
        </div>
        <div class="perk reveal">
            <span class="perk__icon"><?= store_icon('return') ?></span>
            <div>
                <h2 class="perk__title">14-day returns</h2>
                <p>Not quite right? Send it back within 14 days.</p>
            </div>
        </div>
        <div class="perk reveal">
            <span class="perk__icon"><?= store_icon('sparkle') ?></span>
            <div>
                <h2 class="perk__title">Hand-finished</h2>
                <p>Each piece is checked by hand before it leaves our studio.</p>
            </div>
        </div>
        <div class="perk reveal">
            <span class="perk__icon"><?= store_icon('lock') ?></span>
            <div>
                <h2 class="perk__title">Safe demo checkout</h2>
                <p>Place a test order with no real payment taken.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" id="edit">
    <div class="container">
        <header class="section-head">
            <div>
                <p class="eyebrow"><span class="eyebrow__line"></span> This month’s edit</p>
                <h2 class="section-title">Pieces we are loving</h2>
            </div>
            <div class="section-head__aside">
                <p>Our four favourites of the season, picked by Nimzana herself.</p>
                <a class="text-link" href="<?= base_url('shop') ?>">See all pieces <?= store_icon('arrow-right', 'icon') ?></a>
            </div>
        </header>

        <div class="product-grid product-grid--four">
            <?php foreach ($featured as $product): ?>
                <?= view('partials/product_card', ['product' => $product, 'returnTo' => '']) ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section--sand" id="categories">
    <div class="container">
        <header class="section-head">
            <div>
                <p class="eyebrow"><span class="eyebrow__line"></span> Browse by category</p>
                <h2 class="section-title">Find your next favourite</h2>
            </div>
            <div class="section-head__aside">
                <a class="text-link" href="<?= base_url('shop') ?>">Shop everything <?= store_icon('arrow-right', 'icon') ?></a>
            </div>
        </header>

        <div class="category-grid">
            <?php $index = 0; foreach ($store->categories as $slug => $cat): $index++; ?>
                <a class="category-tile reveal" href="<?= base_url('shop?category=' . rawurlencode($slug)) ?>" style="--i: <?= $index ?>">
                    <img src="<?= esc(store_product_image($cat['image']), 'attr') ?>" alt="" width="700" height="900" loading="lazy" decoding="async">
                    <span class="category-tile__shade" aria-hidden="true"></span>
                    <span class="category-tile__content">
                        <span class="category-tile__count"><?= (int) ($categoryCounts[$slug] ?? 0) ?> <?= (int) ($categoryCounts[$slug] ?? 0) === 1 ? 'piece' : 'pieces' ?></span>
                        <span class="category-tile__name"><?= esc($cat['name']) ?></span>
                        <span class="category-tile__blurb"><?= esc($cat['blurb']) ?></span>
                        <span class="category-tile__cta">Explore <?= store_icon('arrow-up-right', 'icon') ?></span>
                    </span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section" id="story">
    <div class="container story">
        <div class="story__visual reveal">
            <div class="story__frame">
                <img src="<?= esc(store_product_image('story.jpg'), 'attr') ?>" alt="Close view of an ivory embroidered kurta" width="820" height="1020" loading="lazy" decoding="async">
            </div>
            <div class="story__note">
                <span class="story__note-mark">“</span>
                <p>Every piece should feel like a small celebration.</p>
                <span class="story__note-cite">— Nimzana, founder</span>
            </div>
        </div>

        <div class="story__content">
            <p class="eyebrow"><span class="eyebrow__line"></span> Our story</p>
            <h2 class="section-title">Made slowly, worn often</h2>
            <p class="story__lead">Nicky Collections began at a kitchen table with a sketchbook, a spool of gold thread and a stubborn belief that everyday clothes can feel special.</p>
            <p>Today we work with small family workshops to bring you kurtas, dresses, bags and jewellery in limited runs. We choose natural fabrics, soft colours and details that last longer than a season.</p>
            <div class="story__values">
                <div class="story__value">
                    <span class="story__value-num">01</span>
                    <h3>Small batches</h3>
                    <p>We make a little at a time, so nothing is wasted and everything feels considered.</p>
                </div>
                <div class="story__value">
                    <span class="story__value-num">02</span>
                    <h3>Hand-finished details</h3>
                    <p>Embroidery, knots and clasps are finished by hand, piece by piece.</p>
                </div>
                <div class="story__value">
                    <span class="story__value-num">03</span>
                    <h3>Made to be kept</h3>
                    <p>Timeless shapes and honest materials that stay with you for years.</p>
                </div>
            </div>
            <a class="btn btn--wine" href="<?= base_url('shop') ?>">Explore the collection <?= store_icon('arrow-right', 'icon') ?></a>
        </div>
    </div>
</section>

<section class="quote-band">
    <div class="quote-band__pattern" aria-hidden="true"></div>
    <div class="container quote-band__inner">
        <span class="quote-band__mark" aria-hidden="true">“</span>
        <blockquote>
            <p>I wanted to build a wardrobe of pieces that feel like heirlooms — things you reach for on ordinary days and still love on the big ones.</p>
            <footer class="quote-band__cite">Nimzana, founder of <?= esc($store->brand) ?></footer>
        </blockquote>
    </div>
</section>
<?php $this->endSection(); ?>
