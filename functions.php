<?php
/**
 * Unice Hair theme functions and definitions.
 *
 * @package Unice_Hair
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'UNICE_VERSION', '1.2.57' );

/**
 * Theme setup.
 */
function unice_setup() {
	load_theme_textdomain( 'unice-hair', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 60,
		'width'       => 200,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'align-wide' );

	// WooCommerce support.
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus( array(
		'primary' => __( 'Primary Menu (Wigs / Bundles / Sale — supports mega menu sub-items)', 'unice-hair' ),
		'footer'  => __( 'Footer Menu', 'unice-hair' ),
	) );
}
add_action( 'after_setup_theme', 'unice_setup' );

/**
 * Set the content width in pixels.
 */
function unice_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'unice_content_width', 1400 );
}
add_action( 'after_setup_theme', 'unice_content_width', 0 );

/**
 * Register widget areas (footer columns + shop sidebar).
 */
function unice_widgets_init() {
	register_sidebar( array(
		'name'          => __( 'Footer Column 1 — Shop Links', 'unice-hair' ),
		'id'            => 'footer-1',
		'before_widget' => '<div class="footer-col">',
		'after_widget'  => '</div>',
		'before_title'  => '<h5>',
		'after_title'   => '</h5>',
	) );
	register_sidebar( array(
		'name'          => __( 'Footer Column 2 — Help Links', 'unice-hair' ),
		'id'            => 'footer-2',
		'before_widget' => '<div class="footer-col">',
		'after_widget'  => '</div>',
		'before_title'  => '<h5>',
		'after_title'   => '</h5>',
	) );
	register_sidebar( array(
		'name'          => __( 'Footer Column 3 — Company Links', 'unice-hair' ),
		'id'            => 'footer-3',
		'before_widget' => '<div class="footer-col">',
		'after_widget'  => '</div>',
		'before_title'  => '<h5>',
		'after_title'   => '</h5>',
	) );
	register_sidebar( array(
		'name'          => __( 'Footer Column 4 — Contact', 'unice-hair' ),
		'id'            => 'footer-4',
		'before_widget' => '<div class="footer-col">',
		'after_widget'  => '</div>',
		'before_title'  => '<h5>',
		'after_title'   => '</h5>',
	) );
	register_sidebar( array(
		'name'          => __( 'Shop Sidebar', 'unice-hair' ),
		'id'            => 'shop-sidebar',
		'before_widget' => '<div class="widget">',
		'after_widget'  => '</div>',
		'before_title'  => '<h5>',
		'after_title'   => '</h5>',
	) );
}
add_action( 'widgets_init', 'unice_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function unice_scripts() {
	wp_enqueue_style( 'unice-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap', array(), null );
	wp_enqueue_style( 'font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css', array(), '6.5.0' );
	wp_enqueue_style( 'unice-style', get_stylesheet_uri(), array(), UNICE_VERSION );

	wp_enqueue_script( 'unice-navigation', get_template_directory_uri() . '/js/navigation.js', array(), UNICE_VERSION, true );
	wp_enqueue_script( 'unice-main', get_template_directory_uri() . '/js/main.js', array( 'jquery' ), UNICE_VERSION, true );

	wp_localize_script( 'unice-main', 'uniceData', array(
		'ajaxUrl'           => admin_url( 'admin-ajax.php' ),
		'cartUrl'           => function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '',
		'isShop'            => function_exists( 'is_shop' ),
		// Our own endpoint (see inc/woocommerce.php) — unlike WooCommerce's
		// core wc-ajax=add_to_cart, this one actually reads variation_id and
		// attribute_* fields, so adding a specific variation works.
		'addToCartUrl'      => admin_url( 'admin-ajax.php?action=unice_add_to_cart' ),
		'addToCartNonce'    => wp_create_nonce( 'unice_add_to_cart' ),
		'filterNonce'       => wp_create_nonce( 'unice_filter_nonce' ),
	) );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'unice_scripts' );

/**
 * Register block editor / Gutenberg alignment support etc. and misc cleanup.
 */
function unice_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">' . "\n", esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'unice_pingback_header' );

/**
 * Fallback menu if no "primary" menu has been assigned yet in Appearance > Menus.
 */
