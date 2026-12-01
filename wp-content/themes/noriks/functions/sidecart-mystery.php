<?php
/**
 * Stranska kosarica (BG): predlagana izdelka sta "1x Mystery тениска" in "2x Mystery тениска"
 * — enako kot na ostalih trgih (HR, SK, CZ, PL, RO, GR, HU), kjer crnih bokseric v predlogih ni vec.
 *
 * 1. 12. 2026: na BG je kosarica predlagala "Черни Боксерки" (NORIKS-BOXERS-BLACK-UPSELL), tudi kadar
 * so bile iste bokserice ze v kosarici. Enkratna nastavitev vticnika Side Cart (Custom Product IDS):
 * seznam se zamenja z 1x + 2x Mystery. Izvede se samo enkrat (zastavica noriks_sc_mystery_bg); potem se
 * seznam ureja v adminu kot doslej (Side Cart > Suggested Products), ta koda ga ne spreminja vec.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'init', function () {
	if ( get_option( 'noriks_sc_mystery_bg' ) || ! function_exists( 'wc_get_product_id_by_sku' ) ) { return; }
	$id1 = (int) wc_get_product_id_by_sku( 'NORIKS-MYSTERY-SHIRT-1X' );
	$id2 = (int) wc_get_product_id_by_sku( 'NORIKS-MYSTERY-SHIRT-2X' );
	if ( ! $id1 || ! $id2 ) { return; }                      // izdelka (se) ni: poskusi ob naslednjem obisku
	$o = get_option( 'xoo-wsc-gl-options' );
	if ( ! is_array( $o ) ) { return; }
	$o['scsp-ids'] = $id1 . ',' . $id2;
	if ( (int) ( isset( $o['scsp-count'] ) ? $o['scsp-count'] : 0 ) < 2 ) { $o['scsp-count'] = 2; }
	update_option( 'xoo-wsc-gl-options', $o );
	update_option( 'noriks_sc_mystery_bg', 1 );
}, 30 );
