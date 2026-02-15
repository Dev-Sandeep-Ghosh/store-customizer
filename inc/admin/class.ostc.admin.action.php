<?php

/**
 * ostc_Admin_Action Class
 *
 * Handles the admin functionality.
 *
 * @package WordPress
 * @package Plugin name
 * @since 1.0
 */

// Exit if accessed directly
if (!defined('ABSPATH')) exit;

if (!class_exists('ostc_Admin_Action')) {

	/**
	 *  The ostc_Admin_Action Class
	 */
	class ostc_Admin_Action
	{
		private $page_slug = "ostc_option";

		function __construct()
		{
			add_action('admin_init', array($this, 'action__admin_init'));
			add_action('admin_menu', array($this, 'ostc_menu_option_page'));
		}

		/*
		   ###     ######  ######## ####  #######  ##    ##  ######
		  ## ##   ##    ##    ##     ##  ##     ## ###   ## ##    ##
		 ##   ##  ##          ##     ##  ##     ## ####  ## ##
		##     ## ##          ##     ##  ##     ## ## ## ##  ######
		######### ##          ##     ##  ##     ## ##  ####       ##
		##     ## ##    ##    ##     ##  ##     ## ##   ### ##    ##
		##     ##  ######     ##    ####  #######  ##    ##  ######
		*/

		/**
		 * Action: admin_init
		 *
		 * - Register admin min js and admin min css.
		 * - Register setting fields.
		 *
		 */
		function action__admin_init()
		{
			// if woocommerc is not installed the deactivate this plugin 
			global $config_data;
			if (!class_exists('WooCommerce')) {
				add_action('admin_notices', array($this, 'ostc_admin_notice'));
				deactivate_plugins("omnistore-customizer/omnistore-customizer.php");
			} else {
				wp_enqueue_style( 'wp-color-picker' );
				wp_enqueue_style('thickbox');
				wp_enqueue_style(OSTC_PREFIX . '_admin_css', OSTC_URL . 'assets/css/admin.css', array(), OSTC_VERSION);
				wp_enqueue_script('wp-color-picker');
				wp_enqueue_script('media-upload');
				wp_enqueue_media();
				wp_enqueue_script('thickbox');
				wp_enqueue_script(OSTC_PREFIX . '_admin_js', OSTC_URL . 'assets/js/admin.js', array('jquery-core'), OSTC_VERSION, true);
				$option_group = OSTC_META_PREFIX . '_config';
				if (isset($_REQUEST['ostc__config'])) {
					// if (isset($_REQUEST['ostc__config']['product_box'])) {
					// 	$_REQUEST['ostc__config']['product_box']['product_box_inner_space'] .= "px";
					// 	$_REQUEST['ostc__config']['product_box']['product_box_radius'] .= "px";
					// 	$_REQUEST['ostc__config']['product_box']['title_font_d_size'] .= "px";
					// 	$_REQUEST['ostc__config']['product_box']['title_font_t_size'] .= "px";
					// 	$_REQUEST['ostc__config']['product_box']['title_font_m_size'] .= "px";
					// 	$_REQUEST['ostc__config']['product_box']['category_font_d_size'] .= "px";
					// 	$_REQUEST['ostc__config']['product_box']['category_font_t_size'] .= "px";
					// 	$_REQUEST['ostc__config']['product_box']['category_font_m_size'] .= "px";
					// 	$_REQUEST['ostc__config']['product_box']['desc_font_d_size'] .= "px";
					// 	$_REQUEST['ostc__config']['product_box']['desc_font_t_size'] .= "px";
					// 	$_REQUEST['ostc__config']['product_box']['desc_font_m_size'] .= "px";
					// }
					if (isset($_REQUEST['ostc__config']['sale_badge'])) {
						$_REQUEST['ostc__config']['sale_badge']['sale_badge_radius'] .= "px";
						$_REQUEST['ostc__config']['sale_badge']['sale_badge_font_d_size'] .= "px";
						$_REQUEST['ostc__config']['sale_badge']['sale_badge_font_t_size'] .= "px";
						$_REQUEST['ostc__config']['sale_badge']['sale_badge_font_m_size'] .= "px";
					}
					if (isset($_REQUEST['ostc__config']['product_box'])) {
						$_REQUEST['ostc__config']['product_box']['product_box_inner_space'] .= "px";
						$_REQUEST['ostc__config']['product_box']['product_box_radius'] .= "px";
						$_REQUEST['ostc__config']['product_box']['title_font_d_size'] .= "px";
						$_REQUEST['ostc__config']['product_box']['title_font_t_size'] .= "px";
						$_REQUEST['ostc__config']['product_box']['title_font_m_size'] .= "px";
						$_REQUEST['ostc__config']['product_box']['category_font_d_size'] .= "px";
						$_REQUEST['ostc__config']['product_box']['category_font_t_size'] .= "px";
						$_REQUEST['ostc__config']['product_box']['category_font_m_size'] .= "px";
						$_REQUEST['ostc__config']['product_box']['desc_font_d_size'] .= "px";
						$_REQUEST['ostc__config']['product_box']['desc_font_t_size'] .= "px";
						$_REQUEST['ostc__config']['product_box']['desc_font_m_size'] .= "px";
						$_REQUEST['ostc__config']['product_box']['price_font_d_size'] .= "px";
						$_REQUEST['ostc__config']['product_box']['price_font_t_size'] .= "px";
						$_REQUEST['ostc__config']['product_box']['price_font_m_size'] .= "px";
						$_REQUEST['ostc__config']['product_box']['purchase_btn_font_d_size'] .= "px";
						$_REQUEST['ostc__config']['product_box']['purchase_btn_font_t_size'] .= "px";
						$_REQUEST['ostc__config']['product_box']['purchase_btn_font_m_size'] .= "px";
						$_REQUEST['ostc__config']['product_box']['purchase_btn_radius'] .= "px";
					}
					$config_data = array_replace($config_data, $_REQUEST['ostc__config']);
					$config_data['woo_settings']['pre_list_content'] = (isset($_REQUEST['pre_list_content']) ? stripslashes($_REQUEST['pre_list_content']) : $config_data['woo_settings']['pre_list_content']);
					$config_data['woo_settings']['post_list_content'] = (isset($_REQUEST['post_list_content']) ? stripslashes($_REQUEST['post_list_content']) : $config_data['woo_settings']['post_list_content']);
					update_option($option_group, serialize($config_data));
				}
				// $option_group = OSTC_META_PREFIX . "_general_settings";
				// register_setting( $option_group, OSTC_META_PREFIX . '_config');
			}
		}

		/**
		 * option page registration
		 */
		function ostc_menu_option_page()
		{
			add_menu_page(
				__('OmniStore Customizer', 'omnistore-customizer'), // page <title>Title</title>
				__('OmniStore Customizer', "omnistore-customizer"), // link text
				'manage_options', // user capabilities
				'ostc_option', // page slug
				array($this, 'ostc_html_page_callback'), // this function prints the page content
				'dashicons-admin-settings', // icon (from Dashicons for example)
				4 // menu position
			);
		}

		/**
		 * form html of option page
		 */
		function ostc_html_page_callback() {
			require_once 'partials/ostc_admin_setting_form.php';
		}

		/**
		 * Admin notice message
		 */
		function ostc_admin_notice()
		{
			echo '<div class="error"><p>' . '<strong>WooCommerce</strong> ' . __(' must be installed and activated to use OmniStore Customizer.', 'omnistore-customizer') . '</p></div>';
		}
		/*
		######## ##     ## ##    ##  ######  ######## ####  #######  ##    ##  ######
		##       ##     ## ###   ## ##    ##    ##     ##  ##     ## ###   ## ##    ##
		##       ##     ## ####  ## ##          ##     ##  ##     ## ####  ## ##
		######   ##     ## ## ## ## ##          ##     ##  ##     ## ## ## ##  ######
		##       ##     ## ##  #### ##          ##     ##  ##     ## ##  ####       ##
		##       ##     ## ##   ### ##    ##    ##     ##  ##     ## ##   ### ##    ##
		##        #######  ##    ##  ######     ##    ####  #######  ##    ##  ######
		*/
	}
	
	add_action('plugins_loaded', function () {
		ostc()->admin->action = new ostc_Admin_Action;
	});
}




