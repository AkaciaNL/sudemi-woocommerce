<?php
/**
 * A text the buyer types for the product (a name printed on a shirt, an engraving).
 *
 * Read from the shop's add-on plugin when it has one (Sudemi_Addons). For a shop without one,
 * WooCommerce itself has no field for it, so this plugin's own setting lives on the product's sudemi tab: the
 * label the buyer is asked ("Name to print"), the longest text, whether it is required and (1.4.13)
 * its price for sudemi buyers, added to every item when the buyer types the text. On a variable
 * product it applies to the variations ticked "Buyer types a text". sudemi asks the buyer for the
 * text, charges its price and sends both with the order; the text is written on the order line,
 * where the shop reads it when making the item, and the line is booked at the price paid.
 *
 * @package Sudemi
 */

defined( 'ABSPATH' ) || exit;

final class Sudemi_Personalisation {

	const META_LABEL     = '_sudemi_personalisation_label';
	const META_MAX       = '_sudemi_personalisation_max';
	const META_REQUIRED  = '_sudemi_personalisation_required';
	/** 1.4.13: the price per item for sudemi buyers, as the shop enters its prices; unset = free. */
	const META_PRICE     = '_sudemi_personalisation_price';
	const META_VARIATION = '_sudemi_personalisation';

	const FIELD_LABEL     = 'sudemi_personalisation_label';
	const FIELD_MAX       = 'sudemi_personalisation_max';
	const FIELD_REQUIRED  = 'sudemi_personalisation_required';
	const FIELD_PRICE     = 'sudemi_personalisation_price';
	const FIELD_VARIATION = 'sudemi_personalisation';

	/** The key of the one text this plugin asks for. */
	const KEY = 'text';

	const DEFAULT_MAX = 40;
	/** sudemi takes at most 200 characters and 5 texts per listing. */
	const LIMIT_MAX   = 200;
	const MAX_FIELDS  = 5;

	public static function boot() {
		add_action( 'woocommerce_process_product_meta', array( __CLASS__, 'save' ), 20, 1 );
		add_action( 'woocommerce_variation_options', array( __CLASS__, 'render_variation' ), 10, 3 );
		add_action( 'woocommerce_save_product_variation', array( __CLASS__, 'save_variation' ), 10, 2 );
	}

	/**
	 * What sudemi asks the buyer for, for one listing: [{key, label, required, maxLength,
	 * priceMinor}], or an empty list. From the shop's add-on plugin (Sudemi_Addons: every listing
	 * of the product, each with its add-on price) and from this plugin's own setting (for a
	 * variation only when it is ticked; with its price for sudemi buyers, 0 when none is set).
	 *
	 * @param WC_Product      $product        The product or variation.
	 * @param WC_Product|null $parent_product The variable product of a variation.
	 * @param bool            $with_store     Also where each text goes on an order line ('store',
	 *                                        for Sudemi_Addons::order_meta(); never sent to sudemi).
	 */
	public static function for_listing( $product, $parent_product, $with_store = false ) {
		return self::compute( $product, $parent_product, $with_store )['fields'];
	}

	/**
	 * Why a listing cannot be sold through sudemi because of what the buyer must type or choose
	 * (a required field sudemi cannot ask: a discount, a price per character, more than five
	 * required ones), or null.
	 */
	public static function blocked( $product, $parent_product ) {
		return self::compute( $product, $parent_product, false )['blocked'];
	}

	/** The issue code for blocked(): the left-out required field's reason, or too many required. */
	public static function blocked_code( $product, $parent_product ) {
		$why = self::compute( $product, $parent_product, false )['blocked_why'];
		return null === $why ? Sudemi_Issues::TOO_MANY_REQUIRED_TEXTS : Sudemi_Issues::code_for_reason( $why );
	}

	/** The fields left out of a listing: label => why (optional ones; see blocked()). */
	public static function left_out( $product, $parent_product ) {
		return self::compute( $product, $parent_product, false )['left_out'];
	}

