<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/*
Floating WhatsApp Button
*/

//CSS Einhängen
add_action( 'wp_enqueue_scripts', 'quick_whatsapp_floating_button_css_style_include' );
function quick_whatsapp_floating_button_css_style_include() {
	$handle = 'quick_whatsapp_floating_button_css_style';
	wp_enqueue_style( $handle, plugins_url( 'css/quick-whatsapp-floating-button.css', __FILE__ ) );
	$bottom = quickwhatsapp_css_offset( get_option( 'quickwhatsapps_floating_posi_unten_nach_oben' ) );
	$right = quickwhatsapp_css_offset( get_option( 'quickwhatsapps_floation_posi_rechts_nach_links' ) );
	wp_add_inline_style( $handle, ".simplewebchat_float { bottom: $bottom; right: $right; }" );
}


//Code in Footer einbauen
add_action('wp_footer', 'quick_whatsapp_floating_button_footer');
function quick_whatsapp_floating_button_footer() {
	$image = plugins_url( 'images/whatsapp-floatingbutton-w.png', __FILE__ );
	echo '<a href="' . esc_url( quickwhatsapp_chat_url() ) . '" class="simplewebchat_float" target="_blank"><img src="' . esc_url( $image ) . '"></a>';
}
