<?php
/**
 * Shop listing.
 *
 * @var list<array<string, mixed>> $products
 * @var int                        $totalCount
 * @var array<string, int>         $categoryCounts
 * @var string                     $category
 * @var string                     $q
 * @var string                     $sort
 * @var string                     $returnTo
 * @var Config\Store               $store
 */
$this->extend('layouts/main');
$this->section('content');

$sortLabels = [
    'featured'   => 'Featured',
    'newest'     => 'Newest first',
    'price-asc'  => 'Price: low to high',
    'price-desc' => 'Price: high to low',
];

$baseParams = array_filter(['category' => $category, 'q' => $q], static fn ($v) => $v !== '' && $v !== null);
$totalShown = count($products);
?>
<section class="page-head">
    <div class="container page-head__inner">
        <nav class="breadcrumbs" aria-label="Breadcrumbs">
            <a href="<?= base_url('/') ?>">Home</a>
            <span aria-hidden="true">/</span>
            <span>Shop</span>
        </nav>
        <h1 class="page-title">
            <?php if ($category !== ''): ?>
                <?= esc($store->categories[$category]['name']) ?>
            <?php elseif ($q !== ''): ?>
                Search results
            <?php else: ?>
                Shop all pieces
            <?php endif; ?>
        </h1>
        <p class="page-head__sub">
            <?php if ($q !== ''): ?>
                <?= $totalShown ?> <?= $totalShown === 1 ? 'piece' : 'pieces' ?> for “<?= esc($q) ?>”
                <?php if ($category !== ''): ?> in <?= esc($store->categories[$category]['name']) ?><?php endif; ?>.
            <?php elseif ($category !== ''): ?>
                <?= esc($store->categories[$category]['blurb']) ?>
            <?php else: ?>
                Kurtas, dresses, bags and jewellery. Small batches, made to last.
            <?php endif; ?>
        </p>
    </div>
</section>

<section class="section section--listing">
    <div class="container">
        <div class="shop-toolbar">
            <div class="filter-chips" role="navigation" aria-label="Categories">
                <a class="chip<?= $category === '' ? ' is-active' : '' ?>" href="<?= store_shop_url(['q' => $q, 'sort' => $sort === 'featured' ? '' : $sort]) ?>">
                    All <span><?= (int) $totalCount ?></span>
                </a>
                <?php foreach ($store->categories as $slug => $cat): ?>
                    <a class="chip<?= $category === $slug ? ' is-active' : '' ?>" href="<?= store_shop_url(['category' => $slug, 'q' => $q, 'sort' => $sort === 'featured' ? '' : $sort]) ?>">
                        <?= esc($cat['name']) ?> <span><?= (int) ($categoryCounts[$slug] ?? 0) ?></span>
                    </a>
                <?php endforeach; ?>
            </div>

            <form class="sort-form" action="<?= base_url('shop') ?>" method="get">
                <?php if ($category !== ''): ?>
                    <input type="hidden" name="category" value="<?= esc($category, 'attr') ?>">
                <?php endif; ?>
                <?php if ($q !== ''): ?>
                    <input type="hidden" name="q" value="<?= esc($q, 'attr') ?>">
                <?php endif; ?>
                <label for="sortSelect">Sort by</label>
                <div class="select-wrap">
                    <select id="sortSelect" name="sort" data-sort-select>
                        <?php foreach ($sortLabels as $value => $label): ?>
                            <option value="<?= esc($value, 'attr') ?>"<?= $sort === $value ? ' selected' : '' ?>><?= esc($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?= store_icon('chevron-down', 'icon select-wrap__icon') ?>
                </div>
                <noscript><button class="btn btn--wine btn--sm" type="submit">Apply</button></noscript>
            </form>
        </div>

        <?php if ($products === []): ?>
            <div class="empty-state">
                <span class="empty-state__icon"><?= store_icon('search') ?></span>
                <h2>No pieces match your search</h2>
                <p>Try a different word, or browse the full collection.</p>
                <div class="empty-state__actions">
                    <a class="btn btn--wine" href="<?= base_url('shop') ?>">Shop all pieces</a>
                    <?php if ($q !== ''): ?>
                        <a class="btn btn--ghost" href="<?= store_shop_url(['category' => $category]) ?>">Clear search</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php else: ?>
            <p class="listing-count" aria-live="polite">Showing <?= $totalShown ?> <?= $totalShown === 1 ? 'piece' : 'pieces' ?></p>
            <div class="product-grid product-grid--four">
                <?php foreach ($products as $product): ?>
                    <?= view('partials/product_card', ['product' => $product, 'returnTo' => $returnTo]) ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php $this->endSection(); ?>
<?php $this->section('scripts'); ?>
<script>
    document.querySelectorAll('[data-sort-select]').forEach(function (select) {
        select.addEventListener('change', function () {
            if (select.form) { select.form.submit(); }
        });
    });
</script>
<?php $this->endSection(); ?>