	/**
	 * The fields of a listing, what was left out and why, and whether the listing cannot be sold.
	 *
	 * @return array{fields:array,left_out:array,blocked:string|null}
	 */
	private static function compute( $product, $parent_product, $with_store ) {
		$base     = $parent_product ? $parent_product : $product;
		$fields   = array();
		$screened    = self::screen( Sudemi_Addons::for_product( $base ) );
		$left_out    = $screened['left_out'];
		$blocked     = $screened['blocked'];
		$blocked_why = $screened['blocked_why'];
		foreach ( $screened['offered'] as $addon ) {
			// An add-on without a longest length takes as much as sudemi does.
			$field = self::field( $addon['key'], $addon['label'], $addon['max'] > 0 ? $addon['max'] : self::LIMIT_MAX, $addon['required'], self::addon_minor( $product, $addon ) );
			$mode  = isset( $addon['mode'] ) ? $addon['mode'] : Sudemi_Addons::PER_ITEM;
			if ( Sudemi_Addons::PER_LINE === $mode ) {
				// Charged once for the whole order line (a flat fee), whatever the quantity.
				$field['priceMode'] = Sudemi_Addons::PER_LINE;
			}
			$type = isset( $addon['type'] ) ? $addon['type'] : 'text';
			if ( 'text' !== $type ) {
				// A choice from the shop's list: each choice with its own price, and its own price
				// mode where it differs from the field's (a flat fee option next to per-item ones).
				unset( $field['maxLength'] );
				$field['type']    = $type;
				$field['choices'] = array();
				foreach ( $addon['choices'] as $choice ) {
					$entry       = array(
						'key'        => $choice['key'],
						'label'      => $choice['label'],
						'priceMinor' => self::addon_minor( $product, $choice ),
					);
					$choice_mode = Sudemi_Addons::mode_of( $addon, $choice );
					if ( $choice_mode !== $mode ) {
						$entry['priceMode'] = $choice_mode;
					}
					$field['choices'][] = $entry;
				}
			}
			if ( $with_store && isset( $addon['store'] ) ) {
				$field['store'] = $addon['store'];
			}
			$fields[] = $field;
		}
		$label = trim( (string) get_post_meta( (int) $base->get_id(), self::META_LABEL, true ) );
		if ( '' !== $label && ( ! $parent_product || 'yes' === get_post_meta( (int) $product->get_id(), self::META_VARIATION, true ) ) ) {
			$fields[] = self::field(
				self::KEY,
				$label,
				get_post_meta( (int) $base->get_id(), self::META_MAX, true ),
				'yes' === get_post_meta( (int) $base->get_id(), self::META_REQUIRED, true ),
				self::own_minor( $product, get_post_meta( (int) $base->get_id(), self::META_PRICE, true ) )
			);
		}
		$capped = self::cap( $fields );
		foreach ( $capped['left_out'] as $name ) {
			$left_out[ $name ] = 'sudemi asks at most five';
		}
		return array(
			'fields'   => $capped['fields'],
			'left_out' => $left_out,
			'blocked'     => null !== $blocked ? $blocked : $capped['blocked'],
			'blocked_why' => $blocked_why,
		);
	}

	/**
	 * The add-ons sudemi can ask, and what it cannot (owner 2026-11-19): an add-on whose price
	 * sudemi cannot charge (a discount once per line, per character or a formula, a plugin it cannot
	 * read) is never offered free or at the wrong price. A required one keeps the product off
	 * sudemi (blocked: an error issue); an optional one is left out (a warning issue). Pure.
	 *
	 * @return array{offered:array,left_out:array,blocked:string|null,blocked_why:string|null}
	 */
	public static function screen( array $addons ) {
		$offered     = array();
		$left_out    = array();
		$blocked     = null;
		$blocked_why = null;
		foreach ( $addons as $addon ) {
			if ( ! empty( $addon['unofferable'] ) ) {
				$left_out[ $addon['label'] ] = $addon['unofferable'];
				if ( ! empty( $addon['required'] ) && null === $blocked ) {
					// A plugin sudemi cannot read (ThemeComplete: always taken as required).
					$blocked     = Sudemi_Addons::REASON_PLUGIN === $addon['unofferable']
						? sprintf( '"%s": options could not be read; product not listed (%s)', $addon['label'], $addon['unofferable'] )
						: sprintf( '"%s" is required and %s', $addon['label'], $addon['unofferable'] );
					$blocked_why = $addon['unofferable'];
				}
				continue;
			}
			$offered[] = $addon;
		}
		return array(
			'offered'     => $offered,
			'left_out'    => $left_out,
			'blocked'     => $blocked,
			'blocked_why' => $blocked_why,
		);
	}

