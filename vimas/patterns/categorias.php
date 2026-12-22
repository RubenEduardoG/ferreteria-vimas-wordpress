<?php
/**
 * Title: Grilla de categorías
 * Slug: vimas/categorias
 * Categories: query
 */
$cats = array(
	'fijaciones'              => array( 'Fijaciones y bulonería', 'Bulones, tornillos, tuercas, arandelas y tarugos.' ),
	'herramientas-electricas' => array( 'Herramientas eléctricas', 'Amoladoras, taladros y accesorios.' ),
	'herramientas-manuales'   => array( 'Herramientas manuales', 'Llaves, pinzas, sierras y juegos completos.' ),
	'abrasivos-y-corte'       => array( 'Abrasivos y corte', 'Discos de corte, flap y desbaste.' ),
	'seguridad-industrial'    => array( 'Seguridad industrial', 'Cascos, guantes, anteojos y más EPP.' ),
	'medicion'                => array( 'Medición y nivelación', 'Cintas métricas, niveles y escuadras.' ),
);
?>
<!-- wp:group {"className":"vimas-cats","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group vimas-cats" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:group {"className":"vimas-section-head","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group vimas-section-head"><!-- wp:heading {"fontSize":"xxl"} -->
<h2 class="wp-block-heading has-xxl-font-size">Comprá por rubro</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="/tienda/">Ver todo el catálogo →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:html -->
<div class="vimas-cat-grid">
<?php foreach ( $cats as $slug => $c ) : ?>
	<a class="vimas-cat-card" href="/categoria-producto/<?php echo esc_attr( $slug ); ?>/">
		<img src="<?php echo esc_url( get_theme_file_uri( "assets/img/cat-$slug.svg" ) ); ?>" alt="" width="120" height="120" loading="lazy">
		<span class="vimas-cat-card__title"><?php echo esc_html( $c[0] ); ?></span>
		<span class="vimas-cat-card__text"><?php echo esc_html( $c[1] ); ?></span>
	</a>
<?php endforeach; ?>
</div>
<!-- /wp:html --></div>
<!-- /wp:group -->
