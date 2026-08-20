<?php
/**
 * WooCommerce integration for the Unice Hair theme.
 *
 * @package Unice_Hair
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'WooCommerce' ) ) {
	return;
}

/**
 * WooCommerce only auto-enqueues its add-to-cart / cart-fragments scripts on
 * pages it recognizes (shop, cart, etc). Our homepage renders products
 * directly via wc_get_template() rather than WooCommerce's own shortcodes,
 * so force those scripts to load everywhere the theme might show a product
 * or the mini-cart (i.e. sitewide, since the cart drawer is in the footer).
 */
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_script( 'wc-add-to-cart' );
	wp_enqueue_script( 'wc-cart-fragments' );
}, 20 );
add_filter( 'loop_shop_columns', function () {
	return 4;
} );
add_filter( 'loop_shop_per_page', function ( $cols ) {
	return 12;
}, 20 );

/**
 * WooCommerce's own AJAX add-to-cart endpoint (wc-ajax=add_to_cart) only
 * ever reads $_POST['product_id'] and $_POST['quantity'] — it does NOT
 * read variation_id or attribute_* fields at all, even though the
 * underlying WC_Cart::add_to_cart() method fully supports them. Posting a
 * variation_id to the core endpoint is silently ignored, WooCommerce then
 * tries to add the *parent* variable product with no variation selected,
 * validation fails, and it responds with the well-known
 * "Please choose product options by visiting..." error + a redirect to the
 * product page.
 *
 * This custom endpoint mirrors the core one but properly forwards
 * variation_id and the selected attribute_* values, so a variation
 * selected directly on a product card can actually be added via AJAX.
 */
add_action( 'wp_ajax_unice_add_to_cart', 'unice_ajax_add_to_cart' );
add_action( 'wp_ajax_nopriv_unice_add_to_cart', 'unice_ajax_add_to_cart' );
function unice_ajax_add_to_cart() {
	if ( ! check_ajax_referer( 'unice_add_to_cart', 'nonce', false ) ) {
		wp_send_json( array( 'error' => true ) );
		return;
	}

	if ( ! WC()->cart ) {
		wp_send_json( array( 'error' => true ) );
		return;
	}

	$product_id   = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
	$quantity     = isset( $_POST['quantity'] ) ? wc_stock_amount( wp_unslash( $_POST['quantity'] ) ) : 1; // phpcs:ignore WordPress.Security.NonceVerification.Missing
	$variation_id = isset( $_POST['variation_id'] ) ? absint( $_POST['variation_id'] ) : 0;

	$variation_attributes = array();
	foreach ( $_POST as $key => $value ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
		if ( 0 === strpos( $key, 'attribute_' ) ) {
			$variation_attributes[ sanitize_title( wp_unslash( $key ) ) ] = wc_clean( wp_unslash( $value ) );
		}
	}

	$passed_validation = apply_filters( 'woocommerce_add_to_cart_validation', true, $product_id, $quantity, $variation_id, $variation_attributes );
	$cart_item_key      = $passed_validation ? WC()->cart->add_to_cart( $product_id, $quantity, $variation_id, $variation_attributes ) : false;

	if ( $cart_item_key ) {
		do_action( 'woocommerce_ajax_added_to_cart', $product_id );

		wp_send_json( array(
			'error'     => false,
			'fragments' => apply_filters( 'woocommerce_add_to_cart_fragments', array() ),
			'cart_hash' => WC()->cart->get_cart_hash(),
		) );
	} else {
		wp_send_json( array(
			'error'       => true,
			'product_url' => apply_filters( 'woocommerce_cart_redirect_after_error', get_permalink( $product_id ), $product_id ),
		) );
	}
}

/**
 * Our custom woocommerce/content-product.php calls woocommerce_before_shop_loop_item
 * and woocommerce_after_shop_loop_item for third-party plugin compatibility
 * (wishlist buttons, quick-view, etc.), but the *default* callbacks WooCommerce
 * hangs on those actions would duplicate what our card template already
 * renders itself (permalink wrapper, sale flash, and the add-to-cart button/
 * "Select options" link) — so those specific defaults are removed here.
 */
remove_action( 'woocommerce_before_shop_loop_item', 'woocommerce_template_loop_product_link_open', 10 );
remove_action( 'woocommerce_before_shop_loop_item', 'woocommerce_show_product_loop_sale_flash', 10 );
remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_product_link_close', 5 );
remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );

/**
 * Replace default WooCommerce page wrappers with our own theme markup
 * so shop/product/cart/checkout pages sit inside the same container
 * used across the rest of the site.
 */
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );

function unice_wc_wrapper_start() {
	$classes = array( 'site-main', 'content-area', 'unice-wc-page' );

	if ( is_cart() ) {
		$classes[] = 'unice-cart-page';
	} elseif ( is_checkout() ) {
		$classes[] = 'unice-checkout-page';
	} elseif ( is_account_page() ) {
		$classes[] = 'unice-account-page';
	} elseif ( is_product() ) {
		$classes[] = 'unice-single-product-page';
	} elseif ( is_shop() || is_product_taxonomy() || is_search() ) {
		$classes[] = 'unice-shop-page';
	}

	echo '<main id="main" class="' . esc_attr( implode( ' ', $classes ) ) . '">';

	if ( is_shop() || is_product_taxonomy() || is_cart() || is_checkout() || is_account_page() ) {
		echo '<div class="shop-header-row unice-wc-breadcrumb-row">';
		woocommerce_breadcrumb( array(
			'wrap_before' => '<div class="woocommerce-breadcrumb" style="padding:0;">',
			'wrap_after'  => '</div>',
		) );
		echo '</div>';
	}

	if ( is_cart() || is_checkout() || is_account_page() ) {
		$title = is_cart() ? __( 'Your Cart', 'unice-hair' ) : ( is_checkout() ? __( 'Checkout', 'unice-hair' ) : __( 'My Account', 'unice-hair' ) );
		$subtitle = is_cart() ? __( 'Review your selected styles before checkout.', 'unice-hair' ) : ( is_checkout() ? __( 'Complete your order securely and get ready for your new look.', 'unice-hair' ) : __( 'Manage your orders, details, and account preferences.', 'unice-hair' ) );
		echo '<div class="unice-wc-page-heading">';
		echo '<span class="unice-wc-page-eyebrow">' . esc_html__( 'UNICE HAIR', 'unice-hair' ) . '</span>';
		echo '<h1>' . esc_html( $title ) . '</h1>';
		echo '<p>' . esc_html( $subtitle ) . '</p>';
		echo '</div>';
	}
}
add_action( 'woocommerce_before_main_content', 'unice_wc_wrapper_start', 10 );

function unice_wc_wrapper_end() {
	echo '</main>';
}
add_action( 'woocommerce_after_main_content', 'unice_wc_wrapper_end', 10 );

/**
 * Remove the default breadcrumb call on single product pages (already
 * rendered above) to avoid duplication, and re-add on non-shop pages.
 */
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
function unice_wc_single_breadcrumb() {
	if ( ! is_shop() && ! is_product_taxonomy() ) {
		woocommerce_breadcrumb();
	}
}
add_action( 'woocommerce_before_main_content', 'unice_wc_single_breadcrumb', 15 );

/**
 * Sidebar on shop archive pages.
 */
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
function unice_wc_sidebar() {
	if ( is_active_sidebar( 'shop-sidebar' ) ) {
		echo '<aside class="widget-area shop-sidebar">';
		dynamic_sidebar( 'shop-sidebar' );
		echo '</aside>';
	}
}
add_action( 'woocommerce_sidebar', 'unice_wc_sidebar', 10 );

/**
 * Quick Add label on the shop loop "Add to cart" button (matches the mockup's
 * "Quick Add" call-to-action) and force AJAX add-to-cart everywhere it's shown.
 */
add_filter( 'woocommerce_loop_add_to_cart_link', function ( $html, $product ) {
	if ( $product && $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock() ) {
		$html = sprintf(
			'<a href="%s" data-quantity="1" class="button product_type_simple add_to_cart_button ajax_add_to_cart quick-add" data-product_id="%d" data-product_sku="%s" aria-label="%s" rel="nofollow">%s</a>',
			esc_url( $product->add_to_cart_url() ),
			esc_attr( $product->get_id() ),
			esc_attr( $product->get_sku() ),
			esc_attr( $product->add_to_cart_description() ),
			esc_html__( 'Quick Add', 'unice-hair' )
		);
	}
	return $html;
}, 10, 2 );

/**
 * Cart fragments: keep the header cart-count bubble and the slide-out
 * cart drawer contents in sync after every AJAX add/remove.
 */
add_filter( 'woocommerce_add_to_cart_fragments', 'unice_cart_fragments' );
function unice_cart_fragments( $fragments ) {
	ob_start();
	$count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
	echo esc_html( $count );
	$fragments['span.cart-count'] = '<span class="cart-count">' . ob_get_clean() . '</span>';

	ob_start();
	echo '<h3>' . sprintf( esc_html__( 'Your Cart (%d)', 'unice-hair' ), $count ) . '</h3>';
	$fragments['.cart-drawer-header h3'] = ob_get_clean();

	ob_start();
	echo '<div class="cart-drawer-body">';
	woocommerce_mini_cart();
	echo '</div>';
	$fragments['.cart-drawer-body'] = ob_get_clean();

	return $fragments;
}

/**
 * Product gallery: keep default WooCommerce output, it already respects
 * add_theme_support( 'wc-product-gallery-zoom/lightbox/slider' ) declared
 * in functions.php.
 */

/**
 * Simplify the single-product "related products" heading columns to 4.
 */
add_filter( 'woocommerce_output_related_products_args', function ( $args ) {
	$args['posts_per_page'] = 4;
	$args['columns']        = 4;
	return $args;
} );

/**
 * Helper: get top-level product categories with images for the homepage
 * "Shop by Category" grid.
 */
function unice_get_shop_categories( $count = 6 ) {
	$terms = get_terms( array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => true,
		'parent'     => 0,
		'number'     => $count,
		'exclude'    => array( get_option( 'default_product_cat' ) ),
	) );
	if ( is_wp_error( $terms ) ) {
		return array();
	}
	return $terms;
}

/**
 * Helper: get top-level product TEXTURE with images for the homepage
 * "Shop by TEXTURE" grid.
 */
function unice_get_shop_texture( $count = 6 ) {
	$terms = get_terms( array(
		'taxonomy'   => 'hair-texture',
		'hide_empty' => true,
		'parent'     => 0,
		'number'     => $count
	) );
	if ( is_wp_error( $terms ) ) {
		return array();
	}
	return $terms;
}

/**
 * Helper: get best-selling / featured products for the homepage.
 */
function unice_get_bestseller_products( $count = 8 ) {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return array();
	}
	$products = wc_get_products( array(
		'status'   => 'publish',
		'limit'    => $count,
		'orderby'  => 'popularity',
		'order'    => 'DESC',
	) );
	return $products;
}