	/**
	 * sudemi asks at most five per listing: required ones first, then optional ones. More than
	 * five required ones cannot be asked at all: the listing is blocked. Pure.
	 *
	 * @return array{fields:array,left_out:array,blocked:string|null}
	 */
	public static function cap( array $fields ) {
		$required = array_values(
			array_filter(
				$fields,
				function ( $f ) {
					return ! empty( $f['required'] );
				}
			)
		);
		$optional = array_values(
			array_filter(
				$fields,
				function ( $f ) {
					return empty( $f['required'] );
				}
			)
		);
		if ( count( $required ) > self::MAX_FIELDS ) {
			return array(
				'fields'   => array(),
				'left_out' => array(),
				'blocked'  => sprintf( '%d texts or choices are required and sudemi asks at most %d', count( $required ), self::MAX_FIELDS ),
			);
		}
		$kept = array_slice( array_merge( $required, $optional ), 0, self::MAX_FIELDS );
		$left = array();
		foreach ( array_slice( $optional, max( 0, self::MAX_FIELDS - count( $required ) ) ) as $f ) {
			$left[] = $f['label'];
		}
		return array(
			'fields'   => $kept,
			'left_out' => $left,
			'blocked'  => null,
		);
	}

	/**
	 * An add-on's price in minor units, with tax as the shop shows its prices. Negative for a
	 * discount (per item; sudemi never takes the unit price below 0): the tax is worked out on the
	 * amount and the sign put back, because WooCommerce taxes no price below 0.
	 */
	private static function addon_minor( $product, array $addon ) {
		$amount = (float) $addon['price'];
		if ( 0.0 !== (float) $addon['percent'] ) {
			$amount = (float) $product->get_price() * (float) $addon['percent'] / 100;
		}
		if ( 0.0 === $amount ) {
			return 0;
		}
		$with_tax = wc_get_price_including_tax(
			$product,
			array(
				'qty'   => 1,
				'price' => abs( $amount ),
			)
		);
		$minor = (int) Sudemi_Currency::to_minor( $with_tax, Sudemi_Currency::shop_currency() );
		return $amount < 0 ? -$minor : $minor;
	}

	/**
	 * A stored or typed price of this plugin's own field ("20", "20,00", "-1.50") as a number; 0
	 * for anything else (unset, not a number, not finite). Pure.
	 */
	public static function own_price( $value ) {
		$value = is_scalar( $value ) ? trim( str_replace( ',', '.', (string) $value ) ) : '';
		if ( '' === $value || ! is_numeric( $value ) || ! is_finite( (float) $value ) ) {
			return 0.0;
		}
		return (float) $value;
	}

	/**
	 * The price of this plugin's own field for one listing, in minor units, with tax as the shop
	 * shows its prices (the same way as an add-on's price, addon_minor()): entered like the
	 * shop's product prices, with or without tax, and taxed with the listing's tax class. Per
	 * item; negative is a discount per item (sudemi never takes the unit price below 0). 0 when
	 * no price is set.
	 *
	 * @param WC_Product $product The product or variation the listing is.
	 * @param mixed      $stored  META_PRICE as stored.
	 */
	public static function own_minor( $product, $stored ) {
		return self::addon_minor(
			$product,
			array(
				'price'   => self::own_price( $stored ),
				'percent' => 0,
			)
		);
	}

	/**
	 * One entry of a listing's personalisation, as sudemi takes it: a negative price is a discount
	 * per item (Sudemi_Addons leaves a discount once per line out before it gets here). Pure.
	 */
	public static function field( $key, $label, $max, $required, $price_minor ) {
		return array(
			'key'        => (string) $key,
			'label'      => (string) $label,
			'required'   => (bool) $required,
			'maxLength'  => self::max_length( $max ),
			'priceMinor' => (int) $price_minor,
		);
	}

	/** A stored or typed longest length, within 1 and LIMIT_MAX; DEFAULT_MAX when unset. Pure. */
	public static function max_length( $value ) {
		$n = is_numeric( $value ) ? (int) $value : 0;
		if ( $n <= 0 ) {
			return self::DEFAULT_MAX;
		}
		return min( self::LIMIT_MAX, $n );
	}

