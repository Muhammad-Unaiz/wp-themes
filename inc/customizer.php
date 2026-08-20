<?php
/**
 * Customizer settings for the Unice Hair theme.
 * Lets store owners edit the homepage hero slides and announcement bar
 * without touching code.
 *
 * @package Unice_Hair
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function unice_customize_register( $wp_customize ) {

	/* ===== Announcement Bar ===== */
	$wp_customize->add_section( 'unice_announcement', array(
		'title'    => __( 'Announcement Bar', 'unice-hair' ),
		'priority' => 25,
	) );

	for ( $i = 1; $i <= 3; $i++ ) {
		$wp_customize->add_setting( "unice_announcement_{$i}_text", array(
			'default'           => '',
			'sanitize_callback' => 'wp_kses_post',
		) );
		$wp_customize->add_control( "unice_announcement_{$i}_text", array(
			'label'   => sprintf( __( 'Slide %d Text', 'unice-hair' ), $i ),
			'section' => 'unice_announcement',
			'type'    => 'text',
		) );
		$wp_customize->add_setting( "unice_announcement_{$i}_link", array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( "unice_announcement_{$i}_link", array(
			'label'   => sprintf( __( 'Slide %d Link (optional)', 'unice-hair' ), $i ),
			'section' => 'unice_announcement',
			'type'    => 'url',
		) );
	}

	/* ===== Hero Slider (2 slides) ===== */
	$wp_customize->add_section( 'unice_hero', array(
		'title'    => __( 'Homepage Hero Slider', 'unice-hair' ),
		'priority' => 26,
	) );

	for ( $i = 1; $i <= 2; $i++ ) {
		$wp_customize->add_setting( "unice_hero_{$i}_image", array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, "unice_hero_{$i}_image", array(
			'label'   => sprintf( __( 'Slide %d Background Image', 'unice-hair' ), $i ),
			'section' => 'unice_hero',
		) ) );

		$wp_customize->add_setting( "unice_hero_{$i}_badge", array(
			'default'           => 1 === $i ? __( 'Bestselling Style', 'unice-hair' ) : __( 'New Arrival', 'unice-hair' ),
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( "unice_hero_{$i}_badge", array(
			'label'   => sprintf( __( 'Slide %d Badge Text', 'unice-hair' ), $i ),
			'section' => 'unice_hero',
			'type'    => 'text',
		) );

		$wp_customize->add_setting( "unice_hero_{$i}_heading", array(
			'default'           => 1 === $i ? __( 'Effortless Glueless Wigs', 'unice-hair' ) : __( 'Summer Color Collection', 'unice-hair' ),
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( "unice_hero_{$i}_heading", array(
			'label'   => sprintf( __( 'Slide %d Heading', 'unice-hair' ), $i ),
			'section' => 'unice_hero',
			'type'    => 'text',
		) );

		$wp_customize->add_setting( "unice_hero_{$i}_subheading", array(
			'default'           => __( 'Premium human hair, ready to wear in minutes.', 'unice-hair' ),
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( "unice_hero_{$i}_subheading", array(
			'label'   => sprintf( __( 'Slide %d Subheading', 'unice-hair' ), $i ),
			'section' => 'unice_hero',
			'type'    => 'text',
		) );

		$wp_customize->add_setting( "unice_hero_{$i}_button_text", array(
			'default'           => __( 'Shop Now', 'unice-hair' ),
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( "unice_hero_{$i}_button_text", array(
			'label'   => sprintf( __( 'Slide %d Button Text', 'unice-hair' ), $i ),
			'section' => 'unice_hero',
			'type'    => 'text',
		) );

		$wp_customize->add_setting( "unice_hero_{$i}_button_link", array(
			'default'           => function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : '#',
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( "unice_hero_{$i}_button_link", array(
			'label'   => sprintf( __( 'Slide %d Button Link', 'unice-hair' ), $i ),
			'section' => 'unice_hero',
			'type'    => 'url',
		) );
	}
}
add_action( 'customize_register', 'unice_customize_register' );
