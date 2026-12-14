<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/* --------------------------------------------------------------------------------------------------------------------------------------- */
 function adminForm_quickwhatsapp() {
  if ( ! current_user_can( 'manage_options' ) ) {
    wp_die( esc_html__( 'Sorry, you are not allowed to manage options for this site.' ), '', array( 'response' => 403 ) );
  }

  if ( 'POST' === $_SERVER['REQUEST_METHOD'] ) {
    $resets = array(
      'quickwhatsappbutton_reset'             => array( 'nonce_reset', 'quickwhatsapp' ),
      'submit_whatsapp_custome_button_reset'  => array( 'nonce_reset2', 'quickwhatsappbutton' ),
      'quickwhatsapp_resetgreetings'          => array( 'nonce_resetgreetings', 'quickwhatsapps_greetings' ),
      'submit_quickwhatsappsharebutton_reset' => array( 'nonce_quickwhatsappsharebuttonreset', 'quickwhatsappsharebutton' ),
    );

    foreach ( $resets as $button => $reset ) {
      if ( ! isset( $_POST[ $button ] ) ) {
        continue;
      }

      list( $nonce_field, $option ) = $reset;
      $action = $nonce_field . '_field';
      if ( ! isset( $_POST[ $nonce_field ] ) || ! is_string( $_POST[ $nonce_field ] )
        || ! wp_verify_nonce( wp_unslash( $_POST[ $nonce_field ] ), $action ) ) {
        wp_nonce_ays( $action );
        return;
      }

      update_option( $option, '' );
      break;
    }
  }

$buttondesign1 = '<img src="' . esc_url( plugins_url( 'images/whatsapp-chat.jpg', __FILE__ ) ) . '" >';
$buttondesign2 = '<img src="' . esc_url( plugins_url( 'images/whatsapp-chat-clear.png', __FILE__ ) ) . '" >';
$buttondesign3 = '<img src="' . esc_url( plugins_url( 'images/whatsapp-chat-flat.png', __FILE__ ) ) . '" >';
$buttondesign4 = '<img src="' . esc_url( plugins_url( 'images/whatsapp-chat-creativ.png', __FILE__ ) ) . '" >';
?>
<div class="wrap">
<h2>Simple Webchat</h2>
	
<table width="100%" border="0">
  <tbody>
    <tr>
<td width='70%'>
<h3><?php esc_html_e('Info','quick-whatsapp'); ?></h3>
<b><?php esc_html_e('German','quick-whatsapp'); ?></b>
<p><?php esc_html_e('With this Plugin installed, a WhatsApp Button will show on each Post in your WordPress.','quick-whatsapp'); ?></p>

<h3><?php esc_html_e('Installation','quick-whatsapp'); ?></h3>
<?php esc_html_e('Enter your mobile phone number which you can receive WhatsApp Msg','quick-whatsapp'); ?>
	
</td>
<td width='30%' style='background-color:antiquewhite; text-align: center'>
<h3><?php esc_html_e('Menu','quick-whatsapp'); ?></h3>
<a href="#handynummer"><?php esc_html_e('Mobile Phone Number','quick-whatsapp'); ?></a><br>
<a href="#buttondesignauswahl"><?php esc_html_e('Button Design','quick-whatsapp'); ?></a><br>
<a href="#chatactiv"><?php esc_html_e('Status','quick-whatsapp'); ?></a><br>
<a href="#floatingbutton"><?php esc_html_e('Floating Button','quick-whatsapp'); ?></a><br>
<a href="#groupe"><?php esc_html_e('WhatsApp Group Link','quick-whatsapp'); ?></a><br>
<a href="#shortcode"><?php esc_html_e('Shortcode','quick-whatsapp'); ?></a><br>
</td>
    </tr>
  </tbody>
</table>
	
	
	

<hr />
<h3><?php esc_html_e('Templates for Button Design','quick-whatsapp'); ?></h3>
<b>Standard</b><br />
<?php echo $buttondesign1; ?><br />
<b>Clear</b>	<br />
<?php echo $buttondesign2; ?><br />
<b>Flat</b><br />
<?php echo $buttondesign3; ?><br />
<b>Creativ</b><br />	
<?php echo $buttondesign4; ?><br />
	
<hr />
	
<?php
  

  
/*------nonce field check start ---- */
if (isset($_POST['submit'])) {

  if ( 
    ! isset( $_POST['nonce_tel'] ) 
    || ! wp_verify_nonce( $_POST['nonce_tel'], 'nonce_tel_field' ) 
		) {

   				//print 'Sorry, your nonce did not verify.';
   				exit;

			} else {
   		saveForm_quickwhatsapp();
  			}
			
  }			
/*------nonce field check end ---- */  

/*------nonce whatsapp button style field check start ---- */
if (isset($_POST['submit_style'])) {
  if ( 
    ! isset( $_POST['nonce_style'] ) 
    || ! wp_verify_nonce( $_POST['nonce_style'], 'nonce_style_field' ) 
		) {

   				//print 'Sorry, your nonce did not verify.';
   				ECHO "ERROR";

			} else {
   		saveForm_quickwhatsappbutton_style();
  			}
}
/*------nonce field check end ---- */ 

	  
 
  
  
    
  
/*------nonce field check start ---- */
if (isset($_POST['submit_whatsapp_custome_button'])) {
  if ( 
    ! isset( $_POST['nonce_chatbutton'] ) 
    || ! wp_verify_nonce( $_POST['nonce_chatbutton'], 'nonce_chatbutton_field' ) 
		) {

   				//print 'Sorry, your nonce did not verify.';
   				exit;

			} else {
   		quickwhatsapp_save_image_url( 'quickwhatsappbutton' );
  			}
}
/*------nonce field check end ---- */  

/*------nonce field check start ---- */
if (isset($_POST['submit_quickwhatsapp_sharestatus'])) {
  if ( 
    ! isset( $_POST['nonce_sharestatus'] ) 
    || ! wp_verify_nonce( $_POST['nonce_sharestatus'], 'nonce_sharestatus_field' ) 
		) {

   				//print 'Sorry, your nonce did not verify.';
   				exit;

			} else {
   		quickwhatsapp_save_switch( 'quickwhatsappsharing' );
  			}
}
/*------nonce field check end ---- */  
	 
/*------nonce field check start ---- */
	 //after add to cart button
if (isset($_POST['submit_quickwhatsappchat_after_addtocart_button'])) {
  if ( 
    ! isset( $_POST['nonce_quickwhatsappchat_after_addtocart_button'] ) 
    || ! wp_verify_nonce( $_POST['nonce_quickwhatsappchat_after_addtocart_button'], 'nonce_quickwhatsappchat_after_addtocart_button_field' ) 
		) {

   				//print 'Sorry, your nonce did not verify.';
   				exit;

			} else {
   		quickwhatsapp_save_switch( 'quickwhatsapps_afteraddtocartbutton' );
  			}
}
/*------nonce field check end ---- */ 
	 
/*------nonce field check start ---- */
	 //status online oder offline
if (isset($_POST['submit_quickwhatsappchat_status_online'])) {
  if ( 
    ! isset( $_POST['nonce_quickwhatsappchat_status_online'] ) 
    || ! wp_verify_nonce( $_POST['nonce_quickwhatsappchat_status_online'], 'nonce_quickwhatsappchat_status_online' ) 
		) {

   				//print 'Sorry, your nonce did not verify.';
   				exit;

			} else {
   		quickwhatsapp_save_switch( 'quickwhatsapps_onlineoffline_status' );
  			}
}
/*------nonce field check end ---- */ 
	 
/*------nonce field check start ---- */
	 //Floating Button online oder offline
if (isset($_POST['submit_quickwhatsappchat_floatingbutton_online'])) {
  if ( 
    ! isset( $_POST['nonce_quickwhatsappchat_floatingbutton_online'] ) 
    || ! wp_verify_nonce( $_POST['nonce_quickwhatsappchat_floatingbutton_online'], 'nonce_quickwhatsappchat_floatingbutton_online' ) 
		) {

   				//print 'Sorry, your nonce did not verify.';
   				exit;

			} else {
   		quickwhatsapp_save_switch( 'quickwhatsapps_floatingbutton_status' );
  			}
}
/*------nonce field check end ---- */ 

/*------nonce field check start ---- */
	 //global chat Button online oder offline
if (isset($_POST['submit_quickwhatsappchat_chatbutton_online'])) {
  if ( 
    ! isset( $_POST['nonce_quickwhatsappchat_chatbutton_online'] ) 
    || ! wp_verify_nonce( $_POST['nonce_quickwhatsappchat_chatbutton_online'], 'nonce_quickwhatsappchat_chatbutton_online' ) 
		) {

   				//print 'Sorry, your nonce did not verify.';
   				exit;

			} else {
   		quickwhatsapp_save_switch( 'quickwhatsapps_chatbutton_status' );
  			}
}
/*------nonce field check end ---- */ 
  
/*------nonce field check start ---- */
if (isset($_POST['submit_sharesbutton'])) {
  if ( 
    ! isset( $_POST['nonce_sharesbutton'] ) 
    || ! wp_verify_nonce( $_POST['nonce_sharesbutton'], 'nonce_sharesbutton_field' ) 
		) {

   				//print 'Sorry, your nonce did not verify.';
   				exit;

			} else {
   		quickwhatsapp_save_image_url( 'quickwhatsappsharebutton' );
  			}
}
/*------nonce field check end ---- */   

/*------nonce field check start ---- */ 

if (isset($_POST['submit_quickwhatsappchat_floating_posi'])) {
  if ( 
    ! isset( $_POST['nonce_quickwhatsappsharefloatingbuttonposi'] ) 
    || ! wp_verify_nonce( $_POST['nonce_quickwhatsappsharefloatingbuttonposi'], 'nonce_quickwhatsappsharefloatingbuttonposi_field' ) 
		) {

   				//print 'Sorry, your nonce did not verify.';
   				exit;

			} else {
   		saveForm_quickwhatsappsharefloatingbuttonposi();
		//print "set floating button position";
  			}
}
/*------nonce field check end ---- */  

  
/*------nonce field check start ---- */ 
//greetings
	 
if (isset($_POST['submit_whatsapp_greetings'])) {
  if ( 
    ! isset( $_POST['nonce_greetings'] ) 
    || ! wp_verify_nonce( $_POST['nonce_greetings'], 'nonce_greetings_field' ) 
		) {

   				//print 'Sorry, your nonce did not verify.';
   				exit;

			} else {
   		saveForm_quickwhatsappsharegreetings();
		//print "set floating button position";
  			}
}
/*------nonce field check end ---- */  
	 
//groupelink
if (isset($_POST['submit_whatsapp_groupelink'])) {
  if ( 
    ! isset( $_POST['nonce_groupelink'] ) 
    || ! wp_verify_nonce( $_POST['nonce_groupelink'], 'nonce_groupelink_field' ) 
		) {

   				//print 'Sorry, your nonce did not verify.';
   				exit;

			} else {
   		quickwhatsapp_save_group_id( 'quickwhatsapps_groupelink' );
		//print "set floating button position";
  			}
}
/*------nonce field check end ---- */  

//groupelink2
if (isset($_POST['submit_whatsapp_groupelink2'])) {
	if ( 
	  ! isset( $_POST['nonce_groupelink2'] ) 
	  || ! wp_verify_nonce( $_POST['nonce_groupelink2'], 'nonce_groupelink2_field' ) 
		  ) {
  
					 //print 'Sorry, your nonce did not verify.';
					 exit;
  
			  } else {
			 quickwhatsapp_save_group_id( 'quickwhatsapps_groupelink2' );
		  //print "set floating button position";
				}
  }
  /*------nonce field check end ---- */  

//groupelink3
if (isset($_POST['submit_whatsapp_groupelink3'])) {
	if ( 
	  ! isset( $_POST['nonce_groupelink3'] ) 
	  || ! wp_verify_nonce( $_POST['nonce_groupelink3'], 'nonce_groupelink3_field' ) 
		  ) {
  
					 //print 'Sorry, your nonce did not verify.';
					 exit;
  
			  } else {
			 quickwhatsapp_save_group_id( 'quickwhatsapps_groupelink3' );
		  //print "set floating button position";
				}
  }
  /*------nonce field check end ---- */  
 
/*------nonce field reset start ---- */
if (isset($_REQUEST['quickwhatsapp_resetgroupelink'])) {
  if ( 
    ! isset( $_POST['nonce_resetgroupelink'] ) 
    || ! wp_verify_nonce( $_POST['nonce_resetgroupelink'], 'nonce_resetgroupelink_field' ) 
		) {

   				//print 'Sorry, your nonce did not verify.';
   				exit;

			} else {
   		resetForm_groupelink();
  			}
}
/*------nonce field reset end ---- */ 

/*------nonce field reset start ---- */
if (isset($_REQUEST['quickwhatsapp_resetgroupelink2'])) {
	if ( 
	  ! isset( $_POST['nonce_resetgroupelink2'] ) 
	  || ! wp_verify_nonce( $_POST['nonce_resetgroupelink2'], 'nonce_resetgroupelink2_field' ) 
		  ) {
  
					 //print 'Sorry, your nonce did not verify.';
					 exit;
  
			  } else {
			 resetForm_groupelink2();
				}
  }
  /*------nonce field reset end ---- */ 

  /*------nonce field reset start ---- */
if (isset($_REQUEST['quickwhatsapp_resetgroupelink3'])) {
	if ( 
	  ! isset( $_POST['nonce_resetgroupelink3'] ) 
	  || ! wp_verify_nonce( $_POST['nonce_resetgroupelink3'], 'nonce_resetgroupelink3_field' ) 
		  ) {
  
					 //print 'Sorry, your nonce did not verify.';
					 exit;
  
			  } else {
			 resetForm_groupelink3();
				}
  }
  /*------nonce field reset end ---- */ 
	 
  
//groupelink bilderurl
if (isset($_POST['submit_quickwhatsapps_groupelink_imgurl'])) {
  if ( 
    ! isset( $_POST['nonce_groupelinkimg'] ) 
    || ! wp_verify_nonce( $_POST['nonce_groupelinkimg'], 'nonce_groupelinkimg_field' ) 
		) {

   				//print 'Sorry, your nonce did not verify.';
   				exit;

			} else {
   		quickwhatsapp_save_image_url( 'quickwhatsapps_groupelink_imgurl' );
		//print "set floating button position";
  			}
}
/*------nonce field check end ---- */  
 
/*------nonce field reset start ---- */
if (isset($_REQUEST['quickwhatsapps_resetgroupelink_imgurl'])) {
  if ( 
    ! isset( $_POST['nonce_resetgroupelinkimg'] ) 
    || ! wp_verify_nonce( $_POST['nonce_resetgroupelinkimg'], 'nonce_resetgroupelinkimg_field' ) 
		) {

   				//print 'Sorry, your nonce did not verify.';
   				exit;

			} else {
   		resetForm_groupelinkimg();
  			}
}
/*------nonce field reset end ---- */  
	 
	 

//groupelink bilderurl2
if (isset($_POST['submit_quickwhatsapps_groupelink_imgurl2'])) {
	if ( 
	  ! isset( $_POST['nonce_groupelinkimg2'] ) 
	  || ! wp_verify_nonce( $_POST['nonce_groupelinkimg2'], 'nonce_groupelinkimg2_field' ) 
		  ) {
  
					 //print 'Sorry, your nonce did not verify.';
					 exit;
  
			  } else {
			 quickwhatsapp_save_image_url( 'quickwhatsapps_groupelink_imgurl2' );
		  //print "set floating button position";
				}
  }
  /*------nonce field check end ---- */  
   
  /*------nonce field reset start ---- */
  if (isset($_REQUEST['quickwhatsapps_resetgroupelink_imgurl2'])) {
	if ( 
	  ! isset( $_POST['nonce_resetgroupelinkimg2'] ) 
	  || ! wp_verify_nonce( $_POST['nonce_resetgroupelinkimg2'], 'nonce_resetgroupelinkimg2_field' ) 
		  ) {
  
					 //print 'Sorry, your nonce did not verify.';
					 exit;
  
			  } else {
			 resetForm_groupelinkimg2();
				}
  }
  /*------nonce field reset end ---- */  

//groupelink bilderurl3
if (isset($_POST['submit_quickwhatsapps_groupelink_imgurl3'])) {
	if ( 
	  ! isset( $_POST['nonce_groupelinkimg3'] ) 
	  || ! wp_verify_nonce( $_POST['nonce_groupelinkimg3'], 'nonce_groupelinkimg3_field' ) 
		  ) {
  
					 //print 'Sorry, your nonce did not verify.';
					 exit;
  
			  } else {
			 quickwhatsapp_save_image_url( 'quickwhatsapps_groupelink_imgurl3' );
		  //print "set floating button position";
				}
  }
  /*------nonce field check end ---- */  
   
  /*------nonce field reset start ---- */
  if (isset($_REQUEST['quickwhatsapps_resetgroupelink_imgurl3'])) {
	if ( 
	  ! isset( $_POST['nonce_resetgroupelinkimg3'] ) 
	  || ! wp_verify_nonce( $_POST['nonce_resetgroupelinkimg3'], 'nonce_resetgroupelinkimg3_field' ) 
		  ) {
  
					 //print 'Sorry, your nonce did not verify.';
					 exit;
  
			  } else {
			 resetForm_groupelinkimg3();
				}
  }
  /*------nonce field reset end ---- */  
	 
  
 showForm_quickwhatsapp();
 }

