<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

function quickwhatsapp_group_button( $suffix ) {
	$group = get_option( 'quickwhatsapps_groupelink' . $suffix );
	if ( '' === (string) $group ) {
		return '';
	}

	$url = 'https://chat.whatsapp.com/' . rawurlencode( $group );
	$src = esc_url( get_option( 'quickwhatsapps_groupelink_imgurl' . $suffix ), array( 'http', 'https' ) );
	if ( '' === $src ) {
		$src = esc_url( plugins_url( 'images/whatsapp-gruppe.png', __FILE__ ) );
	}

	return '<a href="' . esc_url( $url ) . '" target="_blank"><img src="' . $src . '"></a>';
}

function quickwhatsapp_shortcode_gruppe() {
	return quickwhatsapp_group_button( '' );
}
add_shortcode( 'quickwhatsapp_group', 'quickwhatsapp_shortcode_gruppe' );

function quickwhatsapp_shortcode_gruppe2() {
	return quickwhatsapp_group_button( '2' );
}
add_shortcode( 'quickwhatsapp_group2', 'quickwhatsapp_shortcode_gruppe2' );

function quickwhatsapp_shortcode_gruppe3() {
	return quickwhatsapp_group_button( '3' );
}
add_shortcode( 'quickwhatsapp_group3', 'quickwhatsapp_shortcode_gruppe3' );