	/**
	 * The texts the buyer typed for an order line, key => [label, value, type, choice_keys,
	 * line_fee_minor], from sudemi's line personalisation [{key, label, value, line_fee_minor?}].
	 * Empty values are left out; control characters become spaces. line_fee_minor is the part
	 * charged once for the whole line (a fee line of its own in sudemi), 0 when none. Pure.
	 */
	public static function from_line( array $line ) {
		$out = array();
		if ( empty( $line['personalisation'] ) || ! is_array( $line['personalisation'] ) ) {
			return $out;
		}
		foreach ( $line['personalisation'] as $entry ) {
			if ( ! is_array( $entry ) || ! isset( $entry['value'] ) || ! is_scalar( $entry['value'] ) ) {
				continue;
			}
			$value = trim( (string) preg_replace( '/[\x00-\x1F\x7F]+/u', ' ', (string) $entry['value'] ) );
			if ( '' === $value ) {
				continue;
			}
			$key   = isset( $entry['key'] ) && is_scalar( $entry['key'] ) && '' !== trim( (string) $entry['key'] ) ? trim( (string) $entry['key'] ) : self::KEY;
			$label = isset( $entry['label'] ) && is_scalar( $entry['label'] ) && '' !== trim( (string) $entry['label'] ) ? trim( (string) $entry['label'] ) : $key;
			$label = trim( (string) preg_replace( '/[\x00-\x1F\x7F]+/u', ' ', $label ) );
			if ( function_exists( 'mb_substr' ) ) {
				$value = mb_substr( $value, 0, self::LIMIT_MAX );
				$label = mb_substr( $label, 0, 100 );
			}
			$keys = array();
			if ( isset( $entry['choice_keys'] ) && is_array( $entry['choice_keys'] ) ) {
				$keys = array_values( array_map( 'strval', array_filter( $entry['choice_keys'], 'is_scalar' ) ) );
			} elseif ( isset( $entry['choice_key'] ) && is_scalar( $entry['choice_key'] ) ) {
				$keys = array( (string) $entry['choice_key'] );
			}
			$out[ $key ] = array(
				'label'       => $label,
				'value'       => $value,
				'type'        => isset( $entry['type'] ) && is_scalar( $entry['type'] ) ? (string) $entry['type'] : 'text',
				'choice_keys' => $keys,
			);
			if ( isset( $entry['line_fee_minor'] ) && is_numeric( $entry['line_fee_minor'] ) && (int) $entry['line_fee_minor'] > 0 ) {
				$out[ $key ]['line_fee_minor'] = (int) $entry['line_fee_minor'];
			}
		}
		return $out;
	}

	/**
	 * The first required text a line lacks (its label), or null. Pure.
	 *
	 * @param array $fields What the listing asks for (for_listing()).
	 * @param array $typed  What the buyer typed (from_line()).
	 */
	public static function missing( array $fields, array $typed ) {
		foreach ( $fields as $field ) {
			if ( ! empty( $field['required'] ) && ! isset( $typed[ $field['key'] ] ) ) {
				return $field['label'];
			}
		}
		return null;
	}

	/** The fields on the product's sudemi tab (Sudemi_Withdrawal::render_panel()). */
	public static function render_fields( $post_id ) {
		echo '</div><div class="options_group">';
		woocommerce_wp_text_input(
			array(
				'id'          => self::FIELD_LABEL,
				'label'       => __( 'Text the buyer types', 'sudemi-connector' ),
				'value'       => (string) get_post_meta( (int) $post_id, self::META_LABEL, true ),
				'placeholder' => __( 'For example: Name to print', 'sudemi-connector' ),
				'description' => __( 'What sudemi asks the buyer to type, for example a name printed on a shirt. Leave empty when the buyer types nothing. On a variable product it applies to the variations ticked "Buyer types a text".', 'sudemi-connector' ),
				'desc_tip'    => false,
			)
		);
		woocommerce_wp_text_input(
			array(
				'id'                => self::FIELD_MAX,
				'label'             => __( 'Longest text (characters)', 'sudemi-connector' ),
				'type'              => 'number',
				'value'             => (string) self::max_length( get_post_meta( (int) $post_id, self::META_MAX, true ) ),
				'custom_attributes' => array(
					'min'  => '1',
					'max'  => (string) self::LIMIT_MAX,
					'step' => '1',
				),
			)
		);
		woocommerce_wp_checkbox(
			array(
				'id'          => self::FIELD_REQUIRED,
				'label'       => __( 'Text required', 'sudemi-connector' ),
				'value'       => 'yes' === get_post_meta( (int) $post_id, self::META_REQUIRED, true ) ? 'yes' : 'no',
				'description' => __( 'The buyer cannot order without typing it.', 'sudemi-connector' ),
			)
		);
		$price = self::own_price( get_post_meta( (int) $post_id, self::META_PRICE, true ) );
		woocommerce_wp_text_input(
			array(
				'id'          => self::FIELD_PRICE,
				'label'       => __( 'Price for sudemi buyers', 'sudemi-connector' ),
				'data_type'   => 'price',
				'value'       => 0.0 === $price ? '' : wc_format_localized_price( (string) $price ),
				'placeholder' => '0',
				'description' => __( 'Added to the price of every item when a buyer on sudemi types this text, entered the way you enter your product prices (for example 20.00 for a name to print). A minus sign gives a discount per item. Leave empty when the text is free. Your own shop\'s checkout does not charge it.', 'sudemi-connector' ),
				'desc_tip'    => false,
			)
		);
	}

