<?php
/**
 * 1.4.16 (WordPress.org review, Guideline 11; owner 2026-12-06): the sudemi notices show on the
 * dashboard, WooCommerce and sudemi screens only, each user can dismiss them, and a dismissed
 * notice comes back only when something new happens: a new waiting order, a new held sync.
 *
 * Runs without WordPress.
 */

declare(strict_types=1);

define( 'ABSPATH', __DIR__ );
defined( 'ABSPATH' ) || exit;
// phpcs:disable WordPress.Security.EscapeOutput,WordPress.NamingConventions.PrefixAllGlobals,WordPress.PHP.DevelopmentFunctions -- a command-line test (plain text output, test doubles of WordPress functions); left out of the release zip.

function esc_attr( $s ) {
	return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' );
}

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

$wc = array( 'woocommerce_page_wc-orders', 'edit-product', 'shop_order' );
expect( 'screen: dashboard', Sudemi_Notices::screen_allowed( 'dashboard', $wc ), true );
expect( 'screen: WooCommerce orders', Sudemi_Notices::screen_allowed( 'woocommerce_page_wc-orders', $wc ), true );
expect( 'screen: sudemi pages', Sudemi_Notices::screen_allowed( 'toplevel_page_sudemi', $wc ), true );
expect( 'screen: not posts', Sudemi_Notices::screen_allowed( 'edit-post', $wc ), false );
expect( 'screen: not plugins', Sudemi_Notices::screen_allowed( 'plugins', $wc ), false );
expect( 'screen: not users', Sudemi_Notices::screen_allowed( 'users', $wc ), false );
expect( 'screen: none', Sudemi_Notices::screen_allowed( '', $wc ), false );

$a = array( 'order_id' => 'ord-a' );
$b = array( 'order_id' => 'ord-b' );
$c = array( 'order_id' => 'ord-c' );
expect( 'key: waiting ids sorted', Sudemi_Notices::key( 'waiting', array( $b, $a ) ), 'ord-a,ord-b' );
expect( 'key: held sync id', Sudemi_Notices::key( 'held', array( 'sync_id' => 's1', 'held_since' => 't' ) ), 's1' );
expect( 'key: held without id uses held_since', Sudemi_Notices::key( 'held', array( 'sync_id' => '', 'held_since' => 't' ) ), 't' );

$dismissed = array( 'waiting' => 'ord-a,ord-b', 'held' => 's1' );
expect( 'waiting: same orders stay dismissed', Sudemi_Notices::is_dismissed( 'waiting', Sudemi_Notices::key( 'waiting', array( $a, $b ) ), $dismissed ), true );
expect( 'waiting: one answered, still dismissed', Sudemi_Notices::is_dismissed( 'waiting', Sudemi_Notices::key( 'waiting', array( $b ) ), $dismissed ), true );
expect( 'waiting: a new order brings it back', Sudemi_Notices::is_dismissed( 'waiting', Sudemi_Notices::key( 'waiting', array( $a, $b, $c ) ), $dismissed ), false );
expect( 'waiting: never dismissed', Sudemi_Notices::is_dismissed( 'waiting', 'ord-a', array() ), false );
expect( 'held: same sync stays dismissed', Sudemi_Notices::is_dismissed( 'held', 's1', $dismissed ), true );
expect( 'held: new sync brings it back', Sudemi_Notices::is_dismissed( 'held', 's2', $dismissed ), false );
expect( 'empty key never counts as dismissed', Sudemi_Notices::is_dismissed( 'held', '', array( 'held' => '' ) ), false );

expect( 'data attributes escaped', Sudemi_Notices::data_attributes( 'waiting', array( array( 'order_id' => 'a"b' ) ) ), ' data-sudemi-notice="waiting" data-sudemi-key="a&quot;b"' );

// Wiring.
$root  = dirname( __DIR__ );
$admin = (string) file_get_contents( $root . '/admin/class-sudemi-admin.php' );
$main  = (string) file_get_contents( $root . '/sudemi-connector.php' );
expect( 'waiting orders notice is scoped and dismissible', false !== strpos( $admin, 'Sudemi_Notices::should_show( Sudemi_Notices::WAITING, $waiting )' ) && false !== strpos( $admin, 'Sudemi_Notices::data_attributes( Sudemi_Notices::WAITING, $waiting )' ), true );
expect( 'menu keeps the waiting count', false !== strpos( $admin, 'awaiting-mod count-' ), true );
expect( 'main file loads and boots it', false !== strpos( $main, "includes/class-sudemi-notices.php'" ) && false !== strpos( $main, 'Sudemi_Notices::boot();' ), true );
expect( 'WooCommerce missing: plugins screen and dashboard only', false !== strpos( $main, "array( 'plugins', 'plugins-network', 'dashboard' )" ), true );
expect( 'uninstall removes the dismissals', false !== strpos( (string) file_get_contents( $root . '/uninstall.php' ), "'sudemi_dismissed_notices'" ), true );
expect( 'script sends the nonce', false !== strpos( (string) file_get_contents( $root . '/assets/admin-notices.js' ), "body.append( 'nonce'" ), true );

echo $failures ? "\n$failures check(s) failed\n" : "\nall checks passed\n";
exit( $failures ? 1 : 0 );