/* --------------------------------------------------------------------------------------------------------------------------------------- */  
function quickwhatsapp_post_value( $field ) {
  $value = $_POST[ $field ] ?? '';
  return is_string( $value ) ? wp_unslash( $value ) : '';
}

function quickwhatsapp_input_error( $message ) {
  printf( '<div class="notice notice-error"><p>%s</p></div>', esc_html( $message ) );
}

function saveForm_quickwhatsapp() {
  $phone = trim( quickwhatsapp_post_value( 'quickwhatsapp' ) );
  $phone = preg_replace( '/\p{Zs}+/u', '', $phone ) ?? '';
  $phone = preg_replace( '/(?<=[0-9)])[-.](?=[0-9(])/', '', $phone );
  // Bei internationaler Schreibweise die optionale Ortsnetz-Null aus +41 (0)79 entfernen.
  $phone = preg_replace( '/\A(?:\+|00)([1-9][0-9]{0,2})\(0\)/', '$1', $phone );
  $phone = preg_replace( '/\A(?:\+|00)/', '', $phone );
  $phone = preg_replace( '/\(([0-9]+)\)/', '$1', $phone );

  if ( ! preg_match( '/\A[1-9][0-9]{6,14}\z/', $phone ) ) {
    quickwhatsapp_input_error( __( 'Enter an international phone number with 7 to 15 digits, including the country code, e.g. +41 79 123 45 67.', 'quick-whatsapp' ) );
    return;
  }
  update_option( 'quickwhatsapp', $phone );
}

