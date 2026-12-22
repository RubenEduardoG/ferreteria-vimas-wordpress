<?php
/**
 * Contenido de demostración: configuración de la tienda, categorías,
 * productos con imágenes y páginas institucionales.
 *
 * Uso:  wp vimas import-demo
 * o desde PHP: vimas_import_demo();
 *
 * Es idempotente: si se corre dos veces no duplica contenido.
 *
 * @package vimas
 */

defined( 'ABSPATH' ) || exit;

/**
 * Datos del catálogo de demostración.
 */
function vimas_demo_catalog() {
	return array(
		'categories' => array(
			'fijaciones'              => array( 'Fijaciones y bulonería', 'Bulones, tornillos, tuercas, arandelas y tarugos por unidad o por caja.' ),
			'herramientas-electricas' => array( 'Herramientas eléctricas', 'Amoladoras, taladros y accesorios para uso profesional.' ),
			'herramientas-manuales'   => array( 'Herramientas manuales', 'Llaves, pinzas, sierras y herramientas de mano.' ),
			'abrasivos-y-corte'       => array( 'Abrasivos y corte', 'Discos de corte, flap y desbaste para metal y acero inoxidable.' ),
			'seguridad-industrial'    => array( 'Seguridad industrial', 'Elementos de protección personal para planta y obra.' ),
			'medicion'                => array( 'Medición y nivelación', 'Cintas métricas, niveles y escuadras.' ),
		),
		'products'   => array(
			array( 'VIM-FIJ-001', 'Bulón hexagonal galvanizado 1/2" x 3" grado 5 (caja x 50)', 'fijaciones', 'bulon', 38900, null, true, 'Bulón de cabeza hexagonal con rosca parcial, galvanizado para uso en estructuras, maquinaria y montajes. Incluye 50 unidades.', array( 'Medida' => '1/2" x 3"', 'Grado' => '5', 'Terminación' => 'Galvanizado', 'Presentación' => 'Caja x 50' ) ),
			array( 'VIM-FIJ-002', 'Tornillo autoperforante punta mecha 14 x 1" (caja x 100)', 'fijaciones', 'tornillo', 9800, null, false, 'Tornillo autoperforante para chapa y perfiles de hasta 3 mm. Cabeza hexagonal con arandela.', array( 'Medida' => '14 x 1"', 'Punta' => 'Mecha', 'Presentación' => 'Caja x 100' ) ),
			array( 'VIM-FIJ-003', 'Tarugo de nylon N° 8 con tope (bolsa x 100)', 'fijaciones', 'tarugo', 4200, null, false, 'Tarugo de nylon con aletas antigiro, para ladrillo macizo y hormigón.', array( 'Medida' => 'N° 8', 'Material' => 'Nylon', 'Presentación' => 'Bolsa x 100' ) ),
			array( 'VIM-ELE-001', 'Amoladora angular 115 mm 850 W', 'herramientas-electricas', 'amoladora', 89900, 79900, true, 'Amoladora angular para corte y desbaste, con empuñadura lateral, protector regulable y bloqueo de eje para cambio rápido de disco.', array( 'Potencia' => '850 W', 'Disco' => '115 mm', 'Velocidad' => '11.000 rpm', 'Garantía' => '12 meses' ) ),
			array( 'VIM-ELE-002', 'Taladro percutor 13 mm 750 W', 'herramientas-electricas', 'taladro', 112500, null, true, 'Taladro percutor con mandril de 13 mm, velocidad variable y reversa. Ideal para mampostería, madera y metal.', array( 'Potencia' => '750 W', 'Mandril' => '13 mm', 'Función' => 'Percutor / reversa', 'Garantía' => '12 meses' ) ),
			array( 'VIM-MAN-001', 'Llave combinada 19 mm cromo vanadio', 'herramientas-manuales', 'llave', 8600, null, false, 'Llave combinada boca fija y estriada de 12 puntas, acero cromo vanadio con terminación satinada.', array( 'Medida' => '19 mm', 'Material' => 'Cromo vanadio' ) ),
			array( 'VIM-MAN-002', 'Pinza universal 8" aislada 1000 V', 'herramientas-manuales', 'pinza', 14300, null, true, 'Pinza universal con mangos aislados para trabajos eléctricos de hasta 1000 V.', array( 'Largo' => '8"', 'Aislación' => '1000 V' ) ),
			array( 'VIM-MAN-003', 'Arco de sierra con hoja bimetálica 12"', 'herramientas-manuales', 'sierra', 16900, null, false, 'Arco de sierra tensado con hoja bimetálica de 24 dientes por pulgada para corte de metales.', array( 'Hoja' => '12" bimetálica', 'Dientes' => '24 TPI' ) ),
			array( 'VIM-ABR-001', 'Disco de corte para metal 115 x 1 mm (caja x 25)', 'abrasivos-y-corte', 'disco', 27500, null, true, 'Disco de corte extrafino para acero y acero inoxidable. Corte rápido y limpio, con mínima rebaba.', array( 'Medida' => '115 x 1 x 22,2 mm', 'Uso' => 'Metal / inoxidable', 'Presentación' => 'Caja x 25' ) ),
			array( 'VIM-ABR-002', 'Disco flap zirconio 115 mm grano 60', 'abrasivos-y-corte', 'flap', 3900, 3500, true, 'Disco flap de óxido de zirconio para desbaste y terminación de soldaduras.', array( 'Medida' => '115 mm', 'Grano' => '60', 'Abrasivo' => 'Zirconio' ) ),
			array( 'VIM-SEG-001', 'Casco de seguridad con arnés de cremallera', 'seguridad-industrial', 'casco', 11700, null, true, 'Casco de polietileno de alta densidad con arnés regulable por cremallera y ranuras para accesorios.', array( 'Material' => 'Polietileno', 'Ajuste' => 'Cremallera', 'Color' => 'Amarillo' ) ),
			array( 'VIM-SEG-002', 'Guantes de vaqueta reforzados (par)', 'seguridad-industrial', 'guantes', 5900, null, false, 'Guantes de cuero vacuno con refuerzo en palma, para manipulación de materiales y tareas generales.', array( 'Material' => 'Vaqueta', 'Talle' => 'Único' ) ),
			array( 'VIM-SEG-003', 'Anteojos de seguridad claros antiempañantes', 'seguridad-industrial', 'anteojos', 3400, null, true, 'Anteojos livianos con lente de policarbonato claro, tratamiento antiempañante y protección lateral.', array( 'Lente' => 'Policarbonato claro', 'Tratamiento' => 'Antiempañante' ) ),
			array( 'VIM-MED-001', 'Cinta métrica 8 m x 25 mm con freno', 'medicion', 'cinta', 12800, null, false, 'Cinta métrica con carcasa engomada, freno y gancho reforzado.', array( 'Largo' => '8 m', 'Ancho' => '25 mm' ) ),
			array( 'VIM-MED-002', 'Nivel de aluminio 60 cm 3 burbujas', 'medicion', 'nivel', 18400, null, false, 'Nivel de perfil de aluminio con tres burbujas: horizontal, vertical y 45°.', array( 'Largo' => '60 cm', 'Burbujas' => '3' ) ),
		),
	);
}

