/**
 * sudemi Connector: remembers when a user closes a sudemi notice (1.4.16). WordPress adds the
 * close button to .is-dismissible notices and hides the notice; this tells the plugin, so the
 * notice stays away until something new happens (a new waiting order, a new held sync).
 */
( function () {
	'use strict';
	document.addEventListener( 'click', function ( event ) {
		var button = event.target && event.target.closest ? event.target.closest( '.notice-dismiss' ) : null;
		var notice = button ? button.closest( '.sudemi-dismissible' ) : null;
		if ( ! notice || typeof window.sudemiNotices === 'undefined' ) {
			return;
		}
		var body = new URLSearchParams();
		body.append( 'action', window.sudemiNotices.action );
		body.append( 'nonce', window.sudemiNotices.nonce );
		body.append( 'notice', notice.getAttribute( 'data-sudemi-notice' ) || '' );
		body.append( 'key', notice.getAttribute( 'data-sudemi-key' ) || '' );
		window.fetch( window.sudemiNotices.url, { method: 'POST', credentials: 'same-origin', body: body } );
	} );
}() );
