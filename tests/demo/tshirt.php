<?php
/**
 * The sudemi demo T-shirt: one variable product with 50 variations and a text the buyer types.
 *
 *   Size          S, M, L, XL, XXL                         (same price)
 *   Colour        White +0, Black +2, Red +3, Navy +4, Green +5
 *   Material      Lycra +0, Cotton +10.00
 *   Base price    19.95, so White / Lycra is 19.95 and Green / Cotton is 34.95.
 *   Name to print optional, at most 20 characters, +20.00 per item (for example a football club)
 *
 * The text the buyer types is this plugin's own setting (the product's sudemi tab: "Text the
 * buyer types", its longest length and its "Price for sudemi buyers", 1.4.13; the "Buyer types a
 * text" box ticked on every variation), so the shop needs no add-on plugin and the extra price is
 * shown to the buyer as its own amount.
 *
 * Idempotent: run it again and it finds the product by its SKU and puts every variation back to
 * these prices (stock is set only on variations it creates). A shirt made by the older version of
 * this script (a fourth axis "Custom name: No/Yes", 100 variations, the +20.00 inside the Yes
 * prices) is brought to this model: the axis is removed, one variation per Size / Colour /
 * Material is kept (the "No" one when there is one) and the surplus ones are deleted.
 *
 * Run inside the WordPress container:
 *   wp eval-file wp-content/plugins/sudemi-connector/tests/demo/tshirt.php ["<name>"] ["<sku>"] [<stock>]
 * Prints JSON: parent id, variation count, and variation ids keyed "S|White|Lycra".
 *
 * Not part of the plugin (tests/ is left out of the release zip).
 *
 * @package Sudemi
 */

defined( 'ABSPATH' ) || exit;
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals,WordPress.Security.EscapeOutput -- a wp-cli script, left out of the release zip.

$args  = isset( $args ) && is_array( $args ) ? $args : array();
$name  = isset( $args[0] ) && '' !== $args[0] ? (string) $args[0] : 'sudemi demo T-shirt';
$sku   = isset( $args[1] ) && '' !== $args[1] ? (string) $args[1] : 'SUDEMI-DEMO-TSHIRT';
$stock = isset( $args[2] ) && is_numeric( $args[2] ) ? (int) $args[2] : 10;

$base   = 19.95;
$axes   = array(
	'Size'     => array( 'S' => 0, 'M' => 0, 'L' => 0, 'XL' => 0, 'XXL' => 0 ),
	'Colour'   => array( 'White' => 0, 'Black' => 2, 'Red' => 3, 'Navy' => 4, 'Green' => 5 ),
	'Material' => array( 'Lycra' => 0, 'Cotton' => 10 ),
);
// The text the buyer types: label, longest length, required, price per item for sudemi buyers.
$text = array( 'Name to print', 20, false, '20.00' );

if ( ! defined( 'Sudemi_Personalisation::META_PRICE' ) ) {
	WP_CLI::error( 'The sudemi Connector plugin is older than 1.4.13 (no price for the text the buyer types): update it first.' );
}

$id      = wc_get_product_id_by_sku( $sku );
$product = $id ? wc_get_product( $id ) : null;
if ( $product && ! $product->is_type( 'variable' ) ) {
	WP_CLI::error( "SKU $sku belongs to a product that is not variable (#$id)." );
}
if ( ! $product ) {
	$product = new WC_Product_Variable();
	$product->set_sku( $sku );
}
$product->set_name( $name );
$product->set_status( 'publish' );
$product->set_catalog_visibility( 'visible' );
$product->set_description( 'Sports T-shirt in five sizes and five colours, in Lycra or cotton. With "Name to print" we print the name you type, for example your football club, on the back, for 20.00 extra.' );
$product->set_weight( '0.2' );
$attributes = array();
$position   = 0;
foreach ( $axes as $label => $values ) {
	$a = new WC_Product_Attribute();
	$a->set_name( $label );
	$a->set_options( array_keys( $values ) );
	$a->set_position( $position++ );
	$a->set_visible( true );
	$a->set_variation( true );
	$attributes[] = $a;
}
$product->set_attributes( $attributes );
$parent_id = $product->save();
update_post_meta( $parent_id, Sudemi_Personalisation::META_LABEL, $text[0] );
update_post_meta( $parent_id, Sudemi_Personalisation::META_MAX, $text[1] );
update_post_meta( $parent_id, Sudemi_Personalisation::META_REQUIRED, $text[2] ? 'yes' : 'no' );
update_post_meta( $parent_id, Sudemi_Personalisation::META_PRICE, $text[3] );

// Existing variations by their choice. A shirt from the older script has two per choice (Custom
// name No and Yes): the No one is kept (its price had no +20.00), the other one deleted.
$existing = array();
$surplus  = array();
foreach ( $product->get_children() as $child_id ) {
	$child = wc_get_product( $child_id );
	if ( ! $child ) {
		continue;
	}
	$a     = $child->get_attributes();
	$key   = implode( '|', array( $a['size'] ?? '', $a['colour'] ?? '', $a['material'] ?? '' ) );
	$named = 'Yes' === ( $a['custom-name'] ?? '' );
	if ( isset( $existing[ $key ] ) ) {
		if ( ! $named && 'Yes' === ( $existing[ $key ]->get_attributes()['custom-name'] ?? '' ) ) {
			$surplus[]        = $existing[ $key ];
			$existing[ $key ] = $child;
		} else {
			$surplus[] = $child; // a duplicate of a choice
		}
		continue;
	}
	$existing[ $key ] = $child;
}
foreach ( $surplus as $left ) {
	$left->delete( true );
}

$ids   = array();
$order = 0;
foreach ( $axes['Size'] as $size => $p1 ) {
	foreach ( $axes['Colour'] as $colour => $p2 ) {
		foreach ( $axes['Material'] as $material => $p3 ) {
			$key       = "$size|$colour|$material";
			$variation = isset( $existing[ $key ] ) ? $existing[ $key ] : null;
			unset( $existing[ $key ] );
			if ( ! $variation ) {
				$variation = new WC_Product_Variation();
				$variation->set_parent_id( $parent_id );
				$variation->set_manage_stock( true );
				$variation->set_stock_quantity( $stock );
			}
			// Only the three axes: WooCommerce removes a variation's attributes not set here (the
			// older script's "custom-name").
			$variation->set_attributes(
				array(
					'size'     => $size,
					'colour'   => $colour,
					'material' => $material,
				)
			);
			$variation->set_regular_price( number_format( $base + $p1 + $p2 + $p3, 2, '.', '' ) );
			$variation->set_sale_price( '' );
			$variation->set_status( 'publish' );
			$variation->set_menu_order( $order++ );
			$variation->set_sku( $sku . '-' . strtoupper( $size . '-' . $colour . '-' . $material ) );
			$vid = $variation->save();
			// Every variation asks for the text (optional) with its own price.
			update_post_meta( $vid, Sudemi_Personalisation::META_VARIATION, 'yes' );
			$ids[ $key ] = $vid;
		}
	}
}
foreach ( $existing as $left ) {
	$left->delete( true ); // a choice that is no longer offered
}
WC_Product_Variable::sync( $parent_id );
wc_delete_product_transients( $parent_id );

echo wp_json_encode(
	array(
		'parent'     => $parent_id,
		'count'      => count( $ids ),
		'variations' => $ids,
	)
);
