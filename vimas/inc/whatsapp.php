<?php
/**
 * Integración con WhatsApp: botón flotante, botones de cotización y consulta
 * desde la ficha de producto.
 *
 * El número se configura en Apariencia > Personalizar > WhatsApp
 * (opción "vimas_whatsapp", formato internacional sin "+", ej. 5491112345678).
 * Si está vacío, los enlaces abren WhatsApp para elegir el contacto.
 *
 * @package vimas
 */

defined( 'ABSPATH' ) || exit;

/**
 * Arma un enlace de WhatsApp con mensaje precargado.
 */
function vimas_whatsapp_url( $message = '' ) {
	$number = preg_replace( '/\D/', '', (string) get_theme_mod( 'vimas_whatsapp', '' ) );
	$text   = $message ? $message : __( 'Hola Ferretería Vimas, quiero hacer una consulta.', 'vimas' );
	$base   = $number ? 'https://wa.me/' . $number : 'https://wa.me/';
	return $base . '?text=' . rawurlencode( $text );
}

/**
 * Campo en el Personalizador.
 */
add_action(
	'customize_register',
	function ( $wp_customize ) {
		$wp_customize->add_section( 'vimas_contact', array( 'title' => __( 'WhatsApp', 'vimas' ), 'priority' => 30 ) );
		$wp_customize->add_setting( 'vimas_whatsapp', array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control(
			'vimas_whatsapp',
			array(
				'label'       => __( 'Número de WhatsApp', 'vimas' ),
				'description' => __( 'Formato internacional sin "+". Ej: 5491112345678', 'vimas' ),
				'section'     => 'vimas_contact',
				'type'        => 'text',
			)
		);
	}
);

/**
 * Los botones con clase "vimas-btn-whatsapp" (o href="#whatsapp") apuntan a WhatsApp.
 */
add_filter(
	'render_block',
	function ( $html, $block ) {
		if ( false === strpos( $html, '#whatsapp' ) ) {
			return $html;
		}
		$url = esc_url( vimas_whatsapp_url( __( 'Hola Ferretería Vimas, quiero pedir una cotización.', 'vimas' ) ) );
		return str_replace( 'href="#whatsapp"', 'href="' . $url . '" target="_blank" rel="noopener"', $html );
	},
	10,
	2
);

/**
 * Botón flotante.
 */
add_action(
	'wp_footer',
	function () {
		$url = vimas_whatsapp_url();
		?>
		<a class="vimas-wa-float" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Consultar por WhatsApp', 'vimas' ); ?>">
			<svg viewBox="0 0 32 32" width="28" height="28" aria-hidden="true"><path fill="currentColor" d="M16 3a13 13 0 0 0-11.2 19.6L3 29l6.6-1.7A13 13 0 1 0 16 3zm0 23.6c-2 0-4-.6-5.7-1.6l-.4-.2-3.9 1 1-3.8-.3-.4A10.6 10.6 0 1 1 16 26.6zm5.8-7.9c-.3-.2-1.9-.9-2.2-1s-.5-.2-.7.2l-1 1.2c-.2.2-.4.2-.7.1a8.7 8.7 0 0 1-4.3-3.8c-.3-.6.3-.5.9-1.7.1-.2 0-.4 0-.6l-1-2.4c-.3-.6-.5-.5-.7-.5h-.6a1.2 1.2 0 0 0-.9.4 3.6 3.6 0 0 0-1.1 2.7 6.3 6.3 0 0 0 1.3 3.3 14.4 14.4 0 0 0 5.5 4.9c2 .9 2.9 1 3.9.8a3.3 3.3 0 0 0 2.2-1.5 2.7 2.7 0 0 0 .2-1.5c-.1-.2-.3-.3-.6-.4z"/></svg>
			<span><?php esc_html_e( 'Consultas', 'vimas' ); ?></span>
		</a>
		<?php
	}
);
