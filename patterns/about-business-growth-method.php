<?php
/**
 * Title: About — Business Growth Method
 * Slug: pagecorefse/about-business-growth-method
 * Categories: about
 * Keywords: about, process, method, steps, growth
 * Post Types: page
 * Viewport Width: 1280
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|pc-80","bottom":"var:preset|spacing|pc-80","left":"var:preset|spacing|pc-30","right":"var:preset|spacing|pc-30"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--pc-80);padding-right:var(--wp--preset--spacing--pc-30);padding-bottom:var(--wp--preset--spacing--pc-80);padding-left:var(--wp--preset--spacing--pc-30)"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|pc-60","left":"var:preset|spacing|pc-60"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"50%","layout":{"justifyContent":"left"}} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pc-50"}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap","verticalAlignment":"top","justifyContent":"left"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pc-20"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo esc_html__( 'Our method', 'pagecore-fse' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'A clear path to business growth', 'pagecore-fse' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pc-40"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","flexWrap":"nowrap"}} -->
<div class="wp-block-group">
<?php
$pagecorefse_growth_steps = array(
	array( 'number' => __( '01.', 'pagecore-fse' ), 'title' => __( 'See the whole picture', 'pagecore-fse' ), 'text' => __( 'We look beyond each request to understand the people, priorities, and goals behind it.', 'pagecore-fse' ) ),
	array( 'number' => __( '02.', 'pagecore-fse' ), 'title' => __( 'Focus on priorities', 'pagecore-fse' ), 'text' => __( 'We identify the strongest opportunities and keep every decision aligned with lasting value.', 'pagecore-fse' ) ),
	array( 'number' => __( '03.', 'pagecore-fse' ), 'title' => __( 'Support future growth', 'pagecore-fse' ), 'text' => __( 'We deliver with care, share useful next steps, and remain available as needs evolve.', 'pagecore-fse' ) ),
);
foreach ( $pagecorefse_growth_steps as $pagecorefse_step ) :
?>
<!-- wp:columns {"verticalAlignment":"top","isStackedOnMobile":false,"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|pc-20","left":"var:preset|spacing|pc-20"}}}} -->
<div class="wp-block-columns are-vertically-aligned-top is-not-stacked-on-mobile"><!-- wp:column {"verticalAlignment":"top","width":"50px"} -->
<div class="wp-block-column is-vertically-aligned-top" style="flex-basis:50px"><!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><strong><?php echo esc_html( $pagecorefse_step['number'] ); ?></strong></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"top"} -->
<div class="wp-block-column is-vertically-aligned-top"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pc-20"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( $pagecorefse_step['title'] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $pagecorefse_step['text'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
<?php endforeach; ?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"50%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%"><!-- wp:cover {"url":"<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/business-data-presentation.webp","alt":"<?php echo esc_attr__( 'Business data presentation during a team meeting', 'pagecore-fse' ); ?>","dimRatio":0,"isUserOverlayColor":true,"minHeight":375,"minHeightUnit":"px","isDark":false,"sizeSlug":"full","style":{"dimensions":{"aspectRatio":"1"},"border":{"radius":{"topLeft":"var:preset|border-radius|pc-4","topRight":"var:preset|border-radius|pc-4","bottomLeft":"var:preset|border-radius|pc-4","bottomRight":"var:preset|border-radius|pc-4"}}}} -->
<div class="wp-block-cover is-light" style="border-top-left-radius:var(--wp--preset--border-radius--pc-4);border-top-right-radius:var(--wp--preset--border-radius--pc-4);border-bottom-left-radius:var(--wp--preset--border-radius--pc-4);border-bottom-right-radius:var(--wp--preset--border-radius--pc-4);min-height:375px"><img class="wp-block-cover__image-background size-full" alt="<?php echo esc_attr__( 'Business data presentation during a team meeting', 'pagecore-fse' ); ?>" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/business-data-presentation.webp" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:paragraph -->
<p></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
