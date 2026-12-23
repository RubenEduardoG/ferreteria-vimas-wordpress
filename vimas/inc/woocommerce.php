<?php
/**
 * Ajustes de WooCommerce para el tema.
 *
 * @package vimas
 */

defined( 'ABSPATH' ) || exit;

/**
 * Botón "Consultar por WhatsApp" en la ficha de producto, debajo de "Agregar al carrito".
 * Funciona tanto con plantillas de bloques como con plantillas clásicas.
 */
function vimas_product_whatsapp_button() {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return '';
	}
	$msg = sprintf(
		/* translators: 1: product name, 2: SKU */
		__( 'Hola Ferretería Vimas, quiero consultar por: %1$s (código %2$s).', 'vimas' ),
		$product->get_name(),
		$product->get_sku() ? $product->get_sku() : '-'
	);
	return '<p class="vimas-product-wa"><a class="vimas-product-wa__btn" href="' . esc_url( vimas_whatsapp_url( $msg ) ) . '" target="_blank" rel="noopener">' .
		esc_html__( 'Consultar stock o precio por cantidad', 'vimas' ) . '</a></p>';
}

add_filter(
	'render_block_woocommerce/add-to-cart-form',
	function ( $html ) {
		return $html . vimas_product_whatsapp_button();
	}
);

add_action(
	'woocommerce_after_add_to_cart_form',
	function () {
		if ( ! wp_is_block_theme() ) {
			echo vimas_product_whatsapp_button(); // phpcs:ignore WordPress.Security.EscapeOutput
		}
	}
);

/**
 * Nota de IVA junto al precio en la ficha.
 */
add_filter(
	'render_block_woocommerce/product-price',
	function ( $html, $block ) {
		if ( is_product() && empty( $block['attrs']['isDescendentOfQueryLoop'] ) ) {
			$html .= '<p class="vimas-price-note">' . esc_html__( 'Precio final con IVA. Consultá descuentos por caja o bulto.', 'vimas' ) . '</p>';
		}
		return $html;
	},
	10,
	2
);

/**
 * Textos en español aunque el sitio no tenga instalado el paquete de idioma.
 */
add_filter(
	'gettext_woocommerce',
	function ( $translation, $text ) {
		static $map = array(
			'Add to cart'      => 'Agregar al carrito',
			'Sale!'            => 'Oferta',
			'Read more'        => 'Ver más',
			'Select options'   => 'Ver opciones',
			'Description'      => 'Descripción',
			'Related products' => 'Productos relacionados',
			'SKU:'             => 'Código:',
			'Category:'        => 'Categoría:',
			'Categories:'      => 'Categorías:',
			'In stock'         => 'En stock',
			'Out of stock'     => 'Sin stock',
			'Additional information' => 'Especificaciones',
			'Showing all %d results' => 'Mostrando %d productos',
			'Default sorting'  => 'Orden predeterminado',
			'Sort by price: low to high' => 'Precio: menor a mayor',
			'Sort by price: high to low' => 'Precio: mayor a menor',
			'Sort by latest'   => 'Más nuevos',
			'Sort by popularity' => 'Más vendidos',
			'Shop'             => 'Tienda',
			'Home'             => 'Inicio',
			'Sale'             => 'Oferta',
			'Showing the single result' => 'Mostrando el único producto',
			'Breadcrumb'       => 'Ruta de navegación',
			'Previous'         => 'Anterior',
			'Next'             => 'Siguiente',
		);
		if ( 0 === strpos( get_locale(), 'es' ) && $translation !== $text ) {
			return $translation; // Ya traducido por el paquete de idioma.
		}
		return isset( $map[ $text ] ) ? $map[ $text ] : $translation;
	},
	10,
	2
);

add_filter(
	'gettext_with_context_woocommerce',
	function ( $translation, $text ) {
		$map = array( 'Home' => 'Inicio', 'Sale' => 'Oferta' );
		return ( $translation === $text && isset( $map[ $text ] ) ) ? $map[ $text ] : $translation;
	},
	10,
	2
);

add_filter(
	'ngettext_woocommerce',
	function ( $translation, $single, $plural, $number ) {
		if ( $translation !== $single && $translation !== $plural ) {
			return $translation;
		}
		$map = array(
			'Showing all %1$d result' => array( 'Mostrando %1$d producto', 'Mostrando los %1$d productos' ),
		);
		if ( isset( $map[ $single ] ) ) {
			return 1 === (int) $number ? $map[ $single ][0] : $map[ $single ][1];
		}
		return $translation;
	},
	10,
	4
);

/**
 * Cuatro productos por fila y ocho relacionados máximo.
 */
add_filter( 'loop_shop_columns', fn() => 4 );
add_filter(
	'woocommerce_output_related_products_args',
	function ( $args ) {
		$args['posts_per_page'] = 4;
		$args['columns']        = 4;
		return $args;
	}
);
