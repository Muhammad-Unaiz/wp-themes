<?php
/**
 * Taxonomy template: Product Categories
 *
 * @package Unice_Hair
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$paged = max( 1, get_query_var( 'paged' ) );
$search_query = isset( $_GET['s'] )
	? sanitize_text_field( wp_unslash( $_GET['s'] ) )
	: '';
$sort = isset( $_GET['sort'] ) ? sanitize_key( wp_unslash( $_GET['sort'] ) ) : 'default';
$allowed_sorts = array( 'default', 'popularity', 'rating', 'date', 'price', 'price-desc' );
if ( ! in_array( $sort, $allowed_sorts, true ) ) {
	$sort = 'default';
}

/* ─── Archive context ─── */
$queried_obj     = get_queried_object();
$archive_context = array(
	'base_tax'  => ( $queried_obj && isset( $queried_obj->taxonomy ) ) ? $queried_obj->taxonomy : '',
	'base_term' => ( $queried_obj && isset( $queried_obj->slug ) ) ? $queried_obj->slug : '',
);

/* ─── Build tax_query ─── */
$tax_query = array( 'relation' => 'AND' );

$base_term_forced = true;
if ( ! empty( $_GET ) ) {
	if ( empty( $_GET[ $archive_context['base_tax'] ] ) || ! in_array( $archive_context['base_term'], (array) $_GET[ $archive_context['base_tax'] ], true ) ) {
		$base_term_forced = false;
	}
}

if ( $base_term_forced && $archive_context['base_tax'] && $archive_context['base_term'] ) {
	$tax_query[] = array(
		'taxonomy' => $archive_context['base_tax'],
		'field'    => 'slug',
		'terms'    => array( $archive_context['base_term'] ),
		'operator' => 'IN',
	);
}

$filter_taxonomies = unice_get_filter_taxonomies();
$active_filters    = array();

foreach ( $filter_taxonomies as $tax_obj ) {
	$tax_name = $tax_obj->name;
	if ( ! empty( $_GET[ $tax_name ] ) && is_array( $_GET[ $tax_name ] ) ) {
		$slugs = array_map( 'sanitize_title', $_GET[ $tax_name ] );
		$tax_query[] = array(
			'taxonomy' => $tax_name,
			'field'    => 'slug',
			'terms'    => $slugs,
			'operator' => 'IN',
		);
		foreach ( $slugs as $slug ) {
			$term = get_term_by( 'slug', $slug, $tax_name );
			if ( $term ) {
				$active_filters[] = array(
					'tax'  => $tax_name,
					'slug' => $slug,
					'name' => $term->name,
				);
			}
		}
	}
}

$args = array(
	'post_type'      => 'product',
	'posts_per_page' => 12,
	'paged'          => $paged,
	'post_status'    => 'publish',
);

if ( ! empty( $search_query ) ) {
	$args['s'] = $search_query;
}

switch ( $sort ) {
	case 'popularity':
		$args['meta_key'] = 'total_sales';
		$args['orderby']  = 'meta_value_num';
		$args['order']    = 'DESC';
		break;
	case 'rating':
		$args['meta_key'] = '_wc_average_rating';
		$args['orderby']  = 'meta_value_num';
		$args['order']    = 'DESC';
		break;
	case 'date':
		$args['orderby'] = 'date';
		$args['order']   = 'DESC';
		break;
	case 'price':
		$args['meta_key'] = '_price';
		$args['orderby']  = 'meta_value_num';
		$args['order']    = 'ASC';
		break;
	case 'price-desc':
		$args['meta_key'] = '_price';
		$args['orderby']  = 'meta_value_num';
		$args['order']    = 'DESC';
		break;
	default:
		$args['orderby'] = array( 'menu_order' => 'ASC', 'date' => 'DESC' );
		break;
}

