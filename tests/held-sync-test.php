<?php
/**
 * 1.4.15 (owner 2026-11-30): a held catalogue sync takes the left-out products off sale at once,
 * and the heartbeat carries `held_sync` until the shop owner decides in the seller portal. The
 * plugin keeps it and shows a notice to users who manage the shop: "X of Y products are
 * temporarily unavailable on sudemi", up to ten names, and a link to the seller portal. The
 * notice goes away once a heartbeat answer no longer carries it.
 *
 * Runs without WordPress.
 */

declare(strict_types=1);

define( 'ABSPATH', __DIR__ );
defined( 'ABSPATH' ) || exit;
// phpcs:disable WordPress.Security.EscapeOutput,WordPress.NamingConventions.PrefixAllGlobals,WordPress.PHP.DevelopmentFunctions -- a command-line test (plain text output, test doubles of WordPress functions); left out of the release zip.

function __( $text, $domain = 'default' ) {
	return $text;
}
function esc_html( $s ) {
	return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' );
}
function esc_html__( $text, $domain = 'default' ) {
	return esc_html( $text );
}
function esc_attr( $s ) {
	return esc_html( $s );
}
function esc_url( $s ) {
	return 1 === preg_match( '#^https?://#', (string) $s ) ? esc_html( $s ) : '';
}
$GLOBALS['opts'] = array();
function get_option( $k, $d = false ) {
	return array_key_exists( $k, $GLOBALS['opts'] ) ? $GLOBALS['opts'][ $k ] : $d;
}
function update_option( $k, $v, $a = null ) {
	$GLOBALS['opts'][ $k ] = $v;
	return true;
}
function delete_option( $k ) {
	unset( $GLOBALS['opts'][ $k ] );
	return true;
}
$GLOBALS['can'] = true;
function current_user_can( $cap ) {
	return 'manage_woocommerce' === $cap && $GLOBALS['can'];
}
class Sudemi_Client {
	public static function portal_url( $path = '/seller' ) {
		return 'https://sudemi.com' . $path;
	}
}

$GLOBALS['screen'] = 'dashboard';
function get_current_screen() {
	return (object) array( 'id' => $GLOBALS['screen'] );
}
function wc_get_screen_ids() {
	return array( 'woocommerce_page_wc-settings', 'edit-product' );
}
function get_current_user_id() {
	return 7;
}
$GLOBALS['meta'] = array();
function get_user_meta( $id, $k, $single = false ) {
	return isset( $GLOBALS['meta'][ $id ][ $k ] ) ? $GLOBALS['meta'][ $id ][ $k ] : '';
}

require __DIR__ . '/../includes/class-sudemi-held-sync.php';
require __DIR__ . '/../includes/class-sudemi-notices.php';

$failures = 0;
function expect( $label, $got, $want ) {
	global $failures;
	if ( $got === $want ) {
		echo "ok   $label\n";
		return;
	}
	++$failures;
	echo "FAIL $label\n  got:  " . var_export( $got, true ) . "\n  want: " . var_export( $want, true ) . "\n";
}
function notice() {
	ob_start();
	Sudemi_Held_Sync::render_notice();
	return (string) ob_get_clean();
}

// Nothing held: no notice.
Sudemi_Held_Sync::remember( array( 'status' => 'ok', 'catalogue_listed' => true ) );
expect( 'no held_sync: nothing stored', get_option( Sudemi_Held_Sync::OPTION ), false );
expect( 'no held_sync: no notice', notice(), '' );