/**
 * Sube una imagen del tema a la biblioteca de medios (una sola vez).
 */
function vimas_demo_attachment( $file ) {
	$existing = get_posts(
		array(
			'post_type'   => 'attachment',
			'meta_key'    => '_vimas_demo_file',
			'meta_value'  => $file,
			'numberposts' => 1,
			'fields'      => 'ids',
		)
	);
	if ( $existing ) {
		return (int) $existing[0];
	}
	$src = get_theme_file_path( 'assets/demo/' . $file );
	if ( ! file_exists( $src ) ) {
		return 0;
	}
	$upload = wp_upload_bits( 'vimas-' . $file, null, file_get_contents( $src ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( ! empty( $upload['error'] ) ) {
		return 0;
	}
	$id = wp_insert_attachment(
		array(
			'post_mime_type' => 'image/jpeg',
			'post_title'     => sanitize_title( $file ),
			'post_status'    => 'inherit',
		),
		$upload['file']
	);
	require_once ABSPATH . 'wp-admin/includes/image.php';
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
	update_post_meta( $id, '_vimas_demo_file', $file );
	return $id;
}

/**
 * Crea o actualiza una página por slug.
 */
function vimas_demo_page( $slug, $title, $content, $template = '' ) {
	$page = get_page_by_path( $slug );
	$data = array(
		'post_title'   => $title,
		'post_name'    => $slug,
		'post_content' => $content,
		'post_status'  => 'publish',
		'post_type'    => 'page',
	);
	if ( $page ) {
		$data['ID'] = $page->ID;
		$id         = wp_update_post( $data );
	} else {
		$id = wp_insert_post( $data );
	}
	if ( $template ) {
		update_post_meta( $id, '_wp_page_template', $template );
	}
	return $id;
}

/**
 * Importa todo el contenido de demostración.
 */
function vimas_import_demo() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return new WP_Error( 'vimas_no_woo', 'WooCommerce no está activo.' );
	}

	// Ajustes generales y de la tienda (Argentina, pesos, sin decimales).
	update_option( 'blogname', 'Ferretería Vimas' );
	update_option( 'blogdescription', 'Ferretería industrial · Sitio de demostración' );
	update_option( 'woocommerce_default_country', 'AR:B' );
	update_option( 'woocommerce_currency', 'ARS' );
	update_option( 'woocommerce_currency_pos', 'left_space' );
	update_option( 'woocommerce_price_thousand_sep', '.' );
	update_option( 'woocommerce_price_decimal_sep', ',' );
	update_option( 'woocommerce_price_num_decimals', 0 );
	update_option( 'woocommerce_coming_soon', 'no' );
	update_option( 'woocommerce_store_pages_only', 'no' );
	update_option( 'woocommerce_onboarding_profile', array( 'skipped' => true ) );
	update_option( 'woocommerce_task_list_hidden', 'yes' );
	update_option( 'woocommerce_demo_store', 'no' );
	update_option( 'woocommerce_enable_reviews', 'no' );
	update_option( 'woocommerce_cod_settings', array( 'enabled' => 'yes', 'title' => 'Pago en el mostrador o al recibir (demo)', 'description' => 'Sitio de demostración: el pedido no se procesa ni se cobra.' ) );

	// Enlaces permanentes legibles en español.
	update_option( 'permalink_structure', '/%postname%/' );
	update_option(
		'woocommerce_permalinks',
		array(
			'product_base'  => '/producto',
			'category_base' => 'categoria-producto',
			'tag_base'      => 'etiqueta-producto',
		)
	);

	$catalog = vimas_demo_catalog();

	// Categorías.
	$cat_ids = array();
	foreach ( $catalog['categories'] as $slug => $c ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( ! $term ) {
			$res  = wp_insert_term( $c[0], 'product_cat', array( 'slug' => $slug, 'description' => $c[1] ) );
			$tid  = is_wp_error( $res ) ? 0 : $res['term_id'];
		} else {
			$tid = $term->term_id;
			wp_update_term( $tid, 'product_cat', array( 'name' => $c[0], 'description' => $c[1] ) );
		}
		$cat_ids[ $slug ] = $tid;
	}

	// Productos.
	foreach ( $catalog['products'] as $order => $p ) {
		list( $sku, $name, $cat, $img, $price, $sale, $featured, $desc, $attrs ) = $p;
		$id      = wc_get_product_id_by_sku( $sku );
		$product = $id ? wc_get_product( $id ) : new WC_Product_Simple();
		$product->set_name( $name );
		$product->set_sku( $sku );
		$product->set_status( 'publish' );
		$product->set_regular_price( (string) $price );
		$product->set_sale_price( $sale ? (string) $sale : '' );
		$product->set_featured( (bool) $featured );
		$product->set_menu_order( $order );
		$product->set_short_description( $desc );
		$product->set_description( '<p>' . esc_html( $desc ) . '</p><p>Sitio de demostración: producto, precio y stock ficticios.</p>' );
		$product->set_category_ids( array( $cat_ids[ $cat ] ) );
		$product->set_manage_stock( true );
		$product->set_stock_quantity( 20 + ( $order * 7 ) % 60 );
		$product->set_image_id( vimas_demo_attachment( $img . '.jpg' ) );

		$wc_attrs = array();
		foreach ( $attrs as $label => $value ) {
			$a = new WC_Product_Attribute();
			$a->set_name( $label );
			$a->set_options( array( $value ) );
			$a->set_visible( true );
			$wc_attrs[] = $a;
		}
		$product->set_attributes( $wc_attrs );
		$product->save();
	}

	// Imagen de cada categoría: la del primer producto de esa categoría.
	foreach ( $catalog['products'] as $p ) {
		$tid = $cat_ids[ $p[2] ];
		if ( $tid && ! get_term_meta( $tid, 'thumbnail_id', true ) ) {
			update_term_meta( $tid, 'thumbnail_id', vimas_demo_attachment( $p[3] . '.jpg' ) );
		}
	}

	// Páginas de WooCommerce con slugs en español.
	foreach ( array( 'shop' => array( 'tienda', 'Productos' ), 'cart' => array( 'carrito', 'Carrito' ), 'checkout' => array( 'finalizar-compra', 'Finalizar compra' ), 'myaccount' => array( 'mi-cuenta', 'Mi cuenta' ) ) as $key => $info ) {
		$pid = wc_get_page_id( $key );
		if ( $pid > 0 ) {
			wp_update_post( array( 'ID' => $pid, 'post_name' => $info[0], 'post_title' => $info[1] ) );
		}
	}

	// Páginas institucionales.
	vimas_demo_page( 'empresas', 'Empresas', vimas_demo_page_empresas() );
	vimas_demo_page( 'nosotros', 'Nosotros', vimas_demo_page_nosotros() );
	vimas_demo_page( 'contacto', 'Contacto', '<!-- wp:pattern {"slug":"vimas/contacto"} /-->', 'page-wide' );

	update_option( 'show_on_front', 'posts' );
	flush_rewrite_rules();

	return true;
}

