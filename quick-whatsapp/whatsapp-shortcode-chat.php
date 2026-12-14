<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

function quickwhatsapp_chat_button( $hide_offline = false ) {
	if ( 'an' !== get_option( 'quickwhatsapps_onlineoffline_status' ) ) {
		if ( $hide_offline ) {
			return '<img src="' . esc_url( plugins_url( 'images/leer.png', __FILE__ ) ) . '">';
		}

		return '<img src="' . esc_url( plugins_url( 'images/whatsapp-offline.png', __FILE__ ) ) . '" alt="Der WhatsApp Chat ist offline" title="Der WhatsAPP Chat ist offline">';
	}

	return '<a href="' . esc_url( quickwhatsapp_chat_url() ) . '" target="_blank">' . quickwhatsapp_button_image( 'chat' ) . '</a>  ';
}

function quickwhatsapp_shortcode() {
	return "\n\n" . quickwhatsapp_chat_button() . "\n\n";
}
add_shortcode( 'quickwhatsapp_chat', 'quickwhatsapp_shortcode' );
