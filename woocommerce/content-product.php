<?php
/**
 * The template for displaying product content within loops — this is the
 * single override point WooCommerce uses for the shop page, category/tag
 * archives, search results, and related/up-sell product grids.
 *
 * Overriding it here means the same card design AND the same variation
 * pill-selector / AJAX quick-add behavior used on the homepage "Best
 * Sellers" section is applied everywhere products are listed, not just
 * the homepage.
 *
 * @package Unice_Hair
 *
 * @var WC_Product $product (set as a global by the calling loop)
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $product;

if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}
?>
<div <?php wc_product_class( '', $product ); ?>>
	<?php
	/**
	 * Hook: woocommerce_before_shop_loop_item.
	 * (The default link-open / sale-flash callbacks are removed in
	 * inc/woocommerce.php so this doesn't duplicate markup our card
	 * already renders — third-party plugin hooks here still fire.)
	 */
	do_action( 'woocommerce_before_shop_loop_item' );

	wc_get_template( 'content-product-card.php', array( 'product' => $product ), '', get_template_directory() . '/woocommerce/loop/' );

	/**
	 * Hook: woocommerce_after_shop_loop_item.
	 * (The default link-close / add-to-cart callbacks are removed for the
	 * same reason — our card already includes its own add-to-cart UI.)
	 */
	do_action( 'woocommerce_after_shop_loop_item' );
	?>
</div>
