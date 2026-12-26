/**
 * PageCore FSE admin script.
 *
 * One section per admin feature. Each section runs only when inc/admin.php passed its data
 * (window.pagecorefseAdmin.<feature>), so a feature never runs on a screen that doesn't show it.
 */
( function ( $ ) {
	'use strict';

	var admin = window.pagecorefseAdmin || {};

	/*
	 * ---------------------------------------------------------------------------------------------------------------
	 * PageCore recommendation notice
	 *
	 * One click installs PageCore (WordPress's own plugin installer), activates it and opens its Starter Sites
	 * screen. Closing the notice is remembered. If anything fails (for example the server asks for FTP details),
	 * the button's own link takes over: WordPress's install or activate screen.
	 * ---------------------------------------------------------------------------------------------------------------
	 */
	( function ( data ) {
		var $notice = $( '#pagecorefse-pagecore-notice' );
		var $button = $notice.find( '.pagecorefse-pagecore-action' );

		if ( ! data || ! $button.length ) {
			return;
		}

		function say( text ) {
			$button.text( text );
			if ( wp.a11y && wp.a11y.speak ) {
				wp.a11y.speak( text );
			}
		}

		function fallback( url ) {
			window.location.href = url;
		}

		function activate() {
			say( data.activating );
			$.post( data.ajaxUrl, { action: 'pagecorefse_activate_pagecore', nonce: data.nonce } )
				.done( function ( response ) {
					if ( response && response.success && response.data && response.data.url ) {
						window.location.href = response.data.url;
					} else {
						fallback( data.pluginsUrl );
					}
				} )
				.fail( function () {
					fallback( data.pluginsUrl );
				} );
		}

		$button.on( 'click', function ( event ) {
			event.preventDefault();

			if ( 'true' === $button.attr( 'aria-disabled' ) ) {
				return;
			}
			$button.addClass( 'updating-message' ).attr( 'aria-disabled', 'true' );

			if ( 'missing' !== data.state ) {
				activate();
				return;
			}

			say( data.installing );
			wp.updates.installPlugin( {
				slug: 'pagecore',
				success: activate,
				error: function () {
					fallback( $button.attr( 'href' ) );
				}
			} );
		} );

		$notice.on( 'click', '.notice-dismiss', function () {
			$.post( data.ajaxUrl, { action: 'pagecorefse_dismiss_pagecore_notice', nonce: data.nonce } );
		} );
	}( admin.notice ) );
}( jQuery ) );
