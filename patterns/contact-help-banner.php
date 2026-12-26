<?php
/**
 * Title: Contact — How Can We Help
 * Slug: pagecorefse/contact-help-banner
 * Categories: banner
 * Keywords: contact, phone, email, address, banner
 * Post Types: page
 * Viewport Width: 1280
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|pc-70","bottom":"var:preset|spacing|pc-70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--pc-70);padding-bottom:var(--wp--preset--spacing--pc-70)"><!-- wp:columns {"verticalAlignment":"stretch","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|pc-50","left":"var:preset|spacing|pc-50"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-stretch"><!-- wp:column {"verticalAlignment":"stretch","width":"60%"} -->
<div class="wp-block-column is-vertically-aligned-stretch" style="flex-basis:60%"><!-- wp:cover {"url":"<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/laptop-business-collaboration.webp","alt":"<?php echo esc_attr__( 'Business consultants reviewing a plan together', 'pagecore-fse' ); ?>","dimRatio":0,"isUserOverlayColor":true,"minHeight":430,"contentPosition":"bottom left","isDark":false,"sizeSlug":"full","style":{"border":{"radius":{"topLeft":"var:preset|border-radius|pc-4","topRight":"var:preset|border-radius|pc-4","bottomLeft":"var:preset|border-radius|pc-4","bottomRight":"var:preset|border-radius|pc-4"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover is-light has-custom-content-position is-position-bottom-left" style="border-top-left-radius:var(--wp--preset--border-radius--pc-4);border-top-right-radius:var(--wp--preset--border-radius--pc-4);border-bottom-left-radius:var(--wp--preset--border-radius--pc-4);border-bottom-right-radius:var(--wp--preset--border-radius--pc-4);min-height:430px"><img class="wp-block-cover__image-background size-full" alt="<?php echo esc_attr__( 'Business consultants reviewing a plan together', 'pagecore-fse' ); ?>" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/laptop-business-collaboration.webp" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:paragraph -->
<p></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"40%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pc-40"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"padding":{"top":"0","bottom":"0"},"blockGap":"var:preset|spacing|pc-30"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","flexWrap":"nowrap"}} -->
<div class="wp-block-group" style="padding-top:0;padding-bottom:0"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'How can we help?', 'pagecore-fse' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Tell us what you need and we’ll connect you with the right person.', 'pagecore-fse' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group">
<?php
$pagecorefse_contact_details = array(
	array(
		'icon'  => 'call.png',
		'label' => __( '+1 (987) 654 3210', 'pagecore-fse' ),
	),
	array(
		'icon'  => 'mail.png',
		'label' => __( 'hello@example.com', 'pagecore-fse' ),
	),
	array(
		'icon'  => 'location.png',
		'label' => __( '82 Franklin Street, New York', 'pagecore-fse' ),
	),
);
foreach ( $pagecorefse_contact_details as $pagecorefse_contact_detail ) :
	$pagecorefse_contact_icon = esc_url( get_template_directory_uri() . '/assets/images/' . $pagecorefse_contact_detail['icon'] );
?>
<!-- wp:columns {"verticalAlignment":"center","isStackedOnMobile":false,"style":{"spacing":{"blockGap":{"left":"0"},"padding":{"right":"0","left":"0","top":"0","bottom":"0"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center is-not-stacked-on-mobile" style="padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:column {"verticalAlignment":"center","width":"50px"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50px"><!-- wp:group {"layout":{"type":"constrained","contentSize":"32px","justifyContent":"left"}} -->
<div class="wp-block-group"><!-- wp:image {"width":"32px","sizeSlug":"full","linkDestination":"none","className":"is-resized","style":{"color":{"duotone":"var:preset|duotone|pc-mono-dark-alt"}}} -->
<figure class="wp-block-image size-full is-resized"><img src="<?php echo $pagecorefse_contact_icon; ?>" alt="" style="width:32px;height:auto"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:paragraph -->
<p><?php echo esc_html( $pagecorefse_contact_detail['label'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
<?php endforeach; ?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
