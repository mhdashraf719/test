<?php
/**
 * Shared storefront layout.
 *
 * @var string      $title
 * @var string|null $metaDescription
 * @var Config\Store $store
 * @var int         $cartCount
 * @var string      $active
 * @var string|null $category
 */
$title           = $title ?? $store->brand . ' ' . $store->byline;
$metaDescription = $metaDescription ?? 'Hand-finished kurtas, bags and jewellery from ' . $store->brand . ' ' . $store->byline . '.';
$active          = $active ?? '';
$category        = $category ?? '';
$flashSuccess    = session()->getFlashdata('success');
$flashError      = session()->getFlashdata('error');
$currentUrl      = current_url(true)->getPath();
$onHome          = trim($currentUrl, '/') === '';
$storyUrl        = base_url('/') . '#story';
$categories      = $store->categories;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?></title>
    <meta name="description" content="<?= esc($metaDescription, 'attr') ?>">
    <meta name="theme-color" content="#6b1424">
    <link rel="icon" type="image/svg+xml" href="<?= base_url('favicon.svg') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= store_asset('assets/css/store.css') ?>">
    <script>document.documentElement.classList.add('js');</script>
</head>
<body class="page-<?= esc($active !== '' ? $active : 'default', 'attr') ?>">
    <a class="skip-link" href="#main">Skip to content</a>

    <div class="announce">
        <div class="announce__inner">
            <span>Complimentary standard shipping on orders over <?= store_money($store->freeShippingThreshold) ?></span>
            <span class="announce__dot" aria-hidden="true">·</span>
            <span>14-day easy returns</span>
        </div>
    </div>

    <header class="site-header" data-header>
        <div class="site-header__inner container">
            <button class="icon-btn site-header__menu" type="button" aria-label="Open menu" aria-controls="mobileNav" aria-expanded="false" data-menu-open>
                <?= store_icon('menu') ?>
            </button>

            <a class="brand" href="<?= base_url('/') ?>" aria-label="<?= esc($store->brand . ' ' . $store->byline, 'attr') ?> — home">
                <span class="brand__name"><?= esc($store->brand) ?></span>
                <span class="brand__byline"><?= esc($store->byline) ?></span>
            </a>

            <nav class="site-nav" aria-label="Main">
                <a class="site-nav__link<?= $active === 'home' ? ' is-active' : '' ?>" href="<?= base_url('/') ?>">Home</a>
                <a class="site-nav__link<?= $active === 'shop' && $category === '' ? ' is-active' : '' ?>" href="<?= base_url('shop') ?>">Shop All</a>
                <?php foreach ($categories as $slug => $cat): ?>
                    <a class="site-nav__link<?= $active === 'shop' && $category === $slug ? ' is-active' : '' ?>" href="<?= base_url('shop?category=' . rawurlencode($slug)) ?>"><?= esc($cat['name']) ?></a>
                <?php endforeach; ?>
                <a class="site-nav__link" href="<?= $storyUrl ?>">Our Story</a>
            </nav>

            <div class="site-header__actions">
                <button class="icon-btn" type="button" aria-label="Search" aria-controls="searchPanel" aria-expanded="false" data-search-toggle>
                    <?= store_icon('search') ?>
                </button>
                <a class="icon-btn icon-btn--bag" href="<?= base_url('cart') ?>" aria-label="Your bag, <?= (int) $cartCount ?> <?= $cartCount === 1 ? 'item' : 'items' ?>">
                    <?= store_icon('bag') ?>
                    <span class="bag-count<?= $cartCount === 0 ? ' is-empty' : '' ?>" data-cart-count><?= (int) $cartCount ?></span>
                </a>
            </div>
        </div>

        <div class="search-panel" id="searchPanel" hidden>
            <div class="container search-panel__inner">
                <form class="search-form" action="<?= base_url('shop') ?>" method="get" role="search">
                    <label class="sr-only" for="siteSearch">Search the collection</label>
                    <?= store_icon('search', 'icon search-form__icon') ?>
                    <input class="search-form__input" id="siteSearch" type="search" name="q" placeholder="Search kurtas, bags, jewellery…" maxlength="80" autocomplete="off" value="<?= esc($q ?? '', 'attr') ?>">
                    <button class="btn btn--wine btn--sm" type="submit">Search</button>
                </form>
                <button class="icon-btn search-panel__close" type="button" aria-label="Close search" data-search-close>
                    <?= store_icon('close') ?>
                </button>
            </div>
        </div>
    </header>

    <div class="mobile-nav" id="mobileNav" hidden>
        <div class="mobile-nav__backdrop" data-menu-close></div>
        <div class="mobile-nav__panel" role="dialog" aria-modal="true" aria-label="Menu">
            <div class="mobile-nav__head">
                <span class="brand brand--compact">
                    <span class="brand__name"><?= esc($store->brand) ?></span>
                    <span class="brand__byline"><?= esc($store->byline) ?></span>
                </span>
                <button class="icon-btn" type="button" aria-label="Close menu" data-menu-close>
                    <?= store_icon('close') ?>
                </button>
            </div>
            <nav class="mobile-nav__links" aria-label="Mobile">
                <a href="<?= base_url('/') ?>">Home</a>
                <a href="<?= base_url('shop') ?>">Shop All</a>
                <?php foreach ($categories as $slug => $cat): ?>
                    <a href="<?= base_url('shop?category=' . rawurlencode($slug)) ?>"><?= esc($cat['name']) ?></a>
                <?php endforeach; ?>
                <a href="<?= $storyUrl ?>">Our Story</a>
                <a href="<?= base_url('cart') ?>">Your Bag (<?= (int) $cartCount ?>)</a>
            </nav>
            <div class="mobile-nav__foot">
                <a href="<?= base_url('pages/shipping-returns') ?>">Shipping &amp; Returns</a>
                <a href="<?= base_url('pages/size-guide') ?>">Size Guide</a>
            </div>
        </div>
    </div>

    <main id="main">
        <?= $this->renderSection('content') ?>
    </main>

    <footer class="site-footer">
        <div class="container site-footer__grid">
            <div class="site-footer__brand">
                <a class="brand brand--footer" href="<?= base_url('/') ?>">
                    <span class="brand__name"><?= esc($store->brand) ?></span>
                    <span class="brand__byline"><?= esc($store->byline) ?></span>
                </a>
                <p>Hand-finished kurtas, woven bags and keepsake jewellery. Made in small batches, chosen with care.</p>
                <p class="site-footer__note">This is a demo store. No real payment is taken.</p>
            </div>

            <div class="site-footer__col">
                <h2 class="site-footer__heading">Shop</h2>
                <a href="<?= base_url('shop') ?>">Shop All</a>
                <?php foreach ($categories as $slug => $cat): ?>
                    <a href="<?= base_url('shop?category=' . rawurlencode($slug)) ?>"><?= esc($cat['name']) ?></a>
                <?php endforeach; ?>
            </div>

            <div class="site-footer__col">
                <h2 class="site-footer__heading">Help</h2>
                <a href="<?= base_url('pages/shipping-returns') ?>">Shipping &amp; Returns</a>
                <a href="<?= base_url('pages/size-guide') ?>">Size Guide</a>
                <a href="<?= base_url('cart') ?>">Your Bag</a>
                <a href="mailto:<?= esc($store->supportEmail, 'attr') ?>"><?= esc($store->supportEmail) ?></a>
            </div>

            <div class="site-footer__col site-footer__col--wide">
                <h2 class="site-footer__heading">The atelier</h2>
                <p>Our small team answers every message within one working day.</p>
                <p>Standard delivery 4–6 business days. Express 2–3 business days.</p>
            </div>
        </div>
        <div class="container site-footer__bottom">
            <span>© <?= date('Y') ?> <?= esc($store->brand . ' ' . $store->byline) ?>. All rights reserved.</span>
            <a class="site-footer__credit" href="https://unizone.lk" target="_blank" rel="noopener" aria-label="Developed with love by Unizone">Developed with <span aria-hidden="true">♥</span> by Unizone</a>
            <span>Prices in <?= esc($store->currencyCode) ?>.</span>
        </div>
    </footer>

    <?php if ($flashSuccess || $flashError || session()->getFlashdata('errors')): ?>
        <div class="toast<?= $flashError || session()->getFlashdata('errors') ? ' toast--error' : '' ?>" role="status" aria-live="polite" data-toast>
            <?= store_icon($flashError || session()->getFlashdata('errors') ? 'alert' : 'check', 'icon toast__icon') ?>
            <div class="toast__body">
                <?php if ($flashError): ?>
                    <p><?= esc($flashError) ?></p>
                <?php elseif (session()->getFlashdata('errors')): ?>
                    <p>Please check the highlighted fields and try again.</p>
                <?php else: ?>
                    <p><?= esc($flashSuccess) ?></p>
                <?php endif; ?>
            </div>
            <button class="toast__close" type="button" aria-label="Dismiss message" data-toast-close>
                <?= store_icon('close') ?>
            </button>
        </div>
    <?php endif; ?>

    <script src="<?= store_asset('assets/js/store.js') ?>" defer></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
