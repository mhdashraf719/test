<?php
/**
 * Checkout page.
 *
 * @var list<array{product: array<string, mixed>, quantity: int, line_total: int}> $lines
 * @var int                                                                       $subtotal
 * @var string                                                                    $shippingMethod
 * @var array<string, int>                                                        $shippingCosts
 * @var int                                                                       $shipping
 * @var int                                                                       $total
 * @var array<string, string>                                                     $errors
 * @var Config\Store                                                              $store
 */
$this->extend('layouts/main');
$this->section('content');

$errors   = $errors ?? [];
$old      = static fn (string $field, string $default = ''): string => (string) (old($field) ?? $default);
$hasError = static fn (string $field): string => isset($errors[$field]) ? ' is-invalid' : '';
$err      = static function (string $field) use ($errors): string {
    return isset($errors[$field]) ? '<p class="field-error" role="alert">' . esc($errors[$field]) . '</p>' : '';
};
$freeThreshold = $store->freeShippingThreshold;
?>
<section class="page-head page-head--compact">
    <div class="container page-head__inner">
        <nav class="breadcrumbs" aria-label="Breadcrumbs">
            <a href="<?= base_url('/') ?>">Home</a>
            <span aria-hidden="true">/</span>
            <a href="<?= base_url('cart') ?>">Your bag</a>
            <span aria-hidden="true">/</span>
            <span>Checkout</span>
        </nav>
        <h1 class="page-title">Checkout</h1>
        <p class="page-head__sub">Almost there. Add your delivery details to place your order.</p>
    </div>
</section>

