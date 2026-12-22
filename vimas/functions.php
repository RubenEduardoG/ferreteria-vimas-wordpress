<?php
/**
 * Vimas Industrial: funciones del tema.
 *
 * @package vimas
 */

defined( 'ABSPATH' ) || exit;

define( 'VIMAS_VERSION', '1.0.0' );

require_once get_theme_file_path( 'inc/whatsapp.php' );
require_once get_theme_file_path( 'inc/woocommerce.php' );
require_once get_theme_file_path( 'inc/demo-content.php' );

/**
 * Soportes del tema.
 */
add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'editor-styles' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'woocommerce' );
		add_theme_support( 'wc-product-gallery-zoom' );
		add_theme_support( 'wc-product-gallery-lightbox' );
		add_editor_style( 'assets/css/vimas.css' );
	}
);

/**
 * Estilos y scripts del frontend.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'vimas', get_theme_file_uri( 'assets/css/vimas.css' ), array(), VIMAS_VERSION );
	}
);

/**
 * Los templates usan rutas relativas ("/tienda/", "/categoria-producto/x/").
 * Las convertimos en enlaces reales para que el sitio funcione en cualquier
 * instalación, incluida una subcarpeta o WordPress Playground.
 */
function vimas_fix_links( $html ) {
	if ( false === strpos( $html, 'href="/' ) ) {
		return $html;
	}
	return preg_replace_callback(
		'#href="/([^"/][^"]*)?"#',
		function ( $m ) {
			$path = isset( $m[1] ) ? $m[1] : '';
			if ( preg_match( '#^categoria-producto/([^/]+)/?$#', $path, $c ) ) {
				$term = get_term_by( 'slug', $c[1], 'product_cat' );
				if ( $term && ! is_wp_error( $term ) ) {
					return 'href="' . esc_url( get_term_link( $term ) ) . '"';
				}
			}
			if ( 'tienda/' === $path && function_exists( 'wc_get_page_permalink' ) ) {
				return 'href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '"';
			}
			return 'href="' . esc_url( home_url( '/' . $path ) ) . '"';
		},
		$html
	);
}
add_filter( 'render_block', 'vimas_fix_links', 20 );

/**
 * Los bloques de shortcode dentro de plantillas no pasan por the_content;
 * los procesamos acá para que funcionen en la portada.
 */
add_filter(
	'render_block_core/shortcode',
	function ( $html ) {
		return do_shortcode( $html );
	}
);
