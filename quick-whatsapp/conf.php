<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

 include 'form.php';
 function save_quickwhatsapp() {
  adminForm_quickwhatsapp();
 }







function QWA_quickwhatsapp() {
	add_options_page('Simple Webchat', 'Simple Webchat', 'manage_options', 'QWA_quickwhatsapp', 'save_quickwhatsapp');
}
add_action( 'admin_menu', 'QWA_quickwhatsapp' );

?>