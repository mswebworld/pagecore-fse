<?php
/**
 * Title: Services — Alternating Showcase
 * Slug: pagecorefse/services-alternating-showcase
 * Categories: gallery
 * Keywords: services, gallery, images, alternating, showcase
 * Post Types: page
 * Viewport Width: 1280
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|pc-70","bottom":"var:preset|spacing|pc-70","left":"var:preset|spacing|pc-30","right":"var:preset|spacing|pc-30"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--pc-70);padding-right:var(--wp--preset--spacing--pc-30);padding-bottom:var(--wp--preset--spacing--pc-70);padding-left:var(--wp--preset--spacing--pc-30)"><!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"0","right":"0","bottom":"0","left":"0"},"blockGap":"var:preset|spacing|pc-50"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","flexWrap":"nowrap"}} -->
<div class="wp-block-group alignwide" style="padding-top:0;padding-right:0;padding-bottom:0;padding-left:0">
<?php
$pagecorefse_service_showcase = array(
	array(
		'image'       => 'strategy-planning-session.webp',
		'alt'         => __( 'Team discussing a strategic plan', 'pagecore-fse' ),
		'eyebrow'     => __( 'Strategy and insight', 'pagecore-fse' ),
		'title'       => __( 'Strategic planning', 'pagecore-fse' ),
		'description' => __( 'We clarify goals, review priorities, and shape a practical plan that gives your business clearer direction, sound decisions, and a stronger path from ideas to action.', 'pagecore-fse' ),
		'image_first' => true,
	),
	array(
		'image'       => 'digital-workspace-devices.webp',
		'alt'         => __( 'Digital devices arranged in a modern workspace', 'pagecore-fse' ),
		'eyebrow'     => __( 'Creative direction', 'pagecore-fse' ),
		'title'       => __( 'Creative solutions', 'pagecore-fse' ),
		'description' => __( 'We turn business needs into thoughtful, user-friendly solutions with clear structure, useful details, and flexible design that supports real people and everyday work.', 'pagecore-fse' ),
		'image_first' => false,
	),
	array(
		'image'       => 'bright-home-office.webp',
		'alt'         => __( 'Business team reviewing performance data', 'pagecore-fse' ),
		'eyebrow'     => __( 'Growth and results', 'pagecore-fse' ),
		'title'       => __( 'Business growth support', 'pagecore-fse' ),
		'description' => __( 'We coordinate each stage with care, keep communication direct, and deliver reliable work that meets the needs, maintains quality, and stays focused on useful results.', 'pagecore-fse' ),
		'image_first' => true,
	),
	array(
		'image'       => 'laptop-business-collaboration.webp',
		'alt'         => __( 'Colleagues collaborating around a laptop', 'pagecore-fse' ),
		'eyebrow'     => __( 'Ongoing assistance', 'pagecore-fse' ),
		'title'       => __( 'Ongoing support', 'pagecore-fse' ),
		'description' => __( 'We provide responsive support after delivery, solve emerging issues, refine what can work better, and help your business remain efficient, current, and ready to grow.', 'pagecore-fse' ),
		'image_first' => false,
	),
);
foreach ( $pagecorefse_service_showcase as $pagecorefse_service ) :
	$pagecorefse_service_image = esc_url( get_template_directory_uri() . '/assets/images/' . $pagecorefse_service['image'] );
	if ( $pagecorefse_service['image_first'] ) :
?>
<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|pc-40","left":"var:preset|spacing|pc-60"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center">
<?php else : ?>
<!-- wp:columns {"verticalAlignment":"center","className":"pc-row--reverse-mobile","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|pc-40","left":"var:preset|spacing|pc-60"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center pc-row--reverse-mobile">
<?php endif; ?>

<?php if ( $pagecorefse_service['image_first'] ) : ?>
<!-- wp:column {"verticalAlignment":"center","width":"50%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%"><!-- wp:cover {"url":"<?php echo $pagecorefse_service_image; ?>","alt":"<?php echo esc_attr( $pagecorefse_service['alt'] ); ?>","dimRatio":0,"isUserOverlayColor":true,"minHeight":380,"isDark":false,"sizeSlug":"full","style":{"dimensions":{"aspectRatio":"16/9"},"border":{"radius":{"topLeft":"var:preset|border-radius|pc-4","topRight":"var:preset|border-radius|pc-4","bottomLeft":"var:preset|border-radius|pc-4","bottomRight":"var:preset|border-radius|pc-4"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover is-light" style="border-top-left-radius:var(--wp--preset--border-radius--pc-4);border-top-right-radius:var(--wp--preset--border-radius--pc-4);border-bottom-left-radius:var(--wp--preset--border-radius--pc-4);border-bottom-right-radius:var(--wp--preset--border-radius--pc-4);min-height:380px"><img class="wp-block-cover__image-background size-full" alt="<?php echo esc_attr( $pagecorefse_service['alt'] ); ?>" src="<?php echo $pagecorefse_service_image; ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:paragraph -->
<p></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:column -->
<?php endif; ?>

<!-- wp:column {"verticalAlignment":"center","width":"50%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%"><!-- wp:group {"style":{"spacing":{"padding":{"top":"0","right":"0","bottom":"0","left":"0"},"blockGap":"0"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","flexWrap":"nowrap"}} -->
<div class="wp-block-group" style="padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pc-20"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo esc_html( $pagecorefse_service['eyebrow'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html( $pagecorefse_service['title'] ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|pc-30"},"margin":{"top":"var:preset|spacing|pc-30"}},"border":{"top":{"color":"var:preset|color|pc-border","width":"1px"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","flexWrap":"nowrap"}} -->
<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--pc-border);border-top-width:1px;margin-top:var(--wp--preset--spacing--pc-30);padding-top:var(--wp--preset--spacing--pc-30)"><!-- wp:paragraph {"fontSize":"medium"} -->
<p class="has-medium-font-size"><?php echo esc_html( $pagecorefse_service['description'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<?php if ( ! $pagecorefse_service['image_first'] ) : ?>
<!-- wp:column {"verticalAlignment":"center","width":"50%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%"><!-- wp:cover {"url":"<?php echo $pagecorefse_service_image; ?>","alt":"<?php echo esc_attr( $pagecorefse_service['alt'] ); ?>","dimRatio":0,"isUserOverlayColor":true,"minHeight":380,"isDark":false,"sizeSlug":"full","style":{"dimensions":{"aspectRatio":"16/9"},"border":{"radius":{"topLeft":"var:preset|border-radius|pc-4","topRight":"var:preset|border-radius|pc-4","bottomLeft":"var:preset|border-radius|pc-4","bottomRight":"var:preset|border-radius|pc-4"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover is-light" style="border-top-left-radius:var(--wp--preset--border-radius--pc-4);border-top-right-radius:var(--wp--preset--border-radius--pc-4);border-bottom-left-radius:var(--wp--preset--border-radius--pc-4);border-bottom-right-radius:var(--wp--preset--border-radius--pc-4);min-height:380px"><img class="wp-block-cover__image-background size-full" alt="<?php echo esc_attr( $pagecorefse_service['alt'] ); ?>" src="<?php echo $pagecorefse_service_image; ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:paragraph -->
<p></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:column -->
<?php endif; ?>
</div>
<!-- /wp:columns -->
<?php endforeach; ?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group -->
