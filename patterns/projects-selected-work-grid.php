<?php
/**
 * Title: Projects — Selected Work Grid
 * Slug: pagecorefse/projects-selected-work-grid
 * Categories: gallery
 * Keywords: projects, portfolio, gallery, case studies, work
 * Post Types: page
 * Viewport Width: 1280
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|pc-70","bottom":"var:preset|spacing|pc-70","left":"var:preset|spacing|pc-30","right":"var:preset|spacing|pc-30"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--pc-70);padding-right:var(--wp--preset--spacing--pc-30);padding-bottom:var(--wp--preset--spacing--pc-70);padding-left:var(--wp--preset--spacing--pc-30)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|pc-50"}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap","justifyContent":"stretch"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pc-20"}},"layout":{"type":"constrained","justifyContent":"left"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo esc_html__( 'Selected work', 'pagecore-fse' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Projects built around real needs', 'pagecore-fse' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|pc-40"}},"layout":{"type":"grid","columnCount":null,"minimumColumnWidth":"20rem"}} -->
<div class="wp-block-group alignwide">
<?php
$pagecorefse_projects = array(
	array(
		'image'       => 'strategy-planning-session.webp',
		'alt'         => __( 'Business professionals planning strategy together', 'pagecore-fse' ),
		'category'    => __( 'Strategy', 'pagecore-fse' ),
		'title'       => __( 'Business direction refresh', 'pagecore-fse' ),
		'description' => __( 'We clarified priorities, aligned decisions, and created a practical roadmap that gave the business a more confident direction.', 'pagecore-fse' ),
	),
	array(
		'image'       => 'laptop-business-collaboration.webp',
		'alt'         => __( 'Colleagues collaborating around a laptop', 'pagecore-fse' ),
		'category'    => __( 'Consulting', 'pagecore-fse' ),
		'title'       => __( 'Service planning improvement', 'pagecore-fse' ),
		'description' => __( 'We reorganized service priorities and team responsibilities to make delivery clearer, faster, and easier to manage.', 'pagecore-fse' ),
	),
	array(
		'image'       => 'digital-workspace-devices.webp',
		'alt'         => __( 'Connected devices in a modern digital workspace', 'pagecore-fse' ),
		'category'    => __( 'Digital', 'pagecore-fse' ),
		'title'       => __( 'Digital workflow redesign', 'pagecore-fse' ),
		'description' => __( 'We connected everyday tools and simplified key tasks to create a smoother, more consistent digital experience.', 'pagecore-fse' ),
	),
	array(
		'image'       => 'team-meeting-presentation.webp',
		'alt'         => __( 'Team collaborating during a business presentation', 'pagecore-fse' ),
		'category'    => __( 'Operations', 'pagecore-fse' ),
		'title'       => __( 'Team workflow improvement', 'pagecore-fse' ),
		'description' => __( 'We streamlined collaboration, clarified handoffs, and reduced unnecessary steps across the day-to-day working process.', 'pagecore-fse' ),
	),
	array(
		'image'       => 'bright-home-office.webp',
		'alt'         => __( 'Bright workspace used for service design', 'pagecore-fse' ),
		'category'    => __( 'Service Design', 'pagecore-fse' ),
		'title'       => __( 'Customer journey redesign', 'pagecore-fse' ),
		'description' => __( 'We mapped key interactions and improved the service structure so customers could move forward with less confusion.', 'pagecore-fse' ),
	),
	array(
		'image'       => 'strategy-planning-session.webp',
		'alt'         => __( 'Business data presented to a team', 'pagecore-fse' ),
		'category'    => __( 'Growth', 'pagecore-fse' ),
		'title'       => __( 'Growth planning initiative', 'pagecore-fse' ),
		'description' => __( 'We turned performance insights into focused actions that supported clearer communication, better decisions, and sustainable growth.', 'pagecore-fse' ),
	),
);
foreach ( $pagecorefse_projects as $pagecorefse_project ) :
	$pagecorefse_project_image = esc_url( get_template_directory_uri() . '/assets/images/' . $pagecorefse_project['image'] );
?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"0","right":"0","bottom":"0","left":"0"},"blockGap":"0"},"border":{"width":"0px","radius":{"topLeft":"var:preset|border-radius|pc-4","topRight":"var:preset|border-radius|pc-4","bottomLeft":"var:preset|border-radius|pc-4","bottomRight":"var:preset|border-radius|pc-4"},"style":"none"}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap","justifyContent":"stretch"}} -->
<div class="wp-block-group" style="border-style:none;border-width:0px;border-top-left-radius:var(--wp--preset--border-radius--pc-4);border-top-right-radius:var(--wp--preset--border-radius--pc-4);border-bottom-left-radius:var(--wp--preset--border-radius--pc-4);border-bottom-right-radius:var(--wp--preset--border-radius--pc-4);padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:group {"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:cover {"url":"<?php echo $pagecorefse_project_image; ?>","alt":"<?php echo esc_attr( $pagecorefse_project['alt'] ); ?>","dimRatio":0,"isUserOverlayColor":true,"minHeight":250,"minHeightUnit":"px","contentPosition":"bottom left","isDark":false,"sizeSlug":"full","style":{"border":{"radius":{"topLeft":"var:preset|border-radius|pc-4","topRight":"var:preset|border-radius|pc-4","bottomLeft":"var:preset|border-radius|pc-0","bottomRight":"var:preset|border-radius|pc-0"}},"spacing":{"padding":{"right":"var:preset|spacing|pc-40","left":"var:preset|spacing|pc-40","top":"var:preset|spacing|pc-40","bottom":"var:preset|spacing|pc-40"}}}} -->
<div class="wp-block-cover is-light has-custom-content-position is-position-bottom-left" style="border-top-left-radius:var(--wp--preset--border-radius--pc-4);border-top-right-radius:var(--wp--preset--border-radius--pc-4);border-bottom-left-radius:var(--wp--preset--border-radius--pc-0);border-bottom-right-radius:var(--wp--preset--border-radius--pc-0);padding-top:var(--wp--preset--spacing--pc-40);padding-right:var(--wp--preset--spacing--pc-40);padding-bottom:var(--wp--preset--spacing--pc-40);padding-left:var(--wp--preset--spacing--pc-40);min-height:250px"><img class="wp-block-cover__image-background size-full" alt="<?php echo esc_attr( $pagecorefse_project['alt'] ); ?>" src="<?php echo $pagecorefse_project_image; ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"style":{"spacing":{"padding":{"top":"0","bottom":"0","left":"0","right":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:paragraph {"style":{"typography":{"textAlign":"center"},"spacing":{"margin":{"right":"0","left":"0","top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|pc-20","bottom":"var:preset|spacing|pc-20","left":"var:preset|spacing|pc-30","right":"var:preset|spacing|pc-30"}},"elements":{"link":{"color":{"text":"var:preset|color|pc-accent-text"}}},"border":{"radius":{"topLeft":"var:preset|border-radius|pc-4","topRight":"var:preset|border-radius|pc-4","bottomLeft":"var:preset|border-radius|pc-4","bottomRight":"var:preset|border-radius|pc-4"}}},"backgroundColor":"pc-headings","textColor":"pc-accent-text","fontSize":"small"} -->
<p class="has-text-align-center has-pc-accent-text-color has-pc-headings-background-color has-text-color has-background has-link-color has-small-font-size" style="border-top-left-radius:var(--wp--preset--border-radius--pc-4);border-top-right-radius:var(--wp--preset--border-radius--pc-4);border-bottom-left-radius:var(--wp--preset--border-radius--pc-4);border-bottom-right-radius:var(--wp--preset--border-radius--pc-4);margin-top:0;margin-right:0;margin-bottom:0;margin-left:0;padding-top:var(--wp--preset--spacing--pc-20);padding-right:var(--wp--preset--spacing--pc-30);padding-bottom:var(--wp--preset--spacing--pc-20);padding-left:var(--wp--preset--spacing--pc-30)"><?php echo esc_html( $pagecorefse_project['category'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pc-20","padding":{"top":"var:preset|spacing|pc-40","bottom":"var:preset|spacing|pc-40","left":"var:preset|spacing|pc-40","right":"var:preset|spacing|pc-40"}},"border":{"top":{"width":"0px","style":"none"},"right":{"width":"1px","color":"var:preset|color|pc-border"},"bottom":{"width":"1px","color":"var:preset|color|pc-border"},"left":{"width":"1px","color":"var:preset|color|pc-border"},"radius":{"topLeft":"var:preset|border-radius|pc-0","topRight":"var:preset|border-radius|pc-0","bottomLeft":"var:preset|border-radius|pc-4","bottomRight":"var:preset|border-radius|pc-4"}}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap"}} -->
<div class="wp-block-group" style="border-top-left-radius:var(--wp--preset--border-radius--pc-0);border-top-right-radius:var(--wp--preset--border-radius--pc-0);border-bottom-left-radius:var(--wp--preset--border-radius--pc-4);border-bottom-right-radius:var(--wp--preset--border-radius--pc-4);border-top-style:none;border-top-width:0px;border-right-color:var(--wp--preset--color--pc-border);border-right-width:1px;border-bottom-color:var(--wp--preset--color--pc-border);border-bottom-width:1px;border-left-color:var(--wp--preset--color--pc-border);border-left-width:1px;padding-top:var(--wp--preset--spacing--pc-40);padding-right:var(--wp--preset--spacing--pc-40);padding-bottom:var(--wp--preset--spacing--pc-40);padding-left:var(--wp--preset--spacing--pc-40)"><!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading"><?php echo esc_html( $pagecorefse_project['title'] ); ?></h4>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $pagecorefse_project['description'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><strong><?php echo esc_html__( 'View Project', 'pagecore-fse' ); ?></strong></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
