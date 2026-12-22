<?php
/**
 * Title: Productos destacados
 * Slug: vimas/destacados
 * Categories: woo-commerce
 */
?>
<!-- wp:group {"className":"vimas-featured","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|60"}}},"backgroundColor":"white","layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group vimas-featured has-white-background-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"className":"vimas-section-head","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group vimas-section-head"><!-- wp:heading {"fontSize":"xxl"} -->
<h2 class="wp-block-heading has-xxl-font-size">Lo más pedido en planta</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="/tienda/">Ver más productos →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:shortcode -->
[products limit="8" columns="4" visibility="featured" orderby="menu_order" order="ASC"]
<!-- /wp:shortcode --></div>
<!-- /wp:group -->
