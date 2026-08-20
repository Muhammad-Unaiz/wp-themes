<?php
/**
 * The template for displaying comments.
 *
 * @package Unice_Hair
 */

if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="comments-area">

	<?php if ( have_comments() ) : ?>
		<h3 class="comments-title">
			<?php
			$comment_count = get_comments_number();
			printf(
				esc_html( _n( '%1$s Comment', '%1$s Comments', $comment_count, 'unice-hair' ) ),
				esc_html( number_format_i18n( $comment_count ) )
			);
			?>
		</h3>

		<ul class="comment-list" style="list-style:none;">
			<?php
			wp_list_comments( array(
				'style'      => 'ul',
				'short_ping' => true,
			) );
			?>
		</ul>

		<?php the_comments_pagination(); ?>

	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
		<p class="no-comments"><?php esc_html_e( 'Comments are closed.', 'unice-hair' ); ?></p>
	<?php endif; ?>

	<?php comment_form(); ?>

</div>
