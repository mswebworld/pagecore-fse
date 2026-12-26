<?php
/**
 * Title: About — Team Grid
 * Slug: pagecorefse/about-team-grid
 * Categories: about
 * Keywords: about, team, people, social
 * Post Types: page
 * Viewport Width: 1280
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"blockGap":"var:preset|spacing|pc-50","padding":{"top":"var:preset|spacing|pc-80","bottom":"var:preset|spacing|pc-80","left":"var:preset|spacing|pc-30","right":"var:preset|spacing|pc-30"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--pc-80);padding-right:var(--wp--preset--spacing--pc-30);padding-bottom:var(--wp--preset--spacing--pc-80);padding-left:var(--wp--preset--spacing--pc-30)"><!-- wp:heading {"style":{"typography":{"textAlign":"center"}}} -->
<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html__( 'People behind our work', 'pagecore-fse' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:columns {"verticalAlignment":"top","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|pc-60","left":"var:preset|spacing|pc-40"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-top">
<?php
$pagecorefse_team_members = array(
    array( 'image' => 'person-8.webp', 'name' => __( 'Ethan Mitchell', 'pagecore-fse' ), 'role' => __( 'Managing director', 'pagecore-fse' ) ),
    array( 'image' => 'person-7.webp', 'name' => __( 'Olivia Harrison', 'pagecore-fse' ), 'role' => __( 'Brand manager', 'pagecore-fse' ) ),
    array( 'image' => 'person-4.webp', 'name' => __( 'Noah Bennett', 'pagecore-fse' ), 'role' => __( 'Growth strategist', 'pagecore-fse' ) ),
    array( 'image' => 'person-5.webp', 'name' => __( 'Sophia Reed', 'pagecore-fse' ), 'role' => __( 'Project manager', 'pagecore-fse' ) ),
);
foreach ( $pagecorefse_team_members as $pagecorefse_member ) :
    $pagecorefse_member_image = esc_url( get_template_directory_uri() . '/assets/images/' . $pagecorefse_member['image'] );
?>
<!-- wp:column {"verticalAlignment":"top","width":"25%","style":{"spacing":{"blockGap":"var:preset|spacing|pc-40"}},"layout":{"justifyContent":"left"}} -->
<div class="wp-block-column is-vertically-aligned-top" style="flex-basis:25%"><!-- wp:image {"aspectRatio":"1","scale":"cover","sizeSlug":"full","linkDestination":"none","style":{"border":{"radius":{"topLeft":"var:preset|border-radius|pc-4","topRight":"var:preset|border-radius|pc-4","bottomLeft":"var:preset|border-radius|pc-4","bottomRight":"var:preset|border-radius|pc-4"}}}} -->
<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo $pagecorefse_member_image; ?>" alt="<?php echo esc_attr( $pagecorefse_member['name'] ); ?>" style="border-top-left-radius:var(--wp--preset--border-radius--pc-4);border-top-right-radius:var(--wp--preset--border-radius--pc-4);border-bottom-left-radius:var(--wp--preset--border-radius--pc-4);border-bottom-right-radius:var(--wp--preset--border-radius--pc-4);aspect-ratio:1;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pc-20"}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"wrap","verticalAlignment":"top","justifyContent":"center"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"style":{"typography":{"textAlign":"center"}}} -->
<h3 class="wp-block-heading has-text-align-center"><?php echo esc_html( $pagecorefse_member['name'] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"fontSize":"small"} -->
<p class="has-text-align-center has-small-font-size"><?php echo esc_html( $pagecorefse_member['role'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:social-links {"iconColor":"pc-headings","size":"has-normal-icon-size","className":"has-icon-color is-style-logos-only","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|pc-30"},"margin":{"top":"var:preset|spacing|pc-20"}}}} -->
<ul class="wp-block-social-links has-normal-icon-size has-icon-color is-style-logos-only" style="margin-top:var(--wp--preset--spacing--pc-20)"><!-- wp:social-link {"url":"#","service":"facebook"} /-->

<!-- wp:social-link {"url":"#","service":"linkedin"} /-->

<!-- wp:social-link {"url":"#","service":"instagram"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->
<?php endforeach; ?>
</div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
