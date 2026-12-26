<?php
/**
 * Title: Text — Numbered Benefits
 * Slug: pagecorefse/text-numbered-benefits
 * Categories: text
 * Keywords: benefits, features, numbered, columns, text
 * Post Types: page
 * Viewport Width: 1280
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|pc-80","bottom":"var:preset|spacing|pc-80"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--pc-80);padding-bottom:var(--wp--preset--spacing--pc-80)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|pc-50"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group alignwide"><!-- wp:columns {"verticalAlignment":"top","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|pc-70","left":"var:preset|spacing|pc-40"}}}} -->
<div class="wp-block-columns are-vertically-aligned-top">
<?php
$pagecorefse_numbered_benefits = array(
	array(
		'label'       => __( 'Proven experience', 'pagecore-fse' ),
		'number'      => __( '01', 'pagecore-fse' ),
		'title'       => __( 'Expertise you trust', 'pagecore-fse' ),
		'description' => __( 'Our experienced team brings practical thinking, clear communication, and dependable service to every project.', 'pagecore-fse' ),
	),
	array(
		'label'       => __( 'Tailored solutions', 'pagecore-fse' ),
		'number'      => __( '02', 'pagecore-fse' ),
		'title'       => __( 'Solutions built for you', 'pagecore-fse' ),
		'description' => __( 'We focus on thoughtful details and flexible solutions that support your goals, needs, and long-term success.', 'pagecore-fse' ),
	),
	array(
		'label'       => __( 'Lasting support', 'pagecore-fse' ),
		'number'      => __( '03', 'pagecore-fse' ),
		'title'       => __( 'Support at every step', 'pagecore-fse' ),
		'description' => __( 'From the first conversation to ongoing assistance, we stay available, responsive, and committed to your progress.', 'pagecore-fse' ),
	),
);
foreach ( $pagecorefse_numbered_benefits as $pagecorefse_numbered_benefit ) :
?>
<!-- wp:column {"verticalAlignment":"top","width":"33.3333%","layout":{"justifyContent":"left"}} -->
<div class="wp-block-column is-vertically-aligned-top" style="flex-basis:33.3333%"><!-- wp:group {"style":{"spacing":{"padding":{"bottom":"var:preset|spacing|pc-30"}}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"wrap"}} -->
<div class="wp-block-group" style="padding-bottom:var(--wp--preset--spacing--pc-30)"><!-- wp:paragraph -->
<p><?php echo esc_html( $pagecorefse_numbered_benefit['label'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|pc-40","bottom":"0"},"blockGap":"var:preset|spacing|pc-20"},"border":{"top":{"color":"var:preset|color|pc-border","width":"1px"}}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"wrap","verticalAlignment":"top","justifyContent":"left"}} -->
<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--pc-border);border-top-width:1px;padding-top:var(--wp--preset--spacing--pc-40);padding-bottom:0"><!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|pc-border"}}}},"textColor":"pc-border","fontSize":"xxx-large"} -->
<p class="has-pc-border-color has-text-color has-link-color has-xxx-large-font-size"><?php echo esc_html( $pagecorefse_numbered_benefit['number'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pc-20"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( $pagecorefse_numbered_benefit['title'] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"medium"} -->
<p class="has-medium-font-size"><?php echo esc_html( $pagecorefse_numbered_benefit['description'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->
<?php endforeach; ?>
</div>
<!-- /wp:columns --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
