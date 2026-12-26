<?php
/**
 * Title: Process — How We Work Rows
 * Slug: pagecorefse/process-how-we-work-rows
 * Categories: banner
 * Keywords: process, steps, workflow, images, banner
 * Post Types: page
 * Viewport Width: 1280
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|pc-80","bottom":"var:preset|spacing|pc-80"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--pc-80);padding-bottom:var(--wp--preset--spacing--pc-80)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|pc-50","padding":{"top":"0","right":"0","bottom":"0","left":"0"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group alignwide" style="padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pc-50"}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap","verticalAlignment":"top","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:columns {"verticalAlignment":"bottom","align":"wide"} -->
<div class="wp-block-columns alignwide are-vertically-aligned-bottom"><!-- wp:column {"verticalAlignment":"bottom","width":"66.66%","style":{"spacing":{"blockGap":"var:preset|spacing|pc-20"}}} -->
<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:66.66%"><!-- wp:heading {"style":{"typography":{"textAlign":"left"}}} -->
<h2 class="wp-block-heading has-text-align-left"><?php echo esc_html__( 'How we work', 'pagecore-fse' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'A simple, collaborative process that keeps every project clear and moving forward.', 'pagecore-fse' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"bottom","width":"33.33%"} -->
<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:33.33%"><!-- wp:group {"className":"pc-mobile-align-start","layout":{"type":"flex","orientation":"vertical","justifyContent":"right"}} -->
<div class="wp-block-group pc-mobile-align-start"><!-- wp:paragraph -->
<p><strong><?php echo esc_html__( 'Simple steps. Strong results.', 'pagecore-fse' ); ?></strong></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"0","right":"0","bottom":"0","left":"0"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","flexWrap":"nowrap"}} -->
<div class="wp-block-group" style="padding-top:0;padding-right:0;padding-bottom:0;padding-left:0">
<?php
$pagecorefse_work_rows = array(
	array(
		'image'       => 'strategy-planning-session.webp',
		'alt'         => __( 'Team clarifying business needs during a strategy session', 'pagecore-fse' ),
		'title'       => __( 'Clarify your key business needs', 'pagecore-fse' ),
		'description' => __( 'We begin by understanding your goals, priorities, and challenges so everyone starts with a clear direction.', 'pagecore-fse' ),
	),
	array(
		'image'       => 'laptop-business-collaboration.webp',
		'alt'         => __( 'Colleagues developing a practical business strategy', 'pagecore-fse' ),
		'title'       => __( 'Build a practical strategy for growth', 'pagecore-fse' ),
		'description' => __( 'We turn the conversation into a practical plan with clear priorities, responsibilities, and next steps.', 'pagecore-fse' ),
	),
	array(
		'image'       => 'strategy-planning-session.webp',
		'alt'         => __( 'Consultants reviewing and confirming a business plan', 'pagecore-fse' ),
		'title'       => __( 'Deliver results with care and clarity', 'pagecore-fse' ),
		'description' => __( 'We bring the plan to life, keep you informed, and provide dependable support beyond completion.', 'pagecore-fse' ),
	),
);
foreach ( $pagecorefse_work_rows as $pagecorefse_work_row_index => $pagecorefse_work_row ) :
	$pagecorefse_work_row_image = esc_url( get_template_directory_uri() . '/assets/images/' . $pagecorefse_work_row['image'] );
	if ( 0 === $pagecorefse_work_row_index ) :
?>
<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|pc-50","left":"var:preset|spacing|pc-50"},"padding":{"top":"var:preset|spacing|pc-40","bottom":"var:preset|spacing|pc-40"}},"border":{"bottom":{"color":"var:preset|color|pc-border","width":"1px"},"top":{"color":"var:preset|color|pc-border","width":"1px"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center" style="border-top-color:var(--wp--preset--color--pc-border);border-top-width:1px;border-bottom-color:var(--wp--preset--color--pc-border);border-bottom-width:1px;padding-top:var(--wp--preset--spacing--pc-40);padding-bottom:var(--wp--preset--spacing--pc-40)">
<?php else : ?>
<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|pc-50","left":"var:preset|spacing|pc-50"},"padding":{"top":"var:preset|spacing|pc-40","bottom":"var:preset|spacing|pc-40"}},"border":{"bottom":{"color":"var:preset|color|pc-border","width":"1px"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center" style="border-bottom-color:var(--wp--preset--color--pc-border);border-bottom-width:1px;padding-top:var(--wp--preset--spacing--pc-40);padding-bottom:var(--wp--preset--spacing--pc-40)">
<?php endif; ?>
<!-- wp:column {"verticalAlignment":"center","width":"22%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:22%"><!-- wp:group {"layout":{"type":"constrained","contentSize":"300px","justifyContent":"left"}} -->
<div class="wp-block-group"><!-- wp:image {"aspectRatio":"16/9","scale":"cover","sizeSlug":"full","linkDestination":"none","style":{"dimensions":{"aspectRatio":"16/9"},"border":{"radius":{"topLeft":"var:preset|border-radius|pc-4","topRight":"var:preset|border-radius|pc-4","bottomLeft":"var:preset|border-radius|pc-4","bottomRight":"var:preset|border-radius|pc-4"}}}} -->
<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo $pagecorefse_work_row_image; ?>" alt="<?php echo esc_attr( $pagecorefse_work_row['alt'] ); ?>" style="border-top-left-radius:var(--wp--preset--border-radius--pc-4);border-top-right-radius:var(--wp--preset--border-radius--pc-4);border-bottom-left-radius:var(--wp--preset--border-radius--pc-4);border-bottom-right-radius:var(--wp--preset--border-radius--pc-4);aspect-ratio:16/9;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"22%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:22%"><!-- wp:group {"layout":{"type":"flex","orientation":"vertical","justifyContent":"left"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"style":{"typography":{"textAlign":"left"}}} -->
<h3 class="wp-block-heading has-text-align-left"><?php echo esc_html( $pagecorefse_work_row['title'] ); ?></h3>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"56%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:56%"><!-- wp:paragraph -->
<p><?php echo esc_html( $pagecorefse_work_row['description'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
<?php endforeach; ?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
