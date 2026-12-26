<?php
/**
 * PageCore FSE functions and definitions.
 */

/**
 * Loads the main stylesheet in the block editor.
 *
 * @return void
 */
function pagecorefse_editor_styles() {
	add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'pagecorefse_editor_styles' );

/**
 * Loads the main stylesheet on the frontend.
 *
 * @return void
 */
function pagecorefse_enqueue_styles() {
	wp_enqueue_style(
		'pagecorefse-style',
		get_parent_theme_file_uri( 'style.css' ),
		array(),
		wp_get_theme( get_template() )->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'pagecorefse_enqueue_styles' );

/*
 * Admin features (today: the notice that recommends the free PageCore plugin). Nothing in it shows on the website.
 * Loaded on every request so that activating the theme again can show the notice once more, whichever page loads
 * first after the switch.
 */
require_once get_parent_theme_file_path( 'inc/admin.php' );
