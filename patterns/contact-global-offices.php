<?php
/**
 * Title: Contact — Global Offices
 * Slug: pagecorefse/contact-global-offices
 * Categories: text
 * Keywords: contact, offices, locations, addresses, text
 * Post Types: page
 * Viewport Width: 1280
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|pc-70","bottom":"var:preset|spacing|pc-70","left":"var:preset|spacing|pc-30","right":"var:preset|spacing|pc-30"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--pc-70);padding-right:var(--wp--preset--spacing--pc-30);padding-bottom:var(--wp--preset--spacing--pc-70);padding-left:var(--wp--preset--spacing--pc-30)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|pc-50"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","flexWrap":"nowrap"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pc-20"}},"layout":{"type":"constrained","justifyContent":"left"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo esc_html__( 'Global presence', 'pagecore-fse' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Our global offices', 'pagecore-fse' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","flexWrap":"nowrap"}} -->
<div class="wp-block-group">
<?php
$pagecorefse_offices = array(
	array(
		'city'          => __( 'London', 'pagecore-fse' ),
		'address_line1' => __( '48 Willow Street', 'pagecore-fse' ),
		'address_line2' => __( 'London, United Kingdom', 'pagecore-fse' ),
		'phone'         => __( '+44 (0)20 1234 5678', 'pagecore-fse' ),
		'phone_href'    => '+442012345678',
		'email'         => 'london@example.com',
		'email_label'   => __( 'london@example.com', 'pagecore-fse' ),
	),
	array(
		'city'          => __( 'Singapore', 'pagecore-fse' ),
		'address_line1' => __( '21 Marina View', 'pagecore-fse' ),
		'address_line2' => __( 'Singapore', 'pagecore-fse' ),
		'phone'         => __( '+65 6123 4567', 'pagecore-fse' ),
		'phone_href'    => '+6561234567',
		'email'         => 'singapore@example.com',
		'email_label'   => __( 'singapore@example.com', 'pagecore-fse' ),
	),
	array(
		'city'          => __( 'Sydney', 'pagecore-fse' ),
		'address_line1' => __( '77 Harbour Street', 'pagecore-fse' ),
		'address_line2' => __( 'Sydney, Australia', 'pagecore-fse' ),
		'phone'         => __( '+61 2 9876 5432', 'pagecore-fse' ),
		'phone_href'    => '+61298765432',
		'email'         => 'sydney@example.com',
		'email_label'   => __( 'sydney@example.com', 'pagecore-fse' ),
	),
	array(
		'city'          => __( 'Toronto', 'pagecore-fse' ),
		'address_line1' => __( '120 King Street', 'pagecore-fse' ),
		'address_line2' => __( 'Toronto, Canada', 'pagecore-fse' ),
		'phone'         => __( '+1 416 555 0186', 'pagecore-fse' ),
		'phone_href'    => '+14165550186',
		'email'         => 'toronto@example.com',
		'email_label'   => __( 'toronto@example.com', 'pagecore-fse' ),
	),
);
foreach ( $pagecorefse_offices as $pagecorefse_office_index => $pagecorefse_office ) :
	if ( 0 === $pagecorefse_office_index ) :
?>
<!-- wp:columns {"className":"are-vertically-aligned-center","style":{"spacing":{"padding":{"top":"var:preset|spacing|pc-40","bottom":"var:preset|spacing|pc-40"}},"border":{"top":{"color":"var:preset|color|pc-border","width":"1px"},"right":{"width":"0px","style":"none"},"bottom":{"color":"var:preset|color|pc-border","width":"1px"},"left":{"width":"0px","style":"none"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center" style="border-top-color:var(--wp--preset--color--pc-border);border-top-width:1px;border-right-style:none;border-right-width:0px;border-bottom-color:var(--wp--preset--color--pc-border);border-bottom-width:1px;border-left-style:none;border-left-width:0px;padding-top:var(--wp--preset--spacing--pc-40);padding-bottom:var(--wp--preset--spacing--pc-40)">
<?php else : ?>
<!-- wp:columns {"className":"are-vertically-aligned-center","style":{"spacing":{"padding":{"top":"var:preset|spacing|pc-40","bottom":"var:preset|spacing|pc-40"}},"border":{"top":{"width":"0px","style":"none"},"right":{"width":"0px","style":"none"},"bottom":{"color":"var:preset|color|pc-border","width":"1px"},"left":{"width":"0px","style":"none"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center" style="border-top-style:none;border-top-width:0px;border-right-style:none;border-right-width:0px;border-bottom-color:var(--wp--preset--color--pc-border);border-bottom-width:1px;border-left-style:none;border-left-width:0px;padding-top:var(--wp--preset--spacing--pc-40);padding-bottom:var(--wp--preset--spacing--pc-40)">
<?php endif; ?>
<!-- wp:column {"verticalAlignment":"center","width":"25%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:25%"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( $pagecorefse_office['city'] ); ?></h3>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"30%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:30%"><!-- wp:paragraph -->
<p><?php echo esc_html( $pagecorefse_office['address_line1'] ); ?><br><?php echo esc_html( $pagecorefse_office['address_line2'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"30%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:30%"><!-- wp:paragraph -->
<p><?php echo esc_html( $pagecorefse_office['phone'] ); ?><br><?php echo esc_html( $pagecorefse_office['email_label'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"15%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:15%"><!-- wp:paragraph -->
<p><strong><?php echo esc_html__( 'Get Directions', 'pagecore-fse' ); ?></strong></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
<?php endforeach; ?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
