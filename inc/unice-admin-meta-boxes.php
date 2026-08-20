<?php
/**
 * Admin Meta Boxes for Single Product Dynamic Content
 * 
 * Add this to your inc/woocommerce.php or a new file included from functions.php
 * This lets you manage badges, Q&A, tutorials, etc. from the product edit screen.
 * 
 * @package Unice_Hair
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add custom product tabs in admin
 */
add_filter( 'woocommerce_product_data_tabs', 'unice_add_product_data_tabs' );
function unice_add_product_data_tabs( $tabs ) {
	$tabs['unice_options'] = array(
		'label'    => __( 'UNice Options', 'unice-hair' ),
		'target'   => 'unice_product_options',
		'class'    => array( 'show_if_variable', 'show_if_simple' ),
		'priority' => 61,
	);
	return $tabs;
}

/**
 * Add custom product fields
 */
add_action( 'woocommerce_product_data_panels', 'unice_product_options_fields' );
function unice_product_options_fields() {
	global $post;
	$product = wc_get_product( $post->ID );
	?>
	<div id="unice_product_options" class="panel woocommerce_options_panel hidden">

		<!-- Coupon Banner -->
		<div class="options_group">
			<p class="form-field">
				<label for="_unice_coupon_banner"><?php esc_html_e( 'Coupon Banner Text', 'unice-hair' ); ?></label>
				<input type="text" class="short" name="_unice_coupon_banner" id="_unice_coupon_banner" 
					value="<?php echo esc_attr( get_post_meta( $post->ID, '_unice_coupon_banner', true ) ); ?>" 
					placeholder="e.g. Grab Your Free Wig & $300 Coupon Bundle!">
			</p>
		</div>

		<!-- Promo Accordion -->
		<div class="options_group">
			<p class="form-field">
				<label for="_unice_promo_accordion"><?php esc_html_e( 'Promo Accordion Text', 'unice-hair' ); ?></label>
				<input type="text" class="short" name="_unice_promo_accordion" id="_unice_promo_accordion" 
					value="<?php echo esc_attr( get_post_meta( $post->ID, '_unice_promo_accordion', true ) ); ?>" 
					placeholder="e.g. Up To $70 OFF | Free Hair Dryer ($199)">
			</p>
		</div>

		<!-- Attribute Badges -->
		<div class="options_group">
			<h4><?php esc_html_e( 'Attribute Option Badges', 'unice-hair' ); ?></h4>
			<p class="description"><?php esc_html_e( 'Add special badges to specific attribute options (e.g. Recommend, Model Same, +$3 Get)', 'unice-hair' ); ?></p>
			<?php
			$all_badge_meta = get_post_meta( $post->ID, '_unice_attr_badges', true );
			if ( ! is_array( $all_badge_meta ) ) $all_badge_meta = array();

			$attributes = $product->get_attributes();
			foreach ( $attributes as $attr_name => $attribute ) {
				$attr_label = wc_attribute_label( $attr_name );
				$attr_slug  = sanitize_title( $attr_name );
				$options = array();
				if ( $attribute->is_taxonomy() ) {
					$terms = wc_get_product_terms( $post->ID, $attr_name, array( 'fields' => 'all' ) );
					foreach ( $terms as $term ) {
						$options[ $term->slug ] = $term->name;
					}
				} else {
					foreach ( $attribute->get_options() as $opt ) {
						$options[ sanitize_title( $opt ) ] = $opt;
					}
				}
				?>
				<div style="margin: 10px 0; padding: 10px; background: #f0f0f1; border-radius: 4px;">
					<strong><?php echo esc_html( $attr_label ); ?></strong>
					<?php foreach ( $options as $opt_slug => $opt_name ) : 
						$badge_key = $attr_slug . '_' . $opt_slug;
						$current_badge = isset( $all_badge_meta[ $badge_key ] ) ? $all_badge_meta[ $badge_key ] : '';
					?>
					<p class="form-field" style="margin: 5px 0;">
						<label style="width: 150px;"><?php echo esc_html( $opt_name ); ?></label>
						<input type="text" class="short" 
							name="_unice_attr_badges[<?php echo esc_attr( $badge_key ); ?>]" 
							value="<?php echo esc_attr( $current_badge ); ?>" 
							placeholder="Badge text (e.g. Recommend)">
					</p>
					<?php endforeach; ?>
				</div>
				<?php
			}
			?>
		</div>

		<!-- Love Features -->
		<div class="options_group">
			<h4><?php esc_html_e( '"Why You\'ll Love It" Features', 'unice-hair' ); ?></h4>
			<div id="unice-love-features">
				<?php
				$love_features = get_post_meta( $post->ID, '_unice_love_features', true );
				if ( ! empty( $love_features ) && is_array( $love_features ) ) {
					foreach ( $love_features as $i => $feature ) {
						?>
						<div class="love-feature-row" style="display:flex;gap:10px;margin-bottom:8px;">
							<input type="text" name="_unice_love_features[<?php echo $i; ?>][title]" 
								value="<?php echo esc_attr( $feature['title'] ); ?>" placeholder="Feature Title" style="width:200px;">
							<input type="text" name="_unice_love_features[<?php echo $i; ?>][desc]" 
								value="<?php echo esc_attr( $feature['desc'] ); ?>" placeholder="Feature Description" style="flex:1;">
							<button type="button" class="button remove-love-feature">Remove</button>
						</div>
						<?php
					}
				}
				?>
			</div>
			<button type="button" class="button" id="add-love-feature">+ Add Feature</button>
			<script>
			(function($) {
				var count = $('#unice-love-features .love-feature-row').length;
				$('#add-love-feature').on('click', function() {
					var html = '<div class="love-feature-row" style="display:flex;gap:10px;margin-bottom:8px;">' +
						'<input type="text" name="_unice_love_features[' + count + '][title]" placeholder="Feature Title" style="width:200px;">' +
						'<input type="text" name="_unice_love_features[' + count + '][desc]" placeholder="Feature Description" style="flex:1;">' +
						'<button type="button" class="button remove-love-feature">Remove</button></div>';
					$('#unice-love-features').append(html);
					count++;
				});
				$('#unice-love-features').on('click', '.remove-love-feature', function() {
					$(this).closest('.love-feature-row').remove();
				});
			})(jQuery);
			</script>
		</div>

		<!-- Video Gallery -->
		<div class="options_group">
			<h4><?php esc_html_e( 'Video Gallery (See It In Action)', 'unice-hair' ); ?></h4>
			<div id="unice-video-gallery">
				<?php
				$videos = get_post_meta( $post->ID, '_unice_video_gallery', true );
				if ( ! empty( $videos ) && is_array( $videos ) ) {
					foreach ( $videos as $i => $video ) {
						?>
						<div class="video-row" style="display:flex;gap:10px;margin-bottom:8px;">
							<input type="url" name="_unice_video_gallery[<?php echo $i; ?>][thumb]" 
								value="<?php echo esc_attr( $video['thumb'] ); ?>" placeholder="Thumbnail URL" style="flex:1;">
							<input type="url" name="_unice_video_gallery[<?php echo $i; ?>][url]" 
								value="<?php echo esc_attr( $video['url'] ); ?>" placeholder="Video URL" style="flex:1;">
							<button type="button" class="button remove-video">Remove</button>
						</div>
						<?php
					}
				}
				?>
			</div>
			<button type="button" class="button" id="add-video">+ Add Video</button>
			<script>
			(function($) {
				var vcount = $('#unice-video-gallery .video-row').length;
				$('#add-video').on('click', function() {
					var html = '<div class="video-row" style="display:flex;gap:10px;margin-bottom:8px;">' +
						'<input type="url" name="_unice_video_gallery[' + vcount + '][thumb]" placeholder="Thumbnail URL" style="flex:1;">' +
						'<input type="url" name="_unice_video_gallery[' + vcount + '][url]" placeholder="Video URL" style="flex:1;">' +
						'<button type="button" class="button remove-video">Remove</button></div>';
					$('#unice-video-gallery').append(html);
					vcount++;
				});
				$('#unice-video-gallery').on('click', '.remove-video', function() {
					$(this).closest('.video-row').remove();
				});
			})(jQuery);
			</script>
		</div>

		<!-- Q&A Items -->
		<div class="options_group">
			<h4><?php esc_html_e( 'Q&A Items', 'unice-hair' ); ?></h4>
			<div id="unice-qa-items">
				<?php
				$qa_items = get_post_meta( $post->ID, '_unice_qa_items', true );
				if ( ! empty( $qa_items ) && is_array( $qa_items ) ) {
					foreach ( $qa_items as $i => $qa ) {
						?>
						<div class="qa-row" style="margin-bottom:12px;padding:10px;background:#f6f7f7;border-radius:4px;">
							<p><input type="text" name="_unice_qa_items[<?php echo $i; ?>][question]" 
								value="<?php echo esc_attr( $qa['question'] ); ?>" placeholder="Question" style="width:100%;"></p>
							<p><textarea name="_unice_qa_items[<?php echo $i; ?>][answer]" placeholder="Answer" style="width:100%;" rows="2"><?php echo esc_textarea( $qa['answer'] ); ?></textarea></p>
							<p style="display:flex;gap:10px;">
								<input type="text" name="_unice_qa_items[<?php echo $i; ?>][answered_by]" 
									value="<?php echo esc_attr( $qa['answered_by'] ?? 'UNice Official' ); ?>" placeholder="Answered By" style="width:200px;">
								<input type="text" name="_unice_qa_items[<?php echo $i; ?>][date]" 
									value="<?php echo esc_attr( $qa['date'] ?? date('M j, Y') ); ?>" placeholder="Date" style="width:150px;">
								<button type="button" class="button remove-qa">Remove</button>
							</p>
						</div>
						<?php
					}
				}
				?>
			</div>
			<button type="button" class="button" id="add-qa">+ Add Q&A</button>
			<script>
			(function($) {
				var qcount = $('#unice-qa-items .qa-row').length;
				$('#add-qa').on('click', function() {
					var html = '<div class="qa-row" style="margin-bottom:12px;padding:10px;background:#f6f7f7;border-radius:4px;">' +
						'<p><input type="text" name="_unice_qa_items[' + qcount + '][question]" placeholder="Question" style="width:100%;"></p>' +
						'<p><textarea name="_unice_qa_items[' + qcount + '][answer]" placeholder="Answer" style="width:100%;" rows="2"></textarea></p>' +
						'<p style="display:flex;gap:10px;">' +
						'<input type="text" name="_unice_qa_items[' + qcount + '][answered_by]" value="UNice Official" placeholder="Answered By" style="width:200px;">' +
						'<input type="text" name="_unice_qa_items[' + qcount + '][date]" value="<?php echo date('M j, Y'); ?>" placeholder="Date" style="width:150px;">' +
						'<button type="button" class="button remove-qa">Remove</button></p></div>';
					$('#unice-qa-items').append(html);
					qcount++;
				});
				$('#unice-qa-items').on('click', '.remove-qa', function() {
					$(this).closest('.qa-row').remove();
				});
			})(jQuery);
			</script>
		</div>

		<!-- Tutorials -->
		<div class="options_group">
			<h4><?php esc_html_e( 'Tutorial Videos', 'unice-hair' ); ?></h4>
			<div id="unice-tutorials">
				<?php
				$tutorials = get_post_meta( $post->ID, '_unice_tutorials', true );
				if ( ! empty( $tutorials ) && is_array( $tutorials ) ) {
					foreach ( $tutorials as $i => $tut ) {
						?>
						<div class="tutorial-row" style="display:flex;gap:10px;margin-bottom:8px;flex-wrap:wrap;">
							<input type="url" name="_unice_tutorials[<?php echo $i; ?>][thumb]" 
								value="<?php echo esc_attr( $tut['thumb'] ); ?>" placeholder="Thumbnail URL" style="width:200px;">
							<input type="text" name="_unice_tutorials[<?php echo $i; ?>][title]" 
								value="<?php echo esc_attr( $tut['title'] ); ?>" placeholder="Title" style="width:150px;">
							<input type="text" name="_unice_tutorials[<?php echo $i; ?>][subtitle]" 
								value="<?php echo esc_attr( $tut['subtitle'] ); ?>" placeholder="Subtitle" style="flex:1;min-width:150px;">
							<input type="number" name="_unice_tutorials[<?php echo $i; ?>][likes]" 
								value="<?php echo esc_attr( $tut['likes'] ); ?>" placeholder="Likes" style="width:80px;">
							<button type="button" class="button remove-tutorial">Remove</button>
						</div>
						<?php
					}
				}
				?>
			</div>
			<button type="button" class="button" id="add-tutorial">+ Add Tutorial</button>
			<script>
			(function($) {
				var tcount = $('#unice-tutorials .tutorial-row').length;
				$('#add-tutorial').on('click', function() {
					var html = '<div class="tutorial-row" style="display:flex;gap:10px;margin-bottom:8px;flex-wrap:wrap;">' +
						'<input type="url" name="_unice_tutorials[' + tcount + '][thumb]" placeholder="Thumbnail URL" style="width:200px;">' +
						'<input type="text" name="_unice_tutorials[' + tcount + '][title]" placeholder="Title" style="width:150px;">' +
						'<input type="text" name="_unice_tutorials[' + tcount + '][subtitle]" placeholder="Subtitle" style="flex:1;min-width:150px;">' +
						'<input type="number" name="_unice_tutorials[' + tcount + '][likes]" placeholder="Likes" style="width:80px;">' +
						'<button type="button" class="button remove-tutorial">Remove</button></div>';
					$('#unice-tutorials').append(html);
					tcount++;
				});
				$('#unice-tutorials').on('click', '.remove-tutorial', function() {
					$(this).closest('.tutorial-row').remove();
				});
			})(jQuery);
			</script>
		</div>

	</div>
	<?php
}

