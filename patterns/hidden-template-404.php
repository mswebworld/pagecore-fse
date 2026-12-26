<?php
/**
 * Title: Hidden 404 Template Content
 * Slug: pagecorefse/hidden-template-404
 * Categories: text
 * Inserter: no
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|pc-80","bottom":"var:preset|spacing|pc-80","left":"var:preset|spacing|pc-30","right":"var:preset|spacing|pc-30"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--pc-80);padding-right:var(--wp--preset--spacing--pc-30);padding-bottom:var(--wp--preset--spacing--pc-80);padding-left:var(--wp--preset--spacing--pc-30)"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pc-40"}},"layout":{"type":"constrained","contentSize":"720px","justifyContent":"center"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pc-20"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"center","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"align":"center","style":{"typography":{"fontWeight":"700"}},"fontSize":"display"} -->
<p class="has-text-align-center has-display-font-size" style="font-weight:700">404</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","level":1,"fontSize":"xx-large"} -->
<h1 class="wp-block-heading has-text-align-center has-xx-large-font-size"><?php esc_html_e( 'This page couldn’t be found', 'pagecore-fse' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","fontSize":"large"} -->
<p class="has-text-align-center has-large-font-size"><?php esc_html_e( 'The page may have moved or the address may be incorrect. Search the site or return to the homepage.', 'pagecore-fse' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"constrained","contentSize":"560px","justifyContent":"center"}} -->
<div class="wp-block-group"><!-- wp:search <?php echo wp_json_encode( array( 'label' => __( 'Search', 'pagecore-fse' ), 'showLabel' => false, 'placeholder' => __( 'Search the site…', 'pagecore-fse' ), 'buttonText' => __( 'Search', 'pagecore-fse' ), 'buttonUseIcon' => true, 'width' => 100, 'widthUnit' => '%' ) ); ?> /--></div>
<!-- /wp:group -->

<!-- wp:group {"backgroundColor":"pc-accent","textColor":"pc-accent-text","style":{"border":{"radius":"var:preset|border-radius|pc-4"},"spacing":{"padding":{"top":"0.75rem","right":"1.5rem","bottom":"0.75rem","left":"1.5rem"}}},"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-group has-pc-accent-text-color has-pc-accent-background-color has-text-color has-background" style="border-radius:var(--wp--preset--border-radius--pc-4);padding-top:0.75rem;padding-right:1.5rem;padding-bottom:0.75rem;padding-left:1.5rem"><!-- wp:navigation {"overlayMenu":"never","textColor":"pc-accent-text","layout":{"type":"flex","justifyContent":"center"}} --><!-- wp:home-link <?php echo wp_json_encode( array( 'label' => __( 'Back to home', 'pagecore-fse' ) ) ); ?> /--><!-- /wp:navigation --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
