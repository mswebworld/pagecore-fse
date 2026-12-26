<?php
/**
 * Admin features of PageCore FSE.
 *
 * Every admin-only feature of the theme lives in this file, each in its own section below. They share one stylesheet
 * (assets/css/admin.css) and one script (assets/js/admin.js), which load only on the screens where a feature needs
 * them. Features that run on the website itself do not belong here.
 *
 * @package PageCore FSE
 */

defined( 'ABSPATH' ) || exit;

/*
 * -----------------------------------------------------------------------------------------------------------------
 * Shared admin files
 * -----------------------------------------------------------------------------------------------------------------
 */

/**
 * Loads admin.css and admin.js on screens where an admin feature is shown, with each feature's data for the script
 * (window.pagecorefseAdmin.<feature>).
 *
 * @return void
 */
function pagecorefse_admin_assets() {
	$data = array();

	$notice = pagecorefse_pagecore_notice_state();
	if ( $notice ) {
		$data['notice'] = pagecorefse_pagecore_notice_data( $notice );
	}

	if ( ! $data ) {
		return;
	}

	$version = wp_get_theme( get_template() )->get( 'Version' );

	wp_enqueue_style( 'pagecorefse-admin', get_parent_theme_file_uri( 'assets/css/admin.css' ), array(), $version );
	wp_enqueue_script(
		'pagecorefse-admin',
		get_parent_theme_file_uri( 'assets/js/admin.js' ),
		array( 'jquery', 'updates', 'wp-a11y' ), // "updates" and "wp-a11y": the notice's Install button.
		$version,
		true
	);
	wp_localize_script( 'pagecorefse-admin', 'pagecorefseAdmin', $data );
}
add_action( 'admin_enqueue_scripts', 'pagecorefse_admin_assets' );

/*
 * -----------------------------------------------------------------------------------------------------------------
 * PageCore recommendation notice
 *
 * PageCore (https://wordpress.org/plugins/pagecore/) is the companion plugin of this theme: starter sites, a design
 * library and site styles. The notice is shown on the main admin screens to users who can install or activate
 * plugins, until PageCore is active or the user closes it. Closing it is remembered per user and site; activating
 * the theme again shows it once more (it may have been closed by mistake). Nothing is installed or activated without
 * a click on the notice's button.
 * -----------------------------------------------------------------------------------------------------------------
 */

/**
 * Finds the installed PageCore plugin.
 *
 * @return string Plugin file relative to the plugins folder (for example "pagecore/pagecore.php"), or "" if missing.
 */
function pagecorefse_pagecore_file() {
	if ( ! function_exists( 'get_plugins' ) ) {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
	}

	foreach ( get_plugins() as $file => $plugin ) {
		if ( 'pagecore' === dirname( $file ) || ( isset( $plugin['TextDomain'] ) && 'pagecore' === $plugin['TextDomain'] ) ) {
			return $file;
		}
	}

	return '';
}

/**
 * Decides whether the notice is shown on the current screen, and which button it gets.
 *
 * @return string "missing" (Install button), "installed" (Activate button) or "" (no notice).
 */
function pagecorefse_pagecore_notice_state() {
	$screen  = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	$screens = array( 'dashboard', 'edit-post', 'edit-page', 'upload', 'themes', 'plugins' );

	if ( ! $screen || ! in_array( $screen->id, $screens, true ) ) {
		return '';
	}

	if ( get_user_option( 'pagecorefse_pagecore_notice_dismissed' ) ) {
		return '';
	}

	$file = pagecorefse_pagecore_file();

	if ( $file ) {
		return is_plugin_active( $file ) || ! current_user_can( 'activate_plugins' ) ? '' : 'installed';
	}

	return current_user_can( 'install_plugins' ) ? 'missing' : '';
}

/**
 * The notice's data for admin.js (window.pagecorefseAdmin.notice).
 *
 * @param string $state "missing" or "installed", from pagecorefse_pagecore_notice_state().
 * @return array
 */
function pagecorefse_pagecore_notice_data( $state ) {
	return array(
		'ajaxUrl'    => admin_url( 'admin-ajax.php' ),
		'nonce'      => wp_create_nonce( 'pagecorefse_pagecore_notice' ),
		'state'      => $state,
		'pluginsUrl' => self_admin_url( 'plugins.php' ),
		'installing' => __( 'Installing PageCore…', 'pagecore-fse' ),
		'activating' => __( 'Activating PageCore…', 'pagecore-fse' ),
	);
}

/**
 * Prints the notice.
 *
 * @return void
 */
