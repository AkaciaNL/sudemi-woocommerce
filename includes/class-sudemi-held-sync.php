<?php
/**
 * A held catalogue sync, as the shop owner sees it (1.4.15, owner 2026-11-30).
 *
 * When a full sync leaves out a large share of the listed products, sudemi takes those products
 * off sale at once ("temporarily unavailable") and waits for the shop owner to decide in the
 * seller portal: "Remove these products" or "Keep my products". Until then every heartbeat answer
 * carries `held_sync`; once decided (or replaced by a newer sync) it is absent. This class keeps
 * the last answer's copy and shows it as an admin notice, so the owner does not have to find the
 * log line or the e-mail to know that part of the shop is not being sold.
 *
 * @package Sudemi
 */

defined( 'ABSPATH' ) || exit;

final class Sudemi_Held_Sync {

	const OPTION = 'sudemi_held_sync';

	/** At most this many product names are kept and shown. */
	const MAX_EXAMPLES = 10;

	/** Where the owner decides: Selling > Shops & connections > Held catalogue updates. */
	const PORTAL_PATH = '/seller/integrations';

	/**
	 * Stores the heartbeat's held_sync, or forgets it when the answer carries none. Only called
	 * with a 200 answer: a failed beat says nothing about the hold, so the notice stays.
	 *
	 * @param array $body The heartbeat answer.
	 */
	public static function remember( array $body ) {
		$held = isset( $body['held_sync'] ) ? self::normalise( $body['held_sync'] ) : null;
		if ( null === $held ) {
			delete_option( self::OPTION );
			return;
		}
		update_option( self::OPTION, $held, false );
	}

	/** The stored hold, or null when nothing is held. */
	public static function current() {
		$held = get_option( self::OPTION );
		return is_array( $held ) ? self::normalise( $held ) : null;
	}

	public static function forget() {
		delete_option( self::OPTION );
	}

	/**
	 * The fields the notice uses, with sane types; null when the value is not a hold.
	 *
	 * @param mixed $raw The held_sync object (or a stored copy of it).
	 */
	public static function normalise( $raw ) {
		if ( ! is_array( $raw ) ) {
			return null;
		}
		$removed = 0;
		foreach ( array( 'removed_products', 'removed', 'unavailable_items' ) as $key ) {
			if ( isset( $raw[ $key ] ) && is_numeric( $raw[ $key ] ) && (int) $raw[ $key ] > 0 ) {
				$removed = (int) $raw[ $key ];
				break;
			}
		}
		if ( $removed <= 0 ) {
			return null;
		}
		$listed = 0;
		foreach ( array( 'listed_products', 'listed' ) as $key ) {
			if ( isset( $raw[ $key ] ) && is_numeric( $raw[ $key ] ) ) {
				$listed = (int) $raw[ $key ];
				break;
			}
		}
		$examples = array();
		if ( isset( $raw['examples'] ) && is_array( $raw['examples'] ) ) {
			foreach ( $raw['examples'] as $title ) {
				if ( ! is_scalar( $title ) ) {
					continue;
				}
				$title = trim( (string) $title );
				if ( '' === $title ) {
					continue;
				}
				$examples[] = function_exists( 'mb_substr' ) ? mb_substr( $title, 0, 200 ) : substr( $title, 0, 200 );
				if ( count( $examples ) >= self::MAX_EXAMPLES ) {
					break;
				}
			}
		}
		return array(
			'sync_id'    => isset( $raw['sync_id'] ) && is_scalar( $raw['sync_id'] ) ? (string) $raw['sync_id'] : '',
			'held_since' => isset( $raw['held_since'] ) && is_scalar( $raw['held_since'] ) ? (string) $raw['held_since'] : '',
			'removed'    => $removed,
			'listed'     => max( $listed, $removed ),
			'examples'   => $examples,
		);
	}

	/** The seller portal page with "Held catalogue updates". */
	public static function portal_link() {
		return Sudemi_Client::portal_url( self::PORTAL_PATH );
	}

	/**
	 * The notice, on the dashboard, WooCommerce and sudemi screens (dismissible, back for a new
	 * held sync), for users who manage the shop: how many products are
	 * temporarily unavailable on sudemi, up to ten of their names, and the way to decide.
	 */
	public static function render_notice() {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			return;
		}
		$held = self::current();
		if ( null === $held || ! Sudemi_Notices::should_show( Sudemi_Notices::HELD, $held ) ) {
			return;
		}
		echo '<div class="notice notice-warning sudemi-held-sync ' . esc_attr( Sudemi_Notices::CLASSES ) . '"'
			. Sudemi_Notices::data_attributes( Sudemi_Notices::HELD, $held ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in data_attributes().
			. '><p><strong>'
			. esc_html(
				sprintf(
					/* translators: 1: products taken off sale, 2: products listed on sudemi before this sync. */
					__( '%1$d of %2$d products are temporarily unavailable on sudemi', 'sudemi-connector' ),
					$held['removed'],
					$held['listed']
				)
			)
			. '</strong></p>';
		echo '<p>' . esc_html__( 'Your shop\'s last full catalogue sync left these products out, so buyers cannot find or buy them on sudemi for now. Choose "Remove these products" if they are gone from your shop, or "Keep my products" to put them back on sale at once. You find this in the sudemi seller portal: Selling > Shops & connections > Held catalogue updates.', 'sudemi-connector' ) . '</p>';
		if ( ! empty( $held['examples'] ) ) {
			echo '<p>' . esc_html__( 'For example:', 'sudemi-connector' ) . '</p><ul class="sudemi-held-examples">';
			foreach ( $held['examples'] as $title ) {
				echo '<li>' . esc_html( $title ) . '</li>';
			}
			echo '</ul>';
		}
		echo '<p><a class="button button-primary" href="' . esc_url( self::portal_link() ) . '" target="_blank" rel="noopener noreferrer">'
			. esc_html__( 'Decide in the sudemi seller portal', 'sudemi-connector' ) . '</a></p></div>';
	}
}
