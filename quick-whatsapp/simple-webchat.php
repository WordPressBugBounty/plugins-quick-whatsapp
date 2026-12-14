<?php
/*
Plugin Name: Simple Webchat
Plugin URI: http://www.chefblogger.me
Description: With Simple Webchat you can quickly add a WhatsApp Button into your Website. Settings for <a href="options-general.php?page=QWA_quickwhatsapp">Simple Webchat</a>
Version: 3.6.3
Author: Eric-Oliver Mächler
Author URI: http://www.ericmaechler.com
Requires at least: 4.0
Tested up to: 7.2
Text Domain: quick-whatsapp
Domain Path: /languages
*/


if (! defined('ABSPATH')) exit; // Exit if accessed directly

include 'conf.php';


//mehrsprachigkeit
function my_plugin_initsquick_whatsapp()
{
	load_plugin_textdomain('quick-whatsapp', false, dirname(plugin_basename(__FILE__)) . '/languages');
}
add_action('init', 'my_plugin_initsquick_whatsapp');

#from db
$quickwhatsapp_anzeige = get_option('quickwhatsapp');
$quickwhatsappbutton_show = get_option('quickwhatsappbutton');
$quickwhatsappsharebutton = get_option('quickwhatsappsharebutton');
$quickwhatsappbutton_style = get_option('quickwhatsappbutton_style');

$quickwhatsapps_onlineoffline_status = get_option('quickwhatsapps_onlineoffline_status');

//fehlermeldung generieren
if ($quickwhatsapp_anzeige == '') {

	function whatsapp_admin_notice__error()
	{
		$class = 'notice notice-error';
		$message = __("To finish setting up Simple Webchat, enter your mobile number under Settings → Simple Webchat.", 'quick-whatsapp');

		printf('<div class="%1$s"><p>%2$s</p></div>', esc_attr($class), esc_html($message));
	}
	add_action('admin_notices', 'whatsapp_admin_notice__error');
}

$quickwhatsapps_floatingbutton_status_error = get_option('quickwhatsapps_floatingbutton_status');


//FLOATING BUTTON ERROR MSG
if (($quickwhatsapps_floatingbutton_status_error == 'an')) {


	$quickwhatsapps_floating_posi_unten_nach_oben_error = get_option('quickwhatsapps_floating_posi_unten_nach_oben');
	$quickwhatsapps_floation_posi_rechts_nach_links_error = get_option('quickwhatsapps_floation_posi_rechts_nach_links');

	if (($quickwhatsapps_floating_posi_unten_nach_oben_error == '') or ($quickwhatsapps_floation_posi_rechts_nach_links_error == '')) {

		function whatsapp_admin_notice__error2()
		{
			$class = 'notice notice-error';
			$message = __("Please Config your Floating Button", 'quick-whatsapp');

			printf('<div class="%1$s"><p>%2$s</p></div>', esc_attr($class), esc_html($message));
		}
		add_action('admin_notices', 'whatsapp_admin_notice__error2');
	}
}


/* ------------------------------------------- Normale Chat / Sharing Funktion  ------------------------------------------ */
$quickwhatsapps_floatingbutton_status = get_option('quickwhatsapps_chatbutton_status');
if ($quickwhatsapps_floatingbutton_status == 'an') {
	include("whatsapp-standard.php");
} else {
}
/* ----------------------------------------------------------------------------------------------------------------------- */


/* ------------------------------------------- Chat Shortcode Funktion  -------------------------------------------------- */
include("whatsapp-shortcode-chat.php");
/* ----------------------------------------------------------------------------------------------------------------------- */

/* ------------------------------------------- Chat Shortcode Funktion  -------------------------------------------------- */
include("simple-webchat-whatsapp-shortcode-gruppe.php");
/* ----------------------------------------------------------------------------------------------------------------------- */

/* ------------------------------------------- Sharing Shortcode Funktion ------------------------------------------------ */
include("whatsapp-shortcode-sharing.php");
/* ----------------------------------------------------------------------------------------------------------------------- */


/* ------------------------------------------- Text unter Kauf Button einfügen ------------------------------------------- */
include("whatsapp-button-after-addtocart.php");
/* ----------------------------------------------------------------------------------------------------------------------- */

/* ------------------------------------------- Floating Button ----------------------------------------------------------- */
$quickwhatsapps_floatingbutton_status = get_option('quickwhatsapps_floatingbutton_status');
if ($quickwhatsapps_floatingbutton_status == 'an') {
	include("whatsapp-floating-button.php");
} else {
}
/* ----------------------------------------------------------------------------------------------------------------------- */

function quickwhatsapp_send_url($params, $use_app = false)
{
	$endpoint = wp_is_mobile() ? 'https://api.whatsapp.com/send' : 'https://web.whatsapp.com/send';
	if ($use_app) {
		$endpoint = 'whatsapp://send';
	}

	return $endpoint . '?' . http_build_query($params, '', '&', PHP_QUERY_RFC3986);
}

function quickwhatsapp_chat_url()
{
	return quickwhatsapp_send_url(array(
		'phone' => (string) get_option('quickwhatsapp'),
		'text'  => (string) get_option('quickwhatsapps_greetings'),
	));
}

function quickwhatsapp_button_image($type)
{
	$option = 'share' === $type ? 'quickwhatsappsharebutton' : 'quickwhatsappbutton';
	$src = esc_url(get_option($option), array('http', 'https'));
	if ('' === $src) {
		$styles = array(1 => '.jpg', 2 => '-clear.png', 3 => '-flat.png', 4 => '-creativ.png');
		$suffix = $styles[get_option('quickwhatsappbutton_style')] ?? $styles[1];
		$src = esc_url(plugins_url('images/whatsapp-' . $type . $suffix, __FILE__));
	}

	return '<img src="' . $src . '">';
}

function quickwhatsapp_css_offset($value)
{
	$value = trim((string) $value);
	return preg_match('/\A(?:0|[+-]?(?:\d+|\d*\.\d+)(?:px|%))\z/i', $value) ? $value : 'auto';
}
