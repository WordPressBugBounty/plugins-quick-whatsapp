<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

function quickwhatsapp_share_button( $use_app = false ) {
	$title = html_entity_decode( wp_strip_all_tags( get_the_title( get_the_ID() ) ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	$text = 'Interessanter Link: ' . $title . ' ' . get_permalink();
	$url = quickwhatsapp_send_url( array( 'text' => $text ), $use_app );
	$protocols = $use_app ? array( 'whatsapp' ) : array( 'https' );

	return '<a href="' . esc_url( $url, $protocols ) . '">' . quickwhatsapp_button_image( 'share' ) . '</a>';
}

function quickwhatsapp_shortcode2() {
	return "\n" . quickwhatsapp_share_button() . "\n";
}
add_shortcode( 'quickwhatsapp_share', 'quickwhatsapp_shortcode2' );
