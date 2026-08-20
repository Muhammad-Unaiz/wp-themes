<?php
/**
 * The main template file — blog post listing / fallback template.
 *
 * @package Unice_Hair
 */

get_header();
?>

<div class="content-area">
	<?php if ( have_posts() ) : ?>

		<?php if ( is_home() && ! is_front_page() ) : ?>
			<header class="page-title-bar"><h1><?php single_post_title(); ?></h1></header>
		<?php endif; ?>

		<div class="blog-grid" style="display:grid;grid-template-columns:repeat(3,1fr);gap:24px;margin:40px 0;">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'why-card' ); ?>>
					<a href="<?php the_permalink(); ?>">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'medium_large', array( 'style' => 'width:100%;border-radius:10px;margin-bottom:16px;' ) ); ?>
						<?php endif; ?>
						<h4><?php the_title(); ?></h4>
					</a>
					<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
					<a href="<?php the_permalink(); ?>" class="cat-link" style="color:#6b3fa0;"><?php esc_html_e( 'Read More', 'unice-hair' ); ?> <i class="fa fa-arrow-right"></i></a>
				</article>
				<?php
			endwhile;
			?>
		</div>

		<div class="woocommerce-pagination">
			<?php the_posts_pagination(); ?>
		</div>

	<?php else : ?>
		<p><?php esc_html_e( 'Nothing found.', 'unice-hair' ); ?></p>
	<?php endif; ?>
</div>

<?php
get_footer();