function quickwhatsapp_save_image_url( $option ) {
  $url = trim( quickwhatsapp_post_value( $option ) );
  $protocols = array( 'https', 'http' );
  $parts = wp_parse_url( $url );
  $encoded = preg_replace_callback( '/[^\x00-\x7F]+/', static function ( $match ) {
    return rawurlencode( $match[0] );
  }, $url );
  if ( empty( $parts['host'] ) || ! in_array( strtolower( $parts['scheme'] ?? '' ), $protocols, true )
    || isset( $parts['user'] ) || ! filter_var( $encoded, FILTER_VALIDATE_URL )
    || esc_url_raw( $url, $protocols ) !== $url ) {
    quickwhatsapp_input_error( __( 'Enter a full image URL starting with https:// or http:// without login details.', 'quick-whatsapp' ) );
    return;
  }
  update_option( $option, $url );
}

function quickwhatsapp_save_group_id( $option ) {
  $id = trim( quickwhatsapp_post_value( $option ) );
  if ( ! preg_match( '/\A[A-Za-z0-9_-]{1,80}\z/', $id ) ) {
    quickwhatsapp_input_error( __( 'Enter only the WhatsApp group ID. Use up to 80 letters (A-Z, a-z), digits, hyphens or underscores.', 'quick-whatsapp' ) );
    return;
  }
  update_option( $option, $id );
}

function quickwhatsapp_save_switch( $option ) {
  $value = quickwhatsapp_post_value( $option );
  if ( ! in_array( $value, array( 'an', 'aus' ), true ) ) {
    quickwhatsapp_input_error( __( 'Choose either on or off for this setting.', 'quick-whatsapp' ) );
    return;
  }
  update_option( $option, $value );
}

function saveForm_quickwhatsappbutton_style() {
  $style = quickwhatsapp_post_value( 'quickwhatsappbutton_style' );
  if ( ! in_array( $style, array( '1', '2', '3', '4' ), true ) ) {
    quickwhatsapp_input_error( __( 'Choose one of the four button designs.', 'quick-whatsapp' ) );
    return;
  }
  update_option( 'quickwhatsappbutton_style', $style );
}

function saveForm_quickwhatsappsharefloatingbuttonposi() {
  $right = quickwhatsapp_css_offset( quickwhatsapp_post_value( 'quickwhatsapps_floation_posi_rechts_nach_links' ) );
  $bottom = quickwhatsapp_css_offset( quickwhatsapp_post_value( 'quickwhatsapps_floating_posi_unten_nach_oben' ) );
  if ( 'auto' === $right || 'auto' === $bottom ) {
    quickwhatsapp_input_error( __( 'Enter both floating button offsets in pixels or percent, e.g. 20px, 5% or 0.', 'quick-whatsapp' ) );
    return;
  }
  update_option( 'quickwhatsapps_floation_posi_rechts_nach_links', $right );
  update_option( 'quickwhatsapps_floating_posi_unten_nach_oben', $bottom );
}

