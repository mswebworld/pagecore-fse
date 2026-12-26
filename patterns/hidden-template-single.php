<?php
/**
 * Title: Hidden Single Post Template Content
 * Slug: pagecorefse/hidden-template-single
 * Categories: text
 * Inserter: no
 */
?>
<!-- wp:group {"align":"full","className":"is-style-section-1","style":{"spacing":{"padding":{"top":"var:preset|spacing|pc-60","bottom":"var:preset|spacing|pc-60","left":"var:preset|spacing|pc-30","right":"var:preset|spacing|pc-30"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-section-1" style="padding-top:var(--wp--preset--spacing--pc-60);padding-right:var(--wp--preset--spacing--pc-30);padding-bottom:var(--wp--preset--spacing--pc-60);padding-left:var(--wp--preset--spacing--pc-30)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|pc-30"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","flexWrap":"nowrap"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pc-20"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pc-20"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:post-terms {"term":"category","fontSize":"small"} /-->

<!-- wp:post-date {"fontSize":"small"} /--></div>
<!-- /wp:group -->

<!-- wp:post-title {"level":1} /-->

</div>
<!-- /wp:group -->

<!-- wp:breadcrumbs {"fontSize":"small"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|pc-70","bottom":"var:preset|spacing|pc-70","left":"var:preset|spacing|pc-30","right":"var:preset|spacing|pc-30"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--pc-70);padding-right:var(--wp--preset--spacing--pc-30);padding-bottom:var(--wp--preset--spacing--pc-70);padding-left:var(--wp--preset--spacing--pc-30)"><!-- wp:columns {"verticalAlignment":"top","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|pc-60","left":"var:preset|spacing|pc-50"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-top"><!-- wp:column {"verticalAlignment":"top","width":"70%"} -->
<div class="wp-block-column is-vertically-aligned-top" style="flex-basis:70%"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pc-50"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:post-featured-image {"aspectRatio":"16/9","style":{"border":{"radius":{"topLeft":"var:preset|border-radius|pc-4","topRight":"var:preset|border-radius|pc-4","bottomLeft":"var:preset|border-radius|pc-4","bottomRight":"var:preset|border-radius|pc-4"}}}} /-->

<!-- wp:group {"layout":{"type":"constrained","justifyContent":"left"}} -->
<div class="wp-block-group"><!-- wp:post-content {"layout":{"type":"constrained"}} /--></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pc-20"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:post-terms <?php echo wp_json_encode( array( 'term' => 'category', 'prefix' => sprintf( '<strong>%s</strong> ', esc_html__( 'Categories:', 'pagecore-fse' ) ), 'style' => array( 'typography' => array( 'fontWeight' => '400' ) ), 'fontSize' => 'small' ) ); ?> /-->

<!-- wp:post-terms <?php echo wp_json_encode( array( 'term' => 'post_tag', 'prefix' => sprintf( '<strong>%s</strong> ', esc_html__( 'Tags:', 'pagecore-fse' ) ), 'style' => array( 'typography' => array( 'fontWeight' => '400' ) ), 'fontSize' => 'small' ) ); ?> /--></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|pc-40"},"blockGap":"var:preset|spacing|pc-30"},"border":{"top":{"color":"var:preset|color|pc-border","width":"1px"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","flexWrap":"nowrap"}} -->
<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--pc-border);border-top-width:1px;padding-top:var(--wp--preset--spacing--pc-40)"><!-- wp:heading {"level":2,"fontSize":"large"} -->
<h2 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'About the author', 'pagecore-fse' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pc-30"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:avatar {"size":64} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pc-20"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'Written by', 'pagecore-fse' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:post-author-name {"isLink":true,"fontSize":"medium"} /-->

<!-- wp:post-author-biography {"fontSize":"small"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:columns {"verticalAlignment":"stretch","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|pc-30"}}}} -->
<div class="wp-block-columns are-vertically-aligned-stretch"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|pc-30","right":"var:preset|spacing|pc-30","bottom":"var:preset|spacing|pc-30","left":"var:preset|spacing|pc-30"},"blockGap":"var:preset|spacing|pc-20"},"border":{"width":"1px","color":"var:preset|color|pc-border","radius":"var:preset|border-radius|pc-4"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group has-border-color" style="border-color:var(--wp--preset--color--pc-border);border-width:1px;border-radius:var(--wp--preset--border-radius--pc-4);padding-top:var(--wp--preset--spacing--pc-30);padding-right:var(--wp--preset--spacing--pc-30);padding-bottom:var(--wp--preset--spacing--pc-30);padding-left:var(--wp--preset--spacing--pc-30)"><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'Previous article', 'pagecore-fse' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:post-navigation-link {"type":"previous","label":"","showTitle":true,"arrow":"arrow","fontSize":"large"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|pc-30","right":"var:preset|spacing|pc-30","bottom":"var:preset|spacing|pc-30","left":"var:preset|spacing|pc-30"},"blockGap":"var:preset|spacing|pc-20"},"border":{"width":"1px","color":"var:preset|color|pc-border","radius":"var:preset|border-radius|pc-4"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group has-border-color" style="border-color:var(--wp--preset--color--pc-border);border-width:1px;border-radius:var(--wp--preset--border-radius--pc-4);padding-top:var(--wp--preset--spacing--pc-30);padding-right:var(--wp--preset--spacing--pc-30);padding-bottom:var(--wp--preset--spacing--pc-30);padding-left:var(--wp--preset--spacing--pc-30)"><!-- wp:paragraph {"align":"right","fontSize":"small"} -->
<p class="has-text-align-right has-small-font-size"><?php esc_html_e( 'Next article', 'pagecore-fse' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:post-navigation-link {"textAlign":"right","type":"next","label":"","showTitle":true,"arrow":"arrow","fontSize":"large"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:comments {"style":{"spacing":{"blockGap":"var:preset|spacing|pc-30"}}} -->
<div class="wp-block-comments"><!-- wp:comments-title {"level":2,"fontSize":"large"} /-->

<!-- wp:comment-template -->
<!-- wp:group {"style":{"spacing":{"padding":{"bottom":"var:preset|spacing|pc-40"},"blockGap":"var:preset|spacing|pc-20"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","flexWrap":"nowrap"}} -->
<div class="wp-block-group" style="padding-bottom:var(--wp--preset--spacing--pc-40)"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pc-20"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:comment-author-name {"fontSize":"medium"} /-->

<!-- wp:comment-date {"fontSize":"small"} /--></div>
<!-- /wp:group -->

<!-- wp:comment-content /-->

<!-- wp:comment-reply-link {"fontSize":"small"} /--></div>
<!-- /wp:group -->
<!-- /wp:comment-template -->

<!-- wp:comments-pagination {"layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:comments-pagination-previous /-->

<!-- wp:comments-pagination-numbers /-->

<!-- wp:comments-pagination-next /-->
<!-- /wp:comments-pagination -->

<!-- wp:post-comments-form /--></div>
<!-- /wp:comments --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"top","width":"30%"} -->
<div class="wp-block-column is-vertically-aligned-top" style="flex-basis:30%"><!-- wp:pattern {"slug":"pagecorefse/hidden-sidebar"} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
