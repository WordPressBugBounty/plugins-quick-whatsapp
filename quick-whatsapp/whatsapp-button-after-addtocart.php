<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/*
Dieser Code regelt den Whatsapp Button nach dem Add-To-Cart Button
*/

add_action( 'woocommerce_after_add_to_cart_button', 'quick_whatsapp_after_addtocart_button' );

function quick_whatsapp_after_addtocart_button() {
	if ( 'an' === get_option( 'quickwhatsapps_afteraddtocartbutton' ) ) {
		echo '<br /><br /><br />';
		echo quickwhatsapp_chat_button();
	}
}
