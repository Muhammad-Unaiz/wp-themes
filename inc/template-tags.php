<?php
/**
 * Custom template tags for the Unice Hair theme.
 *
 * @package Unice_Hair
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Output the announcement bar slides. Editable via Customizer
 * (Appearance > Customize > Announcement Bar). Falls back to sensible
 * defaults if nothing has been configured yet.
 */
function unice_announcement_bar() {
	$slides = array();
	for ( $i = 1; $i <= 3; $i++ ) {
		$text = get_theme_mod( "unice_announcement_{$i}_text", '' );
		$link = get_theme_mod( "unice_announcement_{$i}_link", '' );
		if ( $text ) {
			$slides[] = array( 'text' => $text, 'link' => $link );
		}
	}
	if ( empty( $slides ) ) {
		$slides = array(
			array( 'text' => __( '🔥 Buy 1 Get 1 Free Wig | For All Length', 'unice-hair' ), 'link' => '' ),
			array( 'text' => __( '✨ 22\'\'=$99 | 13x4 Pre Everything', 'unice-hair' ), 'link' => '' ),
			array( 'text' => __( '🚚 Free Shipping On All Orders | 30-Day Free Returns', 'unice-hair' ), 'link' => '' ),
		);
	}
	echo '<div class="announcement-bar"><div class="announcement-slides">';
	foreach ( $slides as $index => $slide ) {
		$active = 0 === $index ? ' active' : '';
		echo '<div class="announcement-slide' . esc_attr( $active ) . '">' . wp_kses_post( $slide['text'] );
		if ( ! empty( $slide['link'] ) ) {
			echo ' <a href="' . esc_url( $slide['link'] ) . '">' . esc_html__( 'Grab Now →', 'unice-hair' ) . '</a>';
		}
		echo '</div>';
	}
	echo '</div></div>';
}

/**
 * Output the header cart icon with live count.
 */
function unice_header_cart() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}
	$count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
	echo '<a href="#" class="icon-btn cart-btn" id="cartDrawerTrigger" title="' . esc_attr__( 'Cart', 'unice-hair' ) . '"><i class="fa fa-shopping-bag"></i><span class="cart-count">' . intval( $count ) . '</span></a>';
}

/**
 * Output the account icon, linking to My Account or the login page.
 */
function unice_header_account() {
	if ( class_exists( 'WooCommerce' ) ) {
		$url = wc_get_page_permalink( 'myaccount' );
	} else {
		$url = wp_login_url();
	}
	echo '<a href="' . esc_url( $url ) . '" class="icon-btn" title="' . esc_attr__( 'Account', 'unice-hair' ) . '"><i class="fa fa-user"></i></a>';
}

/**
 * Render the quick-nav strip using top-level product categories.
 * Falls back to static demo items if WooCommerce is not active or no
 * categories exist yet.
 */
function unice_quick_nav() {
	$items = array();
	if ( function_exists( 'unice_get_shop_categories' ) ) {
		$terms = unice_get_shop_categories( 7 );
		foreach ( $terms as $term ) {
			$items[] = array(
				'label' => $term->name,
				'link'  => get_term_link( $term ),
				'icon'  => '💇',
			);
		}
	}
	if ( empty( $items ) ) {
		$items = array(
			array( 'label' => __( 'Put On & Go Wigs', 'unice-hair' ), 'link' => '#', 'icon' => '👑' ),
			array( 'label' => __( 'Pull & Go Wigs', 'unice-hair' ), 'link' => '#', 'icon' => '✂️' ),
			array( 'label' => __( '13x4 Pre-Everything', 'unice-hair' ), 'link' => '#', 'icon' => '💎' ),
			array( 'label' => __( 'Glueless Wigs', 'unice-hair' ), 'link' => '#', 'icon' => '🌟' ),
			array( 'label' => __( 'Colored Wigs', 'unice-hair' ), 'link' => '#', 'icon' => '🎨' ),
		);
	}
	echo '<div class="quick-nav"><div class="quick-nav-inner">';
	foreach ( $items as $index => $item ) {
		$active = 0 === $index ? ' active' : '';
		echo '<a href="' . esc_url( $item['link'] ) . '" class="quick-item' . esc_attr( $active ) . '"><div class="quick-icon">' . wp_kses_post( $item['icon'] ) . '</div><span>' . esc_html( $item['label'] ) . '</span></a>';
	}
	echo '</div></div>';
}

/**
 * Breadcrumb-safe excerpt for meta description (basic SEO helper).
 */
function unice_meta_description() {
	if ( is_singular() ) {
		global $post;
		$excerpt = has_excerpt() ? get_the_excerpt() : wp_trim_words( wp_strip_all_tags( $post->post_content ), 30 );
		if ( $excerpt ) {
			echo '<meta name="description" content="' . esc_attr( $excerpt ) . '" />' . "\n";
		}
	}
}
add_action( 'wp_head', 'unice_meta_description', 1 );