// A held sync as the heartbeat carries it (core IntegrationPushController.heldSyncNotice).
$examples = array( 'Blue T-shirt', '<script>alert(1)</script> Mug' );
for ( $i = 3; $i <= 14; $i++ ) {
	$examples[] = "Product $i";
}
$beat = array(
	'status'    => 'ok',
	'held_sync' => array(
		'sync_id'           => '0b9f0f1e-1111-2222-3333-444455556666',
		'held_since'        => '2026-11-30T10:00:00Z',
		'removed_products'  => 14,
		'listed_products'   => 40,
		'unavailable_items' => 31,
		'unavailable_now'   => true,
		'examples'          => $examples,
		'decide_at'         => 'sudemi seller portal: Selling > Shops & connections > Held catalogue updates',
		'message'           => 'Your last full catalogue sync left out 14 of 40 listed products.',
	),
);
Sudemi_Held_Sync::remember( $beat );
$stored = get_option( Sudemi_Held_Sync::OPTION );
expect( 'held_sync: stored', is_array( $stored ), true );
expect( 'held_sync: products counted, not items', array( $stored['removed'], $stored['listed'] ), array( 14, 40 ) );
expect( 'held_sync: at most 10 examples kept', count( $stored['examples'] ), 10 );
expect( 'held_sync: the sync id kept', $stored['sync_id'], '0b9f0f1e-1111-2222-3333-444455556666' );

$html = notice();
expect( 'notice: shown', '' !== $html, true );
expect( 'notice: "14 of 40 products are temporarily unavailable on sudemi"', false !== strpos( $html, '14 of 40 products are temporarily unavailable on sudemi' ), true );
expect( 'notice: names the two choices', false !== strpos( $html, '&quot;Remove these products&quot;' ) && false !== strpos( $html, '&quot;Keep my products&quot;' ), true );
expect( 'notice: says where (Held catalogue updates)', false !== strpos( $html, 'Selling &gt; Shops &amp; connections &gt; Held catalogue updates' ), true );
expect( 'notice: links to the seller portal', false !== strpos( $html, 'href="https://sudemi.com/seller/integrations"' ), true );
expect( 'notice: the first example', false !== strpos( $html, '<li>Blue T-shirt</li>' ), true );
expect( 'notice: ten examples, no more', substr_count( $html, '<li>' ), 10 );
expect( 'notice: the 11th example is not shown', false !== strpos( $html, 'Product 11' ), false );
expect( 'notice: a product name is escaped', false === strpos( $html, '<script>' ) && false !== strpos( $html, '&lt;script&gt;' ), true );
expect( 'notice: a warning notice', 0 === strpos( $html, '<div class="notice notice-warning sudemi-held-sync is-dismissible sudemi-dismissible"' ), true );

// Only for users who manage the shop.
$GLOBALS['can'] = false;
expect( 'notice: not shown without manage_woocommerce', notice(), '' );
$GLOBALS['can'] = true;

// Without examples: no empty list.
Sudemi_Held_Sync::remember( array( 'held_sync' => array( 'removed_products' => 5, 'listed_products' => 5, 'examples' => array() ) ) );
$html = notice();
expect( 'notice: everything left out (5 of 5)', false !== strpos( $html, '5 of 5 products are temporarily unavailable on sudemi' ), true );
expect( 'notice: no example list when none came', false !== strpos( $html, '<ul' ), false );

// An older answer shape (items only) still shows a count.
Sudemi_Held_Sync::remember( array( 'held_sync' => array( 'unavailable_items' => 7 ) ) );
expect( 'held_sync with only unavailable_items: 7 of 7', false !== strpos( notice(), '7 of 7 products' ), true );

// The owner decided: the next answer carries no held_sync, the notice goes.
Sudemi_Held_Sync::remember( $beat );
Sudemi_Held_Sync::remember( array( 'status' => 'ok' ) );
expect( 'decided: forgotten', get_option( Sudemi_Held_Sync::OPTION ), false );
expect( 'decided: no notice', notice(), '' );

// Nonsense is not a hold.
Sudemi_Held_Sync::remember( array( 'held_sync' => 'yes' ) );
expect( 'held_sync not an object: nothing stored', get_option( Sudemi_Held_Sync::OPTION ), false );
Sudemi_Held_Sync::remember( array( 'held_sync' => array( 'removed_products' => 0 ) ) );
expect( 'held_sync with 0 products: no notice', notice(), '' );

