<?php
/**
 * Title: Projects — Outcomes Grid
 * Slug: pagecorefse/projects-outcomes-grid
 * Categories: text
 * Keywords: projects, outcomes, benefits, features, text
 * Post Types: page
 * Viewport Width: 1280
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|pc-70","bottom":"var:preset|spacing|pc-70","left":"var:preset|spacing|pc-30","right":"var:preset|spacing|pc-30"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--pc-70);padding-right:var(--wp--preset--spacing--pc-30);padding-bottom:var(--wp--preset--spacing--pc-70);padding-left:var(--wp--preset--spacing--pc-30)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|pc-50"}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap","justifyContent":"stretch"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pc-20"}},"layout":{"type":"constrained","justifyContent":"left"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo esc_html__( 'Project outcomes', 'pagecore-fse' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'What our projects aim to improve', 'pagecore-fse' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pc-40"}},"layout":{"type":"grid","columnCount":null,"minimumColumnWidth":"15rem"}} -->
<div class="wp-block-group">
<?php
$pagecorefse_project_outcomes = array(
	array(
		'icon'        => 'track_changes.png',
		'title'       => __( 'Clear Priorities', 'pagecore-fse' ),
		'description' => __( 'Clear priorities and a practical path help teams make confident decisions and move ideas forward.', 'pagecore-fse' ),
	),
	array(
		'icon'        => 'flowsheet.png',
		'title'       => __( 'Simple Process', 'pagecore-fse' ),
		'description' => __( 'Fewer steps and clearer workflows make everyday tasks easier to manage, coordinate, and complete.', 'pagecore-fse' ),
	),
	array(
		'icon'        => 'handshake.png',
		'title'       => __( 'Better Service', 'pagecore-fse' ),
		'description' => __( 'Services shaped around customer needs create smoother, more useful experiences at every stage.', 'pagecore-fse' ),
	),
	array(
		'icon'        => 'bolt.png',
		'title'       => __( 'Faster Choices', 'pagecore-fse' ),
		'description' => __( 'Clear information helps teams respond sooner, choose direction, and move forward with confidence.', 'pagecore-fse' ),
	),
	array(
		'icon'        => 'chat_p.png',
		'title'       => __( 'Team Alignment', 'pagecore-fse' ),
		'description' => __( 'Clear roles and smoother handoffs help people communicate well, work together, and avoid delays.', 'pagecore-fse' ),
	),
	array(
		'icon'        => 'task_alt.png',
		'title'       => __( 'Steady Delivery', 'pagecore-fse' ),
		'description' => __( 'Practical standards and simple checks maintain quality and reliable results through every stage.', 'pagecore-fse' ),
	),
	array(
		'icon'        => 'trending_up.png',
		'title'       => __( 'Flexible Growth', 'pagecore-fse' ),
		'description' => __( 'Flexible systems adapt as goals, teams, customer needs, and working conditions continue changing.', 'pagecore-fse' ),
	),
	array(
		'icon'        => 'diamond.png',
		'title'       => __( 'Lasting Value', 'pagecore-fse' ),
		'description' => __( 'Useful improvements keep creating value after launch and support steady future business growth.', 'pagecore-fse' ),
	),
);
foreach ( $pagecorefse_project_outcomes as $pagecorefse_outcome_index => $pagecorefse_outcome ) :
	$pagecorefse_outcome_icon       = esc_url( get_template_directory_uri() . '/assets/images/' . $pagecorefse_outcome['icon'] );
	$pagecorefse_outcome_has_margin = $pagecorefse_outcome_index < 4;
?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pc-20"<?php if ( $pagecorefse_outcome_has_margin ) : ?>,"margin":{"bottom":"var:preset|spacing|pc-30"}<?php endif; ?>}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"<?php if ( $pagecorefse_outcome_has_margin ) : ?> style="margin-bottom:var(--wp--preset--spacing--pc-30)"<?php endif; ?>><!-- wp:columns {"verticalAlignment":"center","isStackedOnMobile":false,"style":{"spacing":{"blockGap":{"left":"0"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center is-not-stacked-on-mobile"><!-- wp:column {"verticalAlignment":"center","width":"50px"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50px"><!-- wp:group {"layout":{"type":"constrained","contentSize":"40px","justifyContent":"left"}} -->
<div class="wp-block-group"><!-- wp:image {"width":"40px","sizeSlug":"full","linkDestination":"none","className":"is-resized","style":{"color":{"duotone":"var:preset|duotone|pc-mono-dark-alt"}}} -->
<figure class="wp-block-image size-full is-resized"><img src="<?php echo $pagecorefse_outcome_icon; ?>" alt="" style="width:40px;height:auto"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading"><?php echo esc_html( $pagecorefse_outcome['title'] ); ?></h4>
<!-- /wp:heading --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"wrap","verticalAlignment":"top","justifyContent":"left"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><?php echo esc_html( $pagecorefse_outcome['description'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
