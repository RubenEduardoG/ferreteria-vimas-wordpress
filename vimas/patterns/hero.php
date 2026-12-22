<?php
/**
 * Title: Portada principal
 * Slug: vimas/hero
 * Categories: banner
 * Inserter: true
 */
$img = esc_url( get_theme_file_uri( 'assets/img/hero.svg' ) );
?>
<!-- wp:group {"className":"vimas-hero","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"steel","textColor":"white","layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group vimas-hero has-white-color has-steel-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"55%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%"><!-- wp:paragraph {"className":"vimas-kicker"} -->
<p class="vimas-kicker">Ferretería industrial · Zona norte GBA</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"textColor":"white","fontSize":"huge"} -->
<h1 class="wp-block-heading has-white-color has-text-color has-huge-font-size">Todo lo que tu planta necesita, <span class="vimas-mark">en un solo mostrador</span></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"concrete","fontSize":"l"} -->
<p class="has-concrete-color has-text-color has-l-font-size">Bulonería, herramientas, abrasivos y elementos de protección personal con stock propio, precios por volumen y entrega en el día.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--30)"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/tienda/">Ver catálogo</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline vimas-btn-whatsapp"} -->
<div class="wp-block-button is-style-outline vimas-btn-whatsapp"><a class="wp-block-button__link wp-element-button" href="#whatsapp">Cotizar por WhatsApp</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:list {"className":"vimas-hero__facts","fontSize":"s"} -->
<ul class="wp-block-list vimas-hero__facts has-s-font-size"><!-- wp:list-item -->
<li>Factura A y B</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Cuenta corriente para empresas</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Retiro en mostrador en 2 horas</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"45%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%"><!-- wp:image {"sizeSlug":"full","className":"vimas-hero__art"} -->
<figure class="wp-block-image size-full vimas-hero__art"><img src="<?php echo $img; ?>" alt="Ilustración de herramientas y elementos de seguridad industrial"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
