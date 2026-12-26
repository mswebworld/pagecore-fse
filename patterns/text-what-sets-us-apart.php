<?php
/**
 * Title: Text — What Sets Us Apart
 * Slug: pagecorefse/text-what-sets-us-apart
 * Categories: text
 * Keywords: features, benefits, testimonial, value, text
 * Post Types: page
 * Viewport Width: 1280
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|pc-70","bottom":"var:preset|spacing|pc-70","right":"var:preset|spacing|pc-30","left":"var:preset|spacing|pc-30"},"blockGap":"0"}},"layout":{"type":"constrained"},"className":"is-style-section-1"} -->
<div class="wp-block-group alignfull is-style-section-1" style="padding-top:var(--wp--preset--spacing--pc-70);padding-right:var(--wp--preset--spacing--pc-30);padding-bottom:var(--wp--preset--spacing--pc-70);padding-left:var(--wp--preset--spacing--pc-30)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|pc-60"}},"layout":{"type":"constrained","justifyContent":"left"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"0","bottom":"0"},"blockGap":"var:preset|spacing|pc-50"}},"layout":{"type":"constrained","justifyContent":"left"}} -->
<div class="wp-block-group alignwide" style="padding-top:0;padding-bottom:0"><!-- wp:heading {"align":"wide"} -->
<h2 class="wp-block-heading alignwide"><?php echo esc_html__( 'What sets us apart', 'pagecore-fse' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|pc-30"}},"layout":{"type":"grid","columnCount":null,"minimumColumnWidth":"16rem"}} -->
<div class="wp-block-group alignwide">
<?php
$pagecorefse_differentiators = array(
	array(
		'icon'        => 'icon-5.png',
		'title'       => __( 'Built around you', 'pagecore-fse' ),
		'description' => __( 'We listen carefully and shape each stage around your goals, needs, and way of working.', 'pagecore-fse' ),
	),
	array(
		'icon'        => 'icon-5.png',
		'title'       => __( 'Simple and clear', 'pagecore-fse' ),
		'description' => __( 'We keep plans, tasks, and updates clear so the work remains easy to follow.', 'pagecore-fse' ),
	),
	array(
		'icon'        => 'icon-5.png',
		'title'       => __( 'Reliable results', 'pagecore-fse' ),
		'description' => __( 'We work with care, stay on track, and deliver results that support lasting progress.', 'pagecore-fse' ),
	),
	array(
		'icon'        => 'icon-5.png',
		'title'       => __( 'Focused on value', 'pagecore-fse' ),
		'description' => __( 'We focus on useful outcomes that save time and help your business move forward.', 'pagecore-fse' ),
	),
);
foreach ( $pagecorefse_differentiators as $pagecorefse_differentiator ) :
	$pagecorefse_differentiator_icon = esc_url( get_template_directory_uri() . '/assets/images/' . $pagecorefse_differentiator['icon'] );
?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|pc-40","right":"var:preset|spacing|pc-40","bottom":"var:preset|spacing|pc-40","left":"var:preset|spacing|pc-40"},"blockGap":"var:preset|spacing|pc-40"},"border":{"radius":{"topLeft":"var:preset|border-radius|pc-4","topRight":"var:preset|border-radius|pc-4","bottomLeft":"var:preset|border-radius|pc-4","bottomRight":"var:preset|border-radius|pc-4"}}},"backgroundColor":"pc-background","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group has-pc-background-background-color has-background" style="border-top-left-radius:var(--wp--preset--border-radius--pc-4);border-top-right-radius:var(--wp--preset--border-radius--pc-4);border-bottom-left-radius:var(--wp--preset--border-radius--pc-4);border-bottom-right-radius:var(--wp--preset--border-radius--pc-4);padding-top:var(--wp--preset--spacing--pc-40);padding-right:var(--wp--preset--spacing--pc-40);padding-bottom:var(--wp--preset--spacing--pc-40);padding-left:var(--wp--preset--spacing--pc-40)"><!-- wp:group {"style":{"dimensions":{"minHeight":"0px"},"spacing":{"padding":{"top":"0","right":"0","bottom":"0","left":"0"}}},"layout":{"type":"constrained","contentSize":"36px","justifyContent":"left"}} -->
<div class="wp-block-group" style="min-height:0px;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:group {"style":{"dimensions":{"minHeight":"36px"},"border":{"radius":{"topLeft":"var:preset|border-radius|pc-full","topRight":"var:preset|border-radius|pc-full","bottomLeft":"var:preset|border-radius|pc-full","bottomRight":"var:preset|border-radius|pc-full"}}},"backgroundColor":"pc-accent","layout":{"type":"flex","orientation":"vertical","verticalAlignment":"center","justifyContent":"center","flexWrap":"nowrap"}} -->
<div class="wp-block-group has-pc-accent-background-color has-background" style="border-top-left-radius:var(--wp--preset--border-radius--pc-full);border-top-right-radius:var(--wp--preset--border-radius--pc-full);border-bottom-left-radius:var(--wp--preset--border-radius--pc-full);border-bottom-right-radius:var(--wp--preset--border-radius--pc-full);min-height:36px"><!-- wp:group {"style":{"typography":{"lineHeight":"0"}},"layout":{"type":"constrained","contentSize":"16px"}} -->
<div class="wp-block-group" style="line-height:0"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","style":{"color":{"duotone":"var:preset|duotone|pc-mono-light"}}} -->
<figure class="wp-block-image size-full"><img src="<?php echo $pagecorefse_differentiator_icon; ?>" alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pc-20"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( $pagecorefse_differentiator['title'] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $pagecorefse_differentiator['description'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:columns {"verticalAlignment":"top","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|pc-30","left":"var:preset|spacing|pc-40"},"padding":{"top":"0","bottom":"0"}}}} -->
<div class="wp-block-columns are-vertically-aligned-top" style="padding-top:0;padding-bottom:0"><!-- wp:column {"verticalAlignment":"top","width":"80px"} -->
<div class="wp-block-column is-vertically-aligned-top" style="flex-basis:80px"><!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|pc-20"}}},"layout":{"type":"constrained","contentSize":"66px","justifyContent":"left"}} -->
<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--pc-20)"><!-- wp:image {"width":"48px","sizeSlug":"full","linkDestination":"none","style":{"dimensions":{"aspectRatio":"1"},"color":{"duotone":"var:preset|duotone|pc-mono-dark-alt"}}} -->
<figure class="wp-block-image size-full is-resized"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/quote.png" alt="" style="width:48px;height:auto"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"top"} -->
<div class="wp-block-column is-vertically-aligned-top"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pc-30"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:group {"layout":{"type":"constrained","justifyContent":"left"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><?php echo esc_html__( 'From the first conversation, the team understood what we needed and kept the entire process clear. The final result was thoughtful, practical, and easy for our team to use.', 'pagecore-fse' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pc-20"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"textAlign":"left"}}} -->
<p class="has-text-align-left"><strong><?php echo esc_html__( 'Micah Lawson', 'pagecore-fse' ); ?></strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"left"}},"fontSize":"small"} -->
<p class="has-text-align-left has-small-font-size"><?php echo esc_html__( '/ Business owner', 'pagecore-fse' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
