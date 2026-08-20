<?php
/**
 * The template for displaying 404 pages (not found).
 *
 * @package Unice_Hair
 */

get_header();
?>

<div class="content-area" style="text-align:center;padding:100px 24px;">
	<h1 style="font-size:80px;font-weight:800;color:#eee;"><?php esc_html_e( '404', 'unice-hair' ); ?></h1>
	<h2 style="font-size:28px;font-weight:700;margin-bottom:12px;"><?php esc_html_e( 'Page Not Found', 'unice-hair' ); ?></h2>
	<p style="color:#777;margin-bottom:28px;"><?php esc_html_e( 'The page you are looking for doesn\'t exist or has been moved.', 'unice-hair' ); ?></p>
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-primary" style="background:#111;color:#fff;"><?php esc_html_e( 'Back to Homepage', 'unice-hair' ); ?></a>

	<?php if ( class_exists( 'WooCommerce' ) ) : ?>
		<div style="max-width:400px;margin:24px auto 0;">
			<?php echo get_product_search_form(); ?>
		</div>
	<?php endif; ?>
</div>

<?php
get_footer();
