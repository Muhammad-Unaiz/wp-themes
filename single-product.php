<?php
/**
 * Dynamic Single Product Page — UNice Hair Theme
 * 
 * Fully dynamic WooCommerce single product template with:
 * - Real variation pills matching the loop card pattern
 * - AJAX add-to-cart with quantity support
 * - Dynamic gallery, reviews, related products
 * - Shared JS with the loop card template
 *
 * @package Unice_Hair
 */

get_header();
global $post;
$product = wc_get_product( $post->ID );

if ( ! $product ) {
	return;
}

$is_variable = $product->is_type( 'variable' );
$permalink    = $product->get_permalink();
$image_id     = $product->get_image_id();
$image_url    = $image_id ? wp_get_attachment_image_url( $image_id, 'full' ) : wc_placeholder_img_src( 'full' );
$gallery_ids  = $product->get_gallery_image_ids();
$all_images   = array_merge( array( $image_id ), $gallery_ids );
$all_images   = array_filter( $all_images ); // Remove empty

// Build variation data exactly like the loop card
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
			'attributes'   => $variation['attributes'],
			'price_html'   => $variation_product->get_price_html(),
			'in_stock'     => (bool) $variation['is_in_stock'],
		);
	}
}

// AJAX endpoints
$wc_ajax_add_to_cart_url   = admin_url( 'admin-ajax.php?action=unice_add_to_cart' );
$wc_ajax_add_to_cart_nonce = wp_create_nonce( 'unice_add_to_cart' );

// Reviews
$rating_count   = $product->get_rating_count();
$average_rating = $product->get_average_rating();
$review_count   = $product->get_review_count();

// Get rating counts for the review bars
$rating_counts = array( 5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0 );
if ( $rating_count > 0 ) {
	$counts = $product->get_rating_counts();
	foreach ( $counts as $star => $count ) {
		if ( isset( $rating_counts[ $star ] ) ) {
			$rating_counts[ $star ] = $count;
		}
	}
}

// Related products (You Might Also Like)
$related_products = wc_get_related_products( $product->get_id(), 4 );

