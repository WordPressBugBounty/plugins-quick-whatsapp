<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

add_filter( 'the_content', 'quickwhatsapp_button' );

function quickwhatsapp_button( $content ) {
	if ( ! is_single() ) {
		return $content;
	}

	$chat = quickwhatsapp_chat_button( true );
	$share = 'an' === get_option( 'quickwhatsappsharing', 'aus' ) ? quickwhatsapp_share_button( true ) : '';

	return $content . '<br />' . $chat . $share . '<br />';
}