<section class="section section--listing">
    <div class="container">
        <div class="notice notice--demo" role="note">
            <?= store_icon('lock', 'icon') ?>
            <p><strong>Demo checkout.</strong> This store does not take real payment. When you place the order, we save it in our database and show you a confirmation page. No charge is made.</p>
        </div>

        <form class="checkout-layout" action="<?= base_url('checkout/place') ?>" method="post" novalidate data-checkout>
            <?= csrf_field() ?>

            <div class="checkout-main">
                <fieldset class="form-card">
                    <legend class="form-card__legend">
                        <span class="form-card__step">1</span> Contact details
                    </legend>
                    <div class="form-grid">
                        <div class="field field--full">
                            <label for="customer_name">Full name <span aria-hidden="true">*</span></label>
                            <input id="customer_name" name="customer_name" type="text" autocomplete="name" required maxlength="100" value="<?= esc($old('customer_name'), 'attr') ?>" class="<?= trim($hasError('customer_name')) ?>"<?= isset($errors['customer_name']) ? ' aria-invalid="true" aria-describedby="err-customer_name"' : '' ?>>
                            <div id="err-customer_name"><?= $err('customer_name') ?></div>
                        </div>
                        <div class="field">
                            <label for="email">Email <span aria-hidden="true">*</span></label>
                            <input id="email" name="email" type="email" autocomplete="email" required maxlength="160" value="<?= esc($old('email'), 'attr') ?>" class="<?= trim($hasError('email')) ?>"<?= isset($errors['email']) ? ' aria-invalid="true" aria-describedby="err-email"' : '' ?>>
                            <div id="err-email"><?= $err('email') ?></div>
                        </div>
                        <div class="field">
                            <label for="phone">Phone <span aria-hidden="true">*</span></label>
                            <input id="phone" name="phone" type="tel" autocomplete="tel" required maxlength="30" placeholder="+1 555 010 1234" value="<?= esc($old('phone'), 'attr') ?>" class="<?= trim($hasError('phone')) ?>"<?= isset($errors['phone']) ? ' aria-invalid="true" aria-describedby="err-phone"' : '' ?>>
                            <div id="err-phone"><?= $err('phone') ?></div>
                        </div>
                    </div>
                </fieldset>

                <fieldset class="form-card">
                    <legend class="form-card__legend">
                        <span class="form-card__step">2</span> Delivery address
                    </legend>
                    <div class="form-grid">
                        <div class="field field--full">
                            <label for="address">Street address <span aria-hidden="true">*</span></label>
                            <input id="address" name="address" type="text" autocomplete="address-line1" required maxlength="200" value="<?= esc($old('address'), 'attr') ?>" class="<?= trim($hasError('address')) ?>"<?= isset($errors['address']) ? ' aria-invalid="true" aria-describedby="err-address"' : '' ?>>
                            <div id="err-address"><?= $err('address') ?></div>
                        </div>
                        <div class="field field--full">
                            <label for="apartment">Apartment, suite, etc. <span class="field__optional">(optional)</span></label>
                            <input id="apartment" name="apartment" type="text" autocomplete="address-line2" maxlength="120" value="<?= esc($old('apartment'), 'attr') ?>">
                        </div>
                        <div class="field">
                            <label for="city">City <span aria-hidden="true">*</span></label>
                            <input id="city" name="city" type="text" autocomplete="address-level2" required maxlength="100" value="<?= esc($old('city'), 'attr') ?>" class="<?= trim($hasError('city')) ?>"<?= isset($errors['city']) ? ' aria-invalid="true" aria-describedby="err-city"' : '' ?>>
                            <div id="err-city"><?= $err('city') ?></div>
                        </div>
                        <div class="field">
                            <label for="region">State / region <span class="field__optional">(optional)</span></label>
                            <input id="region" name="region" type="text" autocomplete="address-level1" maxlength="100" value="<?= esc($old('region'), 'attr') ?>">
                        </div>
                        <div class="field">
                            <label for="postal_code">Postal code <span aria-hidden="true">*</span></label>
                            <input id="postal_code" name="postal_code" type="text" autocomplete="postal-code" required maxlength="20" value="<?= esc($old('postal_code'), 'attr') ?>" class="<?= trim($hasError('postal_code')) ?>"<?= isset($errors['postal_code']) ? ' aria-invalid="true" aria-describedby="err-postal_code"' : '' ?>>
                            <div id="err-postal_code"><?= $err('postal_code') ?></div>
                        </div>
                        <div class="field">
                            <label for="country">Country <span aria-hidden="true">*</span></label>
                            <div class="select-wrap">
                                <select id="country" name="country" autocomplete="country-name" required class="<?= trim($hasError('country')) ?>"<?= isset($errors['country']) ? ' aria-invalid="true" aria-describedby="err-country"' : '' ?>>
                                    <option value="">Choose a country</option>
                                    <?php foreach ($store->countries as $country): ?>
                                        <option value="<?= esc($country, 'attr') ?>"<?= $old('country') === $country ? ' selected' : '' ?>><?= esc($country) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <?= store_icon('chevron-down', 'icon select-wrap__icon') ?>
                            </div>
                            <div id="err-country"><?= $err('country') ?></div>
                        </div>
                    </div>
                </fieldset>

                <fieldset class="form-card">
                    <legend class="form-card__legend">
                        <span class="form-card__step">3</span> Delivery method
                    </legend>
                    <?php if (isset($errors['shipping_method'])): ?><div id="err-shipping_method"><?= $err('shipping_method') ?></div><?php endif; ?>
                    <div class="ship-options">
                        <?php foreach ($store->shippingMethods as $key => $method): $cost = $shippingCosts[$key] ?? $method['price']; ?>
                            <label class="ship-option<?= $shippingMethod === $key ? ' is-selected' : '' ?>">
                                <input type="radio" name="shipping_method" value="<?= esc($key, 'attr') ?>" data-ship-radio data-cost="<?= (int) $cost ?>"<?= $shippingMethod === $key ? ' checked' : '' ?>>
                                <span class="ship-option__body">
                                    <span class="ship-option__title"><?= esc($method['label']) ?></span>
                                    <span class="ship-option__eta"><?= esc($method['eta']) ?></span>
                                </span>
                                <span class="ship-option__price">
                                    <?php if ($key === 'standard' && $subtotal >= $freeThreshold): ?>
                                        <s><?= store_money($method['price']) ?></s> Free
                                    <?php else: ?>
                                        <?= store_money($method['price']) ?>
                                    <?php endif; ?>
                                </span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <?php if ($subtotal < $freeThreshold): ?>
                        <p class="form-hint">Standard shipping is free on orders of <?= store_money($freeThreshold) ?> or more.</p>
                    <?php endif; ?>
                </fieldset>

                <fieldset class="form-card">
                    <legend class="form-card__legend">
                        <span class="form-card__step">4</span> Order notes <span class="field__optional">(optional)</span>
                    </legend>
                    <div class="field">
                        <label class="sr-only" for="notes">Order notes</label>
                        <textarea id="notes" name="notes" rows="3" maxlength="500" placeholder="Gift note, delivery instructions, or anything else we should know."><?= esc($old('notes')) ?></textarea>
                    </div>
                </fieldset>
            </div>

            <aside class="checkout-aside" aria-label="Order review">
                <div class="summary-card">
                    <h2 class="cart-summary__title">Your order</h2>

                    <ul class="review-lines">
                        <?php foreach ($lines as $line): $p = $line['product']; ?>
                            <li class="review-line">
                                <img src="<?= esc(store_product_image($p['image']), 'attr') ?>" alt="" width="72" height="90" loading="lazy">
                                <div class="review-line__info">
                                    <span class="review-line__name"><?= esc($p['name']) ?></span>
                                    <span class="review-line__meta">Qty <?= (int) $line['quantity'] ?> × <?= store_money((int) $p['price']) ?></span>
                                </div>
                                <span class="review-line__total"><?= store_money((int) $line['line_total']) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <dl class="summary-list">
                        <div>
                            <dt>Subtotal</dt>
                            <dd data-summary-subtotal><?= store_money($subtotal) ?></dd>
                        </div>
                        <div>
                            <dt>Shipping</dt>
                            <dd data-summary-shipping><?= $shipping === 0 ? 'Free' : store_money($shipping) ?></dd>
                        </div>
                    </dl>

                    <div class="cart-summary__total">
                        <span>Total <small><?= esc($store->currencyCode) ?></small></span>
                        <strong data-summary-total><?= store_money($total) ?></strong>
                    </div>

                    <button class="btn btn--wine btn--full btn--lg" type="submit">
                        <?= store_icon('lock', 'icon') ?> Place order
                    </button>
                    <p class="summary-card__note">By placing this order you agree to our 14-day returns policy. No real payment is taken — this is a demo store.</p>
                    <a class="text-link summary-card__back" href="<?= base_url('cart') ?>">← Back to your bag</a>
                </div>
            </aside>
        </form>
    </div>
</section>
<?php $this->endSection(); ?>