// Q&A — stored as product meta or custom post type (example structure)
$qa_items = get_post_meta( $product->get_id(), '_unice_qa_items', true );
if ( empty( $qa_items ) ) {
	// Fallback demo data if no Q&A stored yet
	$qa_items = array();
}
?>
<style>
	del {
		font-size: 14px;
	}
	.accordion:not(.active) .section-content{
		display:none;
	}

	/* Review form */
	.review-form-section { margin: 20px 0; }
	.write-review-toggle { background: #111; color: #fff; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; font-size: 14px; }
	.review-form-wrap { margin-top: 15px; padding: 20px; border: 1px solid #eee; border-radius: 8px; background: #fafafa; }
	.comment-form-author, .comment-form-email, .comment-form-comment, .comment-form-rating { margin-bottom: 15px; }
	.comment-form-author label, .comment-form-email label, .comment-form-comment label, .comment-form-rating label { display: block; font-weight: 600; margin-bottom: 5px; font-size: 14px; }
	.comment-form-author input, .comment-form-email input, .comment-form-comment textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; box-sizing: border-box; }
	.submit-review-btn { background: #111; color: #fff; border: none; padding: 12px 24px; border-radius: 4px; cursor: pointer; font-size: 14px; }

	/* Star rating input */
	.star-rating-select { display: inline-flex; flex-direction: row-reverse; gap: 4px; }
	.star-rating-select input { display: none; }
	.star-rating-select label { cursor: pointer; font-size: 22px; color: #ffc107; }
	.star-rating-select label:hover,
	.star-rating-select label:hover ~ label { font-weight: 900; }

	/* Active filter tab */
	.review-filter { cursor: pointer; }
	.review-filter.active { background: #111 !important; color: #fff !important; border-color: #111 !important; }

	.single.single-product {
		background: #fffbf5;
	}
	header{
		background: #fff;
	}

	.single-product .content-area {
		padding-top: 20px;
	}

	bdi{
		font-size: 25px;
		color: #e7578c;
	}
	del bdi{
		font-size: 15px !important;
	}

	.rating-row {
		width: 35%;
		display: inline-flex;
		justify-content: space-between;
		gap: 19px;
		background: #ffffff;
		border: 1px solid #b8ff00ed;
		padding: 6px 11px;
		border-radius: 5px;
		box-shadow: 2px 4px 4px 0px #b8ff0047;
	}

	div#productPriceRow {
		width: 64%;
		display: inline-flex;
	}

	.product-short-desc {
		font-size: 12px;
		margin-bottom: 20px;
		/* color: #0007; */
	}

	.rating-row * {
		font-size: 14px;
		text-decoration: none;
	}

	.product-title {
		font-size: 20px;
	}

	.qty-section {
		max-width: max-content;
		display: inline-block;
	}

	.action-buttons {
		display: inline-flex;
		min-width: 74%;
		margin-left: 10px;
	}

	span.value {
		text-align: right;
	}

	.details-grid .value {
		text-align: right;
	}

	.accordion {
		background: #fff;
		padding: 20px;
		border: 1px solid #0001;
		margin: 50px 0px;
		border-radius: 10px;
	}

	span.pay-icon img {
		height: 20px;
	}
	.pay-icon {
		padding: 0;
	}
	.payment-icons {
		margin: 0 !important;
	}
	span.installment {
		font-size: 10px;
	}
	.payment-row {
		margin: 30px 0px;
	}
	.product-short-desc {
		margin-top: 20px;
	}
	.unice-add-to-cart {
		background: #e95088 !important;
	}
</style>
<div class="content-area" id="product-<?php echo esc_attr( $product->get_id()); ?>" 
	 data-product-id="<?php echo esc_attr( $product->get_id() ); ?>"
	 data-add-to-cart-ajax-url="<?php echo esc_url( $wc_ajax_add_to_cart_url ); ?>"
	 data-add-to-cart-nonce="<?php echo esc_attr( $wc_ajax_add_to_cart_nonce ); ?>">

	<!-- ========== BREADCRUMB ========== -->
	<div class="breadcrumb">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
		<span class="sep">|</span>
		<span class="current"><?php echo esc_html( $product->get_name() ); ?></span>
	</div>

	<!-- ========== PRODUCT MAIN ========== -->
	<div class="product-main">
		<!-- Gallery -->
		<div>
			<div class="gallery-section">
				<div class="thumbnails">
					<?php foreach ( $all_images as $index => $img_id ) : 
					$thumb_url = wp_get_attachment_image_url( $img_id, 'thumbnail' );
					$full_url  = wp_get_attachment_image_url( $img_id, 'full' );
					?>
					<div class="thumb <?php echo $index === 0 ? 'active' : ''; ?>" data-index="<?php echo esc_attr( $index ); ?>" data-full="<?php echo esc_url( $full_url ); ?>">
						<?php if ( $index === 0 && $product->is_on_sale() ) : ?>
						<span class="discount-badge">
							<?php
							$regular = (float) $product->get_regular_price();
							$sale    = (float) $product->get_sale_price();
							if ( $regular > 0 && ! $is_variable ) {
								echo '-' . round( ( ( $regular - $sale ) / $regular ) * 100 ) . '%';
							} else {
								echo 'Sale';
							}
							?>
						</span>
						<?php endif; ?>
						<img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php echo esc_attr( $product->get_name() ); ?>" loading="lazy">
					</div>
					<?php endforeach; ?>
				</div>
				<div class="main-image-wrapper">
					<span class="img-counter"><span id="currentImgIndex">1</span> / <?php echo count( $all_images ); ?></span>
					<button class="share-btn" type="button" aria-label="Share"><i class="fa-solid fa-share-nodes"></i></button>
					<button class="gallery-nav prev" id="prevImage" type="button" aria-label="Previous"><i class="fa-solid fa-chevron-left"></i></button>
					<button class="gallery-nav next" id="nextImage" type="button" aria-label="Next"><i class="fa-solid fa-chevron-right"></i></button>
					<img id="mainImage" class="main-image" src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $product->get_name() ); ?>">
				</div>
			</div>
		</div>

		<!-- Product Info -->
		<div class="product-info">
			<div class="product-title-row">
				<h1 class="product-title"><?php echo esc_html( $product->get_name() ); ?></h1>
				<button class="wishlist-btn" type="button" aria-label="<?php esc_attr_e( 'Add to wishlist', 'unice-hair' ); ?>"><i class="fa-regular fa-heart"></i></button>
			</div>
			<div class="price-row" id="productPriceRow">
				<?php echo wp_kses_post( $product->get_price_html() ); ?>
			</div>
			<div class="rating-row">
				<span class="stars">
					<?php echo wp_kses_post( str_repeat( '★', round( $average_rating ) ) . str_repeat( '☆', 5 - round( $average_rating ) ) ); ?>
				</span>
				<span class="review-count"><?php echo esc_html( $review_count ); ?> Reviews</span>
			</div>

			<?php if ( $product->get_short_description() ) : ?>
			<div class="product-short-desc">
				<?php echo wp_kses_post( wpautop( $product->get_short_description() ) ); ?>
			</div>
			<?php endif; ?>

			<!-- Payment Installments (static UI, dynamic amount) -->
			<div class="payment-row">
				<?php 
				$price = $product->get_price();
				if ( $price > 0 ) : 
				$installment = round( $price / 4, 2 );
				?>
				<span class="installment">4 interest-free payments of $<?php echo number_format( $installment, 2 ); ?></span>
				<?php endif; ?>
				<div class="payment-icons">
					<span class="pay-icon pay-afterpay"><img src="https://brazilianhair.co.za/wp-content/uploads/2026/08/affirm-1.png"></span>
					<span class="pay-icon pay-klarna"><img src="https://brazilianhair.co.za/wp-content/uploads/2026/08/klarna2-1.svg"></span>
					<span class="pay-icon pay-affirm"><img src="https://brazilianhair.co.za/wp-content/uploads/2026/08/afterpay2-1.svg"></span>
				</div>
				<span class="pay-info">?</span>
			</div>

			<?php 
			// Dynamic promo banners from product meta
			$coupon_text = get_post_meta( $product->get_id(), '_unice_coupon_banner', true );
			if ( ! empty( $coupon_text ) ) : 
			?>
			<div class="coupon-banner">
				<span><i class="fa-solid fa-gift gift-icon"></i><span class="coupon-text"><?php echo esc_html( $coupon_text ); ?></span></span>
				<span class="get-it">Get it</span>
			</div>
			<?php endif; ?>

			<?php 
			$promo_text = get_post_meta( $product->get_id(), '_unice_promo_accordion', true );
			if ( ! empty( $promo_text ) ) : 
			?>
			<div class="promo-accordion" onclick="togglePromo(this)">
				<span class="promo-text"><i class="fa-regular fa-gem diamond"></i> <?php echo esc_html( $promo_text ); ?></span>
				<i class="fa-solid fa-chevron-down chevron"></i>
			</div>
			<?php endif; ?>

			<!-- ========== DYNAMIC VARIATIONS ========== -->
			<?php if ( $is_variable && ! empty( $variation_attributes ) ) : ?>
			<div class="card-variations single-page-variations" data-variations="<?php echo esc_attr( wp_json_encode( $variations_payload ) ); ?>">
				<?php foreach ( $variation_attributes as $attribute_name => $options ) :
				$attr_key    = 'attribute_' . sanitize_title( $attribute_name );
				$is_taxonomy = taxonomy_exists( $attribute_name );
				$attr_label  = wc_attribute_label( $attribute_name );

				// Check for special badges stored in product meta
				$badge_meta = get_post_meta( $product->get_id(), '_unice_attr_badge_' . sanitize_title( $attribute_name ), true );
				?>
				<div class="option-section variation-attr-group" data-attribute="<?php echo esc_attr( $attr_key ); ?>">
					<div class="option-label">
						<?php echo esc_html( $attr_label ); ?> <span class="required">*</span>
						<?php if ( ! empty( $badge_meta['guide'] ) ) : ?>
						<span class="length-guide"><?php echo esc_html( $badge_meta['guide'] ); ?></span>
						<?php endif; ?>
					</div>
					<div class="option-buttons variation-pill-row">
						<?php foreach ( $options as $option_value ) :
						$label = $option_value;
						if ( $is_taxonomy ) {
							$term = get_term_by( 'slug', $option_value, $attribute_name );
							if ( $term && ! is_wp_error( $term ) ) {
								$label = $term->name;
							}
						}

						// Check for per-option badges
						$option_badge = '';
						if ( ! empty( $badge_meta['badges'][ $option_value ] ) ) {
							$option_badge = $badge_meta['badges'][ $option_value ];
						}
						?>
						<button type="button" 
								class="option-btn variation-pill <?php echo ! empty( $option_badge ) ? 'has-badge' : ''; ?>" 
								data-attribute="<?php echo esc_attr( $attr_key ); ?>" 
								data-value="<?php echo esc_attr( $option_value ); ?>">
							<?php if ( ! empty( $option_badge ) ) : ?>
							<span class="badge"><?php echo esc_html( $option_badge ); ?></span>
							<?php endif; ?>
							<?php echo esc_html( $label ); ?>
						</button>
						<?php endforeach; ?>
					</div>
				</div>
				<?php endforeach; ?>
			</div>

			<!-- Quantity -->
			<div class="qty-section">
				<div class="qty-label">Qty</div>
				<div class="qty-control">
					<button type="button" id="qtyMinus" aria-label="Decrease quantity">-</button>
					<input type="text" id="qtyInput" value="1" readonly inputmode="numeric">
					<button type="button" id="qtyPlus" aria-label="Increase quantity">+</button>
				</div>
			</div>

			<?php // if ( $product->get_description() ) : ?>
			<!-- 			<div class="info-line">
	<i class="fa-solid fa-circle-info"></i>
	<span><?php // echo esc_html( wp_trim_words( strip_tags( $product->get_description() ), 20, '…' ) ); ?></span>
   </div> -->
			<?php // endif; ?>

			<!-- Action Buttons -->
			<div class="action-buttons">
				<button type="button"
						class="button add-bag-btn unice-add-to-cart <?php echo $is_variable ? 'variation-quick-add' : ''; ?>"
						data-product_id="<?php echo esc_attr( $product->get_id() ); ?>"
						data-variation_id=""
						<?php echo $is_variable ? 'disabled' : ''; ?>>
					<?php echo $is_variable ? esc_html__( 'Select Options', 'unice-hair' ) : esc_html__( 'Add to bag', 'unice-hair' ); ?>
				</button>
				<button type="button" class="button buy-now-btn-top" id="buyNowBtn">
					<?php esc_html_e( 'Buy now', 'unice-hair' ); ?>
				</button>
			</div>

			<!-- 			<div class="afterpay-row">
	<div class="afterpay-badge"><span class="logo">Afterpay</span></div>
	<div class="paypal-btn"><i class="fa-brands fa-paypal"></i> Pay<span style="font-weight:400;">Pal</span></div>
   </div> -->

			<!-- Trust Badges (can be made dynamic via theme customizer) -->
			<!-- 			<div class="trust-badges">
	<div class="trust-item"><i class="fa-solid fa-truck-fast"></i> Worry Free Delivery</div>
	<div class="trust-item"><i class="fa-solid fa-shield-halved"></i> Seel <span class="seel">Protection</span></div>
	<div class="trust-item"><i class="fa-solid fa-rotate-left"></i> 30 Days Free Return</div>
	<div class="trust-item"><i class="fa-solid fa-gem"></i> 100% Human Hair</div>
   </div> -->

			<!-- ========== PRODUCT DETAILS ========== -->
			<div class="accordion active">

				<div class="section-title">
					<h2>Product Details</h2>
					<i class="fa-solid fa-minus toggle-icon"></i>
				</div>

				<div class="section-content">

					<div class="details-grid">

						<?php
						$attributes = $product->get_attributes();
						$count = 0;

						foreach ( $attributes as $attribute ) :

						$label = wc_attribute_label( $attribute->get_name() );

						if ( $attribute->is_taxonomy() ) {
							$values = wc_get_product_terms(
								$product->get_id(),
								$attribute->get_name(),
								array( 'fields' => 'names' )
							);
						} else {
							$values = $attribute->get_options();
						}

						$hidden = ($count >= 4) ? 'extra-detail' : '';
						?>

						<div class="detail-item <?php echo $hidden; ?>">
							<span class="label"><?php echo esc_html($label); ?></span>
							<span class="value"><?php echo esc_html(implode(', ', $values)); ?></span>
						</div>

						<?php
						$count++;
						endforeach;
						?>

						<?php

						$extra = array(
							'Items Per Package' => '1 Piece Only',
							'Service Life'      => '12+ Months',
						);

						foreach($extra as $label=>$value):

						$hidden = ($count >= 4) ? 'extra-detail' : '';

						?>

						<div class="detail-item <?php echo $hidden; ?>">
							<span class="label"><?php echo esc_html($label); ?></span>
							<span class="value"><?php echo esc_html($value); ?></span>
						</div>

						<?php
						$count++;
						endforeach;
						?>

					</div>

					<?php if($count > 4): ?>
					<button class="view-more">View More</button>
					<?php endif; ?>

				</div>

			</div>

			<?php if($product->get_description()): ?>

			<div class="accordion active">

				<div class="section-title">
					<h2>Description</h2>
					<i class="fa-solid fa-plus toggle-icon"></i>
				</div>

				<div class="section-content">

					<?php echo wpautop($product->get_description()); ?>

				</div>

			</div>

			<?php endif; ?>

			<?php else : ?>
			<!-- Simple Product: no variations, just qty + add to cart -->
			<div class="qty-section">
				<div class="qty-label">Qty</div>
				<div class="qty-control">
					<button type="button" id="qtyMinus" aria-label="Decrease quantity">-</button>
					<input type="text" id="qtyInput" value="1" readonly inputmode="numeric">
					<button type="button" id="qtyPlus" aria-label="Increase quantity">+</button>
				</div>
			</div>

			<?php if ( $product->get_description() ) : ?>
			<div class="info-line">
				<i class="fa-solid fa-circle-info"></i>
				<span><?php echo esc_html( wp_trim_words( strip_tags( $product->get_description() ), 20, '…' ) ); ?></span>
			</div>
			<?php endif; ?>

			<div class="action-buttons">
				<button type="button"
						class="button add-bag-btn unice-add-to-cart"
						data-product_id="<?php echo esc_attr( $product->get_id() ); ?>"
						data-variation_id="0">
					<?php esc_html_e( 'Add to bag', 'unice-hair' ); ?>
				</button>
				<button type="button" class="button buy-now-btn-top" id="buyNowBtn">
					<?php esc_html_e( 'Buy now', 'unice-hair' ); ?>
				</button>
			</div>

			<div class="afterpay-row">
				<div class="afterpay-badge"><span class="logo">Afterpay</span></div>
				<div class="paypal-btn"><i class="fa-brands fa-paypal"></i> Pay<span style="font-weight:400;">Pal</span></div>
			</div>

			<div class="trust-badges">
				<div class="trust-item"><i class="fa-solid fa-truck-fast"></i> Worry Free Delivery</div>
				<div class="trust-item"><i class="fa-solid fa-shield-halved"></i> Seel <span class="seel">Protection</span></div>
				<div class="trust-item"><i class="fa-solid fa-rotate-left"></i> 30 Days Free Return</div>
				<div class="trust-item"><i class="fa-solid fa-gem"></i> 100% Human Hair</div>
			</div>
			<?php endif; ?>
		</div>
	</div>

	<!-- ========== WHY YOU'LL LOVE IT ========== -->
	<?php 
	$love_features = get_post_meta( $product->get_id(), '_unice_love_features', true );
	if ( ! empty( $love_features ) && is_array( $love_features ) ) : 
	?>
	<div class="section">
		<h2 class="section-title">Why You'll Love It <i class="fa-solid fa-chevron-down toggle-icon"></i></h2>
		<ul class="love-list">
			<?php foreach ( $love_features as $feature ) : ?>
			<li>
				<i class="fa-solid fa-check"></i>
				<div><strong><?php echo esc_html( $feature['title'] ); ?></strong> -- <?php echo esc_html( $feature['desc'] ); ?></div>
			</li>
			<?php endforeach; ?>
		</ul>
	</div>
	<?php endif; ?>

	<!-- ========== REVIEWS ========== -->
	<div class="section">
		<h2 class="section-title">Reviews <i class="fa-solid fa-chevron-down toggle-icon"></i></h2>
		<!-- ========== WRITE A REVIEW ========== -->
		<?php if ( comments_open( $product->get_id() ) ) : ?>
		<div class="review-form-section">
			<?php

			if ( $product ) {
				wc_get_template( 'single-product-reviews.php' );
			}
			echo do_shortcode('[cusrev_all_reviews]'); ?>
		</div>
		<?php else : ?>
		<p class="no-reviews"><?php esc_html_e( 'Reviews are closed for this product.', 'unice-hair' ); ?></p>
		<?php endif; ?>
	</div>

	<!-- ========== Q&A ========== -->
	<?php if ( ! empty( $qa_items ) && is_array( $qa_items ) ) : ?>
	<div class="section">
		<h2 class="section-title">Q&amp;A <i class="fa-solid fa-chevron-down toggle-icon"></i></h2>
		<div class="qa-search">
			<input type="text" placeholder="Have a question? Search for answers">
			<button type="button">Search</button>
		</div>
		<?php foreach ( $qa_items as $qa ) : ?>
		<div class="qa-item">
			<div class="qa-question">Q: <?php echo esc_html( $qa['question'] ); ?></div>
			<div class="qa-answer">A: <?php echo esc_html( $qa['answer'] ); ?></div>
			<div class="qa-meta"><span class="seller"><?php echo esc_html( $qa['answered_by'] ?? 'UNice Official' ); ?></span> &middot; Answered on <?php echo esc_html( $qa['date'] ); ?></div>
		</div>
		<?php endforeach; ?>
		<div class="ask-question">
			<i class="fa-regular fa-pen-to-square"></i> <a href="#">Ask a question</a> or <a href="#">See all Q&amp;A</a>
		</div>
	</div>
	<?php endif; ?>

	<!-- ========== SELLER GUARANTEES ========== -->
	<div class="section">
		<h2 class="section-title">Seller Guarantees <i class="fa-solid fa-chevron-down toggle-icon"></i></h2>
		<div class="guarantees-grid">
			<div class="guarantee-card">
				<div class="icon"><i class="fa-solid fa-truck-fast"></i></div>
				<h4>Fast Free Shipping | 72-Hr Delivery</h4>
				<ul>
					<li>US orders 2-5 business days from US warehouses</li>
					<li>International orders 5-7 business days from China</li>
					<li>Express options available in select regions</li>
				</ul>
			</div>
			<div class="guarantee-card">
				<div class="icon"><i class="fa-solid fa-rotate-left"></i></div>
				<h4>30-Day Free Return Guarantee</h4>
				<ul>
					<li>Not satisfied? Enjoy your 30-Day Risk-Free Trial</li>
					<li>100% Full Refund or Exchange within 30 days</li>
					<li>FREE Return Shipping Label provided</li>
				</ul>
			</div>
			<div class="guarantee-card">
				<div class="icon"><i class="fa-solid fa-gem"></i></div>
				<h4>100% Premium Human Hair Guarantee</h4>
				<ul>
					<li>Guaranteed 12A Grade Virgin Hair</li>
					<li>Durable 6-24 Months, Safe To Dye, Perm & Style</li>
					<li>Master Quality Tested, Soft, Natural, And Ready To Wear</li>
				</ul>
			</div>
			<div class="guarantee-card">
				<div class="icon"><i class="fa-solid fa-credit-card"></i></div>
				<h4>Secure & Flexible Payment Options</h4>
				<div class="payment-methods">
					<span class="pm-icon pm-visa">VISA</span>
					<span class="pm-icon pm-mc">MC</span>
					<span class="pm-icon pm-amex">AMEX</span>
					<span class="pm-icon pm-discover">DISC</span>
					<span class="pm-icon pm-klarna">Klarna</span>
					<span class="pm-icon pm-apple">Apple</span>
					<span class="pm-icon pm-afterpay">Afterpay</span>
					<span class="pm-icon pm-paypal">PayPal</span>
					<span class="pm-icon pm-affirm">affirm</span>
					<span class="pm-icon pm-zip">ZIP</span>
					<span class="pm-icon pm-sezzle">Sezzle</span>
				</div>
			</div>
		</div>
	</div>

	<!-- ========== TUTORIAL ========== -->
	<?php
	$tutorials = get_post_meta( $product->get_id(), '_unice_tutorials', true );
	if ( ! empty( $tutorials ) && is_array( $tutorials ) ) : 
	?>
	<div class="section">
		<div class="tutorial-section">
			<div class="tutorial-header">
				<h2 class="section-title" style="margin:0;">Tutorial</h2>
				<div class="tutorial-nav">
					<button type="button" aria-label="Previous"><i class="fa-solid fa-chevron-left"></i></button>
					<button type="button" aria-label="Next"><i class="fa-solid fa-chevron-right"></i></button>
				</div>
			</div>
			<div class="tutorial-grid">
				<?php foreach ( $tutorials as $tutorial ) : ?>
				<div class="tutorial-card">
					<img src="<?php echo esc_url( $tutorial['thumb'] ); ?>" alt="" loading="lazy">
					<div class="play-icon"><i class="fa-solid fa-play"></i></div>
					<div class="likes"><i class="fa-solid fa-heart"></i> <?php echo intval( $tutorial['likes'] ); ?> Likes</div>
					<div class="overlay">
						<h4><?php echo esc_html( $tutorial['title'] ); ?></h4>
						<p><?php echo esc_html( $tutorial['subtitle'] ); ?></p>
					</div>
				</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
	<?php endif; ?>

	<!-- ========== YOU MIGHT ALSO LIKE (Related Products) ========== -->
	<?php if ( ! empty( $related_products ) ) : ?>
	<div class="section">
		<div class="ymal-header">
			<h2 class="section-title" style="margin:0;">You Might Also Like</h2>
			<div class="ymal-nav">
				<button type="button" aria-label="Previous"><i class="fa-solid fa-chevron-left"></i></button>
				<button type="button" aria-label="Next"><i class="fa-solid fa-chevron-right"></i></button>
			</div>
		</div>
		<div class="ymal-grid">
			<?php 
			foreach ( $related_products as $related_id ) :
			$related = wc_get_product( $related_id );
			if ( ! $related ) continue;

			$rel_image_id  = $related->get_image_id();
			$rel_image_url = $rel_image_id ? wp_get_attachment_image_url( $rel_image_id, 'medium' ) : wc_placeholder_img_src( 'medium' );
			$rel_rating    = $related->get_average_rating();
			$rel_reviews   = $related->get_review_count();
			?>
			<div class="ymal-card">
				<div class="img-wrap">
					<a href="<?php echo esc_url( $related->get_permalink() ); ?>">
						<img src="<?php echo esc_url( $rel_image_url ); ?>" alt="<?php echo esc_attr( $related->get_name() ); ?>" loading="lazy">
					</a>
					<?php if ( $related->is_on_sale() ) : ?>
					<span class="discount-tag">
						<?php
						$reg = (float) $related->get_regular_price();
						$sal = (float) $related->get_sale_price();
						if ( $reg > 0 ) {
							echo '-' . round( ( ( $reg - $sal ) / $reg ) * 100 ) . '%';
						} else {
							echo 'Sale';
						}
						?>
					</span>
					<?php endif; ?>
					<button class="heart-btn" type="button" aria-label="Add to wishlist"><i class="fa-regular fa-heart"></i></button>
					<button type="button" 
							class="quick-add unice-add-to-cart" 
							data-product_id="<?php echo esc_attr( $related->get_id() ); ?>"
							data-variation_id="0">
						Quick Add
					</button>
				</div>
				<h4><a href="<?php echo esc_url( $related->get_permalink() ); ?>" style="color:inherit;text-decoration:none;"><?php echo esc_html( $related->get_name() ); ?></a></h4>
				<div class="ymal-price"><?php echo wp_kses_post( $related->get_price_html() ); ?></div>
				<div class="ymal-rating">
					<span class="stars"><?php echo wp_kses_post( str_repeat( '★', round( $rel_rating ) ) . str_repeat( '☆', 5 - round( $rel_rating ) ) ); ?></span>
					<span class="count">(<?php echo esc_html( $rel_reviews ); ?>)</span>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
	</div>
	<?php endif; ?>

	<!-- ========== STICKY BOTTOM BAR ========== -->
	<div class="sticky-bar" id="stickyBar">
		<div class="sticky-info">
			<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $product->get_name() ); ?>" loading="lazy">
			<div>
				<div class="sticky-title"><?php echo esc_html( wp_trim_words( $product->get_name(), 6, '…' ) ); ?></div>
				<div class="sticky-price" id="stickyPrice">
					<?php echo wp_kses_post( $product->get_price_html()); ?>
				</div>
			</div>
		</div>
		<div class="sticky-actions">
			<button type="button"
					class="button add-btn unice-add-to-cart <?php echo $is_variable ? 'variation-quick-add' : ''; ?>"
					data-product_id="<?php echo esc_attr( $product->get_id() ); ?>"
					data-variation_id=""
					<?php echo $is_variable ? 'disabled' : ''; ?>>
				<?php echo $is_variable ? esc_html__( 'Select Options', 'unice-hair' ) : esc_html__( 'Add to bag', 'unice-hair' ); ?>
			</button>
			<button type="button" class="button buy-btn" id="stickyBuyNow">
				<?php esc_html_e( 'Buy now', 'unice-hair' ); ?>
			</button>
		</div>
	</div>

</div><!-- /.content-area -->

<?php
/**
 * Shared JavaScript — works for BOTH single product page AND loop cards.
 * 
 * This replaces the inline script from the loop card template.
 * Place this in your theme's main.js OR keep inline (as shown here) 
 * but use a global flag to prevent double-init.
 */
?>
<script>
	(function() {
		if (window.__uniceSingleProductInit) return;
		window.__uniceSingleProductInit = true;

		function ready(fn) {
			if (document.readyState !== 'loading') fn();
			else document.addEventListener('DOMContentLoaded', fn);
		}

		/* ===================== CART DRAWER ===================== */
		function openCartDrawer() {
			var drawer = document.getElementById('cartDrawer') || document.querySelector('.cart-drawer');
			var overlay = document.getElementById('cartOverlay') || document.querySelector('.cart-overlay, .mobile-overlay');
			if (drawer) {
				drawer.classList.add('open');
				if (overlay) overlay.classList.add('open');
				document.body.style.overflow = 'hidden';
				return;
			}
			document.dispatchEvent(new CustomEvent('unice_open_cart_drawer'));
		}

		function applyFragments(fragments) {
			if (!fragments) return;
			Object.keys(fragments).forEach(function(selector) {
				try {
					document.querySelectorAll(selector).forEach(function(el) {
						el.outerHTML = fragments[selector];
					});
				} catch (e) { /* ignore invalid selector */ }
			});
			initAllCards();
		}

		/* ===================== AJAX ADD TO CART ===================== */
		function ajaxAddToCart(button) {
			var card = button.closest('.product-card') || button.closest('.content-area');
			var ajaxUrl = card ? (card.getAttribute('data-add-to-cart-ajax-url') || '<?php echo esc_js( $wc_ajax_add_to_cart_url ); ?>') : '<?php echo esc_js( $wc_ajax_add_to_cart_url ); ?>';
			var nonce = card ? (card.getAttribute('data-add-to-cart-nonce') || '<?php echo esc_js( $wc_ajax_add_to_cart_nonce ); ?>') : '<?php echo esc_js( $wc_ajax_add_to_cart_nonce ); ?>';
			var productId = button.getAttribute('data-product_id');
			var variationId = button.getAttribute('data-variation_id') || '0';

			// Get quantity from single product page input
			var qtyInput = document.getElementById('qtyInput');
			var quantity = qtyInput ? parseInt(qtyInput.value) || 1 : 1;

			if (!ajaxUrl || !productId || button.disabled) return;

			var formData = new FormData();
			formData.append('product_id', productId);
			formData.append('quantity', quantity);
			formData.append('variation_id', variationId && variationId !== '0' ? variationId : '0');
			if (nonce) formData.append('nonce', nonce);

			if (variationId && variationId !== '0') {
				var wrap = card.querySelector('.card-variations');
				if (wrap) {
					wrap.querySelectorAll('.variation-attr-group').forEach(function(group) {
						var active = group.querySelector('.variation-pill.active');
						if (active) {
							formData.append(group.getAttribute('data-attribute'), active.getAttribute('data-value'));
						}
					});
				}
			}

			var originalText = button.textContent.trim();
			button.classList.add('loading');
			button.textContent = 'Adding…';

			fetch(ajaxUrl, { method: 'POST', credentials: 'same-origin', body: formData })
				.then(function(r) { return r.json(); })
				.then(function(data) {
				button.classList.remove('loading');
				if (data && !data.error) {
					button.classList.add('added');
					button.textContent = '✓ Added';
					setTimeout(function() {
						button.classList.remove('added');
						button.textContent = originalText;
					}, 2000);

					applyFragments(data.fragments);

					if (window.jQuery) {
						window.jQuery(document.body).trigger('added_to_cart', [data.fragments, data.cart_hash, window.jQuery(button)]);
					}

					openCartDrawer();
				} else {
					button.textContent = originalText;
					if (data && data.error && data.product_url) {
						window.location.href = data.product_url;
					}
				}
			})
				.catch(function() {
				button.classList.remove('loading');
				button.textContent = originalText;
			});
		}

		/* ===================== VARIATION LOGIC (Shared) ===================== */
		function refreshCardUI(card) {
			var wrap = card.querySelector('.card-variations');
			if (!wrap) return;

			var button = card.querySelector('.variation-quick-add') || card.querySelector('.unice-add-to-cart');
			var priceEl = card.querySelector('.product-price') || card.querySelector('.price-row') || document.getElementById('productPriceRow');
			var stickyPriceEl = document.getElementById('stickyPrice');
			var variations = [];

			try {
				variations = JSON.parse(wrap.getAttribute('data-variations') || '[]');
			} catch (e) { variations = []; }

			var selected = {};
			wrap.querySelectorAll('.variation-attr-group').forEach(function(group) {
				var active = group.querySelector('.variation-pill.active');
				var attrKey = group.getAttribute('data-attribute');
				if (active) selected[attrKey] = active.getAttribute('data-value');
			});

			var groupCount = wrap.querySelectorAll('.variation-attr-group').length;
			var match = null;
			if (Object.keys(selected).length === groupCount) {
				match = variations.find(function(v) {
					return Object.keys(selected).every(function(key) {
						var val = v.attributes[key];
						return !val || val === selected[key];
					});
				}) || null;
			}

			if (button) {
				button.classList.remove('out-of-stock', 'added');
				if (!match) {
					button.disabled = true;
					button.textContent = 'Select Options';
					button.setAttribute('data-variation_id', '');
				} else {
					button.setAttribute('data-variation_id', match.variation_id);
					if (priceEl && match.price_html) priceEl.innerHTML = match.price_html;
					if (stickyPriceEl && match.price_html) stickyPriceEl.innerHTML = match.price_html;
					if (match.in_stock) {
						button.disabled = false;
						button.textContent = 'Add to bag';
					} else {
						button.disabled = true;
						button.classList.add('out-of-stock');
						button.textContent = 'Out of Stock';
					}
				}
			}
		}

		function initCard(card) {
			if (card.getAttribute('data-unice-init') === '1') return;
			card.setAttribute('data-unice-init', '1');

			var wrap = card.querySelector('.card-variations');
			if (!wrap) return;

			var variations = [];
			try {
				variations = JSON.parse(wrap.getAttribute('data-variations') || '[]');
			} catch (e) { variations = []; }

			// Pre-select first in-stock variation
			var firstInStock = variations.find(function(v) { return v.in_stock; });
			if (firstInStock) {
				Object.keys(firstInStock.attributes).forEach(function(attrKey) {
					var value = firstInStock.attributes[attrKey];
					if (!value) return;
					wrap.querySelectorAll('.variation-pill').forEach(function(pill) {
						if (pill.getAttribute('data-attribute') === attrKey && pill.getAttribute('data-value') === value) {
							pill.classList.add('active');
						}
					});
				});
			}

			wrap.querySelectorAll('.variation-pill').forEach(function(pill) {
				pill.addEventListener('click', function() {
					var group = pill.closest('.variation-attr-group');
					group.querySelectorAll('.variation-pill').forEach(function(p) { p.classList.remove('active'); });
					pill.classList.add('active');
					refreshCardUI(card);
				});
			});

			refreshCardUI(card);
		}

		function initAllCards() {
			document.querySelectorAll('.product-card, .content-area').forEach(function(card) {
				try { initCard(card); } catch (err) {
					if (window.console) console.warn('Unice: init error', card, err);
				}
			});
		}

		/* ===================== GALLERY NAVIGATION ===================== */
		function initGallery() {
			var mainImg = document.getElementById('mainImage');
			var thumbs = document.querySelectorAll('.thumb');
			var counter = document.getElementById('currentImgIndex');
			var currentIndex = 0;
			var images = [];

			thumbs.forEach(function(t, i) {
				images.push(t.getAttribute('data-full'));
				t.addEventListener('click', function() {
					currentIndex = i;
					updateGallery();
				});
			});

			function updateGallery() {
				if (mainImg && images[currentIndex]) mainImg.src = images[currentIndex];
				thumbs.forEach(function(t, i) { t.classList.toggle('active', i === currentIndex); });
				if (counter) counter.textContent = currentIndex + 1;
			}

			var prevBtn = document.getElementById('prevImage');
			var nextBtn = document.getElementById('nextImage');

			if (prevBtn) {
				prevBtn.addEventListener('click', function() {
					currentIndex = (currentIndex - 1 + images.length) % images.length;
					updateGallery();
				});
			}
			if (nextBtn) {
				nextBtn.addEventListener('click', function() {
					currentIndex = (currentIndex + 1) % images.length;
					updateGallery();
				});
			}
		}

		/* ===================== QUANTITY CONTROLS ===================== */
		function initQuantity() {
			var input = document.getElementById('qtyInput');
			var minus = document.getElementById('qtyMinus');
			var plus = document.getElementById('qtyPlus');
			if (!input) return;

			if (minus) {
				minus.addEventListener('click', function() {
					var val = parseInt(input.value) || 1;
					if (val > 1) input.value = val - 1;
				});
			}
			if (plus) {
				plus.addEventListener('click', function() {
					var val = parseInt(input.value) || 1;
					input.value = val + 1;
				});
			}
		}

		/* ===================== STICKY BAR ===================== */
		function initStickyBar() {
			var sticky = document.getElementById('stickyBar');
			if (!sticky) return;
			var triggerPoint = 600;
			window.addEventListener('scroll', function() {
				if (window.scrollY > triggerPoint) sticky.classList.add('visible');
				else sticky.classList.remove('visible');
			});
		}

		/* ===================== PROMO ACCORDION ===================== */
		window.togglePromo = function(el) {
			var chevron = el.querySelector('.chevron');
			if (chevron) {
				var isOpen = chevron.style.transform === 'rotate(180deg)';
				chevron.style.transform = isOpen ? 'rotate(0deg)' : 'rotate(180deg)';
			}
			var content = el.nextElementSibling;
			if (content && content.classList.contains('promo-content')) {
				content.style.display = isOpen ? 'none' : 'block';
			}
		};

		/* ===================== BUY NOW ===================== */
		function initBuyNow() {
			var buyBtns = document.querySelectorAll('#buyNowBtn, #stickyBuyNow');
			buyBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					var addBtn = document.querySelector('.unice-add-to-cart');
					if (addBtn && !addBtn.disabled) {
						ajaxAddToCart(addBtn);
						setTimeout(function() {
							window.location.href = '<?php echo esc_js( function_exists('wc_get_checkout_url') ? wc_get_checkout_url() : '/checkout/' ); ?>';
						}, 800);
					}
				});
			});
		}

		/* ===================== DELEGATED CLICKS ===================== */
		document.addEventListener('click', function(e) {
			var button = e.target.closest('.unice-add-to-cart');
			if (button) {
				e.preventDefault();
				ajaxAddToCart(button);
			}
		});

		/* ===================== REVIEW FILTERS ===================== */
		function initReviewFilters() {
			var filters = document.querySelectorAll('.review-filter');
			var cards   = document.querySelectorAll('.review-card');

			filters.forEach(function(btn) {
				btn.addEventListener('click', function() {
					filters.forEach(function(b) { b.classList.remove('active'); });
					btn.classList.add('active');

					var filter = btn.getAttribute('data-filter');

					cards.forEach(function(card) {
						var show = false;
						if (filter === 'all') {
							show = true;
						} else if (filter === 'photos') {
							show = card.getAttribute('data-photos') === '1';
						} else if (filter === 'videos') {
							show = card.getAttribute('data-videos') === '1';
						} else {
							show = card.getAttribute('data-rating') === filter;
						}
						card.style.display = show ? 'block' : 'none';
					});
				});
			});
		}

		/* ===================== REVIEW FORM TOGGLE ===================== */
		function initReviewFormToggle() {
			var toggle = document.getElementById('writeReviewToggle');
			var wrap   = document.getElementById('reviewFormWrap');
			if (!toggle || !wrap) return;

			toggle.addEventListener('click', function() {
				var hidden = wrap.style.display === 'none';
				wrap.style.display = hidden ? 'block' : 'none';
				toggle.innerHTML = hidden
					? '<i class="fa-solid fa-times"></i> <?php echo esc_js( __( 'Cancel Review', 'unice-hair' ) ); ?>'
				: '<i class="fa-solid fa-pen"></i> <?php echo esc_js( __( 'Write a Review', 'unice-hair' ) ); ?>';
			});
		}

		/* ===================== STAR RATING INPUT ===================== */
		function initStarRatingInput() {
			document.querySelectorAll('.star-rating-select').forEach(function(container) {
				var labels = container.querySelectorAll('label');
				var inputs = container.querySelectorAll('input');

				function updateStars() {
					var checkedIdx = -1;
					inputs.forEach(function(inp, idx) { if (inp.checked) checkedIdx = idx; });
					labels.forEach(function(lbl, idx) {
						var icon = lbl.querySelector('i');
						if (checkedIdx !== -1 && idx <= checkedIdx) {
							icon.classList.remove('fa-regular');
							icon.classList.add('fa-solid');
						} else {
							icon.classList.remove('fa-solid');
							icon.classList.add('fa-regular');
						}
					});
				}

				labels.forEach(function(lbl, idx) {
					lbl.addEventListener('mouseenter', function() {
						labels.forEach(function(l, i) {
							var icon = l.querySelector('i');
							if (i <= idx) {
								icon.classList.remove('fa-regular');
								icon.classList.add('fa-solid');
							} else {
								icon.classList.remove('fa-solid');
								icon.classList.add('fa-regular');
							}
						});
					});
					lbl.addEventListener('click', function() {
						inputs[idx].checked = true;
						updateStars();
					});
				});

				container.addEventListener('mouseleave', updateStars);
				updateStars();
			});
		}

		/* ===================== INIT ===================== */
		ready(function() {
			initAllCards();
			initGallery();
			initQuantity();
			initStickyBar();
			initBuyNow();
			initReviewFilters();
			initReviewFormToggle();
			initStarRatingInput();
		});
	})();

	// Accordion

	document.querySelectorAll(".section-title").forEach(function(title){

		title.addEventListener("click",function(){

			const section=this.parentElement;

			section.classList.toggle("active");

			const icon=this.querySelector(".toggle-icon");

			if(section.classList.contains("active")){
				icon.classList.remove("fa-plus");
				icon.classList.add("fa-minus");
			}else{
				icon.classList.remove("fa-minus");
				icon.classList.add("fa-plus");
			}

		});

	});


	// View More

	document.querySelectorAll(".view-more").forEach(function(btn){

		btn.addEventListener("click",function(e){

			e.stopPropagation();

			const section=this.closest(".section");

			const hidden=section.querySelectorAll(".extra-detail");

			hidden.forEach(function(item){
				item.classList.toggle("show");
			});

			this.textContent=this.textContent=="View More"
				? "View Less"
			: "View More";

		});

	});
</script>

<?php get_footer(); ?>