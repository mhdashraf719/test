<?php
/**
 * Size guide page.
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
            <span>Size guide</span>
        </nav>
        <h1 class="page-title">Size guide</h1>
        <p class="page-head__sub">Find your fit for kurtas, dresses and trousers.</p>
    </div>
</section>

<section class="section section--listing">
    <div class="container container--narrow prose">
        <p>Our ready-to-wear pieces run true to size with a relaxed fit. If you are between sizes, choose the larger size for kurtas and dresses, and the smaller size for trousers.</p>

        <h2>Ready-to-wear measurements</h2>
        <div class="table-wrap">
            <table class="info-table">
                <thead>
                    <tr>
                        <th scope="col">Size</th>
                        <th scope="col">UK</th>
                        <th scope="col">US</th>
                        <th scope="col">EU</th>
                        <th scope="col">Bust (cm)</th>
                        <th scope="col">Waist (cm)</th>
                        <th scope="col">Hip (cm)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td><strong>XS</strong></td><td>6</td><td>2</td><td>34</td><td>81</td><td>63</td><td>89</td></tr>
                    <tr><td><strong>S</strong></td><td>8</td><td>4</td><td>36</td><td>86</td><td>68</td><td>94</td></tr>
                    <tr><td><strong>M</strong></td><td>10</td><td>6</td><td>38</td><td>91</td><td>73</td><td>99</td></tr>
                    <tr><td><strong>L</strong></td><td>12</td><td>8</td><td>40</td><td>97</td><td>79</td><td>105</td></tr>
                    <tr><td><strong>XL</strong></td><td>14</td><td>10</td><td>42</td><td>103</td><td>85</td><td>111</td></tr>
                    <tr><td><strong>XXL</strong></td><td>16</td><td>12</td><td>44</td><td>109</td><td>91</td><td>117</td></tr>
                </tbody>
            </table>
        </div>

        <h2>How to measure</h2>
        <ul class="prose-list">
            <li><strong>Bust:</strong> measure around the fullest part, keeping the tape level under your arms.</li>
            <li><strong>Waist:</strong> measure around the natural waist, just above the belly button.</li>
            <li><strong>Hip:</strong> measure around the widest part of your hips.</li>
            <li>Keep the tape snug but not tight, and wear light clothing.</li>
        </ul>

        <h2>Bags &amp; jewellery</h2>
        <p>Bag dimensions and strap drops, necklace lengths and earring drops are listed on each product page under <em>Details &amp; care</em>. Still unsure? Email <a href="mailto:<?= esc($store->supportEmail, 'attr') ?>"><?= esc($store->supportEmail) ?></a> and we will help you choose.</p>

        <div class="prose-callout">
            <strong>Tip:</strong> hand-finished pieces can vary by 1–2 cm. This is normal and part of their charm.
        </div>
    </div>
</section>
<?php $this->endSection(); ?>
