<?php
/**
 * Title: Beneficios
 * Slug: vimas/beneficios
 * Categories: text
 */
$items = array(
	array( 'Entrega en el día', 'Pedidos confirmados antes de las 12 h salen el mismo día a toda la zona norte.' ),
	array( 'Precios por volumen', 'Escalas de descuento por caja y por bulto para compras de planta y obra.' ),
	array( 'Asesoramiento técnico', 'Te ayudamos a elegir la medida, el grado del bulón o el disco correcto.' ),
	array( 'Cuenta corriente', 'Para empresas con alta de cliente: pagás a 30 días con factura A.' ),
);
?>
<!-- wp:group {"className":"vimas-benefits","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"backgroundColor":"safety","layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group vimas-benefits has-safety-background-color has-background" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:columns -->
<div class="wp-block-columns">
<?php foreach ( $items as $i => $item ) : ?>
<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"vimas-benefits__num"} -->
<p class="vimas-benefits__num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( $item[0] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"s"} -->
<p class="has-s-font-size"><?php echo esc_html( $item[1] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->
<?php endforeach; ?>
</div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
