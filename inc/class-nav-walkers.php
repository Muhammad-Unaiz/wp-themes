<?php
/**
 * Custom nav menu walker that turns top-level menu items with children
 * into mega-menu dropdowns (children auto-flow into 3 CSS columns —
 * see .mega-menu in style.css). Give a menu item nested children in
 * Appearance > Menus and it becomes a mega menu automatically.
 *
 * @package Unice_Hair
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Unice_Mega_Menu_Walker extends Walker_Nav_Menu {

	public function start_lvl( &$output, $depth = 0, $args = null ) {
		if ( 0 === $depth ) {
			$output .= '<div class="mega-menu">';
			$output .= '<ul class="sub-menu">';
		} else {
			$output .= '<ul class="sub-menu">';
		}
	}

	public function end_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '</ul>';
		if ( 0 === $depth ) {
			$output .= '</div>';
		}
	}

	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$classes = empty( $item->classes ) ? array() : (array) $item->classes;

		if ( 0 === $depth && in_array( 'menu-item-has-children', $classes, true ) ) {
			$classes[] = 'has-mega';
		}

		$class_names = implode( ' ', array_filter( $classes ) );
		$output     .= '<li class="' . esc_attr( $class_names ) . '">';

		$atts           = array();
		$atts['href']   = ! empty( $item->url ) ? $item->url : '';
		$atts['target'] = ! empty( $item->target ) ? $item->target : '';
		$atts['rel']    = ! empty( $item->xfn ) ? $item->xfn : '';

		$attributes = '';
		foreach ( $atts as $attr => $value ) {
			if ( ! empty( $value ) ) {
				$attributes .= ' ' . $attr . '="' . esc_attr( $value ) . '"';
			}
		}

		$title = apply_filters( 'the_title', $item->title, $item->ID );

		$output .= '<a' . $attributes . '>' . esc_html( $title );
		if ( 0 === $depth && in_array( 'menu-item-has-children', $classes, true ) ) {
			$output .= ' <i class="fa fa-chevron-down"></i>';
		}
		$output .= '</a>';
	}

	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		$output .= '</li>';
	}
}
