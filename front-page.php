<?php
/**
 * The homepage template for the Unice Hair theme.
 *
 * @package Unice_Hair
 */

get_header();

$hero_bg_fallbacks = array(
	get_template_directory_uri() . '/images/dfec2eb585c9281a6181bd3693411d28.avif',
	get_template_directory_uri() . '/images/fe3c2eaa0a80113b84a1968ff7dc535b.avif',
);
$hero_gradients = array(
	'linear-gradient(135deg, #1a0a2e 0%, #2d1854 50%, #1a0a2e 100%)',
	'linear-gradient(135deg, #0d2818 0%, #1a4d2e 50%, #0d2818 100%)',
);
?>

<style>
	/* ════════════════════════════════════════
	BASE
	════════════════════════════════════════ */
	.home-main { background: #fffbf5; }

	/* ════════════════════════════════════════
	HERO
	════════════════════════════════════════ */
	.hero {
		position: relative;
		width: 100%;
		overflow: hidden;
		background: #1a0a2e;
	}
	.hero-slides { position: relative; width: 100%; }
	.hero-slide {
		position: absolute; inset: 0;
		opacity: 0; transition: opacity .6s ease;
		display: flex; align-items: center; justify-content: center;
	}
	.hero-slide.active { opacity: 1; z-index: 2; }
	.hero-slide img {
		position: absolute; inset: 0; width: 100%; height: 100%;
		object-fit: cover; opacity: .9;
	}
	.hero-content {
		position: relative; z-index: 3;
		text-align: center; max-width: 700px; padding: 40px 24px;
		color: #fff;
	}
	.hero-badge {
		display: inline-block;
		background: #e91e8c; color: #fff;
		font-size: 12px; font-weight: 700;
		text-transform: uppercase; letter-spacing: 1px;
		padding: 6px 16px; border-radius: 20px;
		margin-bottom: 20px;
	}
	.hero-content h1 {
		font-size: 48px; font-weight: 700;
		margin: 0 0 16px; line-height: 1.1;
		text-transform: capitalize;
	}
	.hero-content p {
		font-size: 16px; color: rgba(255,255,255,.85);
		margin: 0 0 28px; line-height: 1.6;
	}
	.btn-primary {
		display: inline-flex; align-items: center; gap: 8px;
		background: #e91e8c; color: #fff;
		font-size: 14px; font-weight: 600;
		padding: 14px 32px; border-radius: 8px;
		text-decoration: none; transition: all .2s;
		border: none; cursor: pointer;
	}
	.btn-primary:hover { background: #c2185b; transform: translateY(-2px); }

	.hero-dots {
		position: absolute; bottom: 24px; left: 50%;
		transform: translateX(-50%); z-index: 4;
		display: flex; gap: 10px;
	}
	.hero-dots .dot {
		width: 10px; height: 10px; border-radius: 50%;
		background: rgba(255,255,255,.4); border: none;
		cursor: pointer; transition: all .2s;
	}
	.hero-dots .dot.active { background: #fff; width: 28px; border-radius: 5px; }

	.hero-prev, .hero-next {
		position: absolute; top: 50%; transform: translateY(-50%);
		z-index: 4; width: 44px; height: 44px;
		border-radius: 50%; background: rgba(255,255,255,.15);
		backdrop-filter: blur(4px); border: 1px solid rgba(255,255,255,.2);
		color: #fff; font-size: 16px; cursor: pointer;
		display: flex; align-items: center; justify-content: center;
		transition: all .2s;
	}
	.hero-prev:hover, .hero-next:hover { background: rgba(255,255,255,.3); }
	.hero-prev { left: 24px; }
	.hero-next { right: 24px; }
	@media (max-width: 768px) {
		.hero { min-height: 420px; }
		.hero-slides { min-height: 420px; }
		.hero-content h1 { font-size: 32px; }
		.hero-prev, .hero-next { display: none; }
	}

	/* ════════════════════════════════════════
	TRUST STRIP
	════════════════════════════════════════ */
	.trust-strip {
		background: #faf7f2; border-bottom: 1px solid #f0f0f0;
		padding: 20px 0;
	}
	.trust-inner {
		max-width: 1440px; margin: 0 auto; padding: 0 40px;
		display: flex; justify-content: space-between; align-items: center;
		gap: 16px; overflow-x: auto;
	}
	.trust-item {
		display: flex; align-items: center; gap: 12px;
		flex-shrink: 0; font-size: 13px; color: #444;
	}
	.trust-item i {
		width: 36px; height: 36px;
		background: #fff; color: #e91e8c;
		border-radius: 50%; display: flex; align-items: center; justify-content: center;
		font-size: 14px;
	}
	.trust-item strong { display: block; color: #1a1a1a; font-weight: 600; }
	.trust-item span { color: #999; font-size: 12px; }
	@media (max-width: 768px) {
		.trust-inner { padding: 0 20px; gap: 24px; }
	}

	/* ════════════════════════════════════════
	SECTIONS
	════════════════════════════════════════ */
	.container { max-width: 1440px; margin: 0 auto; padding: 0 40px; }
	@media (max-width: 768px) { .container { padding: 0 20px; } }

	.section { padding: 60px 0; }
	.section-header {
		display: flex; justify-content: space-between; align-items: flex-end;
		margin-bottom: 32px;
	}
	.section-header h2 {
		font-size: 48px; font-weight: 700; color: #1a1a1a; margin: 0;
	}
	.section-header p {
		font-size: 14px; color: #999; margin: 6px 0 0;
	}
	.section-header.center { text-align: center; display: block; }
	.view-all {
		font-size: 14px; color: #e91e8c; text-decoration: none;
		font-weight: 500; display: flex; align-items: center; gap: 6px;
	}
	.view-all:hover { text-decoration: underline; }

	/* ════════════════════════════════════════
	CATEGORY SLIDER
	════════════════════════════════════════ */
	.category-slider { overflow: hidden; }
	.category-item {
		display: block; text-align: center; text-decoration: none;
	}
	.category-image {
		aspect-ratio: 1; border-radius: 50%; overflow: hidden;
		background: #f5f5f5; margin-bottom: 12px;
		position: relative;
	}
	.category-image img { width: 100%; height: 100%; object-fit: cover; transition: transform .3s; }
	.category-item:hover .category-image img { transform: scale(1.08); }
	.category-item h3 {
		font-size: 18px; font-weight: 500; color: #1a1a1a; margin: 0;
	}
	.hot-badge {
		position: absolute; top: 0; right: 0;
		background: #e91e8c; color: #fff;
		font-size: 10px; font-weight: 700;
		padding: 4px 10px; border-radius: 12px;
		text-transform: uppercase; z-index: 2;
	}
	.swiper-pagination-bullet-active { background: #e91e8c !important; }

	/* ════════════════════════════════════════
	PRODUCT GRID (homepage)
	════════════════════════════════════════ */
	.products-grid {
		display: grid;
		grid-template-columns: repeat(4, 1fr);
		gap: 20px;
	}
	@media (max-width: 1200px) { .products-grid { grid-template-columns: repeat(3, 1fr); } }
	@media (max-width: 900px)  { .products-grid { grid-template-columns: repeat(2, 1fr); } }
	@media (max-width: 480px)  { .products-grid { grid-template-columns: 1fr; } }

	/* ════════════════════════════════════════
	PRODUCT CARD (matches category page)
	════════════════════════════════════════ */
	.product-card { background: #fff; border-radius: 12px; overflow: hidden; }
	.product-image-wrap {
		display: block; position: relative; aspect-ratio: 3/4;
		overflow: hidden; background: #f5f5f5; border-radius: 12px;
	}
	.product-image-wrap img { width: 100%; height: 100%; object-fit: cover; }
	.sale-badge {
		position: absolute; top: 10px; left: 10px;
		background: #e91e8c; color: #fff; font-size: 11px;
		font-weight: 700; padding: 4px 8px; border-radius: 6px; z-index: 2;
	}
	.img-banner {
		position: absolute; bottom: 10px; left: 10px; right: 10px;
		background: #1a5f7a; color: #fff; font-size: 11px;
		font-weight: 600; padding: 6px 10px; border-radius: 6px;
		display: flex; align-items: center; gap: 6px;
		z-index: 2; text-transform: uppercase; letter-spacing: .3px;
	}
	.img-banner::before {
		content: ''; width: 16px; height: 16px;
		background: linear-gradient(135deg,#c9a227 25%,#fff 25%,#fff 50%,#c9a227 50%,#c9a227 75%,#fff 75%);
		background-size: 8px 8px; border-radius: 2px; flex-shrink: 0;
	}
	.product-meta { padding: 20px; }
	.product-tags { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 8px; }
	.product-tag {
		font-size: 11px; color: #666; background: #f5f5f5;
		padding: 3px 8px; border-radius: 4px; border: 1px solid #eee;
	}
	.product-title {
		font-size: 16px;
		letter-spacing: -.7px;
		font-weight: 600;
		line-height: 1.4;
		margin: 0 0 8px;
		color: #1a1a1a;
		display: -webkit-box;
		-webkit-line-clamp: 2;
		-webkit-box-orient: vertical;
		overflow: hidden;
		min-height: 36px;
	}
	.product-title a { font-family:inter;text-decoration: none; color: inherit; }
	.product-rating-inline {
		display: flex; align-items: center; gap: 6px;
		margin-bottom: 8px; font-size: 12px;
	}
	.review-count-inline { color: #999; font-size: 12px; }
	.product-price-row {
		display: flex; justify-content: space-between; align-items: center;
	}
	.price {
		font-size: 24px;
		font-weight: 700;
		color: #e75088;
		display: flex;
		align-items: center;
		gap: 8px;
	}
	.price del { color: #999; font-weight: 400; font-size: 13px; }
	.price ins { text-decoration: none; color: #1a1a1a; }
	.add-to-cart-btn {
		width: 32px; height: 32px; border-radius: 8px;
		border: 1px solid #eee; background: #fff; cursor: pointer;
		display: flex; align-items: center; justify-content: center;
		transition: all .2s; flex-shrink: 0;
	}
	.add-to-cart-btn:hover { background: #e91e8c; border-color: #e91e8c; color: #fff; }
	.add-to-cart-btn svg { width: 14px; height: 14px; }

	/* ════════════════════════════════════════
	PROMO BANNER
	════════════════════════════════════════ */
	.promo-banner {
		background: linear-gradient(135deg, #2d1854 0%, #1a0a2e 100%);
		padding: 60px 0; color: #fff;
	}
	.promo-inner {
		max-width: 1440px; margin: 0 auto; padding: 0 40px;
		display: grid; grid-template-columns: 1fr 1fr; gap: 40px;
		align-items: center;
	}
	.promo-eyebrow {
		display: inline-block; background: #e91e8c;
		font-size: 12px; font-weight: 700; text-transform: uppercase;
		letter-spacing: 1px; padding: 6px 14px; border-radius: 20px;
		margin-bottom: 16px;
	}
	.promo-text h2 { font-size: 36px; font-weight: 700; margin: 0 0 12px; }
	.promo-text h2 span { color: #e91e8c; }
	.promo-text p { font-size: 15px; color: rgba(255,255,255,.8); margin: 0 0 24px; line-height: 1.6; }
	.promo-countdown { text-align: center; }
	.promo-countdown > p { font-size: 14px; text-transform: uppercase; letter-spacing: 2px; margin: 0 0 16px; }
	.countdown { display: flex; justify-content: center; align-items: center; gap: 12px; }
	.time-block {
		background: rgba(255,255,255,.1); backdrop-filter: blur(8px);
		border: 1px solid rgba(255,255,255,.15); border-radius: 12px;
		padding: 16px 20px; text-align: center; min-width: 72px;
	}
	.time-block span {
		display: block; font-size: 32px; font-weight: 700; line-height: 1;
	}
	.time-block label {
		font-size: 11px; text-transform: uppercase; letter-spacing: 1px;
		color: rgba(255,255,255,.7); margin-top: 6px; display: block;
	}
	.time-sep { font-size: 24px; font-weight: 700; opacity: .5; }
	@media (max-width: 768px) {
		.promo-inner { grid-template-columns: 1fr; text-align: center; }
		.promo-text h2 { font-size: 28px; }
	}

	/* ════════════════════════════════════════
	TEXTURE GRID
	════════════════════════════════════════ */
	.texture-grid {
		display: grid; grid-template-columns: repeat(6, 1fr); gap: 16px;
	}
	.texture-item {
		display: block; text-decoration: none; text-align: center;
	}
	.texture-img {
		aspect-ratio: 1; border-radius: 16px; margin-bottom: 10px;
		position: relative; overflow: hidden;
	}
	.texture-item span { font-size: 14px; font-weight: 500; color: #1a1a1a; }
	@media (max-width: 1024px) { .texture-grid { grid-template-columns: repeat(3, 1fr); } }
	@media (max-width: 480px)  { .texture-grid { grid-template-columns: repeat(2, 1fr); } }

	/* ════════════════════════════════════════
	WHY US
	════════════════════════════════════════ */
	.why-section { background: #fff; padding: 80px 0; }
	.why-grid {
		display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px;
	}
	.why-card {
		background: #fffbf5; border-radius: 16px; padding: 32px 24px;
		text-align: center; transition: transform .2s, box-shadow .2s;
	}
	.why-card:hover { transform: translateY(-4px); box-shadow: 0 12px 32px rgba(0,0,0,.06); }
	.why-icon {
		width: 56px; height: 56px; border-radius: 50%;
		background: #fff; color: #e8528a;
		display: flex; align-items: center; justify-content: center;
		font-size: 22px; margin: 0 auto 16px;
		box-shadow: 0 4px 12px rgba(0,0,0,.06);
	}
	.why-card h4 { 
		font-size: 24px;
		font-weight: 600;
		color: #e8528a;
		margin: 0 0 8px;
	}
	.why-card p { font-size: 13px; color: #777; line-height: 1.6; margin: 0; }
	@media (max-width: 1024px) { .why-grid { grid-template-columns: repeat(2, 1fr); } }
	@media (max-width: 480px)  { .why-grid { grid-template-columns: 1fr; } }

	/* ════════════════════════════════════════
	REVIEWS
	════════════════════════════════════════ */
	.review-cards {
		display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px;
	}
	.review-card {
		background: #fff; border-radius: 16px; padding: 28px;
		box-shadow: 0 4px 20px rgba(0,0,0,.04);
	}
	.review-stars { color: #ffc107; font-size: 16px; margin-bottom: 12px; letter-spacing: 2px; }
	.review-card p { font-size: 14px; color: #555; line-height: 1.7; margin: 0 0 16px; font-style: italic; }
	.reviewer { font-size: 13px; font-weight: 600; color: #1a1a1a; }
	@media (max-width: 768px) { .review-cards { grid-template-columns: 1fr; } }
</style>

<main id="main" class="site-main home-main">

	<!-- ════════════════════════════════════════
   HERO
   ════════════════════════════════════════ -->
	<section class="hero mobile-hide">
		<div class="hero-slides">
			<?php for ( $i = 1; $i <= 2; $i++ ) :
			$image = get_theme_mod( "unice_hero_{$i}_image", '' );
			$bg    = $image ? $image : $hero_bg_fallbacks[ $i - 1 ];
			$active = 1 === $i ? ' active' : '';
			?>
			<div class="hero-slide<?php echo esc_attr( $active ); ?>" style="background: <?php echo esc_attr( $hero_gradients[ $i - 1 ] ); ?>;">
				<img src="<?php echo esc_url( $bg ); ?>" alt="" loading="<?php echo 1 === $i ? 'eager' : 'lazy'; ?>">
				<!-- 				<div class="hero-content">
  <span class="hero-badge"><?php echo esc_html( get_theme_mod( "unice_hero_{$i}_badge", 'New Collection' ) ); ?></span>
  <h1><?php echo esc_html( get_theme_mod( "unice_hero_{$i}_heading", 'Premium Human Hair Wigs' ) ); ?></h1>
  <p><?php echo esc_html( get_theme_mod( "unice_hero_{$i}_subheading", 'Glueless, beginner-friendly styles shipped in 72 hours.' ) ); ?></p>
  <a href="<?php echo esc_url( get_theme_mod( "unice_hero_{$i}_button_link", '#' ) ); ?>" class="btn-primary">
   <?php echo esc_html( get_theme_mod( "unice_hero_{$i}_button_text", __( 'Shop Now', 'unice-hair' ) ) ); ?>
  </a>
 </div> -->
			</div>
			<?php endfor; ?>
		</div>
		<div class="hero-dots">
			<button class="dot active" data-slide="0"></button>
			<button class="dot" data-slide="1"></button>
		</div>
		<button class="hero-prev" aria-label="Previous slide"><i class="fa fa-chevron-left"></i></button>
		<button class="hero-next" aria-label="Next slide"><i class="fa fa-chevron-right"></i></button>
	</section>
	<section class="hero mobile-show">
		<img src="/wp-content/uploads/2026/08/d2467b81-5bac-43f6-a3e7-b35e246be2bc.webp">
	</section>

	<!-- ════════════════════════════════════════
   TRUST BADGES
   ════════════════════════════════════════ -->
	<section class="trust-strip">
		<div class="trust-inner">
			<div class="trust-item"><i class="fa fa-truck-fast"></i><div><strong><?php esc_html_e( '72-hr Delivery', 'unice-hair' ); ?></strong><span><?php esc_html_e( 'US & International', 'unice-hair' ); ?></span></div></div>
			<div class="trust-item"><i class="fa fa-rotate-left"></i><div><strong><?php esc_html_e( '30 Days Free Return', 'unice-hair' ); ?></strong><span><?php esc_html_e( 'Risk-Free Trial', 'unice-hair' ); ?></span></div></div>
			<div class="trust-item"><i class="fa fa-box-open"></i><div><strong><?php esc_html_e( 'Free Shipping', 'unice-hair' ); ?></strong><span><?php esc_html_e( 'On All Orders', 'unice-hair' ); ?></span></div></div>
			<div class="trust-item"><i class="fa fa-credit-card"></i><div><strong><?php esc_html_e( 'Pay Later', 'unice-hair' ); ?></strong><span><?php esc_html_e( 'Afterpay · Sezzle · Zip', 'unice-hair' ); ?></span></div></div>
			<div class="trust-item"><i class="fa fa-star"></i><div><strong><?php esc_html_e( '100% Human Hair', 'unice-hair' ); ?></strong><span><?php esc_html_e( 'Premium 12A Grade', 'unice-hair' ); ?></span></div></div>
		</div>
	</section>

	<!-- ════════════════════════════════════════
   FEATURED CATEGORIES
   ════════════════════════════════════════ -->
	<section style="background:#fff;">
		<div class="section featured-categories">
			<div class="container">
				<div class="section-header">
					<div>
						<h2><?php esc_html_e('Shop by Category','unice-hair'); ?></h2>
						<p><?php esc_html_e('Find your perfect style from our curated collections','unice-hair'); ?></p>
					</div>
				</div>
				<div class="swiper category-slider">
					<div class="swiper-wrapper">
						<?php
						$categories = function_exists('unice_get_shop_categories') ? unice_get_shop_categories(20) : array();
						if ( ! empty( $categories ) ) :
						foreach ( $categories as $index => $cat ) :
						$thumbnail_id = get_term_meta( $cat->term_id, 'thumbnail_id', true );
						$image = $thumbnail_id ? wp_get_attachment_image_url( $thumbnail_id, 'large' ) : wc_placeholder_img_src();
						?>
						<div class="swiper-slide">
							<a href="<?php echo esc_url( get_term_link( $cat ) ); ?>" class="category-item">
								<?php if ( $index == 1 ) : ?>
								<span class="hot-badge">Hot</span>
								<?php endif; ?>
								<div class="category-image">
									<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $cat->name ); ?>">
								</div>
								<h3><?php echo esc_html( $cat->name ); ?></h3>
							</a>
						</div>
						<?php endforeach; endif; ?>
					</div>
					<div class="swiper-pagination"></div>
				</div>
			</div>
		</div>
	</section>

	<!-- ════════════════════════════════════════
   BEST SELLERS
   ════════════════════════════════════════ -->
	<section class="section products-section">
		<div class="container">
			<div class="section-header">
				<!-- Best Sellers -->
				<div>
					<h2><?php esc_html_e( 'Best Sellers', 'unice-hair' ); ?></h2>
					<p><?php esc_html_e( 'Our most loved styles, chosen by thousands of customers', 'unice-hair' ); ?></p>
				</div>
				<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="view-all"><?php esc_html_e( 'View All', 'unice-hair' ); ?> <i class="fa fa-arrow-right"></i></a>
			</div>
			<?php if ( class_exists( 'WooCommerce' ) ) :

			$featured_products = wc_get_products( array(
				'featured' => true,
				'limit'    => 8,
				'status'   => 'publish',
				'orderby'  => 'date',
				'order'    => 'DESC',
			) );

			?>

			<div class="products-grid">
				<?php if ( ! empty( $featured_products ) ) : ?>
				<?php foreach ( $featured_products as $featured_product ) :
				global $product;
				$product = $featured_product;
				setup_postdata( $GLOBALS['post'] = get_post( $product->get_id() ) );

				// Your product card template
				wc_get_template_part( 'content', 'product' );

				endforeach; ?>
				<?php wp_reset_postdata(); ?>
				<?php endif; ?>
			</div>

			<?php endif; ?>
		</div>
	</section>

	<!-- ════════════════════════════════════════
   BEST SELLERS
   ════════════════════════════════════════ -->
	<section class="" style="background:#fff;">
		<div class="section products-section">
			<div class="container">
				<div class="section-header">
					<!-- Sale -->
					<div>
						<h2><?php esc_html_e( 'On Sale', 'unice-hair' ); ?></h2>
						<p><?php esc_html_e( 'Save more on your favorite styles with our latest deals', 'unice-hair' ); ?></p>
					</div>
					<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="view-all"><?php esc_html_e( 'View All', 'unice-hair' ); ?> <i class="fa fa-arrow-right"></i></a>
				</div>
				<?php if ( class_exists( 'WooCommerce' ) ) :

				$featured_products = wc_get_products( array(
					'featured' => true,
					'limit'    => 8,
					'status'   => 'publish',
					'orderby'  => 'date',
					'order'    => 'DESC',
				) );

				?>

				<div class="products-grid">
					<?php if ( ! empty( $featured_products ) ) : ?>
					<?php foreach ( $featured_products as $featured_product ) :
					global $product;
					$product = $featured_product;
					setup_postdata( $GLOBALS['post'] = get_post( $product->get_id() ) );

					// Your product card template
					wc_get_template_part( 'content', 'product' );

					endforeach; ?>
					<?php wp_reset_postdata(); ?>
					<?php endif; ?>
				</div>

				<?php endif; ?>
			</div>
		</div>
	</section>

	<!-- ════════════════════════════════════════
   BEST SELLERS
   ════════════════════════════════════════ -->
	<section class="section products-section">
		<div class="container">
			<div class="section-header">
				<!-- Recommended for You -->
				<div>
					<h2><?php esc_html_e( 'Recommended for You', 'unice-hair' ); ?></h2>
					<p><?php esc_html_e( 'Handpicked styles we think you’ll love', 'unice-hair' ); ?></p>
				</div>
				<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="view-all"><?php esc_html_e( 'View All', 'unice-hair' ); ?> <i class="fa fa-arrow-right"></i></a>
			</div>
			<?php if ( class_exists( 'WooCommerce' ) ) :

			$featured_products = wc_get_products( array(
				'featured' => true,
				'limit'    => 8,
				'status'   => 'publish',
				'orderby'  => 'date',
				'order'    => 'DESC',
			) );

			?>

			<div class="products-grid">
				<?php if ( ! empty( $featured_products ) ) : ?>
				<?php foreach ( $featured_products as $featured_product ) :
				global $product;
				$product = $featured_product;
				setup_postdata( $GLOBALS['post'] = get_post( $product->get_id() ) );

				// Your product card template
				wc_get_template_part( 'content', 'product' );

				endforeach; ?>
				<?php wp_reset_postdata(); ?>
				<?php endif; ?>
			</div>

			<?php endif; ?>
		</div>
	</section>

	<!-- ════════════════════════════════════════
   WHY US
   ════════════════════════════════════════ -->
	<section class="why-section">
		<div class="container">
			<div class="section-header center">
				<h2><?php esc_html_e( 'Why Choose Us?', 'unice-hair' ); ?></h2>
				<p><?php esc_html_e( 'Trusted by customers worldwide', 'unice-hair' ); ?></p>
			</div>
			<div class="why-grid">
				<div class="why-card">
					<div class="why-icon"><i class="fa fa-certificate"></i></div>
					<h4><?php esc_html_e( 'Premium 12A Grade', 'unice-hair' ); ?></h4>
					<p><?php esc_html_e( 'Every strand meets our strict quality standards. 100% human hair, no synthetic blends.', 'unice-hair' ); ?></p>
				</div>
				<div class="why-card">
					<div class="why-icon"><i class="fa fa-clock"></i></div>
					<h4><?php esc_html_e( '72-Hour Delivery', 'unice-hair' ); ?></h4>
					<p><?php esc_html_e( 'Fast delivery from our warehouses. 2-5 business days via USPS & UPS.', 'unice-hair' ); ?></p>
				</div>
				<div class="why-card">
					<div class="why-icon"><i class="fa fa-shield-halved"></i></div>
					<h4><?php esc_html_e( '30-Day Risk-Free', 'unice-hair' ); ?></h4>
					<p><?php esc_html_e( 'Not satisfied? Full refund or exchange within 30 days.', 'unice-hair' ); ?></p>
				</div>
				<div class="why-card">
					<div class="why-icon"><i class="fa fa-hand-holding-heart"></i></div>
					<h4><?php esc_html_e( 'Beginner Friendly', 'unice-hair' ); ?></h4>
					<p><?php esc_html_e( 'Our glueless wigs are designed for easy, comfortable wear. No salon needed!', 'unice-hair' ); ?></p>
				</div>
			</div>
		</div>
	</section>

	<!-- ════════════════════════════════════════
   SOCIAL PROOF
   ════════════════════════════════════════ -->
	<section class="social-proof section">
		<div class="container">
			<div class="section-header center">
				<h2><?php esc_html_e( 'Loved by Our Customers', 'unice-hair' ); ?></h2>
				<p><?php esc_html_e( 'Real customers, real results', 'unice-hair' ); ?></p>
			</div>
			<?php
			$reviews = class_exists( 'WooCommerce' ) ? get_comments( array( 'status' => 'approve', 'number' => 3, 'post_type' => 'product' ) ) : array();
			?>
			<div class="review-cards">
				<?php if ( ! empty( $reviews ) ) : ?>
				<?php foreach ( $reviews as $review ) : ?>
				<div class="review-card">
					<div class="review-stars">★★★★★</div>
					<p>"<?php echo esc_html( wp_trim_words( $review->comment_content, 25 ) ); ?>"</p>
					<div class="reviewer">— <?php echo esc_html( $review->comment_author ); ?></div>
				</div>
				<?php endforeach; ?>
				<?php else : ?>
				<div class="review-card">
					<div class="review-stars">★★★★★</div>
					<p><?php esc_html_e( '"Absolutely love it! It looks so natural and was incredibly easy to put on. The quality is unmatched."', 'unice-hair' ); ?></p>
					<div class="reviewer">— <?php esc_html_e( 'Sample Review — replace once real orders come in', 'unice-hair' ); ?></div>
				</div>
				<div class="review-card">
					<div class="review-stars">★★★★★</div>
					<p><?php esc_html_e( '"Best wig I have ever purchased. The lace melts perfectly and the hair is so soft."', 'unice-hair' ); ?></p>
					<div class="reviewer">— <?php esc_html_e( 'Sample Review', 'unice-hair' ); ?></div>
				</div>
				<div class="review-card">
					<div class="review-stars">★★★★★</div>
					<p><?php esc_html_e( '"Shipping was fast and the packaging was beautiful. Will definitely be ordering again!"', 'unice-hair' ); ?></p>
					<div class="reviewer">— <?php esc_html_e( 'Sample Review', 'unice-hair' ); ?></div>
				</div>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<section class="video-slider" style="background:#fff; padding:80px 20px;">
		<div class="section-header center">
			<h2><?php esc_html_e( 'Real Women. Real Hair. Real Stories.', 'unice-hair' ); ?></h2>
			<p><?php esc_html_e( 'See why our customers love their new look.', 'unice-hair' ); ?></p>
		</div>
		<div class="video-track">
			<div class="video-slide">
				<video autoplay muted loop playsinline>
					<source src="https://brazilianhair.co.za/wp-content/uploads/2026/07/0693914e80d9754abeb5bbc387ea60de.mp4" type="video/mp4">
				</video>
			</div>

			<div class="video-slide">
				<video autoplay muted loop playsinline>
					<source src="https://brazilianhair.co.za/wp-content/uploads/2026/07/6e083e12474fde28b57db3f71071a414.mp4" type="video/mp4">
				</video>
			</div>

			<div class="video-slide">
				<video autoplay muted loop playsinline>
					<source src="https://brazilianhair.co.za/wp-content/uploads/2026/07/9609fa075ba7dc10a6488a61ebf69482-1.mp4" type="video/mp4">
				</video>
			</div>
			
			<div class="video-slide">
				<video autoplay muted loop playsinline>
					<source src="https://brazilianhair.co.za/wp-content/uploads/2026/07/9609fa075ba7dc10a6488a61ebf69482-1.mp4" type="video/mp4">
				</video>
			</div>

			<!-- Duplicate slides for seamless infinite loop -->
			<div class="video-slide">
				<video autoplay muted loop playsinline>
					<source src="https://brazilianhair.co.za/wp-content/uploads/2026/07/0693914e80d9754abeb5bbc387ea60de.mp4" type="video/mp4">
				</video>
			</div>

			<div class="video-slide">
				<video autoplay muted loop playsinline>
					<source src="https://brazilianhair.co.za/wp-content/uploads/2026/07/6e083e12474fde28b57db3f71071a414.mp4" type="video/mp4">
				</video>
			</div>

			<div class="video-slide">
				<video autoplay muted loop playsinline>
					<source src="https://brazilianhair.co.za/wp-content/uploads/2026/07/9609fa075ba7dc10a6488a61ebf69482-1.mp4" type="video/mp4">
				</video>
			</div>
			
			<div class="video-slide">
				<video autoplay muted loop playsinline>
					<source src="https://brazilianhair.co.za/wp-content/uploads/2026/07/6e083e12474fde28b57db3f71071a414.mp4" type="video/mp4">
				</video>
			</div>
		</div>
	</section>
</main>

<?php get_footer(); ?>