	/**
	 * Runs inside WooCommerce's own product save, with the same nonce and capability checks as
	 * its meta boxes.
	 *
	 * @param int $post_id The product being saved.
	 */
	public static function save( $post_id ) {
		$post_id = (int) $post_id;
		if ( ! isset( $_POST['woocommerce_meta_nonce'], $_POST[ self::FIELD_LABEL ] )
			|| ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['woocommerce_meta_nonce'] ) ), 'woocommerce_save_data' )
			|| ! current_user_can( 'edit_product', $post_id ) ) {
			return;
		}
		$before = self::stored( $post_id );
		$label  = sanitize_text_field( wp_unslash( $_POST[ self::FIELD_LABEL ] ) );
		$max    = isset( $_POST[ self::FIELD_MAX ] ) ? self::max_length( sanitize_text_field( wp_unslash( $_POST[ self::FIELD_MAX ] ) ) ) : self::DEFAULT_MAX;
		if ( '' === $label ) {
			delete_post_meta( $post_id, self::META_LABEL );
		} else {
			update_post_meta( $post_id, self::META_LABEL, $label );
		}
		update_post_meta( $post_id, self::META_MAX, $max );
		update_post_meta( $post_id, self::META_REQUIRED, isset( $_POST[ self::FIELD_REQUIRED ] ) ? 'yes' : 'no' );
		$price = isset( $_POST[ self::FIELD_PRICE ] ) ? self::own_price( wc_format_decimal( sanitize_text_field( wp_unslash( $_POST[ self::FIELD_PRICE ] ) ) ) ) : 0.0;
		if ( 0.0 === $price ) {
			delete_post_meta( $post_id, self::META_PRICE );
		} else {
			update_post_meta( $post_id, self::META_PRICE, wc_format_decimal( (string) $price ) );
		}
		$after = self::stored( $post_id );
		if ( $before !== $after && Sudemi_Client::is_connected() ) {
			// The price push on a save carries price and stock only: a full sync carries this.
			Sudemi_Sync::schedule_soon();
		}
	}

	private static function stored( $post_id ) {
		return array(
			(string) get_post_meta( $post_id, self::META_LABEL, true ),
			(string) get_post_meta( $post_id, self::META_MAX, true ),
			(string) get_post_meta( $post_id, self::META_REQUIRED, true ),
			(string) get_post_meta( $post_id, self::META_PRICE, true ),
		);
	}

	/** The "Buyer types a text" box among a variation's options (Enabled, Virtual ...). */
	public static function render_variation( $loop, $variation_data, $variation ) {
		$checked = isset( $variation->ID ) && 'yes' === get_post_meta( (int) $variation->ID, self::META_VARIATION, true );
		echo '<label class="tips" data-tip="' . esc_attr__( 'sudemi asks the buyer for the text set on the product\'s sudemi tab.', 'sudemi-connector' ) . '">'
			. esc_html__( 'Buyer types a text', 'sudemi-connector' )
			. ' <input type="checkbox" class="checkbox" name="' . esc_attr( self::FIELD_VARIATION . '[' . (int) $loop . ']' ) . '" ' . checked( $checked, true, false ) . ' /></label>';
	}

	/**
	 * Saved with the variations: by WooCommerce's "Save changes" (its save-variations nonce) or
	 * with the product (its meta box nonce).
	 *
	 * @param int $variation_id The variation.
	 * @param int $i            Its row in the form.
	 */
	public static function save_variation( $variation_id, $i ) {
		$nonce_ok = ( isset( $_POST['security'] ) && wp_verify_nonce( sanitize_key( wp_unslash( $_POST['security'] ) ), 'save-variations' ) )
			|| ( isset( $_POST['woocommerce_meta_nonce'] ) && wp_verify_nonce( sanitize_key( wp_unslash( $_POST['woocommerce_meta_nonce'] ) ), 'woocommerce_save_data' ) );
		if ( ! $nonce_ok || ! current_user_can( 'edit_product', (int) $variation_id ) ) {
			return;
		}
		$on = isset( $_POST[ self::FIELD_VARIATION ][ (int) $i ] );
		update_post_meta( (int) $variation_id, self::META_VARIATION, $on ? 'yes' : 'no' );
	}
}
