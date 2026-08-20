<?php
/**
 * The template for displaying single blog posts.
 *
 * @package Unice_Hair
 */

get_header();
?>

<div class="content-area">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<header class="page-title-bar" style="margin-left:-24px;margin-right:-24px;">
				<h1><?php the_title(); ?></h1>
				<p style="color:#888;font-size:13px;margin-top:8px;">
					<?php echo esc_html( get_the_date() ); ?> &nbsp;·&nbsp; <?php the_author(); ?>
					<?php if ( class_exists( 'WooCommerce' ) ) : ?>
						&nbsp;·&nbsp; <?php the_category( ', ' ); ?>
					<?php endif; ?>
				</p>
			</header>

			<div class="page-content" style="max-width:900px;margin:0 auto;">
				<?php if ( has_post_thumbnail() ) : ?>
					<div style="margin-bottom:24px;border-radius:16px;overflow:hidden;"><?php the_post_thumbnail( 'large', array( 'style' => 'width:100%;' ) ); ?></div>
				<?php endif; ?>

				<?php the_content(); ?>

				<?php
				wp_link_pages( array(
					'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'unice-hair' ),
					'after'  => '</div>',
				) );
				?>
			</div>

			<div style="max-width:900px;margin:40px auto 0;">
				<?php comments_template(); ?>
			</div>
		</article>
		<?php
	endwhile;
	?>
</div>

<?php
get_footer();
