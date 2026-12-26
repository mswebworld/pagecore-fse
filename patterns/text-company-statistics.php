<?php
/**
 * Title: Text — Company Statistics
 * Slug: pagecorefse/text-company-statistics
 * Categories: text
 * Keywords: statistics, numbers, achievements, metrics, text
 * Post Types: page
 * Viewport Width: 1280
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|pc-70","bottom":"var:preset|spacing|pc-70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--pc-70);padding-bottom:var(--wp--preset--spacing--pc-70)"><!-- wp:columns {"verticalAlignment":"top","align":"wide","className":"is-style-section-1","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|pc-60","left":"var:preset|spacing|pc-40"},"padding":{"top":"var:preset|spacing|pc-60","left":"0","bottom":"var:preset|spacing|pc-60"}},"border":{"radius":{"topLeft":"var:preset|border-radius|pc-4","topRight":"var:preset|border-radius|pc-4","bottomLeft":"var:preset|border-radius|pc-4","bottomRight":"var:preset|border-radius|pc-4"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-top is-style-section-1" style="border-top-left-radius:var(--wp--preset--border-radius--pc-4);border-top-right-radius:var(--wp--preset--border-radius--pc-4);border-bottom-left-radius:var(--wp--preset--border-radius--pc-4);border-bottom-right-radius:var(--wp--preset--border-radius--pc-4);padding-top:var(--wp--preset--spacing--pc-60);padding-bottom:var(--wp--preset--spacing--pc-60);padding-left:0">
<?php
$pagecorefse_company_statistics = array(
	array(
		'value' => __( '35+', 'pagecore-fse' ),
		'label' => __( 'Years of experience', 'pagecore-fse' ),
	),
	array(
		'value' => __( '98%', 'pagecore-fse' ),
		'label' => __( 'Client satisfaction', 'pagecore-fse' ),
	),
	array(
		'value' => __( '40+', 'pagecore-fse' ),
		'label' => __( 'Team specialists', 'pagecore-fse' ),
	),
	array(
		'value' => __( '735+', 'pagecore-fse' ),
		'label' => __( 'Projects completed', 'pagecore-fse' ),
	),
);
foreach ( $pagecorefse_company_statistics as $pagecorefse_company_statistic ) :
?>
<!-- wp:column {"verticalAlignment":"top","width":"25%","style":{"spacing":{"blockGap":"var:preset|spacing|pc-20"}},"layout":{"justifyContent":"left"}} -->
<div class="wp-block-column is-vertically-aligned-top" style="flex-basis:25%"><!-- wp:paragraph {"style":{"typography":{"textAlign":"center","lineHeight":"1.1"}},"textColor":"pc-headings","fontSize":"xxx-large"} -->
<p class="has-text-align-center has-pc-headings-color has-text-color has-xxx-large-font-size" style="line-height:1.1"><?php echo esc_html( $pagecorefse_company_statistic['value'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"has-text-align-center","style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center"><?php echo esc_html( $pagecorefse_company_statistic['label'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->
<?php endforeach; ?>
</div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
