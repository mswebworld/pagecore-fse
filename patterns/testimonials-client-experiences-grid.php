<?php
/**
 * Title: Testimonials — Client Experiences Grid
 * Slug: pagecorefse/testimonials-client-experiences-grid
 * Categories: text
 * Keywords: testimonials, reviews, clients, quotes, text
 * Post Types: page
 * Viewport Width: 1280
 */
?>
<!-- wp:group {"align":"full","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|pc-80","bottom":"var:preset|spacing|pc-80"}}}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--pc-80);padding-bottom:var(--wp--preset--spacing--pc-80)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|pc-50","padding":{"top":"0","right":"0","bottom":"0","left":"0"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group alignwide" style="padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pc-20"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"fontSize":"small"} -->
<p class="has-text-align-center has-small-font-size"><?php echo esc_html__( 'Client experiences', 'pagecore-fse' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"textAlign":"center"}}} -->
<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html__( 'What our clients say', 'pagecore-fse' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pc-40"}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"wrap","verticalAlignment":"top","justifyContent":"stretch"}} -->
<div class="wp-block-group">
<?php
$pagecorefse_client_testimonials = array(
	array(
		'quote' => __( 'The team took time to understand our goals and delivered a solution that was clear, practical, and easy to put into action. Communication was excellent from start to finish.', 'pagecore-fse' ),
		'image' => 'person-8.webp',
		'name'  => __( 'Alex Morgan', 'pagecore-fse' ),
		'role'  => __( 'Business Owner', 'pagecore-fse' ),
	),
	array(
		'quote' => __( 'We appreciated their organised approach and attention to detail. Every stage was handled professionally, and the final result gave us exactly what we needed.', 'pagecore-fse' ),
		'image' => 'person-7.webp',
		'name'  => __( 'Sofia Bennett', 'pagecore-fse' ),
		'role'  => __( 'Operations Manager', 'pagecore-fse' ),
	),
	array(
		'quote' => __( 'Their support made a real difference to our project. The process stayed on track, challenges were handled calmly, and the outcome exceeded our expectations.', 'pagecore-fse' ),
		'image' => 'person-5.webp',
		'name'  => __( 'Maya Thompson', 'pagecore-fse' ),
		'role'  => __( 'Managing Director', 'pagecore-fse' ),
	),
	array(
		'quote' => __( 'Working with them felt simple and collaborative. They responded quickly, explained every step clearly, and helped us move forward with confidence.', 'pagecore-fse' ),
		'image' => 'person-4.webp',
		'name'  => __( 'Daniel Carter', 'pagecore-fse' ),
		'role'  => __( 'Project Lead', 'pagecore-fse' ),
	),
);
foreach ( array_chunk( $pagecorefse_client_testimonials, 2 ) as $pagecorefse_testimonial_row ) :
?>
<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|pc-40","left":"var:preset|spacing|pc-40"}}}} -->
<div class="wp-block-columns">
<?php foreach ( $pagecorefse_testimonial_row as $pagecorefse_testimonial ) :
	$pagecorefse_testimonial_image = esc_url( get_template_directory_uri() . '/assets/images/' . $pagecorefse_testimonial['image'] );
?>
<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-section-1","style":{"border":{"radius":{"topLeft":"var:preset|border-radius|pc-4","topRight":"var:preset|border-radius|pc-4","bottomLeft":"var:preset|border-radius|pc-4","bottomRight":"var:preset|border-radius|pc-4"}},"spacing":{"padding":{"top":"var:preset|spacing|pc-50","right":"var:preset|spacing|pc-50","bottom":"var:preset|spacing|pc-50","left":"var:preset|spacing|pc-50"},"blockGap":"var:preset|spacing|pc-40"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","flexWrap":"nowrap"}} -->
<div class="wp-block-group is-style-section-1" style="border-top-left-radius:var(--wp--preset--border-radius--pc-4);border-top-right-radius:var(--wp--preset--border-radius--pc-4);border-bottom-left-radius:var(--wp--preset--border-radius--pc-4);border-bottom-right-radius:var(--wp--preset--border-radius--pc-4);padding-top:var(--wp--preset--spacing--pc-50);padding-right:var(--wp--preset--spacing--pc-50);padding-bottom:var(--wp--preset--spacing--pc-50);padding-left:var(--wp--preset--spacing--pc-50)"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pc-30"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:image {"width":"28px","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full is-resized"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/quote.png" alt="" style="width:28px;height:auto"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $pagecorefse_testimonial['quote'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:columns {"verticalAlignment":"center","isStackedOnMobile":false,"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|pc-20","left":"var:preset|spacing|pc-20"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center is-not-stacked-on-mobile"><!-- wp:column {"verticalAlignment":"center","width":"64px"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:64px"><!-- wp:image {"width":"56px","height":"56px","scale":"cover","sizeSlug":"full","linkDestination":"none","style":{"border":{"radius":"var:preset|border-radius|pc-full"}}} -->
<figure class="wp-block-image size-full is-resized has-custom-border"><img src="<?php echo $pagecorefse_testimonial_image; ?>" alt="<?php echo esc_attr( $pagecorefse_testimonial['name'] ); ?>" style="border-radius:var(--wp--preset--border-radius--pc-full);object-fit:cover;width:56px;height:56px"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:group {"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><strong><?php echo esc_html( $pagecorefse_testimonial['name'] ); ?></strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo esc_html( $pagecorefse_testimonial['role'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->
<?php endforeach; ?>
</div>
<!-- /wp:columns -->
<?php endforeach; ?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
