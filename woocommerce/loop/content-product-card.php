<?php
/**
 * Product card — simple OR variable products, fully self-contained.
 *
 * - Simple products: one-click AJAX "Quick Add".
 * - Variable products: inline attribute pills (e.g. Length/Color) that are
 *   directly selectable on the card; picking a valid, in-stock combination
 *   updates the price live and enables "Add to Cart", which adds THAT exact
 *   variation via AJAX — no product-page visit required.
 * - After a successful add (either type), the site's cart drawer/sidebar is
 *   opened automatically if one is present on the page.
 *
 * This file needs no other JS file to work — the required script is printed
 * inline (once per page, no matter how many product cards are on it), so
 * dropping this single file into your theme's woocommerce/loop/ folder is
 * enough.
 *
 * @package Unice_Hair
 *
 * @var WC_Product $product
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( empty( $product ) || ! $product instanceof WC_Product ) {
	return;
}

$permalink    = $product->get_permalink();
$image_id     = $product->get_image_id();
$image_url    = $image_id ? wp_get_attachment_image_url( $image_id, 'full' ) : wc_placeholder_img_src( 'full' );
$rating_count = $product->get_rating_count();
$average      = $product->get_average_rating();
$is_variable  = $product->is_type( 'off' ); //variable

/**
 * Build the variation data (attribute pills + a JSON payload the front-end
 * uses to resolve the matching variation_id, price, and stock status as the
 * shopper clicks options).
 */
$variation_attributes = array();
$variations_payload    = array();

if ( $is_variable && $product instanceof WC_Product_Variable ) {
	$variation_attributes = $product->get_variation_attributes();
	$available_variations = $product->get_available_variations();

	foreach ( $available_variations as $variation ) {
		$variation_product = wc_get_product( $variation['variation_id'] );
		if ( ! $variation_product ) {
			continue;
		}
		$variations_payload[] = array(
			'variation_id' => $variation['variation_id'],
			'attributes'   => $variation['attributes'], // keys like attribute_pa_length => slug/value
			'price_html'   => $variation_product->get_price_html(),
			'in_stock'     => (bool) $variation['is_in_stock'],
		);
	}
}

// Our own AJAX endpoint (registered in inc/woocommerce.php) — unlike
// WooCommerce's core wc-ajax=add_to_cart endpoint, this one actually reads
// variation_id and the selected attribute_* values, so adding a specific
// variation directly from this card works correctly.
$wc_ajax_add_to_cart_url   = admin_url( 'admin-ajax.php?action=unice_add_to_cart' );
$wc_ajax_add_to_cart_nonce = wp_create_nonce( 'unice_add_to_cart' );
?>
<article class="product-card" data-product-id="<?php echo esc_attr( $product->get_id() ); ?>">
						<a href="<?php the_permalink(); ?>" class="product-image-wrap">
							<?php if ( has_post_thumbnail() ) :
							the_post_thumbnail( 'full', array( 'alt' => get_the_title() ) );
							endif; ?>

							<?php if ( $product->is_on_sale() ) :
							$percent = unice_get_sale_percent( $product );
							if ( $percent ) : ?>
							<span class="sale-badge">-<?php echo esc_html( $percent ); ?>%</span>
							<?php endif;
							endif; ?>
						</a>

						<div class="product-meta">
							<div class="product-tags">
								<?php
								$tags = wp_get_post_terms( get_the_ID(), 'product_tag', array( 'number' => 2 ) );
								foreach ( $tags as $tag ) {
									echo '<span class="product-tag">' . esc_html( $tag->name ) . '</span>';
								}
								?>
							</div>

							<h4 class="product-title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h4>

							<?php
							$rating = $product->get_average_rating();
							$count  = $product->get_review_count();
							if ( $rating > 0 ) : ?>
							<div class="product-rating-inline">
								<span class="star-rating-wrap">
									<?php echo wc_get_rating_html( $rating, $count ); ?>
								</span>
								<span class="review-count-inline"><?php echo esc_html( $count ); ?></span>
							</div>
							<?php endif; ?>

							<div class="product-price-row">
								<span class="price"><?php echo $product->get_price_html(); ?></span>
								<a href="<?php the_permalink(); ?>" class="add-to-cart-btn">
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
								</a>
							</div>
						</div>
					</article>

<?php
/**
 * Print the supporting script exactly once per page load, no matter how
 * many product cards are rendered (each call to this template only adds
 * markup above — the script below is shared).
 */
