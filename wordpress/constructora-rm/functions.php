<?php
defined( 'ABSPATH' ) || exit;

define( 'RM_VERSION', '2.1.0' );

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
} );

add_action( 'wp_enqueue_scripts', function () {
	$uri = get_template_directory_uri();
	wp_enqueue_style( 'rm', $uri . '/assets/css/rm.css', array(), RM_VERSION );
	$louize = get_template_directory() . '/assets/fonts/louize-regular.woff2';
	if ( file_exists( $louize ) ) {
		$css  = '@font-face{font-family:"Louize";src:url(' . esc_url( $uri . '/assets/fonts/louize-regular.woff2' ) . ') format("woff2");font-weight:400;font-style:normal;font-display:swap}';
		if ( file_exists( get_template_directory() . '/assets/fonts/louize-italic.woff2' ) ) {
			$css .= '@font-face{font-family:"Louize";src:url(' . esc_url( $uri . '/assets/fonts/louize-italic.woff2' ) . ') format("woff2");font-weight:400;font-style:italic;font-display:swap}';
		}
		wp_add_inline_style( 'rm', $css );
	}
	wp_enqueue_script( 'rm', $uri . '/assets/js/rm.js', array(), RM_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	if ( ! is_admin() ) {
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'global-styles' );
		wp_dequeue_style( 'classic-theme-styles' );
	}
}, 20 );

add_action( 'wp_head', function () {
	echo '<link rel="icon" href="' . esc_url( get_template_directory_uri() . '/assets/img/favicon.png' ) . '">' . "\n";
}, 2 );

remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );

add_filter( 'document_title_separator', function () {
	return '·';
} );

add_filter( 'pre_get_document_title', function ( $title ) {
	return is_front_page() ? 'Constructora RM · Arquitectura, cálculo y obra en Buenos Aires' : $title;
} );