function unice_default_menu() {
	echo '<ul><li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'unice-hair' ) . '</a></li>';
	if ( class_exists( 'WooCommerce' ) ) {
		echo '<li><a href="' . esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ) . '">' . esc_html__( 'Shop', 'unice-hair' ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Required includes.
 */
require get_template_directory() . '/inc/class-nav-walkers.php';
require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/woocommerce.php';
require get_template_directory() . '/inc/customizer.php';


// ─── 1. Identify which taxonomies become filters ───
function unice_get_filter_taxonomies() {
	$taxonomies = get_object_taxonomies( 'product', 'objects' );

	// Exclude system taxonomies. Add more if needed.
	$exclude = apply_filters( 'unice_filter_exclude_taxonomies', array(
		'product_type',
		'product_visibility',
		'product_shipping_class',
	) );

	$filters = array();
	foreach ( $taxonomies as $name => $obj ) {
		if ( ! in_array( $name, $exclude, true ) && $obj->public ) {
			$filters[] = $obj;
		}
	}

	// Sort by label for consistent order
	usort( $filters, function( $a, $b ) {
		return strcasecmp( $a->label, $b->label );
	} );

	return apply_filters( 'unice_filter_taxonomies', $filters );
}

// ─── 2. Calculate sale percentage ───
function unice_get_sale_percent( $product ) {
	if ( ! $product->is_on_sale() ) return false;

	$regular = (float) $product->get_regular_price();
	$sale    = (float) $product->get_sale_price();

	if ( $regular <= 0 ) return false;

	return round( ( ( $regular - $sale ) / $regular ) * 100 );
}

// ─── 3. Product filter AJAX ───
// The filter JavaScript lives in js/main.js, which is already enqueued above.
// Keeping the endpoint here avoids loading a second/non-existent filter script.

add_action( 'wp_ajax_unice_filter_products', 'unice_ajax_filter_products' );
add_action( 'wp_ajax_nopriv_unice_filter_products', 'unice_ajax_filter_products' );

function unice_ajax_filter_products() {
	check_ajax_referer( 'unice_filter_nonce', 'nonce' );

	$paged = max( 1, intval( $_POST['paged'] ?? 1 ) );

	$search = isset( $_POST['search'] )
		? sanitize_text_field( wp_unslash( $_POST['search'] ) )
		: '';

	$sort = isset( $_POST['sort'] )
		? sanitize_key( wp_unslash( $_POST['sort'] ) )
		: 'default';

	/* ─── Decode JSON filter payload ─── */
	$raw_filters = isset( $_POST['filters'] ) ? json_decode( wp_unslash( $_POST['filters'] ), true ) : array();
	if ( ! is_array( $raw_filters ) ) {
		$raw_filters = array();
	}

	$tax_query      = array( 'relation' => 'AND' );
	$active_filters = array();

	$filter_taxonomies = unice_get_filter_taxonomies();

	foreach ( $filter_taxonomies as $tax_obj ) {
		$tax_name = $tax_obj->name;

		if ( ! empty( $raw_filters[ $tax_name ] ) && is_array( $raw_filters[ $tax_name ] ) ) {
			$slugs = array_map( 'sanitize_title', $raw_filters[ $tax_name ] );

			if ( ! empty( $slugs ) ) {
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
	}

	$args = array(
		'post_type'      => 'product',
		'posts_per_page' => 12,
		'paged'          => $paged,
		'post_status'    => 'publish',
	);

	if ( ! empty( $search ) ) {
		$args['s'] = $search;
	}

	/* Keep sorting identical for initial archive loads and AJAX filtering. */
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

	/* ─── Render chips ─── */
	ob_start();

	if ( ! empty( $search ) ) {
		echo '<span class="filter-chip search-filter-chip" data-search="1">';
		echo esc_html( sprintf( __( 'Search: %s', 'unice-hair' ), $search ) );
		echo ' <button type="button" class="clear-search-chip" aria-label="' . esc_attr__( 'Clear search', 'unice-hair' ) . '">&times;</button>';
		echo '</span>';
	}

	foreach ( $active_filters as $filter ) {
		echo '<span class="filter-chip" data-tax="' . esc_attr( $filter['tax'] ) . '" data-slug="' . esc_attr( $filter['slug'] ) . '">';
		echo esc_html( $filter['name'] ) . ' <button type="button">&times;</button></span>';
	}

	$chips_html = ob_get_clean();

	/* ─── Render products ─── */
	ob_start();
	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			global $product;
			if ( ! $product ) {
				continue;
			}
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
		}
		wp_reset_postdata();
	} else {
		echo '<p style="grid-column:1/-1; text-align:center; padding:60px 0; color:#999;">No products found matching your filters.</p>';
	}
	$products_html = ob_get_clean();

	/* ─── Render pagination ─── */
	ob_start();
	echo paginate_links( array(
		'total'     => $query->max_num_pages,
		'current'   => $paged,
		'format'    => '?paged=%#%',
		'prev_text' => '←',
		'next_text' => '→',
	) );
	$pagination_html = ob_get_clean();

	wp_send_json_success( array(
		'products'   => $products_html,
		'pagination' => $pagination_html,
		'chips'      => $chips_html,
		'count'      => $query->found_posts,
	) );
}

function unice_load_fonts() {
	wp_enqueue_style( 'google-fonts-cormorant', 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap', false );
}
add_action( 'wp_enqueue_scripts', 'unice_load_fonts' );