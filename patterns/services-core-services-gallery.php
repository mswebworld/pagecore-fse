<?php
/**
 * Title: Services — Core Services Gallery
 * Slug: pagecorefse/services-core-services-gallery
 * Categories: gallery
 * Keywords: services, gallery, cards, images, business
 * Post Types: page
 * Viewport Width: 1280
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"blockGap":"var:preset|spacing|pc-80","padding":{"top":"var:preset|spacing|pc-80","bottom":"var:preset|spacing|pc-80"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--pc-80);padding-bottom:var(--wp--preset--spacing--pc-80)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|pc-50"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group alignwide"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|pc-40","left":"var:preset|spacing|pc-40"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"66.66%","style":{"spacing":{"blockGap":"var:preset|spacing|pc-20"}}} -->
<div class="wp-block-column" style="flex-basis:66.66%"><!-- wp:heading {"style":{"typography":{"textAlign":"left"}}} -->
<h2 class="wp-block-heading has-text-align-left"><?php echo esc_html__( 'Our core services', 'pagecore-fse' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Flexible services designed to solve challenges, create value, and support your next stage of growth.', 'pagecore-fse' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"33.33%"} -->
<div class="wp-block-column" style="flex-basis:33.33%"><!-- wp:buttons {"className":"pc-mobile-align-start","layout":{"type":"flex","justifyContent":"right"}} -->
<div class="wp-block-buttons pc-mobile-align-start"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php echo esc_html__( 'View all services', 'pagecore-fse' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|pc-30","padding":{"top":"0","bottom":"0"}}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"wrap","verticalAlignment":"top","justifyContent":"stretch"}} -->
<div class="wp-block-group alignwide" style="padding-top:0;padding-bottom:0"><!-- wp:columns {"verticalAlignment":"top","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|pc-50","left":"var:preset|spacing|pc-40"}}}} -->
<div class="wp-block-columns are-vertically-aligned-top">
<?php
$pagecorefse_core_services = array(
	array(
		'image'       => 'strategy-planning-session.webp',
		'alt'         => __( 'Business professionals in a consulting meeting', 'pagecore-fse' ),
		'title'       => __( 'Consulting and advisory', 'pagecore-fse' ),
		'description' => __( 'Guidance to help you solve challenges, identify opportunities, and make confident decisions.', 'pagecore-fse' ),
	),
	array(
		'image'       => 'digital-workspace-devices.webp',
		'alt'         => __( 'Laptop and mobile device in a digital workspace', 'pagecore-fse' ),
		'title'       => __( 'Business solutions', 'pagecore-fse' ),
		'description' => __( 'Tailored solutions designed around your goals, customers, and day-to-day operations.', 'pagecore-fse' ),
	),
	array(
		'image'       => 'bright-home-office.webp',
		'alt'         => __( 'Bright organized workspace prepared for ongoing support', 'pagecore-fse' ),
		'title'       => __( 'Support and maintenance', 'pagecore-fse' ),
		'description' => __( 'Reliable support to keep your business running smoothly and moving forward.', 'pagecore-fse' ),
	),
);
foreach ( $pagecorefse_core_services as $pagecorefse_core_service ) :
	$pagecorefse_core_service_image = esc_url( get_template_directory_uri() . '/assets/images/' . $pagecorefse_core_service['image'] );
?>
<!-- wp:column {"verticalAlignment":"top","width":"33.3333%","layout":{"justifyContent":"left"}} -->
<div class="wp-block-column is-vertically-aligned-top" style="flex-basis:33.3333%"><!-- wp:group {"style":{"spacing":{"padding":{"top":"0","bottom":"0"},"blockGap":"var:preset|spacing|pc-40"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","flexWrap":"nowrap"}} -->
<div class="wp-block-group" style="padding-top:0;padding-bottom:0"><!-- wp:image {"lightbox":{"enabled":false},"aspectRatio":"4/3","scale":"cover","sizeSlug":"full","linkDestination":"none","style":{"spacing":{"margin":{"top":"0","bottom":"0"}},"border":{"radius":{"topLeft":"var:preset|border-radius|pc-4","topRight":"var:preset|border-radius|pc-4","bottomLeft":"var:preset|border-radius|pc-4","bottomRight":"var:preset|border-radius|pc-4"}}}} -->
<figure class="wp-block-image size-full has-custom-border" style="margin-top:0;margin-bottom:0"><img src="<?php echo $pagecorefse_core_service_image; ?>" alt="<?php echo esc_attr( $pagecorefse_core_service['alt'] ); ?>" style="border-top-left-radius:var(--wp--preset--border-radius--pc-4);border-top-right-radius:var(--wp--preset--border-radius--pc-4);border-bottom-left-radius:var(--wp--preset--border-radius--pc-4);border-bottom-right-radius:var(--wp--preset--border-radius--pc-4);aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pc-20"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( $pagecorefse_core_service['title'] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $pagecorefse_core_service['description'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><strong><?php echo esc_html__( 'Learn more', 'pagecore-fse' ); ?></strong></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->
<?php endforeach; ?>
</div>
<!-- /wp:columns --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
