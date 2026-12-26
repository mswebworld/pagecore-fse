<?php
/**
 * Title: Contact — Find the Right Contact
 * Slug: pagecorefse/contact-routing-cards
 * Categories: text
 * Keywords: contact, email, departments, cards, text
 * Post Types: page
 * Viewport Width: 1280
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|pc-70","bottom":"var:preset|spacing|pc-70","left":"var:preset|spacing|pc-30","right":"var:preset|spacing|pc-30"}}},"layout":{"type":"constrained"},"className":"is-style-section-1"} -->
<div class="wp-block-group alignfull is-style-section-1" style="padding-top:var(--wp--preset--spacing--pc-70);padding-right:var(--wp--preset--spacing--pc-30);padding-bottom:var(--wp--preset--spacing--pc-70);padding-left:var(--wp--preset--spacing--pc-30)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|pc-50"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","flexWrap":"nowrap"}} -->
<div class="wp-block-group alignwide"><!-- wp:columns {"verticalAlignment":"top","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|pc-40","left":"var:preset|spacing|pc-60"}}}} -->
<div class="wp-block-columns are-vertically-aligned-top"><!-- wp:column {"verticalAlignment":"top","width":"50%"} -->
<div class="wp-block-column is-vertically-aligned-top" style="flex-basis:50%"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Find the right contact', 'pagecore-fse' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"top","width":"50%"} -->
<div class="wp-block-column is-vertically-aligned-top" style="flex-basis:50%"><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Send your message to the team that can offer clear guidance for your goals and next steps.', 'pagecore-fse' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pc-40"}},"layout":{"type":"grid","columnCount":null,"minimumColumnWidth":"23rem"}} -->
<div class="wp-block-group">
<?php
$pagecorefse_contact_routes = array(
	array(
		'eyebrow'     => __( 'New project', 'pagecore-fse' ),
		'title'       => __( 'Start a new project', 'pagecore-fse' ),
		'description' => __( 'Plan and start new work with clear goals and steady help from day one.', 'pagecore-fse' ),
		'email_label' => __( 'projects@example.com', 'pagecore-fse' ),
	),
	array(
		'eyebrow'     => __( 'Project support', 'pagecore-fse' ),
		'title'       => __( 'Strengthen ongoing work', 'pagecore-fse' ),
		'description' => __( 'Review and improve current work with care and skill for better results.', 'pagecore-fse' ),
		'email_label' => __( 'support@example.com', 'pagecore-fse' ),
	),
	array(
		'eyebrow'     => __( 'Work with us', 'pagecore-fse' ),
		'title'       => __( 'Explore a partnership', 'pagecore-fse' ),
		'description' => __( 'Share ideas and build trust as we work toward each new goal.', 'pagecore-fse' ),
		'email_label' => __( 'partners@example.com', 'pagecore-fse' ),
	),
);
foreach ( $pagecorefse_contact_routes as $pagecorefse_contact_route ) :
?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|pc-40","right":"var:preset|spacing|pc-40","bottom":"var:preset|spacing|pc-40","left":"var:preset|spacing|pc-40"},"blockGap":"var:preset|spacing|pc-20"},"border":{"radius":{"topLeft":"var:preset|border-radius|pc-4","topRight":"var:preset|border-radius|pc-4","bottomLeft":"var:preset|border-radius|pc-4","bottomRight":"var:preset|border-radius|pc-4"}}},"backgroundColor":"pc-background","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","flexWrap":"nowrap"}} -->
<div class="wp-block-group has-pc-background-background-color has-background" style="border-top-left-radius:var(--wp--preset--border-radius--pc-4);border-top-right-radius:var(--wp--preset--border-radius--pc-4);border-bottom-left-radius:var(--wp--preset--border-radius--pc-4);border-bottom-right-radius:var(--wp--preset--border-radius--pc-4);padding-top:var(--wp--preset--spacing--pc-40);padding-right:var(--wp--preset--spacing--pc-40);padding-bottom:var(--wp--preset--spacing--pc-40);padding-left:var(--wp--preset--spacing--pc-40)"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pc-20"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo esc_html( $pagecorefse_contact_route['eyebrow'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( $pagecorefse_contact_route['title'] ); ?></h3>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pc-20","margin":{"top":"var:preset|spacing|pc-20"},"padding":{"top":"var:preset|spacing|pc-30"}},"border":{"top":{"color":"var:preset|color|pc-border","width":"1px"},"right":{"width":"0px","style":"none"},"bottom":{"width":"0px","style":"none"},"left":{"width":"0px","style":"none"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--pc-border);border-top-width:1px;border-right-style:none;border-right-width:0px;border-bottom-style:none;border-bottom-width:0px;border-left-style:none;border-left-width:0px;margin-top:var(--wp--preset--spacing--pc-20);padding-top:var(--wp--preset--spacing--pc-30)"><!-- wp:paragraph -->
<p><?php echo esc_html( $pagecorefse_contact_route['description'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><strong><?php echo esc_html( $pagecorefse_contact_route['email_label'] ); ?></strong></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