// WordPress.org Guideline 11 (1.4.16): dashboard, WooCommerce and sudemi screens only; dismissible;
// back for a new held sync.
Sudemi_Held_Sync::remember( $beat );
expect( 'scope: shown on the dashboard', '' !== notice(), true );
expect( 'scope: dismissible, carries what it covers', false !== strpos( notice(), 'is-dismissible sudemi-dismissible" data-sudemi-notice="held" data-sudemi-key="' ), true );
$GLOBALS['screen'] = 'edit-post';
expect( 'scope: not on the posts screen', notice(), '' );
$GLOBALS['screen'] = 'woocommerce_page_wc-settings';
expect( 'scope: shown on a WooCommerce screen', '' !== notice(), true );
$GLOBALS['screen'] = 'toplevel_page_sudemi';
expect( 'scope: shown on the sudemi pages', '' !== notice(), true );
$GLOBALS['meta'][7][ Sudemi_Notices::META ] = array( 'held' => Sudemi_Notices::key( 'held', Sudemi_Held_Sync::current() ) );
expect( 'dismissed: hidden for this user', notice(), '' );
$next = $beat;
$next['held_sync']['sync_id'] = 'another-sync';
Sudemi_Held_Sync::remember( $next );
expect( 'dismissed: a new held sync brings it back', '' !== notice(), true );
$GLOBALS['meta'] = array();
$GLOBALS['screen'] = 'dashboard';

// Disconnecting forgets it.
Sudemi_Held_Sync::remember( $beat );
Sudemi_Held_Sync::forget();
expect( 'forget: no notice', notice(), '' );

// Wiring: the heartbeat hands every 200 answer on; the admin hooks the notice (scoped above);
// disconnecting and uninstalling forget it.
$root = dirname( __DIR__ );
expect( 'heartbeat: remember( $body ) after a good answer', false !== strpos( (string) file_get_contents( $root . '/includes/class-sudemi-heartbeat.php' ), 'Sudemi_Held_Sync::remember( $body );' ), true );
$admin = (string) file_get_contents( $root . '/admin/class-sudemi-admin.php' );
expect( 'admin: notice on admin_notices', false !== strpos( $admin, "add_action( 'admin_notices', array( 'Sudemi_Held_Sync', 'render_notice' ) );" ), true );
expect( 'admin: disconnect forgets it', false !== strpos( $admin, 'Sudemi_Held_Sync::forget();' ), true );
expect( 'uninstall: option removed', false !== strpos( (string) file_get_contents( $root . '/uninstall.php' ), "delete_option( 'sudemi_held_sync' );" ), true );
expect( 'loaded by the main file before the heartbeat', 1 === preg_match( '/class-sudemi-held-sync\.php\';\s*\nrequire_once SUDEMI_PLUGIN_DIR \. \'includes\/class-sudemi-heartbeat\.php/', (string) file_get_contents( $root . '/sudemi-connector.php' ) ), true );

// The held commit's own log line: off sale now, decide in the seller portal.
$sync = (string) file_get_contents( $root . '/includes/class-sudemi-sync.php' );
expect( 'held commit: says the products are temporarily unavailable', false !== strpos( $sync, 'They are temporarily unavailable on sudemi until you choose "Remove these products" or "Keep my products" in the sudemi seller portal' ), true );
expect( 'held commit: no longer says nothing was changed', false !== strpos( $sync, 'so nothing was changed' ), false );
expect( 'held commit: reads removed_products and listed_products', false !== strpos( $sync, "\$body['removed_products']" ) && false !== strpos( $sync, "\$body['listed_products']" ), true );
expect( 'held commit: links to the seller portal', false !== strpos( $sync, 'Sudemi_Held_Sync::portal_link()' ), true );

echo $failures ? "\n$failures check(s) failed\n" : "\nall checks passed\n";
exit( $failures ? 1 : 0 );
