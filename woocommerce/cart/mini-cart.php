<?php
/**
 * Mini-cart — themed for the Unice Hair slide-out cart drawer.
 * Based on the WooCommerce core template woocommerce/cart/mini-cart.php.
 *
 * @package Unice_Hair
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

do_action( 'woocommerce_before_mini_cart' );

if ( ! WC()->cart->is_empty() ) : ?>

	<ul class="woocommerce-mini-cart cart_list product_list_widget <?php echo esc_attr( $args['list_class'] ?? '' ); ?>">
		<?php
		do_action( 'woocommerce_before_mini_cart_contents' );

		foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
			$_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
			$product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );

			if ( $_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters( 'woocommerce_widget_cart_item_visible', true, $cart_item, $cart_item_key ) ) {
				$product_name      = apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key );
				$thumbnail         = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image(), $cart_item, $cart_item_key );
				$product_price     = apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $_product ), $cart_item, $cart_item_key );
				$product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
				?>
				<li class="woocommerce-mini-cart-item <?php echo esc_attr( apply_filters( 'woocommerce_mini_cart_item_class', 'mini_cart_item', $cart_item, $cart_item_key ) ); ?>">

					<?php if ( ! $product_permalink ) : ?>
						<?php echo wp_kses_post( $thumbnail ); ?>
					<?php else : ?>
						<a href="<?php echo esc_url( $product_permalink ); ?>"><?php echo wp_kses_post( $thumbnail ); ?></a>
					<?php endif; ?>

					<div class="mini-cart-item-details">
						<?php if ( ! $product_permalink ) : ?>
							<span class="product-title-link"><?php echo wp_kses_post( $product_name ); ?></span>
						<?php else : ?>
							<a href="<?php echo esc_url( $product_permalink ); ?>" class="product-title-link"><?php echo wp_kses_post( $product_name ); ?></a>
						<?php endif; ?>

						<span class="quantity">
							<?php
							echo wp_kses_post( apply_filters( 'woocommerce_widget_cart_item_quantity', sprintf( '%1$s &times; %2$s', esc_html( $cart_item['quantity'] ), $product_price ), $cart_item, $cart_item_key ) );
							?>
						</span>

						<?php echo wc_get_formatted_cart_item_data( $cart_item ); ?>
					</div>

					<?php
					echo apply_filters(
						'woocommerce_cart_item_remove_link',
						sprintf(
							'<a href="%s" class="remove_from_cart_button" aria-label="%s" data-product_id="%s" data-cart_item_key="%s" data-product_sku="%s"><i class="fa fa-times"></i></a>',
							esc_url( wc_get_cart_remove_url( $cart_item_key ) ),
							esc_attr__( 'Remove this item', 'unice-hair' ),
							esc_attr( $product_id ),
							esc_attr( $cart_item_key ),
							esc_attr( $_product ? $_product->get_sku() : '' )
						),
						$cart_item_key
					);
					?>
				</li>
				<?php
			}
		}

		do_action( 'woocommerce_mini_cart_contents' );
		?>
	</ul>

	<div class="cart-drawer-footer">
		<p class="total"><strong><?php esc_html_e( 'Subtotal', 'unice-hair' ); ?></strong> <span><?php echo wp_kses_post( WC()->cart->get_cart_subtotal() ); ?></span></p>

		<?php do_action( 'woocommerce_widget_shopping_cart_before_buttons' ); ?>

		<p class="buttons">
			<a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="button viewcart wc-forward"><?php esc_html_e( 'View Cart', 'unice-hair' ); ?></a>
			<a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="button checkout wc-forward"><?php esc_html_e( 'Checkout', 'unice-hair' ); ?></a>
		</p>

		<?php do_action( 'woocommerce_widget_shopping_cart_after_buttons' ); ?>
	</div>

<?php else : ?>

	<div class="cart-empty">
		<i class="fa fa-shopping-bag"></i>
		<p><?php esc_html_e( 'Your cart is empty', 'unice-hair' ); ?></p>
		<a href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ); ?>" class="btn-primary"><?php esc_html_e( 'Start Shopping', 'unice-hair' ); ?></a>
	</div>

	<?php do_action( 'woocommerce_mini_cart_contents' ); ?>

<?php endif; ?>

<?php do_action( 'woocommerce_after_mini_cart' ); ?>