/* greetings */
 function saveForm_quickwhatsappsharegreetings() {
  $greeting = sanitize_text_field( wp_unslash( $_POST['quickwhatsapps_greetings'] ?? '' ) );
  if ( $greeting !== '' ) {
    update_option( 'quickwhatsapps_greetings', $greeting );
  }
 }
/* --------------------------------------------------------------------------------------------------------------------------------------- */

function resetForm_groupelink() {
  
  update_option('quickwhatsapps_groupelink', '' );
 }

 function resetForm_groupelink2() {
  
	update_option('quickwhatsapps_groupelink2', '' );
   }

   function resetForm_groupelink3() {
  
	update_option('quickwhatsapps_groupelink3', '' );
   }


/* --------------------------------------------------------------------------------------------------------------------------------------- */


function resetForm_groupelinkimg() {
  
  update_option('quickwhatsapps_groupelink_imgurl', '' );
 }

 function resetForm_groupelinkimg2() {
  
	update_option('quickwhatsapps_groupelink_imgurl2', '' );
   }

function resetForm_groupelinkimg3() {
  
	update_option('quickwhatsapps_groupelink_imgurl3', '' );
   }


/* --------------------------------------------------------------------------------------------------------------------------------------- */



/* --------------------------------------------------------------------------------------------------------------------------------------- */
function showForm_quickwhatsapp() {

  $default = get_option('quickwhatsapp');
  $default = str_replace("\\","",$default);
  $default = str_replace(" ","",$default);
  
  $quickwhatsappbutton_show = get_option('quickwhatsappbutton');
  $quickwhatsappsharebutton_show = get_option('quickwhatsappsharebutton');
  
   $quickwhatsappbutton_style_show = get_option('quickwhatsappbutton_style');

	$quickwhatsapps_greetings_show = get_option('quickwhatsapps_greetings');


  //tel nummer
  echo '<h2 id="handynummer">' . esc_html__('Chat Options','quick-whatsapp') . '</h2>';
  echo '<form method="post">';
  echo '<label for="quickwhatsapp"><strong>' . esc_html__('Mobile phone number (417611122233)','quick-whatsapp') . '</strong><br />';
  echo '<input type="text" id="quickwhatsapp" name="quickwhatsapp" size="50" maxlength="50" value="' . esc_attr( $default ) . '">';
  echo '</label><br /><p></p>';
  echo '<input type="submit" style="height: 25px; width: 250px" name="submit" value="' . esc_attr__('Save','quick-whatsapp') . '">';
  wp_nonce_field( 'nonce_tel_field', 'nonce_tel' );
echo '</form><br/>';

//reset 
  echo '<form method="post">';
  echo '<input type="submit" style="height: 25px; width: 450px" name="quickwhatsappbutton_reset" value="' . esc_attr__('Reset','quick-whatsapp') . '">';
  wp_nonce_field( 'nonce_reset_field', 'nonce_reset' );
  echo '</form>';
  echo '<br /><br />';
  echo '<hr>';
	
//eigene Begrüssung definieren
  echo '<form method="post">';
  echo '<label for="quickwhatsapps_greetings"><strong>' . esc_html__('Own Chat Greeting-Words','quick-whatsapp') . '</strong><br />';
  echo '<input type="text" id="quickwhatsapps_greetings" name="quickwhatsapps_greetings" size="80" maxlength="80" value="' . esc_attr( $quickwhatsapps_greetings_show ) . '">';
  echo '</label><br /><p></p>';
  echo '<input type="submit" style="height: 25px; width: 250px" name="submit_whatsapp_greetings" value="' . esc_attr__('Save','quick-whatsapp') . '">';
  wp_nonce_field( 'nonce_greetings_field', 'nonce_greetings' );
echo '</form><br />';
//greetings reset
	echo '<form method="post">';
  echo '<input type="submit" style="height: 25px; width: 450px" name="quickwhatsapp_resetgreetings" value="' . esc_attr__('Reset','quick-whatsapp') . '">';
  wp_nonce_field( 'nonce_resetgreetings_field', 'nonce_resetgreetings' );
  echo '</form>';
  echo '<br /><br />';
  echo '<hr>';
  
//Style Auswahl
echo '<h2 id="buttondesignauswahl">' . esc_html__('Button Design Settings','quick-whatsapp') . '</h2>';
echo '<p><label for="quickwhatsappbutton_style">'. esc_html__('Choose your Button Design from 4 Styles','quick-whatsapp') . '</label></p>';
echo '<form method="post">';

ECHO '<select id="quickwhatsappbutton_style" name="quickwhatsappbutton_style">';

if ($quickwhatsappbutton_style_show == '' or $quickwhatsappbutton_style_show == '1')
{ echo '<option selected value="1" >Standard</option>';}
else
{ echo '<option value="1" >Standard</option>';}
	
if ($quickwhatsappbutton_style_show == '2')
{ echo '<option selected value="2" >Clear</option>';}
else
{ echo '<option value="2" >Clear</option>';}

if ($quickwhatsappbutton_style_show == '3')
{ echo '<option selected value="3" >Flat</option>';}
else
{ echo '<option value="3" >Flat</option>';}

if ($quickwhatsappbutton_style_show == '4')
{ echo '<option selected value="4" >Creativ</option>';}
else
{ echo '<option value="4" >Creativ</option>';}
	
/* 
      <option value="1" >Standard</option>
      <option value="2">Clear</option>
      <option value="3">Flat</option>
</select>';
*/	
/*
if ($quickwhatsappbutton_style_show == '' or $quickwhatsappbutton_style_show == '1')
	{

echo '
<select name="quickwhatsappbutton_style">
<option selected value="1">Standard</option>
<option value="2">Clear</option>
';
	}
else
{
echo '
<select name="quickwhatsappbutton_style">
<option value="1">Standard</option>
<option selected value="2">Clear</option>
';
	
}
*/


echo '</select>';


echo '<br />';
echo '<input type="submit" style="height: 25px; width: 250px" name="submit_style" value="' . esc_attr__('Save','quick-whatsapp') . '">';
  wp_nonce_field( 'nonce_style_field', 'nonce_style' );
  echo '</form>';
  echo '<br /><br />';


//eigenes WhatsApp Bild
  echo '<form method="post">';
  echo '<label for="quickwhatsappbutton"><strong>' . esc_html__('Custom Button (https://www.yourdomain.ch/whatsappbutton.jpg)','quick-whatsapp') . '</strong><br />';
  echo '<input type="text" id="quickwhatsappbutton" name="quickwhatsappbutton" size="80" maxlength="200" value="' . esc_attr( $quickwhatsappbutton_show ) . '">';
  echo '</label><br /><p></p>';
  echo '<input type="submit" style="height: 25px; width: 250px" name="submit_whatsapp_custome_button" value="' . esc_attr__('Save','quick-whatsapp') . '">';
  wp_nonce_field( 'nonce_chatbutton_field', 'nonce_chatbutton' );
echo '</form><br />';
	//reset bild
  echo '<form method="post">';
  echo '<input type="submit" style="height: 25px; width: 450px" name="submit_whatsapp_custome_button_reset" value="' . esc_attr__('Reset','quick-whatsapp') . '">';
  wp_nonce_field( 'nonce_reset2_field', 'nonce_reset2' );
  echo '</form>';
  echo '<br /><br />';
	
/* #################### Chat Button BUTTON ######################### */

	
	$quickwhatsapps_chatbutton_status_show = get_option('quickwhatsapps_chatbutton_status');
	
	if ($quickwhatsapps_chatbutton_status_show == 'an')
		{
		$quickwhatsapps_chatbutton_status_an = "<input id='quickwhatsapps_chatbutton_status_an' name='quickwhatsapps_chatbutton_status' type='radio' value='an' checked>";
		$quickwhatsapps_chatbutton_status_aus = "<input id='quickwhatsapps_chatbutton_status_aus' name='quickwhatsapps_chatbutton_status' type='radio' value='aus'>";
		}
	else
		{
		$quickwhatsapps_chatbutton_status_an = "<input id='quickwhatsapps_chatbutton_status_an' name='quickwhatsapps_chatbutton_status' type='radio' value='an'>";
		$quickwhatsapps_chatbutton_status_aus = "<input id='quickwhatsapps_chatbutton_status_aus' name='quickwhatsapps_chatbutton_status' type='radio' value='aus' checked>";
		}
	
	
	echo "<h2 id='chatactiv'>" . esc_html__('Chat Button activ / inactiv','quick-whatsapp') . "</h2>";
	echo '<p>' . esc_html__('If you do not want the normal chat button to be displayed, you can deactivate it here.','quick-whatsapp') . '</p>';
	echo "<form method='post'>";
	echo "<table width='320' border='0'>";
	echo "<tr>";
	echo "<td width='20'>$quickwhatsapps_chatbutton_status_aus</td>";
	echo "<td width='300'><label for='quickwhatsapps_chatbutton_status_aus'>" . esc_html__('Chat Button is deactivated / hidden','quick-whatsapp') . "</label></td>";
	echo "</tr>";
	echo "<tr>";
	echo "<td>$quickwhatsapps_chatbutton_status_an</td>";
	echo "<td><label for='quickwhatsapps_chatbutton_status_an'>" . esc_html__('Chat Button is active / visible','quick-whatsapp') . "</label></td>";
	echo "</tr>";
	echo "</table>";
	echo "<input type='submit' style='height: 25px; width: 250px' name='submit_quickwhatsappchat_chatbutton_online' value='" . esc_attr__('Save','quick-whatsapp') . "'>";
	wp_nonce_field( 'nonce_quickwhatsappchat_chatbutton_online', 'nonce_quickwhatsappchat_chatbutton_online' );
	echo "</form><br />";

/* ############################################################## */
	

/* #################### CHAT BUTTON ######################### */

// Online oder Offline
	
	$quickwhatsapp_status_online_show = get_option('quickwhatsapps_onlineoffline_status');
	
	if ($quickwhatsapp_status_online_show == 'an')
		{
		$quickwhatsappchat_status_online_an = "<input id='quickwhatsapps_onlineoffline_status_an' name='quickwhatsapps_onlineoffline_status' type='radio' value='an' checked>";
		
		$quickwhatsappchat_status_online_aus = "<input id='quickwhatsapps_onlineoffline_status_aus' name='quickwhatsapps_onlineoffline_status' type='radio' value='aus'>";
		}
	else
		{
		$quickwhatsappchat_status_online_an = "<input id='quickwhatsapps_onlineoffline_status_an' name='quickwhatsapps_onlineoffline_status' type='radio' value='an'>";
		$quickwhatsappchat_status_online_aus = "<input id='quickwhatsapps_onlineoffline_status_aus' name='quickwhatsapps_onlineoffline_status' type='radio' value='aus' checked>";
		}
	
	
	echo "<h2>Chat online oder offline schalten? / Chat Sign Online or Offline?</h2>";
	echo '<p>Sollten Sie mal nicht am Handy sitzen und lieber den Chat als offline anzeigen, dann können sie das hier mit diesem Button machen.</p>';
	echo "<form method='post'>";
	echo "<table width='200' border='0'>";
	echo "<tr>";
	echo "<td width='20'>$quickwhatsappchat_status_online_aus</td>";
	echo "<td width='180'><label for='quickwhatsapps_onlineoffline_status_aus'>" . esc_html__('Chat is offline', 'quick-whatsapp') . "</label></td>";
	echo "</tr>";
	echo "<tr>";
	echo "<td>$quickwhatsappchat_status_online_an</td>";
	echo "<td><label for='quickwhatsapps_onlineoffline_status_an'>" . esc_html__('Chat is online', 'quick-whatsapp') . "</label></td>";
	echo "</tr>";
	echo "</table>";
	echo "<input type='submit' style='height: 25px; width: 250px' name='submit_quickwhatsappchat_status_online' value='" . esc_attr__('Save','quick-whatsapp') . "'>";
	wp_nonce_field( 'nonce_quickwhatsappchat_status_online', 'nonce_quickwhatsappchat_status_online' );
	echo "</form><br />";
/* ########################################################## */	
	
// an aus share funktion
$quickwhatsappsharing_show = get_option( 'quickwhatsappsharing', 'aus' );
	
	if ( 'an' === $quickwhatsappsharing_show )
		{
		$quickwhatsappsharing_button_an = "<input id='quickwhatsappsharing_an' name='quickwhatsappsharing' type='radio' value='an' checked>";
		$quickwhatsappsharing_button_aus = "<input id='quickwhatsappsharing_aus' name='quickwhatsappsharing' type='radio' value='aus'>";
		}
	else
		{
		$quickwhatsappsharing_button_an = "<input id='quickwhatsappsharing_an' name='quickwhatsappsharing' type='radio' value='an'>";
		$quickwhatsappsharing_button_aus = "<input id='quickwhatsappsharing_aus' name='quickwhatsappsharing' type='radio' value='aus' checked>";
		}

	echo "<h2>" . esc_html__('Share Functions', 'quick-whatsapp') . "</h2>";
	echo '<p>' . esc_html__('If you want to display a share button in addition to the chat button (only works if the chat button is active)','quick-whatsapp') . '</p>';
	echo "<form method='post'>";
	echo "<table width='200' border='0'>";
	echo "<tr>";
	echo "<td width='20'>$quickwhatsappsharing_button_aus</td>";
	echo "<td width='180'><label for='quickwhatsappsharing_aus'>" . esc_html__('Share Function off','quick-whatsapp') . "</label></td>";
	echo "</tr>";
	echo "<tr>";
	echo "<td>$quickwhatsappsharing_button_an</td>";
	echo "<td><label for='quickwhatsappsharing_an'>" . esc_html__('Share Function on','quick-whatsapp') . "</label></td>";
	echo "</tr>";
	echo "</table>";
	echo "<input type='submit' style='height: 25px; width: 250px' name='submit_quickwhatsapp_sharestatus' value='" . esc_attr__('Save','quick-whatsapp') . "'>";
	wp_nonce_field( 'nonce_sharestatus_field', 'nonce_sharestatus' );
	echo "</form><br />";
	
	  //eigenes WhatsApp ShareBild
  echo '<form method="post">';
  echo '<label for="quickwhatsappsharebutton"><strong>' . esc_html__('Custom Button (https://www.yourdomain.ch/whatsappbutton.jpg)','quick-whatsapp') . '</strong><br />';
  echo '<input type="text" id="quickwhatsappsharebutton" name="quickwhatsappsharebutton" size="80" maxlength="200" value="' . esc_attr( $quickwhatsappsharebutton_show ) . '">';
  echo '</label><br /><p></p>';
  echo '<input type="submit" style="height: 30px; width: 250px" name="submit_sharesbutton" value="' . esc_attr__('Save','quick-whatsapp') . '">';
  wp_nonce_field( 'nonce_sharesbutton_field', 'nonce_sharesbutton' );
echo '</form><br />';
	//reset bild
  echo '<form method="post">';
  echo '<input type="submit" style="height: 25px; width: 450px;" name="submit_quickwhatsappsharebutton_reset" value="' . esc_attr__('Reset','quick-whatsapp') . '">';
  wp_nonce_field( 'nonce_quickwhatsappsharebuttonreset_field', 'nonce_quickwhatsappsharebuttonreset' );
  echo '</form>';
  echo '<br /><br />';  

	
	
//Chat Button after - Add to cart Button - An / AUS
	/*
	echo "<form method='post'>";
	echo "<table width='200' border='0'>";
	echo "<tr>";
	echo "<td width='20'>$quickwhatsappsharing_button_aus</td>";
	echo "<td width='180'>Share Funktion aus / off</td>";
	echo "</tr>";
	echo "<tr>";
	echo "<td>$quickwhatsappsharing_button_an</td>";
	echo "<td>Share Funktion ein / on</td>";
	echo "</tr>";
	echo "</table>";
	echo "<input type='submit' style='height: 25px; width: 250px' name='submit_quickwhatsapp_sharestatus' value='Sichern / Save'>";
	wp_nonce_field( 'nonce_sharestatus_field', 'nonce_sharestatus' );
	echo "</form><br />";
	*/
	
// an aus share funktion
$quickwhatsapp_afteraddtocartbutton_show = get_option('quickwhatsapps_afteraddtocartbutton');
	
	if ($quickwhatsapp_afteraddtocartbutton_show == 'an')
		{
		$quickwhatsappchat_after_addtocart_button_an = "<input id='quickwhatsapps_afteraddtocartbutton_an' name='quickwhatsapps_afteraddtocartbutton' type='radio' value='an' checked>";
		$quickwhatsappchat_after_addtocart_button_aus = "<input id='quickwhatsapps_afteraddtocartbutton_aus' name='quickwhatsapps_afteraddtocartbutton' type='radio' value='aus'>";
		}
	else
		{
		$quickwhatsappchat_after_addtocart_button_an = "<input id='quickwhatsapps_afteraddtocartbutton_an' name='quickwhatsapps_afteraddtocartbutton' type='radio' value='an'>";
		$quickwhatsappchat_after_addtocart_button_aus = "<input id='quickwhatsapps_afteraddtocartbutton_aus' name='quickwhatsapps_afteraddtocartbutton' type='radio' value='aus' checked>";
		}
	
	
	echo "<h2>" . esc_html__('Show Chat Button after Cart Button?','quick-whatsapp') . "</h2>";
	echo '<p>' . esc_html__('This button appears in WooCommerce on the product detail page - directly after the Add-To-Cart button (shopping cart button)','quick-whatsapp') . '.</p>';
	echo "<form method='post'>";
	echo "<table width='200' border='0'>";
	echo "<tr>";
	echo "<td width='20'>$quickwhatsappchat_after_addtocart_button_aus</td>";
	echo "<td width='180'><label for='quickwhatsapps_afteraddtocartbutton_aus'>" . esc_html__('off','quick-whatsapp') . "</label></td>";
	echo "</tr>";
	echo "<tr>";
	echo "<td>$quickwhatsappchat_after_addtocart_button_an</td>";
	echo "<td><label for='quickwhatsapps_afteraddtocartbutton_an'>" . esc_html__('on','quick-whatsapp') . "</label></td>";
	echo "</tr>";
	echo "</table>";
	echo "<input type='submit' style='height: 25px; width: 250px' name='submit_quickwhatsappchat_after_addtocart_button' value='" . esc_attr__('Save','quick-whatsapp') . "'>";
	wp_nonce_field( 'nonce_quickwhatsappchat_after_addtocart_button_field', 'nonce_quickwhatsappchat_after_addtocart_button' );
	echo "</form><br />";

	echo '<br /><br />'; 
	

/* #################### FLOATING BUTTON ######################### */

	
	$quickwhatsapps_floatingbutton_status_show = get_option('quickwhatsapps_floatingbutton_status');
	
	if ($quickwhatsapps_floatingbutton_status_show == 'an')
		{
		$quickwhatsapps_floatingbutton_status_an = "<input id='quickwhatsapps_floatingbutton_status_an' name='quickwhatsapps_floatingbutton_status' type='radio' value='an' checked>";
		$quickwhatsapps_floatingbutton_status_aus = "<input id='quickwhatsapps_floatingbutton_status_aus' name='quickwhatsapps_floatingbutton_status' type='radio' value='aus'>";
		}
	else
		{
		$quickwhatsapps_floatingbutton_status_an = "<input id='quickwhatsapps_floatingbutton_status_an' name='quickwhatsapps_floatingbutton_status' type='radio' value='an'>";
		$quickwhatsapps_floatingbutton_status_aus = "<input id='quickwhatsapps_floatingbutton_status_aus' name='quickwhatsapps_floatingbutton_status' type='radio' value='aus' checked>";
		}
	
	
	echo "<h2 id='floatingbutton'>" . esc_html__('Floating Button active oder inactiv?','quick-whatsapp') . "</h2>";
	echo '<p>' . esc_html__('If you want, you can activate the floating button here. A small round button will then be visible on the bottom right-hand side.','quick-whatsapp') . '</p>';
	echo "<form method='post'>";
	echo "<table width='500' border='0'>";
	echo "<tr>";
	echo "<td width='20'>$quickwhatsapps_floatingbutton_status_aus</td>";
	echo "<td width='300'><label for='quickwhatsapps_floatingbutton_status_aus'>" . esc_html__('Floating Button is deactivated','quick-whatsapp') . "</label></td>";
	echo "</tr>";
	echo "<tr>";
	echo "<td>$quickwhatsapps_floatingbutton_status_an</td>";
	echo "<td><label for='quickwhatsapps_floatingbutton_status_an'>" . esc_html__('Floating Button is actived','quick-whatsapp') . "</label></td>";
	echo "</tr>";
	echo "</table>";
	echo "<input type='submit' style='height: 25px; width: 250px' name='submit_quickwhatsappchat_floatingbutton_online' value='" . esc_attr__('Save','quick-whatsapp') . "'>";
	wp_nonce_field( 'nonce_quickwhatsappchat_floatingbutton_online', 'nonce_quickwhatsappchat_floatingbutton_online' );
	echo "</form><br />";
	
	
	
	  //Floating Button Positionierung

	$quickwhatsapps_floation_posi_rechts_nach_links_show = get_option('quickwhatsapps_floation_posi_rechts_nach_links');
	
	$quickwhatsapps_floating_posi_unten_nach_oben_show = get_option('quickwhatsapps_floating_posi_unten_nach_oben');
	
	
  echo '<h2>' . esc_html__('Floating Button Position','quick-whatsapp') . '</h2>';
  echo '<form method="post">';
  echo '<label for="quickwhatsapps_floation_posi_rechts_nach_links"><strong>' . esc_html__('Position from right to left in px or %','quick-whatsapp') . '</strong><br />';
  echo '<input type="text" id="quickwhatsapps_floation_posi_rechts_nach_links" name="quickwhatsapps_floation_posi_rechts_nach_links" size="50" maxlength="50"  value="' . esc_attr( $quickwhatsapps_floation_posi_rechts_nach_links_show ) . '">' . esc_html__('ex. 100px or 10%','quick-whatsapp') . '';
  echo '</label><br />';
  echo '<label for="quickwhatsapps_floating_posi_unten_nach_oben"><strong>' . esc_html__('Position from bottom to above in px or %','quick-whatsapp') . '</strong><br />';
  echo '<input type="text" id="quickwhatsapps_floating_posi_unten_nach_oben" name="quickwhatsapps_floating_posi_unten_nach_oben" size="50" maxlength="50"  value="' . esc_attr( $quickwhatsapps_floating_posi_unten_nach_oben_show ) . '">' . esc_html__('ex. 100px or 10%','quick-whatsapp') . '';
  echo '</label><br />';
  echo '<input type="submit" style="height: 25px; width: 250px" name="submit_quickwhatsappchat_floating_posi" value="' . esc_attr__('Save','quick-whatsapp') . '">';
  wp_nonce_field( 'nonce_quickwhatsappsharefloatingbuttonposi_field', 'nonce_quickwhatsappsharefloatingbuttonposi' );
echo '</form><br/>';

	echo '<hr>';

//Whatsapp Gruppe
$quickwhatsapps_grouplink_old = get_option('quickwhatsapps_groupelink');
$quickwhatsapps_grouplink_old_imgurl = get_option('quickwhatsapps_groupelink_imgurl');
$quickwhatsapps_grouplink_old_imgurl2 = get_option('quickwhatsapps_groupelink_imgurl2');
$quickwhatsapps_grouplink_old_imgurl3 = get_option('quickwhatsapps_groupelink_imgurl3');
	
	$quickwhatsapp_groupelink_button1 = '<img src="' . esc_url( plugins_url( 'images/whatsapp-gruppe.png', __FILE__ ) ) . '" > ';
	
  echo '<h2 id="groupe">' . esc_html__('WhatsApp Group Link','quick-whatsapp') . '</h2>';
  echo '<p>' . esc_html__('This is your Shortcode','quick-whatsapp') . ': <span style="background-color: #F6D8CE">[quickwhatsapp_group]</span></p>';
  echo '<form method="post">';
  echo '<label for="quickwhatsapps_groupelink"><strong>' . esc_html__('WhatsApp Group ID','quick-whatsapp') . '</strong>(' . esc_html__('Example','quick-whatsapp') . ': C2aZdBG0iPnGUvgX0huTtB)<br />';
  echo '<input type="text" id="quickwhatsapps_groupelink" name="quickwhatsapps_groupelink" size="80" maxlength="80" value="' . esc_attr( $quickwhatsapps_grouplink_old ) . '">';
  echo '</label><br /><p></p>';
  echo '<input type="submit" style="height: 25px; width: 250px" name="submit_whatsapp_groupelink" value="' . esc_attr__('Save','quick-whatsapp') . '">';
  wp_nonce_field( 'nonce_groupelink_field', 'nonce_groupelink' );
echo '</form><br />';
//gruppe id reset
	echo '<form method="post">';
  echo '<input type="submit" style="height: 25px; width: 450px" name="quickwhatsapp_resetgroupelink" value="' . esc_attr__('Reset','quick-whatsapp') . '">';
  wp_nonce_field( 'nonce_resetgroupelink_field', 'nonce_resetgroupelink' );
  echo '</form>';
  echo '<br /><br />';

//Whatsapp Gruppe 2
$quickwhatsapps_grouplink_old2 = get_option('quickwhatsapps_groupelink2');

	
  echo '<h2 id="groupe2">' . esc_html__('WhatsApp Group Link 2','quick-whatsapp') . '</h2>';
  echo '<p>' . esc_html__('This is your Shortcode','quick-whatsapp') . ': <span style="background-color: #F6D8CE">[quickwhatsapp_group2]</span></p>';
  echo '<form method="post">';
  echo '<label for="quickwhatsapps_groupelink2"><strong>' . esc_html__('WhatsApp Group ID','quick-whatsapp') . '</strong>(' . esc_html__('Example','quick-whatsapp') . ': C2aZdBG0iPnGUvgX0huTtB)<br />';
  echo '<input type="text" id="quickwhatsapps_groupelink2" name="quickwhatsapps_groupelink2" size="80" maxlength="80" value="' . esc_attr( $quickwhatsapps_grouplink_old2 ) . '">';
  echo '</label><br /><p></p>';
  echo '<input type="submit" style="height: 25px; width: 250px" name="submit_whatsapp_groupelink2" value="' . esc_attr__('Save','quick-whatsapp') . '">';
  wp_nonce_field( 'nonce_groupelink2_field', 'nonce_groupelink2' );
echo '</form><br />';
//gruppe id reset
	echo '<form method="post">';
  echo '<input type="submit" style="height: 25px; width: 450px" name="quickwhatsapp_resetgroupelink2" value="' . esc_attr__('Reset','quick-whatsapp') . '">';
  wp_nonce_field( 'nonce_resetgroupelink2_field', 'nonce_resetgroupelink2' );
  echo '</form>';
  echo '<br /><br />';

  //Whatsapp Gruppe 3
$quickwhatsapps_grouplink_old3 = get_option('quickwhatsapps_groupelink3');

	
echo '<h2 id="groupe3">' . esc_html__('WhatsApp Group Link 3','quick-whatsapp') . '</h2>';
echo '<p>' . esc_html__('This is your Shortcode','quick-whatsapp') . ': <span style="background-color: #F6D8CE">[quickwhatsapp_group3]</span></p>';
echo '<form method="post">';
echo '<label for="quickwhatsapps_groupelink3"><strong>' . esc_html__('WhatsApp Group ID','quick-whatsapp') . '</strong>(' . esc_html__('Example','quick-whatsapp') . ': C2aZdBG0iPnGUvgX0huTtB)<br />';
echo '<input type="text" id="quickwhatsapps_groupelink3" name="quickwhatsapps_groupelink3" size="80" maxlength="80" value="' . esc_attr( $quickwhatsapps_grouplink_old3 ) . '">';
echo '</label><br /><p></p>';
echo '<input type="submit" style="height: 25px; width: 250px" name="submit_whatsapp_groupelink3" value="' . esc_attr__('Save','quick-whatsapp') . '">';
wp_nonce_field( 'nonce_groupelink3_field', 'nonce_groupelink3' );
echo '</form><br />';
//gruppe id reset
  echo '<form method="post">';
echo '<input type="submit" style="height: 25px; width: 450px" name="quickwhatsapp_resetgroupelink3" value="' . esc_attr__('Reset','quick-whatsapp') . '">';
wp_nonce_field( 'nonce_resetgroupelink3_field', 'nonce_resetgroupelink3' );
echo '</form>';
echo '<br /><br />';







	
 echo '<form method="post">';
  echo '<label for="quickwhatsapps_groupelink_imgurl"><strong>WhatsApp Group Button Image Link</strong><br />';
  echo '<input type="text" id="quickwhatsapps_groupelink_imgurl" name="quickwhatsapps_groupelink_imgurl" size="80" maxlength="200" value="' . esc_attr( $quickwhatsapps_grouplink_old_imgurl ) . '">';
  echo '</label><br /><p></p>';
  echo '<input type="submit" style="height: 25px; width: 250px" name="submit_quickwhatsapps_groupelink_imgurl" value="' . esc_attr__('Save','quick-whatsapp') . '">';
  wp_nonce_field( 'nonce_groupelinkimg_field', 'nonce_groupelinkimg' );
echo '</form><br />';
//greetings reset
	echo '<form method="post">';
  echo '<input type="submit" style="height: 25px; width: 450px" name="quickwhatsapps_resetgroupelink_imgurl" value="' . esc_attr__('Reset','quick-whatsapp') . '">';
  wp_nonce_field( 'nonce_resetgroupelinkimg_field', 'nonce_resetgroupelinkimg' );
  echo '</form>';

echo "" . esc_html__('if you dont use a own group button then you will see this button','quick-whatsapp') . " <br /> $quickwhatsapp_groupelink_button1";
  echo '<br /><br />';



  echo '<form method="post">';
  echo '<label for="quickwhatsapps_groupelink_imgurl2"><strong>WhatsApp Group Button Image Link 2</strong><br />';
  echo '<input type="text" id="quickwhatsapps_groupelink_imgurl2" name="quickwhatsapps_groupelink_imgurl2" size="80" maxlength="200" value="' . esc_attr( $quickwhatsapps_grouplink_old_imgurl2 ) . '">';
  echo '</label><br /><p></p>';
  echo '<input type="submit" style="height: 25px; width: 250px" name="submit_quickwhatsapps_groupelink_imgurl2" value="' . esc_attr__('Save','quick-whatsapp') . '">';
  wp_nonce_field( 'nonce_groupelinkimg2_field', 'nonce_groupelinkimg2' );
echo '</form><br />';
//greetings reset
	echo '<form method="post">';
  echo '<input type="submit" style="height: 25px; width: 450px" name="quickwhatsapps_resetgroupelink_imgurl2" value="' . esc_attr__('Reset','quick-whatsapp') . '">';
  wp_nonce_field( 'nonce_resetgroupelinkimg2_field', 'nonce_resetgroupelinkimg2' );
  echo '</form>';

echo "" . esc_html__('if you dont use a own group button then you will see this button','quick-whatsapp') . " <br /> $quickwhatsapp_groupelink_button1";
  echo '<br /><br />';
	


  echo '<form method="post">';
  echo '<label for="quickwhatsapps_groupelink_imgurl3"><strong>WhatsApp Group Button Image Link 3</strong><br />';
  echo '<input type="text" id="quickwhatsapps_groupelink_imgurl3" name="quickwhatsapps_groupelink_imgurl3" size="80" maxlength="200" value="' . esc_attr( $quickwhatsapps_grouplink_old_imgurl3 ) . '">';
  echo '</label><br /><p></p>';
  echo '<input type="submit" style="height: 25px; width: 250px" name="submit_quickwhatsapps_groupelink_imgurl3" value="' . esc_attr__('Save','quick-whatsapp') . '">';
  wp_nonce_field( 'nonce_groupelinkimg3_field', 'nonce_groupelinkimg3' );
echo '</form><br />';
//greetings reset
	echo '<form method="post">';
  echo '<input type="submit" style="height: 25px; width: 450px" name="quickwhatsapps_resetgroupelink_imgurl3" value="' . esc_attr__('Reset','quick-whatsapp') . '">';
  wp_nonce_field( 'nonce_resetgroupelinkimg3_field', 'nonce_resetgroupelinkimg3' );
  echo '</form>';

echo "" . esc_html__('if you dont use a own group button then you will see this button','quick-whatsapp') . " <br /> $quickwhatsapp_groupelink_button1";
  echo '<br /><br />';

	
  echo '<hr>';
	
/* ############################################################## */
//alt: beforefp: neu quickwhatsapp
  
  ?>
  </div>
  <hr />
  <div class="wrap">
  <h3 id="shortcode"><?php esc_html_e('Shortcode','quick-whatsapp'); ?>:</h3>
  <?php esc_html_e('The following shortcodes are available','quick-whatsapp'); ?><br />
  <br />
  <?php esc_html_e('Chat Button','quick-whatsapp'); ?>: <span style="background-color: #F6D8CE">[quickwhatsapp_chat]</span>
  <br />
  <?php esc_html_e('WhatsApp Share Button','quick-whatsapp'); ?>: <span style="background-color: #F6D8CE">[quickwhatsapp_share]</span>
<br />
	<?php esc_html_e('WhatsApp Group Link','quick-whatsapp'); ?>: <span style="background-color: #F6D8CE">[quickwhatsapp_group]</span>
  <br />
  <?php esc_html_e('WhatsApp Group Link 2','quick-whatsapp'); ?>: <span style="background-color: #F6D8CE">[quickwhatsapp_group2]</span>
  <br />
  <?php esc_html_e('WhatsApp Group Link 3','quick-whatsapp'); ?>: <span style="background-color: #F6D8CE">[quickwhatsapp_group3]</span>
  <br /><br />
  </div>
  <hr />

<div class="wrap">
<h2><?php esc_html_e( 'Plugin recommendation', 'quick-whatsapp' ); ?></h2>
	<p><?php esc_html_e( 'if you need are looking for a seo plugin for your wordpress, then I recommend this plugin called "WP Smart SEO".', 'quick-whatsapp' ); ?><br />
	<?php esc_html_e( 'Download:', 'quick-whatsapp' ); ?> <a href="https://de.wordpress.org/plugins/wp-smart-seo/" target="_blank">https://de.wordpress.org/plugins/wp-smart-seo/</a></p>
	
	<p><?php esc_html_e( 'If you want to install google analytics (Universal and GA4), then I recommend this plugin "Quick Google Analytics".', 'quick-whatsapp' ); ?><br />
	<?php esc_html_e( 'Download:', 'quick-whatsapp' ); ?> <a href="https://wordpress.org/plugins/quick-google-analytics/" target="_blank">https://wordpress.org/plugins/quick-google-analytics/</a></p>
	
	<p><?php esc_html_e( 'all 3 plugins work perfectly together', 'quick-whatsapp' ); ?></p>
</div>
  <div class="wrap">
 
  <h2><?php esc_html_e( 'Information', 'quick-whatsapp' ); ?></h2>
  <p><?php esc_html_e( 'This is the Simple Webchat Plugin for WordPress - created by', 'quick-whatsapp' ); ?> Eric-Oliver M&auml;chler von <a href="http://www.chefblogger.me" target="_blank">www.chefblogger.me</a></p>

  
  </div>
  <?php
 }
 /* --------------------------------------------------------------------------------------------------------------------------------------- */
?>
