<?php
/**
 * Search form used in the header search box (non-WooCommerce fallback).
 *
 * @package Unice_Hair
 */
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<input type="text" name="s" placeholder="<?php echo esc_attr_x( 'Search…', 'placeholder', 'unice-hair' ); ?>" value="<?php echo get_search_query(); ?>" />
	<button type="submit"><i class="fa fa-search"></i></button>
</form>
