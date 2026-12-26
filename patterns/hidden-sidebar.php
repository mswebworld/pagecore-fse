<?php
/**
 * Title: Sidebar
 * Slug: pagecorefse/hidden-sidebar
 * Inserter: no
 */
?>
<!-- wp:group {"tagName":"aside","style":{"spacing":{"blockGap":"var:preset|spacing|pc-50"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","flexWrap":"nowrap"}} -->
<aside class="wp-block-group"><!-- wp:search {"label":"<?php echo esc_attr__( 'Search articles', 'pagecore-fse' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr__( 'Search articles…', 'pagecore-fse' ); ?>","buttonText":"<?php echo esc_attr__( 'Search', 'pagecore-fse' ); ?>","buttonUseIcon":true,"width":100,"widthUnit":"%"} /-->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|pc-30"},"blockGap":"var:preset|spacing|pc-30"},"border":{"top":{"color":"var:preset|color|pc-border","width":"1px"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","flexWrap":"nowrap"}} -->
<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--pc-border);border-top-width:1px;padding-top:var(--wp--preset--spacing--pc-30)"><!-- wp:heading {"level":2,"fontSize":"large"} -->
<h2 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Latest articles', 'pagecore-fse' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:query {"queryId":96,"query":{"perPage":4,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":false,"taxQuery":null,"parents":[],"format":[]},"layout":{"type":"constrained"}} -->
<div class="wp-block-query"><!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|pc-30"}},"layout":{"type":"default"}} -->
<!-- wp:columns {"verticalAlignment":"center","isStackedOnMobile":false,"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|pc-20","left":"var:preset|spacing|pc-30"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center is-not-stacked-on-mobile"><!-- wp:column {"verticalAlignment":"center","width":"88px"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:88px"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3","style":{"border":{"radius":{"topLeft":"var:preset|border-radius|pc-4","topRight":"var:preset|border-radius|pc-4","bottomLeft":"var:preset|border-radius|pc-4","bottomRight":"var:preset|border-radius|pc-4"}}}} /--></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pc-20"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:post-title {"isLink":true,"level":3,"fontSize":"medium"} /-->

<!-- wp:post-date {"fontSize":"small"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|pc-30"},"blockGap":"var:preset|spacing|pc-20"},"border":{"top":{"color":"var:preset|color|pc-border","width":"1px"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","flexWrap":"nowrap"}} -->
<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--pc-border);border-top-width:1px;padding-top:var(--wp--preset--spacing--pc-30)"><!-- wp:heading {"level":2,"fontSize":"large"} -->
<h2 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Categories', 'pagecore-fse' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:categories {"showPostCounts":true,"showHierarchy":true,"fontSize":"medium"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|pc-30"},"blockGap":"var:preset|spacing|pc-20"},"border":{"top":{"color":"var:preset|color|pc-border","width":"1px"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","flexWrap":"nowrap"}} -->
<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--pc-border);border-top-width:1px;padding-top:var(--wp--preset--spacing--pc-30)"><!-- wp:heading {"level":2,"fontSize":"large"} -->
<h2 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Archives', 'pagecore-fse' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:archives {"displayAsDropdown":true,"showPostCounts":false} /--></div>
<!-- /wp:group --></aside>
<!-- /wp:group -->
