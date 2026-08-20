<?php
/**
 * The sidebar containing the main widget area.
 *
 * @package Unice_Hair
 */

if ( ! is_active_sidebar( 'shop-sidebar' ) ) {
	return;
}
?>
<aside id="secondary" class="widget-area" style="max-width:300px;">
	<?php dynamic_sidebar( 'shop-sidebar' ); ?>
</aside>
