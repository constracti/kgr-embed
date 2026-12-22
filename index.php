<?php

/*
 * Plugin Name: KGR Embed
 * Plugin URI: https://github.com/constracti/kgr-embed
 * Description: Embed files in wordpress using a shortcode.
 * Author: constracti
 * Version: 0.1
 * License: GPLv3
 * License URI: https://www.gnu.org/licenses/gpl-3.0.html
 */

if ( !defined( 'ABSPATH' ) )
        exit;

add_shortcode( 'kgr_embed', function( array $atts ): string {
	$src = isset( $atts['src'] ) ? strval( $atts['src'] ) : NULL;
	if ( is_null( $src ) )
		return '';
	$orientation = isset( $atts['orientation'] ) ? strval( $atts['orientation'] ) : 'portrait';
	$orientation = mb_strtolower( $orientation );
	if ( !in_array( $orientation, [ 'portrait', 'landscape'], TRUE ) )
		$orientation = 'portrait';
	$style = [
		'width' => '100%',
		'aspect-ratio' => $orientation === 'portrait' ? '0.707' : '1.414',
	];
	$style = implode( ' ', array_map( function( string $property, string $value ): string {
		return sprintf( '%s: %s;', $property, $value );
	}, array_keys( $style ), array_values( $style ) ) );
	$style = sprintf( ' style="%s"', esc_attr( $style ) );
	return sprintf( '<embed src="%s"%s></embed>', esc_url( $src ), $style );
} );