/**
 * Contenido de la página Empresas.
 */
function vimas_demo_page_empresas() {
	return <<<'HTML'
<!-- wp:paragraph {"fontSize":"l"} -->
<p class="has-l-font-size">Trabajamos con plantas industriales, talleres de mantenimiento, metalúrgicas y constructoras de la zona norte del Gran Buenos Aires.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Cómo trabajamos</h2>
<!-- /wp:heading -->

<!-- wp:list {"ordered":true,"className":"vimas-steps"} -->
<ol class="wp-block-list vimas-steps"><!-- wp:list-item -->
<li><strong>Nos mandás tu listado</strong> por WhatsApp o correo, en Excel, PDF o una foto del pedido.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Cotizamos en el día</strong> con precios por volumen y te proponemos equivalentes si algo no está en stock.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Preparamos y entregamos</strong> en tu planta con remito, o lo retirás en el mostrador.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Facturamos</strong> con factura A y, si tenés cuenta corriente, pagás a 30 días.</li>
<!-- /wp:list-item --></ol>
<!-- /wp:list -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Pedidos recurrentes</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Para consumos fijos de mantenimiento (discos, EPP, bulonería) armamos un pedido programado semanal o quincenal y te avisamos antes de cada entrega.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"vimas-btn-whatsapp"} -->
<div class="wp-block-button vimas-btn-whatsapp"><a class="wp-block-button__link wp-element-button" href="#whatsapp">Pedir alta de cuenta corriente</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
HTML;
}