/**
 * Save custom product fields
 */
add_action( 'woocommerce_process_product_meta', 'unice_save_product_options' );
function unice_save_product_options( $post_id ) {
	$fields = array(
		'_unice_coupon_banner',
		'_unice_promo_accordion',
	);
	foreach ( $fields as $field ) {
		if ( isset( $_POST[ $field ] ) ) {
			update_post_meta( $post_id, $field, sanitize_text_field( $_POST[ $field ] ) );
		}
	}

	// Attribute badges
	if ( isset( $_POST['_unice_attr_badges'] ) && is_array( $_POST['_unice_attr_badges'] ) ) {
		$badges = array_map( 'sanitize_text_field', $_POST['_unice_attr_badges'] );
		update_post_meta( $post_id, '_unice_attr_badges', $badges );
	}

	// Love features
	if ( isset( $_POST['_unice_love_features'] ) && is_array( $_POST['_unice_love_features'] ) ) {
		$features = array();
		foreach ( $_POST['_unice_love_features'] as $feature ) {
			if ( ! empty( $feature['title'] ) ) {
				$features[] = array(
					'title' => sanitize_text_field( $feature['title'] ),
					'desc'  => sanitize_textarea_field( $feature['desc'] ),
				);
			}
		}
		update_post_meta( $post_id, '_unice_love_features', $features );
	}

	// Video gallery
	if ( isset( $_POST['_unice_video_gallery'] ) && is_array( $_POST['_unice_video_gallery'] ) ) {
		$videos = array();
		foreach ( $_POST['_unice_video_gallery'] as $video ) {
			if ( ! empty( $video['thumb'] ) ) {
				$videos[] = array(
					'thumb' => esc_url_raw( $video['thumb'] ),
					'url'   => esc_url_raw( $video['url'] ),
				);
			}
		}
		update_post_meta( $post_id, '_unice_video_gallery', $videos );
	}

	// Q&A items
	if ( isset( $_POST['_unice_qa_items'] ) && is_array( $_POST['_unice_qa_items'] ) ) {
		$qa_items = array();
		foreach ( $_POST['_unice_qa_items'] as $qa ) {
			if ( ! empty( $qa['question'] ) ) {
				$qa_items[] = array(
					'question'    => sanitize_text_field( $qa['question'] ),
					'answer'      => sanitize_textarea_field( $qa['answer'] ),
					'answered_by' => sanitize_text_field( $qa['answered_by'] ),
					'date'        => sanitize_text_field( $qa['date'] ),
				);
			}
		}
		update_post_meta( $post_id, '_unice_qa_items', $qa_items );
	}

	// Tutorials
	if ( isset( $_POST['_unice_tutorials'] ) && is_array( $_POST['_unice_tutorials'] ) ) {
		$tutorials = array();
		foreach ( $_POST['_unice_tutorials'] as $tut ) {
			if ( ! empty( $tut['thumb'] ) ) {
				$tutorials[] = array(
					'thumb'    => esc_url_raw( $tut['thumb'] ),
					'title'    => sanitize_text_field( $tut['title'] ),
					'subtitle' => sanitize_text_field( $tut['subtitle'] ),
					'likes'    => intval( $tut['likes'] ),
				);
			}
		}
		update_post_meta( $post_id, '_unice_tutorials', $tutorials );
	}
}

/**
 * Helper: Get attribute badges in the format the template expects
 * Add this filter so the template can use get_post_meta easily
 */
add_filter( 'unice_get_attr_badge', 'unice_get_attribute_badge', 10, 3 );
function unice_get_attribute_badge( $badge, $product_id, $attribute_name ) {
	$all_badges = get_post_meta( $product_id, '_unice_attr_badges', true );
	if ( ! is_array( $all_badges ) ) return array();

	$attr_slug = sanitize_title( $attribute_name );
	$result = array( 'badges' => array(), 'guide' => '' );

	foreach ( $all_badges as $key => $value ) {
		if ( strpos( $key, $attr_slug . '_' ) === 0 ) {
			$opt_slug = substr( $key, strlen( $attr_slug ) + 1 );
			$result['badges'][ $opt_slug ] = $value;
		}
	}

	return $result;
}