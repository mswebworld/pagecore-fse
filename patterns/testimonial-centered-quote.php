<?php
/**
 * Title: Testimonial — Centered Quote
 * Slug: pagecorefse/testimonial-centered-quote
 * Categories: text
 * Keywords: testimonial, quote, review, customer
 * Post Types: page
 * Viewport Width: 1280
 */
?>
<!-- wp:group {"align":"full","className":"is-style-section-1","style":{"spacing":{"padding":{"top":"var:preset|spacing|pc-60","bottom":"var:preset|spacing|pc-60","left":"var:preset|spacing|pc-30","right":"var:preset|spacing|pc-30"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-section-1" style="padding-top:var(--wp--preset--spacing--pc-60);padding-right:var(--wp--preset--spacing--pc-30);padding-bottom:var(--wp--preset--spacing--pc-60);padding-left:var(--wp--preset--spacing--pc-30)"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|pc-40"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"center","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:image {"width":"40px","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full is-resized"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/quote.png" alt="" style="width:40px;height:auto"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"},"elements":{"link":{"color":{"text":"var:preset|color|pc-headings"}}}},"textColor":"pc-headings","fontSize":"x-large"} -->
<p class="has-text-align-center has-pc-headings-color has-text-color has-link-color has-x-large-font-size"><?php echo esc_html__( 'They understood our needs, made every stage clear, and kept communication reliable throughout. Their practical advice and continued support gave us complete confidence in the result.', 'pagecore-fse' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"center","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center"><strong><?php echo esc_html__( 'Emily Carter', 'pagecore-fse' ); ?></strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"fontSize":"small"} -->
<p class="has-text-align-center has-small-font-size"><?php echo esc_html__( 'Business owner', 'pagecore-fse' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