/**
 * Contenido de la página Nosotros.
 */
function vimas_demo_page_nosotros() {
	return <<<'HTML'
<!-- wp:paragraph {"fontSize":"l"} -->
<p class="has-l-font-size">Ferretería Vimas es un negocio ficticio creado para este sitio de demostración. Representa a una ferretería industrial de barrio que vende tanto en el mostrador como online.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>El sitio muestra un tema de WordPress hecho a medida (tema de bloques, sin constructores visuales), integrado con WooCommerce para el catálogo y el carrito, y con WhatsApp para las consultas y las cotizaciones de empresas.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Qué incluye este tema</h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"vimas-checklist vimas-checklist--dark"} -->
<ul class="wp-block-list vimas-checklist vimas-checklist--dark"><!-- wp:list-item -->
<li>Diseño propio: paleta, tipografías y patrones de bloques editables desde el editor del sitio.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Tienda WooCommerce: categorías, fichas con especificaciones, ofertas y carrito.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>WhatsApp: botón flotante, cotización para empresas y consulta desde cada producto con el código precargado.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Responsive, tipografías alojadas en el propio sitio y sin dependencias externas.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
HTML;
}

/**
 * Comando WP-CLI.
 */
if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'vimas import-demo',
		function () {
			$r = vimas_import_demo();
			if ( is_wp_error( $r ) ) {
				WP_CLI::error( $r->get_error_message() );
			}
			WP_CLI::success( 'Contenido de demostración importado.' );
		}
	);
}