if ( empty( $GLOBALS['unice_variation_card_script_printed'] ) ) :
	$GLOBALS['unice_variation_card_script_printed'] = true;
	?>
	<script>
	( function () {
		if ( window.__uniceCardInit ) {
			return;
		}
		window.__uniceCardInit = true;

		function ready( fn ) {
			if ( document.readyState !== 'loading' ) {
				fn();
			} else {
				document.addEventListener( 'DOMContentLoaded', fn );
			}
		}

		/**
		 * Opens the site's cart drawer/sidebar if one exists. Tries a few
		 * common patterns so this works whether or not the rest of the
		 * theme's own cart-drawer JS is present.
		 */
		function openCartDrawer() {
			var drawer  = document.getElementById( 'cartDrawer' ) || document.querySelector( '.cart-drawer' );
			var overlay = document.getElementById( 'cartOverlay' ) || document.querySelector( '.cart-overlay, .mobile-overlay' );
			if ( drawer ) {
				drawer.classList.add( 'open' );
				if ( overlay ) {
					overlay.classList.add( 'open' );
				}
				document.body.style.overflow = 'hidden';
				return;
			}
			// Let any other theme/plugin script react to this if it wants to.
			document.dispatchEvent( new CustomEvent( 'unice_open_cart_drawer' ) );
		}

		/**
		 * Manually applies WooCommerce-style AJAX "fragments" (HTML snippets
		 * keyed by CSS selector) returned from the add-to-cart response, so
		 * the header cart count / mini-cart update even if WooCommerce's own
		 * cart-fragments script never loaded on this page.
		 */
		function applyFragments( fragments ) {
			if ( ! fragments ) {
				return;
			}
			Object.keys( fragments ).forEach( function ( selector ) {
				try {
					document.querySelectorAll( selector ).forEach( function ( el ) {
						el.outerHTML = fragments[ selector ];
					} );
				} catch ( e ) {
					/* invalid selector — ignore */
				}
			} );
			// Also re-initialize any variation cards that may have just been
			// re-rendered as part of a fragment swap (e.g. the mini-cart).
			initAllCards();
		}

		function ajaxAddToCart( button ) {
			var card       = button.closest( '.product-card' );
			var ajaxUrl    = card ? card.getAttribute( 'data-add-to-cart-ajax-url' ) : null;
			var nonce      = card ? card.getAttribute( 'data-add-to-cart-nonce' ) : null;
			var productId  = button.getAttribute( 'data-product_id' );
			var variationId = button.getAttribute( 'data-variation_id' ) || '0';

			if ( ! ajaxUrl || ! productId || button.disabled ) {
				return;
			}

			var formData = new FormData();
			formData.append( 'product_id', productId );
			formData.append( 'quantity', 1 );
			formData.append( 'variation_id', variationId && variationId !== '0' ? variationId : '0' );
			if ( nonce ) {
				formData.append( 'nonce', nonce );
			}
			if ( variationId && variationId !== '0' ) {
				// Include the currently-selected attribute values too (required
				// by WC_Cart::add_to_cart() to match the exact variation).
				var wrap = card.querySelector( '.card-variations' );
				if ( wrap ) {
					wrap.querySelectorAll( '.variation-attr-group' ).forEach( function ( group ) {
						var active = group.querySelector( '.variation-pill.active' );
						if ( active ) {
							formData.append( group.getAttribute( 'data-attribute' ), active.getAttribute( 'data-value' ) );
						}
					} );
				}
			}

			var originalText = button.textContent;
			button.classList.add( 'loading' );
			button.textContent = 'Adding…';

			fetch( ajaxUrl, { method: 'POST', credentials: 'same-origin', body: formData } )
				.then( function ( r ) { return r.json(); } )
				.then( function ( data ) {
					button.classList.remove( 'loading' );
					if ( data && ! data.error ) {
						button.classList.add( 'added' );
						button.textContent = '✓ Added';
						setTimeout( function () {
							button.classList.remove( 'added' );
							button.textContent = originalText;
						}, 2000 );

						applyFragments( data.fragments );

						if ( window.jQuery ) {
							window.jQuery( document.body ).trigger( 'added_to_cart', [ data.fragments, data.cart_hash, window.jQuery( button ) ] );
						}

						openCartDrawer();
					} else {
						button.textContent = originalText;
						if ( data && data.error && data.product_url ) {
							window.location.href = data.product_url;
						}
					}
				} )
				.catch( function () {
					button.classList.remove( 'loading' );
					button.textContent = originalText;
				} );
		}

		function refreshCardUI( card ) {
			var wrap = card.querySelector( '.card-variations' );
			if ( ! wrap ) {
				return;
			}
			var button  = card.querySelector( '.variation-quick-add' );
			var priceEl = card.querySelector( '.product-price' );
			var variations = [];
			try {
				variations = JSON.parse( wrap.getAttribute( 'data-variations' ) || '[]' );
			} catch ( e ) {
				variations = [];
			}

			var selected = {};
			wrap.querySelectorAll( '.variation-attr-group' ).forEach( function ( group ) {
				var active  = group.querySelector( '.variation-pill.active' );
				var attrKey = group.getAttribute( 'data-attribute' );
				if ( active ) {
					selected[ attrKey ] = active.getAttribute( 'data-value' );
				}
			} );

			var groupCount = wrap.querySelectorAll( '.variation-attr-group' ).length;
			var match = null;
			if ( Object.keys( selected ).length === groupCount ) {
				match = variations.find( function ( v ) {
					return Object.keys( selected ).every( function ( key ) {
						var val = v.attributes[ key ];
						return ! val || val === selected[ key ];
					} );
				} ) || null;
			}

			button.classList.remove( 'out-of-stock', 'added' );

			if ( ! match ) {
				button.disabled = true;
				button.textContent = 'Select Options';
				button.setAttribute( 'data-variation_id', '' );
				return;
			}

			button.setAttribute( 'data-variation_id', match.variation_id );
			if ( priceEl && match.price_html ) {
				priceEl.innerHTML = match.price_html;
			}

			if ( match.in_stock ) {
				button.disabled = false;
				button.textContent = 'Add to Cart';
			} else {
				button.disabled = true;
				button.classList.add( 'out-of-stock' );
				button.textContent = 'Out of Stock';
			}
		}

		function initCard( card ) {
			if ( card.getAttribute( 'data-unice-init' ) === '1' ) {
				return;
			}
			card.setAttribute( 'data-unice-init', '1' );

			var wrap = card.querySelector( '.card-variations' );
			if ( ! wrap ) {
				return;
			}

			var variations = [];
			try {
				variations = JSON.parse( wrap.getAttribute( 'data-variations' ) || '[]' );
			} catch ( e ) {
				variations = [];
			}

			// Pre-select the first fully in-stock variation, matching values
			// by comparing dataset strings (never by building a CSS selector
			// from the value — values often contain characters like a
			// double-quote for inches, e.g. 18", which breaks selectors).
			var firstInStock = variations.find( function ( v ) { return v.in_stock; } );
			if ( firstInStock ) {
				Object.keys( firstInStock.attributes ).forEach( function ( attrKey ) {
					var value = firstInStock.attributes[ attrKey ];
					if ( ! value ) {
						return;
					}
					wrap.querySelectorAll( '.variation-pill' ).forEach( function ( pill ) {
						if ( pill.getAttribute( 'data-attribute' ) === attrKey && pill.getAttribute( 'data-value' ) === value ) {
							pill.classList.add( 'active' );
						}
					} );
				} );
			}

			wrap.querySelectorAll( '.variation-pill' ).forEach( function ( pill ) {
				pill.addEventListener( 'click', function () {
					var group = pill.closest( '.variation-attr-group' );
					group.querySelectorAll( '.variation-pill' ).forEach( function ( p ) { p.classList.remove( 'active' ); } );
					pill.classList.add( 'active' );
					refreshCardUI( card );
				} );
			} );

			refreshCardUI( card );
		}

		function initAllCards() {
			document.querySelectorAll( '.product-card' ).forEach( function ( card ) {
				try {
					initCard( card );
				} catch ( err ) {
					if ( window.console ) {
						console.warn( 'Unice: could not initialize a product card', card, err );
					}
				}
			} );
		}

		// Delegated click handling covers cards added to the page later too
		// (AJAX pagination, quick view, etc.) with no extra setup needed.
		document.addEventListener( 'click', function ( e ) {
			var button = e.target.closest( '.unice-add-to-cart' );
			if ( button ) {
				e.preventDefault();
				ajaxAddToCart( button );
			}
		} );

		ready( initAllCards );
	} )();
	</script>
	<?php
endif;