$visibility = array(
	'taxonomy' => 'product_visibility',
	'field'    => 'name',
	'terms'    => array( 'exclude-from-catalog' ),
	'operator' => 'NOT IN',
);

if ( count( $tax_query ) > 1 ) {
	$args['tax_query']   = $tax_query;
	$args['tax_query'][] = $visibility;
} else {
	$args['tax_query'] = array( $visibility );
}

$query = new WP_Query( $args );

$add_args = array();
foreach ( $_GET as $key => $value ) {
	if ( $key === 'paged' ) continue;
	$add_args[ $key ] = $value;
}
?>

<style>
	/* ════════════════════════════════════════
	HERO BANNER
	════════════════════════════════════════ */
	.unice-hero {
		position: relative;
		width: 100%;
		display: flex;
		align-items: center;
		justify-content: center;
		overflow: hidden;
	}
	.unice-hero::before {
		content: '';
		position: absolute;
		inset: 0;
		background: url('<?php echo get_template_directory_uri(); ?>/images/hero-models.png') left center / contain no-repeat;
		opacity: .9;
		pointer-events: none;
	}
	@media (max-width: 768px) {
		.unice-hero::before { opacity: .3; background-position: center; }
	}

	.hero-inner {
		position: relative;
		z-index: 2;
		max-width: 1400px;
		width: 100%;
		margin: 0 auto;
		padding: 40px 24px;
		display: flex;
		justify-content: flex-end;
		align-items: center;
		min-height: 420px;
	}
	@media (max-width: 768px) {
		.hero-inner { justify-content: center; min-height: 320px; }
	}

	.promo-card {
		background: #fff;
		border-radius: 16px;
		padding: 28px 36px;
		box-shadow: 0 20px 60px rgba(0,0,0,.25);
		text-align: center;
		max-width: 640px;
		width: 100%;
	}
	@media (max-width: 640px) {
		.promo-card { padding: 20px; border-radius: 12px; margin: 0 12px; }
	}

	.promo-headline {
		font-family: 'Georgia', 'Times New Roman', serif;
		font-size: 42px;
		font-weight: 700;
		color: #e91e8c;
		letter-spacing: 2px;
		text-transform: uppercase;
		margin: 0 0 4px;
		line-height: 1.1;
	}
	.promo-sub {
		font-size: 15px;
		color: #555;
		font-style: italic;
		letter-spacing: 3px;
		text-transform: uppercase;
		margin: 0 0 24px;
	}

	.tiers-row {
		display: flex;
		justify-content: center;
		align-items: flex-start;
		gap: 0;
		margin-bottom: 16px;
	}
	.tier {
		flex: 1;
		text-align: center;
		padding: 0 12px;
		position: relative;
	}
	.tier:not(:last-child)::after {
		content: '';
		position: absolute;
		right: 0;
		top: 10%;
		height: 80%;
		width: 1px;
		background: #eee;
	}
	.tier-amount {
		font-size: 36px;
		font-weight: 800;
		color: #e91e8c;
		line-height: 1;
		display: flex;
		align-items: flex-start;
		justify-content: center;
		gap: 2px;
	}
	.tier-amount sup {
		font-size: 14px;
		font-weight: 600;
		color: #e91e8c;
		margin-top: 6px;
	}
	.tier-off {
		font-size: 10px;
		font-weight: 700;
		color: #e91e8c;
		letter-spacing: 1px;
		text-transform: uppercase;
		line-height: 1.2;
	}
	.tier-threshold {
		font-size: 11px;
		color: #888;
		text-transform: uppercase;
		letter-spacing: .5px;
		margin-top: 6px;
	}
	@media (max-width: 640px) {
		.promo-headline { font-size: 28px; }
		.tier-amount { font-size: 24px; }
		.tier { padding: 0 6px; }
	}

	.promo-code {
		background: #1a1a1a;
		color: #fff;
		font-size: 13px;
		font-weight: 500;
		letter-spacing: 1px;
		padding: 10px;
		border-radius: 0 0 10px 10px;
		margin: 0 -36px -28px;
	}
	@media (max-width: 640px) {
		.promo-code { margin: 0 -20px -20px; }
	}

	/* ════════════════════════════════════════
	BREADCRUMB
	════════════════════════════════════════ */
	.unice-breadcrumb {
		background: #fffbf5;
		border-bottom: 1px solid #eee;
		padding: 14px 0;
		font-size: 13px;
		color: #666;
	}
	.unice-breadcrumb .container {
		display: flex;
		align-items: center;
		gap: 0;
	}
	.unice-breadcrumb a {
		color: #666;
		text-decoration: none;
		transition: color .2s;
	}
	.unice-breadcrumb a:hover { color: #e91e8c; }
	.unice-breadcrumb .sep {
		margin: 0 12px;
		color: #ccc;
	}
	.unice-breadcrumb .current {
		color: #999;
	}

	/* ════════════════════════════════════════
	CATEGORY TITLE
	════════════════════════════════════════ */
	.cat-title-section {
		background: #fffbf5;
		padding: 24px 0 0;
	}
	.cat-title-section h1 {
		font-size: 24px;
		font-weight: 600;
		color: #1a1a1a;
		margin: 0 0 20px;
	}

	/* ════════════════════════════════════════
	TOOLBAR
	════════════════════════════════════════ */
	.unice-toolbar {
		background: #fffbf5;
		display: flex;
		justify-content: space-between;
		align-items: center;
		padding: 16px 0;
		border-top: 1px solid #eee;
		border-bottom: 1px solid #eee;
		margin-bottom: 24px;
	}
	.toolbar-left {
		font-size: 14px;
		color: #1a1a1a;
		font-weight: 500;
	}
	.toolbar-right {
		display: flex;
		align-items: center;
		gap: 6px;
		font-size: 14px;
		color: #1a1a1a;
		cursor: pointer;
	}
	.toolbar-right label { font-size: 12px; color: #777; font-weight: 600; }
	.sort-select-wrap { position: relative; }
	.sort-select-wrap::after { content: '⌄'; position: absolute; right: 12px; top: 50%; transform: translateY(-55%); pointer-events: none; color: #222; font-size: 15px; }
	#productSort { appearance: none; -webkit-appearance: none; min-width: 190px; height: 42px; padding: 0 34px 0 13px; border: 1px solid #ded9db; border-radius: 8px; background: #fff; color: #222; font: 500 13px/1 Inter, sans-serif; cursor: pointer; outline: none; }
	#productSort:focus { border-color: #e91e8c; box-shadow: 0 0 0 3px rgba(233,30,140,.08); }

	/* ════════════════════════════════════════
	LAYOUT
	════════════════════════════════════════ */
	.products-archive { background: #fffbf5; min-height: 100vh; padding: 0 0 80px; }
	.container { max-width: 1440px; margin: 0 auto; padding: 0 40px; }
	@media (max-width: 1024px) { .container { padding: 0 20px; } }

	.archive-layout { display: grid; grid-template-columns: 240px 1fr; gap: 32px; align-items: start; }
	@media (max-width: 1024px) { .archive-layout { grid-template-columns: 200px 1fr; gap: 20px; } }
	@media (max-width: 768px) { .archive-layout { grid-template-columns: 1fr; } }

	/* ════════════════════════════════════════
	SIDEBAR FILTERS
	════════════════════════════════════════ */
	.filter-sidebar { position: sticky; top: 20px; }
	.filter-group { border-bottom: 1px solid #eee; }
	.filter-toggle {
		width: 100%;
		display: flex;
		justify-content: space-between;
		align-items: center;
		background: none;
		border: none;
		font-size: 14px;
		font-weight: 600;
		color: #1a1a1a;
		cursor: pointer;
		padding: 16px 0;
		text-transform: capitalize;
	}
	.filter-toggle .chevron {
		width: 16px;
		height: 16px;
		transition: transform .2s;
		background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23666' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E") center no-repeat;
	}
	.filter-group.open .chevron { transform: rotate(180deg); }
	.filter-content { display: none; padding-bottom: 16px; }
	.filter-group.open .filter-content { display: block; }

	.filter-option {
		display: flex;
		align-items: center;
		gap: 10px;
		padding: 6px 0;
		cursor: pointer;
		font-size: 13px;
		color: #444;
		position: relative;
	}
	.filter-option input {
		appearance: none;
		-webkit-appearance: none;
		width: 16px;
		height: 16px;
		border: 1.5px solid #ccc;
		border-radius: 3px;
		flex-shrink: 0;
		cursor: pointer;
		position: relative;
		background: #fff;
		transition: border-color .15s;
	}
	.filter-option input:checked {
		background: #fff;
		border-color: #e91e8c;
	}
	.filter-option input:checked::after {
		content: '';
		position: absolute;
		left: 4px;
		top: 1px;
		width: 5px;
		height: 9px;
		border: solid #e91e8c;
		border-width: 0 2px 2px 0;
		transform: rotate(45deg);
	}
	.filter-option:hover input { border-color: #e91e8c; }
	.term-name { flex: 1; color: #333; font-size: 13px; }
	.term-count { color: #999; font-size: 12px; }

	/* ════════════════════════════════════════
	SIDEBAR SEARCH + MOBILE FILTER DRAWER
	════════════════════════════════════════ */
	.filter-search {
		padding: 0 0 18px;
		margin-bottom: 4px;
	}
	.filter-search label {
		display: block;
		font-size: 13px;
		font-weight: 600;
		color: #1a1a1a;
		margin-bottom: 8px;
	}
	.filter-search-input {
		position: relative;
		display: flex;
		align-items: center;
		border: 1px solid #ddd;
		border-radius: 8px;
		background: #fff;
		transition: border-color .2s, box-shadow .2s;
	}
	.filter-search-input:focus-within {
		border-color: #e91e8c;
		box-shadow: 0 0 0 3px rgba(233,30,140,.08);
	}
	.filter-search-input > i {
		margin-left: 11px;
		color: #999;
		font-size: 12px;
	}
	.filter-search-input input {
		width: 100%;
		min-width: 0;
		border: 0 !important;
		outline: 0 !important;
		background: transparent !important;
		padding: 10px 8px;
		font-size: 13px;
		color: #222;
	}
	.filter-search-input button {
		border: 0;
		background: transparent;
		padding: 8px 10px;
		color: #999;
		cursor: pointer;
	}
	.filter-search-input button:hover { color: #e91e8c; }
	.mobile-filter-trigger,
	.mobile-filter-close,
	.mobile-filter-backdrop { display: none; }

	/* ════════════════════════════════════════
	ACTIVE CHIPS
	════════════════════════════════════════ */
	.active-filters {
		display: flex;
		flex-wrap: wrap;
		gap: 8px;
		margin-bottom: 16px;
	}
	.filter-chip {
		display: inline-flex;
		align-items: center;
		gap: 6px;
		background: #1a1a1a;
		color: #fff;
		padding: 6px 12px;
		border-radius: 20px;
		font-size: 12px;
	}
	.filter-chip button {
		background: none;
		border: none;
		color: #fff;
		cursor: pointer;
		font-size: 14px;
		line-height: 1;
		padding: 0;
	}

	/* ════════════════════════════════════════
	PRODUCT GRID
	════════════════════════════════════════ */
	.products-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
	@media (max-width: 1200px) { .products-grid { grid-template-columns: repeat(3, 1fr); } }
	@media (max-width: 900px) { .products-grid { grid-template-columns: repeat(2, 1fr); } }
	@media (max-width: 480px) { .products-grid { grid-template-columns: 1fr; } }

	/* ════════════════════════════════════════
	PRODUCT CARD
	════════════════════════════════════════ */
	.product-card { background: #fff; border-radius: 12px; overflow: hidden; }
	.product-image-wrap {
		display: block;
		position: relative;
		aspect-ratio: 3/4;
		overflow: hidden;
		background: #f5f5f5;
		border-radius: 12px;
	}
	.product-image-wrap img { width: 100%; height: 100%; object-fit: cover; }

	/* Sale badge (pink, top-left) */
	.sale-badge {
		position: absolute;
		top: 10px;
		left: 10px;
		background: #e91e8c;
		color: #fff;
		font-size: 11px;
		font-weight: 700;
		padding: 4px 8px;
		border-radius: 6px;
		z-index: 2;
	}

	/* Bottom banner on image */
	.img-banner {
		position: absolute;
		bottom: 10px;
		left: 10px;
		right: 10px;
		background: #1a5f7a;
		color: #fff;
		font-size: 11px;
		font-weight: 600;
		padding: 6px 10px;
		border-radius: 6px;
		display: flex;
		align-items: center;
		gap: 6px;
		z-index: 2;
		text-transform: uppercase;
		letter-spacing: .3px;
	}
	.img-banner::before {
		content: '';
		width: 16px;
		height: 16px;
		background: linear-gradient(135deg, #e91e8c 25%, #fff 25%, #fff 50%, #e91e8c 50%, #e91e8c 75%, #fff 75%);
		background-size: 8px 8px;
		border-radius: 2px;
		flex-shrink: 0;
	}

	/* Product meta */
	.product-meta { padding: 10px 15px 15px; }
	.product-tags {
		display: flex;
		flex-wrap: wrap;
		gap: 6px;
		margin-bottom: 8px;
	}
	.product-tag {
		font-size: 11px;
		color: #666;
		background: #f5f5f5;
		padding: 3px 8px;
		border-radius: 4px;
		border: 1px solid #eee;
	}

	.product-title {
		font-size: 13px;
		font-weight: 500;
		line-height: 1.4;
		margin: 0 0 8px;
		color: #1a1a1a;
		display: -webkit-box;
		-webkit-line-clamp: 2;
		-webkit-box-orient: vertical;
		overflow: hidden;
		min-height: 36px;
	}
	.product-title a { text-decoration: none; color: inherit; }

	/* Rating inline */
	.product-rating-inline {
		display: flex;
		align-items: center;
		gap: 6px;
		font-size: 12px;
	}
	.product-meta {
		margin-bottom: 37px;
	}
	.star-rating-wrap { display: flex; align-items: center; gap: 2px; }
	.star-rating-wrap .star { color: #ffc107; font-size: 12px; }
	.review-count-inline { color: #999; font-size: 12px; }

	/* Price row */
	.product-price-row {
		display: flex;
		justify-content: space-between;
		align-items: center;
		position: absolute;
		bottom: 15px;
		width: calc(100% - 30px);
	}
	.price {
		font-size: 15px;
		font-weight: 700;
		color: #1a1a1a;
		display: flex;
		align-items: center;
		gap: 8px;
	}
	.price del { color: #999; font-weight: 400; font-size: 13px; }
	.price ins { text-decoration: none; color: #1a1a1a; }

	.add-to-cart-btn {
		width: 32px;
		height: 32px;
		border-radius: 8px;
		border: 1px solid #eee;
		background: #fff;
		cursor: pointer;
		display: flex;
		align-items: center;
		justify-content: center;
		transition: all .2s;
		flex-shrink: 0;
	}
	.add-to-cart-btn:hover { background: #e91e8c; border-color: #e91e8c; color: #fff; }
	.add-to-cart-btn svg { width: 14px; height: 14px; }

	/* ════════════════════════════════════════
	PAGINATION
	════════════════════════════════════════ */
	.pagination-wrap { margin-top: 40px; text-align: center; }
	.pagination-wrap .page-numbers {
		display: inline-flex;
		align-items: center;
		justify-content: center;
		min-width: 36px;
		height: 36px;
		border-radius: 8px;
		margin: 0 4px;
		text-decoration: none;
		color: #444;
		font-size: 14px;
		border: 1px solid #eee;
		background: #fff;
	}
	.pagination-wrap .page-numbers.current { background: #1a1a1a; color: #fff; border-color: #1a1a1a; }
	.pagination-wrap .page-numbers:hover:not(.current) { border-color: #e91e8c; color: #e91e8c; }

	/* ════════════════════════════════════════
	LOADING
	════════════════════════════════════════ */
	.products-grid.loading { opacity: .5; pointer-events: none; }

	@media (max-width: 768px) {
		.products-archive { padding-bottom: 50px; }
		.container { padding-left: 16px; padding-right: 16px; }
		.unice-toolbar { margin-top: 10px; }
		.active-filters { margin-top: 12px; }
		.mobile-filter-trigger {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 8px;
			width: 100%;
			margin: 0 0 16px;
			padding: 12px 16px;
			border: 1px solid #ddd;
			border-radius: 8px;
			background: #fff;
			color: #1a1a1a;
			font-size: 13px;
			font-weight: 600;
			cursor: pointer;
		}
		.mobile-filter-trigger i { color: #e91e8c; }
		.mobile-filter-backdrop {
			position: fixed;
			inset: 0;
			background: rgba(0,0,0,.38);
			z-index: 99998;
			opacity: 0;
			visibility: hidden;
			transition: opacity .25s ease, visibility .25s ease;
		}
		.filter-sidebar {
			position: fixed;
			top: 0;
			left: 0;
			width: min(88vw, 360px);
			height: 100dvh;
			box-sizing: border-box;
			padding: 18px 18px 30px;
			background: #fffbf5;
			overflow-y: auto;
			z-index: 99999;
			transform: translateX(-105%);
			transition: transform .28s ease;
			box-shadow: 10px 0 35px rgba(0,0,0,.12);
		}
		.filter-sidebar.is-open { transform: translateX(0); }
		.mobile-filter-backdrop.is-open { opacity: 1; visibility: visible; }
		.mobile-filter-close {
			display: flex;
			align-items: center;
			justify-content: space-between;
			width: 100%;
			padding: 2px 0 16px;
			margin: 0 0 8px;
			border: 0;
			border-bottom: 1px solid #eee;
			background: transparent;
			font-size: 16px;
			font-weight: 700;
			color: #1a1a1a;
			cursor: pointer;
		}
		.mobile-filter-close i {
			font-size: 18px;
			font-weight: 400;
			color: #555;
		}
		body.filter-drawer-open { overflow: hidden; }
		.archive-layout { display: block; }
		.products-main { min-width: 0; }
	}

</style>

<!-- ════════════════════════════════════════
	 HERO
	 ════════════════════════════════════════ -->
<section class="unice-hero" style="width:100%;">
	<img src="/wp-content/uploads/2026/07/ChatGPT-Image-Jul-29-2026-04_17_15-AMs.png">
</section>

<!-- ════════════════════════════════════════
	 BREADCRUMB
	 ════════════════════════════════════════ -->
<div class="unice-breadcrumb">
	<div class="container">
		<?php
		if ( function_exists( 'woocommerce_breadcrumb' ) ) {
			woocommerce_breadcrumb( array(
				'delimiter'   => '<span class="sep">|</span>',
				'wrap_before' => '',
				'wrap_after'  => '',
				'before'      => '',
				'after'       => '',
				'home'        => 'Home',
			) );
		} else {
			echo '<a href="' . esc_url( home_url() ) . '">Home</a>';
			echo '<span class="sep">|</span>';
			echo '<a href="' . esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ) . '">Shop</a>';
			if ( is_tax() ) {
				echo '<span class="sep">|</span>';
				echo '<span class="current">' . esc_html( single_term_title( '', false ) ) . '</span>';
			}
		}
		?>
	</div>
</div>

<div class="products-archive">
	<div class="container">

		<!-- ════════════════════════════════════════
	   CATEGORY TITLE
	   ════════════════════════════════════════ -->
		<div class="cat-title-section">
			<?php if ( ! empty( $search_query ) ) : ?>
				<h1>
					<?php
					esc_html_e( 'Search results for', 'unice-hair' );
					echo ' &ldquo;' . esc_html( $search_query ) . '&rdquo;';
					?>
				</h1>
			<?php elseif ( ! empty( $archive_context['base_term'] ) ) : ?>
				<h1><?php echo esc_html( single_term_title( '', false ) ); ?></h1>
			<?php else : ?>
				<h1><?php esc_html_e( 'Shop', 'unice-hair' ); ?></h1>
			<?php endif; ?>
		</div>

		<!-- ════════════════════════════════════════
	   TOOLBAR
	   ════════════════════════════════════════ -->
		<div class="unice-toolbar">
			<div class="toolbar-left">
				<span id="results-count"><?php echo esc_html( $query->found_posts ); ?> items</span>
			</div>
			<div class="toolbar-right">
				<label for="productSort">Sort By</label>
				<div class="sort-select-wrap">
					<select id="productSort" aria-label="Sort products">
						<option value="default" <?php selected( $sort, 'default' ); ?>>Recommended</option>
						<option value="popularity" <?php selected( $sort, 'popularity' ); ?>>Best Selling</option>
						<option value="rating" <?php selected( $sort, 'rating' ); ?>>Top Rated</option>
						<option value="date" <?php selected( $sort, 'date' ); ?>>Newest</option>
						<option value="price" <?php selected( $sort, 'price' ); ?>>Price: Low to High</option>
						<option value="price-desc" <?php selected( $sort, 'price-desc' ); ?>>Price: High to Low</option>
					</select>
				</div>
			</div>
		</div>

		<!-- ════════════════════════════════════════
	   ACTIVE CHIPS
	   ════════════════════════════════════════ -->
		<div class="active-filters" id="active-filters">
			<?php if ( ! empty( $search_query ) ) : ?>
				<span class="filter-chip search-filter-chip" data-search="1">
					<?php echo esc_html( sprintf( __( 'Search: %s', 'unice-hair' ), $search_query ) ); ?>
					<button type="button" class="clear-search-chip" aria-label="<?php esc_attr_e( 'Clear search', 'unice-hair' ); ?>">&times;</button>
				</span>
			<?php endif; ?>

			<?php foreach ( $active_filters as $filter ) : ?>
			<span class="filter-chip" data-tax="<?php echo esc_attr( $filter['tax'] ); ?>" data-slug="<?php echo esc_attr( $filter['slug'] ); ?>">
				<?php echo esc_html( $filter['name'] ); ?>
				<button type="button">&times;</button>
			</span>
			<?php endforeach; ?>
		</div>

		<button type="button" class="mobile-filter-trigger" id="mobileFilterTrigger" aria-controls="productFilterSidebar" aria-expanded="false">
			<i class="fa-solid fa-sliders"></i>
			<span>Filters</span>
		</button>
		<div class="mobile-filter-backdrop" id="mobileFilterBackdrop"></div>

		<div class="archive-layout">

			<!-- ════════════════════════════════════════
		SIDEBAR
		════════════════════════════════════════ -->
			<aside class="filter-sidebar" id="productFilterSidebar">
			<button type="button" class="mobile-filter-close" id="mobileFilterClose" aria-label="Close filters">
					<i class="fa-solid fa-xmark"></i>
					<span>Filters</span>
				</button>

				<form id="product-filter-form" method="get">
					<div class="filter-search">
						<label for="archiveFilterSearch">Search products</label>
						<div class="filter-search-input">
							<i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
							<input type="search" id="archiveFilterSearch" placeholder="Search products..." value="<?php echo esc_attr( $search_query ); ?>" autocomplete="off">
							<button type="button" id="archiveFilterSearchClear" aria-label="Clear search" <?php echo empty( $search_query ) ? 'hidden' : ''; ?>><i class="fa-solid fa-xmark"></i></button>
						</div>
					</div>
					<?php
					// Put Product Categories first
					usort( $filter_taxonomies, function( $a, $b ) {
						if ( $a->name === 'product_cat' ) return -1;
						if ( $b->name === 'product_cat' ) return 1;
						return 0;
					} );

					foreach ( $filter_taxonomies as $tax_obj ) :
					$terms = get_terms( array(
						'taxonomy'   => $tax_obj->name,
						'hide_empty' => true
					) );

					if ( empty( $terms ) || is_wp_error( $terms ) ) continue;

					// Product Categories should always be open
					$is_open = $tax_obj->name === 'product_cat'
						|| ! empty( $_GET[ $tax_obj->name ] )
						|| $tax_obj->name === $archive_context['base_tax'];
					?>

					<div class="filter-group <?php echo $is_open ? 'open' : ''; ?>" data-taxonomy="<?php echo esc_attr( $tax_obj->name ); ?>">

						<button type="button" class="filter-toggle" aria-expanded="<?php echo $is_open ? 'true' : 'false'; ?>">
							<?php echo esc_html( $tax_obj->label ); ?>
							<span class="chevron"></span>
						</button>

						<div class="filter-content">
							<?php foreach ( $terms as $term ) :
							$is_base_term = (
								$archive_context['base_tax'] === $tax_obj->name &&
								$archive_context['base_term'] === $term->slug
							);

							$checked = $is_base_term ||
								(
								! empty( $_GET[ $tax_obj->name ] ) &&
								in_array( $term->slug, (array) $_GET[ $tax_obj->name ], true )
							);
							?>

							<label class="filter-option">
								<input type="checkbox"
									   name="<?php echo esc_attr( $tax_obj->name ); ?>[]"
									   value="<?php echo esc_attr( $term->slug ); ?>"
									   <?php checked( $checked ); ?>>

								<span class="term-name"><?php echo esc_html( $term->name ); ?></span>
								<span class="term-count"><?php echo esc_html( $term->count ); ?></span>
							</label>

							<?php endforeach; ?>
						</div>
					</div>

					<?php endforeach; ?>
				</form>
			</aside>

			<!-- ════════════════════════════════════════
		GRID
		════════════════════════════════════════ -->
			<main class="products-main">
				<div class="products-grid" id="products-grid">
					<?php
					if ( $query->have_posts() ) :
					while ( $query->have_posts() ) :
					$query->the_post();
					global $product;
					if ( ! $product ) continue;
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
					endwhile;
					wp_reset_postdata();
					else :
					?>
					<p style="grid-column:1/-1; text-align:center; padding:60px 0; color:#999;">No products found.</p>
					<?php endif; ?>
				</div>

				<div class="pagination-wrap" id="pagination-wrap">
					<?php
					echo paginate_links( array(
						'total'     => $query->max_num_pages,
						'current'   => $paged,
						'format'    => '?paged=%#%',
						'add_args'  => $add_args,
						'prev_text' => '←',
						'next_text' => '→',
					) );
					?>
				</div>
			</main>
		</div>
	</div>
</div>

<script>
	document.querySelectorAll('.filter-toggle').forEach(function(btn){
		btn.addEventListener('click',function(){
			var group=btn.closest('.filter-group');
			group.classList.toggle('open');
			btn.setAttribute('aria-expanded',group.classList.contains('open'));
		});
	});
</script>

<?php get_footer(); ?>