function pagecorefse_pagecore_notice() {
	static $printed = false;
	$state          = pagecorefse_pagecore_notice_state();

	if ( $printed || ! $state ) {
		return;
	}
	$printed = true;

	if ( 'installed' === $state ) {
		$file   = pagecorefse_pagecore_file();
		$label  = __( 'Activate PageCore', 'pagecore-fse' );
		$action = wp_nonce_url( self_admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( $file ) ), 'activate-plugin_' . $file );
	} else {
		$label  = __( 'Install PageCore', 'pagecore-fse' );
		$action = wp_nonce_url( self_admin_url( 'update.php?action=install-plugin&plugin=pagecore' ), 'install-plugin_pagecore' );
	}

	$points = array(
		sprintf(
			/* translators: %s: number of starter sites. */
			__( '<strong>%s starter sites</strong> for agencies, law firms, clinics, restaurants, hotels and more. Import a whole website in a few clicks.', 'pagecore-fse' ),
			number_format_i18n( 28 )
		),
		__( '<strong>Ready-made sections</strong> while you edit: heroes, services, testimonials, pricing and more.', 'pagecore-fse' ),
		sprintf(
			/* translators: %s: number of site styles. */
			__( '<strong>%s site styles</strong> that change the colours and fonts of your whole site at once.', 'pagecore-fse' ),
			number_format_i18n( 27 )
		),
	);

	$items = '';
	foreach ( $points as $point ) {
		$items .= '<li>' . wp_kses( $point, array( 'strong' => array() ) ) . '</li>';
	}

	$message = sprintf(
		'<div class="pagecorefse-notice__inner">'
			. '<img class="pagecorefse-notice__logo" src="%1$s" width="64" height="64" alt="">'
			. '<div class="pagecorefse-notice__body">'
				. '<h2 class="pagecorefse-notice__title">%2$s</h2>'
				. '<p class="pagecorefse-notice__text">%3$s</p>'
				. '<ul class="pagecorefse-notice__list">%4$s</ul>'
				. '<p class="pagecorefse-notice__actions">'
					. '<a href="%5$s" class="button button-primary button-hero pagecorefse-pagecore-action">%6$s</a>'
					. '<a href="%7$s" class="button button-hero" target="_blank" rel="noopener">%8$s<span class="screen-reader-text"> %9$s</span></a>'
					. '<span class="pagecorefse-notice__note">%10$s</span>'
				. '</p>'
			. '</div>'
		. '</div>',
		esc_url( get_parent_theme_file_uri( 'assets/images/pagecore-symbol.png' ) ),
		esc_html__( 'Your next website is already built', 'pagecore-fse' ),
		esc_html__( 'PageCore FSE works best with PageCore, our free plugin for this theme. Start from a complete, designer-made website, not a blank page.', 'pagecore-fse' ),
		$items,
		esc_url( $action ),
		esc_html( $label ),
		esc_url( 'https://wordpress.org/plugins/pagecore/' ),
		esc_html__( 'Learn more', 'pagecore-fse' ),
		/* translators: Hidden text for screen readers after the "Learn more" link. */
		esc_html__( '(opens in a new tab)', 'pagecore-fse' ),
		esc_html__( 'Free on WordPress.org', 'pagecore-fse' )
	);

	wp_admin_notice(
		$message,
		array(
			'id'                 => 'pagecorefse-pagecore-notice',
			'type'               => 'info',
			'dismissible'        => true,
			'paragraph_wrap'     => false,
			'additional_classes' => array( 'pagecorefse-notice' ),
		)
	);
}
add_action( 'admin_notices', 'pagecorefse_pagecore_notice' );

/**
 * Activates PageCore after the notice's button installed it (or when it was already installed), then sends the user
 * to PageCore's Starter Sites screen.
 *
 * @return void
 */
function pagecorefse_activate_pagecore() {
	check_ajax_referer( 'pagecorefse_pagecore_notice', 'nonce' );

	if ( ! current_user_can( 'activate_plugins' ) ) {
		wp_send_json_error( null, 403 );
	}

	$file = pagecorefse_pagecore_file();

	if ( ! $file ) {
		wp_send_json_error( null, 404 );
	}

	if ( ! is_plugin_active( $file ) ) {
		$result = activate_plugin( $file );

		if ( is_wp_error( $result ) ) {
			wp_send_json_error( null, 500 );
		}
	}

	// PageCore's Starter Sites screen, unless the site switched that screen off in PageCore's settings.
	$modules = get_option( 'pagecore_enabled_modules', array() );
	$page    = is_array( $modules ) && isset( $modules['demos'] ) && ! $modules['demos'] ? 'pagecore' : 'pagecore-demos';

	wp_send_json_success( array( 'url' => admin_url( 'admin.php?page=' . $page ) ) );
}
add_action( 'wp_ajax_pagecorefse_activate_pagecore', 'pagecorefse_activate_pagecore' );

/**
 * Remembers that the user closed the notice on this site.
 *
 * @return void
 */
function pagecorefse_dismiss_pagecore_notice() {
	check_ajax_referer( 'pagecorefse_pagecore_notice', 'nonce' );
	update_user_option( get_current_user_id(), 'pagecorefse_pagecore_notice_dismissed', 1 );
	wp_send_json_success();
}
add_action( 'wp_ajax_pagecorefse_dismiss_pagecore_notice', 'pagecorefse_dismiss_pagecore_notice' );

/**
 * Shows the notice again after the theme is activated (again) on this site, for every user who had closed it.
 *
 * @return void
 */
function pagecorefse_reset_pagecore_notice() {
	global $wpdb;
	delete_metadata( 'user', 0, $wpdb->get_blog_prefix() . 'pagecorefse_pagecore_notice_dismissed', '', true );
}
add_action( 'after_switch_theme', 'pagecorefse_reset_pagecore_notice' );
