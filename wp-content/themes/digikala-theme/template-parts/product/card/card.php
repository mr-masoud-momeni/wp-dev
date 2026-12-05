<?php

defined('ABSPATH') || exit;

global $product;

$product = $args['product'] ?? $product ?? null;

if (!$product instanceof WC_Product) {
    return;
}

$title     = $product->get_name();
$permalink = $product->get_permalink();
$image     = $product->get_image('woocommerce_thumbnail', ['class' => 'img-fluid']);
$price_html = $product->get_price_html();

$discount = 0;

// Only calculate a single percentage for simple products; variable products
// may have a price range and their formatted WooCommerce price is authoritative.
if ($product->is_type('simple') && $product->is_on_sale()) {
    $regular_price = (float) $product->get_regular_price();
    $sale_price    = (float) $product->get_sale_price();

    if ($regular_price > 0 && $sale_price > 0 && $sale_price < $regular_price) {
        $discount = (int) round((($regular_price - $sale_price) / $regular_price) * 100);
    }
}
?>

<div class="product-card">
    <a href="<?= esc_url($permalink); ?>" class="product-card-link">
        <div class="product-card-image">
            <?= wp_kses_post($image); ?>
        </div>

        <div class="product-card-body">
            <h3 class="product-card-title"><?= esc_html($title); ?></h3>

            <div class="product-card-price">
                <?php if ($discount) : ?>
                    <span class="product-discount"><?= esc_html($discount); ?>%</span>
                <?php endif; ?>

                <div class="product-price-wrapper">
                    <span class="product-price">
                        <?= wp_kses_post($price_html); ?>
                    </span>
                </div>
            </div>
        </div>
    </a>
</div>
