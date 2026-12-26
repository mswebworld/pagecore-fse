<?php
/**
 * Title: Process — From Ideas to Results
 * Slug: pagecorefse/process-ideas-to-results
 * Categories: banner
 * Keywords: process, steps, workflow, image, banner
 * Post Types: page
 * Viewport Width: 1280
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|pc-70","bottom":"var:preset|spacing|pc-70","right":"var:preset|spacing|pc-30","left":"var:preset|spacing|pc-30"},"blockGap":"0"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--pc-70);padding-right:var(--wp--preset--spacing--pc-30);padding-bottom:var(--wp--preset--spacing--pc-70);padding-left:var(--wp--preset--spacing--pc-30)"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|pc-60","left":"var:preset|spacing|pc-60"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:cover {"url":"<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/bright-home-office.webp","alt":"<?php echo esc_attr__( 'Team turning ideas into a plan during a presentation', 'pagecore-fse' ); ?>","dimRatio":0,"isUserOverlayColor":true,"minHeight":420,"isDark":false,"sizeSlug":"full","style":{"border":{"radius":{"topLeft":"var:preset|border-radius|pc-4","topRight":"var:preset|border-radius|pc-4","bottomLeft":"var:preset|border-radius|pc-4","bottomRight":"var:preset|border-radius|pc-4"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover is-light" style="border-top-left-radius:var(--wp--preset--border-radius--pc-4);border-top-right-radius:var(--wp--preset--border-radius--pc-4);border-bottom-left-radius:var(--wp--preset--border-radius--pc-4);border-bottom-right-radius:var(--wp--preset--border-radius--pc-4);min-height:420px"><img class="wp-block-cover__image-background size-full" alt="<?php echo esc_attr__( 'Team turning ideas into a plan during a presentation', 'pagecore-fse' ); ?>" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/bright-home-office.webp" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:paragraph -->
<p></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pc-50","padding":{"right":"0","left":"0"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","flexWrap":"nowrap"}} -->
<div class="wp-block-group" style="padding-right:0;padding-left:0"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pc-20"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo esc_html__( 'A clear way to work', 'pagecore-fse' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'From ideas to results', 'pagecore-fse' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pc-40"}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap","justifyContent":"stretch"}} -->
<div class="wp-block-group">
<?php
$pagecorefse_process_steps = array(
	array(
		'number'      => __( '1', 'pagecore-fse' ),
		'title'       => __( 'Understand needs', 'pagecore-fse' ),
		'description' => __( 'We learn your goals, priorities, needs, and expectations.', 'pagecore-fse' ),
	),
	array(
		'number'      => __( '2', 'pagecore-fse' ),
		'title'       => __( 'Shape the plan', 'pagecore-fse' ),
		'description' => __( 'We shape a clear plan, timeline, and practical next steps.', 'pagecore-fse' ),
	),
	array(
		'number'      => __( '3', 'pagecore-fse' ),
		'title'       => __( 'Deliver value', 'pagecore-fse' ),
		'description' => __( 'We complete the work, review details, and support launch.', 'pagecore-fse' ),
	),
);
foreach ( $pagecorefse_process_steps as $pagecorefse_process_step ) :
?>
<!-- wp:columns {"isStackedOnMobile":false,"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|pc-30","left":"var:preset|spacing|pc-30"}}}} -->
<div class="wp-block-columns is-not-stacked-on-mobile"><!-- wp:column {"verticalAlignment":"top","width":"40px"} -->
<div class="wp-block-column is-vertically-aligned-top" style="flex-basis:40px"><!-- wp:group {"className":"pc-process-step-number","style":{"dimensions":{"minHeight":"40px"},"border":{"radius":"var:preset|border-radius|pc-full"},"spacing":{"padding":{"top":"0","right":"0","bottom":"0","left":"0"}}},"backgroundColor":"pc-accent-light","layout":{"type":"flex","orientation":"vertical","verticalAlignment":"center","justifyContent":"center","flexWrap":"nowrap"}} -->
<div class="wp-block-group pc-process-step-number has-pc-accent-light-background-color has-background" style="border-radius:var(--wp--preset--border-radius--pc-full);min-height:40px;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center"><?php echo esc_html( $pagecorefse_process_step['number'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pc-20"}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( $pagecorefse_process_step['title'] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $pagecorefse_process_step['description'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
<?php endforeach; ?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
