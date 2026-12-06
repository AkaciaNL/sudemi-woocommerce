<?php
/**
 * Where the plugin's admin-wide notices show, and dismissing them (1.4.16).
 *
 * WordPress.org review 2026-12 (Guideline 11, owner 2026-12-06): the notices about orders
 * waiting for an answer and about a held catalogue sync no longer show on every admin screen.
 * They show on the WordPress dashboard, the WooCommerce screens and the sudemi pages, and each
 * user can dismiss them. A dismissed notice comes back when something new happens: a new order
 * waiting for an answer, or a new held sync. The sudemi menu keeps the count of waiting orders
 * on every screen, so they are never hidden completely.
 *
 * @package Sudemi_Connector
 */

defined( 'ABSPATH' ) || exit;

class Sudemi_Notices {

	/** User meta: what this user dismissed, as array( notice => key ). */
	const META = 'sudemi_dismissed_notices';

	const WAITING = 'waiting';
	const HELD    = 'held';

	const AJAX_ACTION = 'sudemi_dismiss_notice';

	public static function boot() {
		add_action( 'wp_ajax_' . self::AJAX_ACTION, array( __CLASS__, 'handle_dismiss' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
	}

	/**
	 * True on the screens where the notices belong: the WordPress dashboard, WooCommerce's own
	 * screens and the sudemi pages.
	 *
	 * @param string $screen_id The current screen's id.
	 * @param array  $wc_ids    WooCommerce's screen ids.
	 */
	public static function screen_allowed( $screen_id, array $wc_ids ) {
		$screen_id = (string) $screen_id;
		if ( '' === $screen_id ) {
			return false;
		}
		if ( 'dashboard' === $screen_id || in_array( $screen_id, $wc_ids, true ) ) {
			return true;
		}
		// The sudemi menu: toplevel_page_sudemi (the screen id WordPress gives add_menu_page).
		return false !== strpos( $screen_id, 'page_sudemi' );
	}

	/** screen_allowed() for the screen being shown. */
	public static function on_allowed_screen() {
		if ( ! function_exists( 'get_current_screen' ) ) {
			return false;
		}
		$screen = get_current_screen();
		if ( ! $screen ) {
			return false;
		}
		$wc_ids = function_exists( 'wc_get_screen_ids' ) ? (array) wc_get_screen_ids() : array();
		return self::screen_allowed( $screen->id, $wc_ids );
	}

	/**
	 * What a dismissal of this notice covers: the waiting order ids (sorted, comma-separated),
	 * or the held sync's id.
	 *
	 * @param string $notice self::WAITING or self::HELD.
	 * @param mixed  $state  The waiting orders list, or the held sync (Sudemi_Held_Sync::current()).
	 */
	public static function key( $notice, $state ) {
		if ( self::WAITING === $notice ) {
			$ids = array();
			foreach ( is_array( $state ) ? $state : array() as $order ) {
				if ( is_array( $order ) && isset( $order['order_id'] ) && '' !== (string) $order['order_id'] ) {
					$ids[] = (string) $order['order_id'];
				}
			}
			sort( $ids );
			return implode( ',', array_unique( $ids ) );
		}
		if ( self::HELD === $notice && is_array( $state ) ) {
			$id = isset( $state['sync_id'] ) ? (string) $state['sync_id'] : '';
			return '' !== $id ? $id : ( isset( $state['held_since'] ) ? (string) $state['held_since'] : '' );
		}
		return '';
	}

	/**
	 * True when the user dismissed this notice and nothing new happened since: for waiting
	 * orders, every order now waiting was already waiting when the user dismissed (an answered
	 * order dropping out does not bring the notice back); for a held sync, the same sync.
	 *
	 * @param string $notice    self::WAITING or self::HELD.
	 * @param string $key       key() of the current state.
	 * @param array  $dismissed The user's dismissals (self::META).
	 */
	public static function is_dismissed( $notice, $key, array $dismissed ) {
		if ( '' === $key || ! isset( $dismissed[ $notice ] ) || ! is_string( $dismissed[ $notice ] ) ) {
			return false;
		}
		if ( self::WAITING === $notice ) {
			$seen = array_flip( explode( ',', $dismissed[ $notice ] ) );
			foreach ( explode( ',', $key ) as $id ) {
				if ( ! isset( $seen[ $id ] ) ) {
					return false;
				}
			}
			return true;
		}
		return $dismissed[ $notice ] === $key;
	}

	/** This user's dismissals. */
	public static function dismissed( $user_id = 0 ) {
		$user_id = $user_id ? (int) $user_id : get_current_user_id();
		$value   = $user_id ? get_user_meta( $user_id, self::META, true ) : array();
		return is_array( $value ) ? $value : array();
	}

	/**
	 * Whether to print this notice now: an allowed screen and not dismissed by this user.
	 *
	 * @param string $notice self::WAITING or self::HELD.
	 * @param mixed  $state  See key().
	 */
	public static function should_show( $notice, $state ) {
		return self::on_allowed_screen() && ! self::is_dismissed( $notice, self::key( $notice, $state ), self::dismissed() );
	}

	/** The classes that make a notice dismissible (WordPress adds the close button to .is-dismissible). */
	const CLASSES = 'is-dismissible sudemi-dismissible';

	/**
	 * The data attributes assets/admin-notices.js sends back when the notice is closed, so the
	 * dismissal covers exactly what the user saw.
	 *
	 * @param string $notice self::WAITING or self::HELD.
	 * @param mixed  $state  See key().
	 */
	public static function data_attributes( $notice, $state ) {
		return ' data-sudemi-notice="' . esc_attr( $notice ) . '" data-sudemi-key="' . esc_attr( self::key( $notice, $state ) ) . '"';
	}

	public static function enqueue() {
		if ( ! current_user_can( 'manage_woocommerce' ) || ! self::on_allowed_screen() ) {
			return;
		}
		wp_enqueue_script( 'sudemi-admin-notices', plugins_url( 'assets/admin-notices.js', SUDEMI_PLUGIN_FILE ), array(), SUDEMI_VERSION, true );
		wp_localize_script(
			'sudemi-admin-notices',
			'sudemiNotices',
			array(
				'url'    => admin_url( 'admin-ajax.php' ),
				'action' => self::AJAX_ACTION,
				'nonce'  => wp_create_nonce( self::AJAX_ACTION ),
			)
		);
	}

	/** Remembers a dismissal for the current user. */
	public static function handle_dismiss() {
		check_ajax_referer( self::AJAX_ACTION, 'nonce' );
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_send_json_error( null, 403 );
		}
		$notice = isset( $_POST['notice'] ) ? sanitize_key( wp_unslash( $_POST['notice'] ) ) : '';
		$key    = isset( $_POST['key'] ) ? sanitize_text_field( wp_unslash( $_POST['key'] ) ) : '';
		if ( ! in_array( $notice, array( self::WAITING, self::HELD ), true ) || '' === $key || strlen( $key ) > 4000 ) {
			wp_send_json_error( null, 400 );
		}
		$dismissed            = self::dismissed();
		$dismissed[ $notice ] = $key;
		update_user_meta( get_current_user_id(), self::META, $dismissed );
		wp_send_json_success();
	}
}
