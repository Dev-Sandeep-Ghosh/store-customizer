<?php
/**
 * Plugin Name: OmniStore Customizer
 * Plugin URL: 
 * Description: This plugin is used to customize your shoop page in Woocommerce
 * Version: 1.0
 * Author: Sandeep Ghosh
 * Author URI: 
 * Developer: Sandeep Ghosh
 * Developer E-Mail: 
 * Text Domain: omnistore-customizer
 * Domain Path: /languages
 *
 * Copyright: © 2009-2019 Sandeep Ghosh.
 * License: GNU General Public License v3.0
 * License URI: http://www.gnu.org/licenses/gpl-3.0.html
 */

// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;

/**
 * Basic plugin definitions
 *
 * @package Plugin name
 * @since 1.0
 * ostc
 * ostc
 */

if ( !defined( 'OSTC_VERSION' ) ) {
	define( 'OSTC_VERSION', '1.0' ); // Version of plugin
}

if ( !defined( 'OSTC_FILE' ) ) {
	define( 'OSTC_FILE', __FILE__ ); // Plugin File
}

if ( !defined( 'OSTC_DIR' ) ) {
	define( 'OSTC_DIR', dirname( __FILE__ ) ); // Plugin dir
}

if ( !defined( 'OSTC_URL' ) ) {
	define( 'OSTC_URL', plugin_dir_url( __FILE__ ) ); // Plugin url
}

if ( !defined( 'OSTC_PLUGIN_BASENAME' ) ) {
	define( 'OSTC_PLUGIN_BASENAME', plugin_basename( __FILE__ ) ); // Plugin base name
}

if ( !defined( 'OSTC_META_PREFIX' ) ) {
	define( 'OSTC_META_PREFIX', 'ostc_' ); // Plugin metabox prefix
}

if ( !defined( 'OSTC_PREFIX' ) ) {
	define( 'OSTC_PREFIX', 'ostc' ); // Plugin prefix
}

/**
 * Initialize the main class
 */
if ( !function_exists( 'ostc' ) ) {
	global $config_data, $ratio_group, $ratio_value;
	$option_group = OSTC_META_PREFIX . "_general_settings";
	$ratio_group = array(
		"169" => __("16 : 9",  "omnistore-customizer"),
		"916" => __("9 : 16",  "omnistore-customizer"),
		"43" => __("4 : 3",  "omnistore-customizer"),
		"34" => __("3 : 4",  "omnistore-customizer"),
		"11" => __("1 : 1",  "omnistore-customizer"),
	);
	$ratio_value = array(
		"169" => __("--aspec_ratio_169",  "omnistore-customizer"),
		"916" => __("--aspec_ratio_916",  "omnistore-customizer"),
		"43" => __("--aspec_ratio_43",  "omnistore-customizer"),
		"34" => __("--aspec_ratio_34",  "omnistore-customizer"),
		"11" => __("--aspec_ratio_11",  "omnistore-customizer"),
	);
	// // registering option setting
	register_setting($option_group, OSTC_META_PREFIX . '_config');
	$config_data =  unserialize( get_option(OSTC_META_PREFIX . '_config') );
	if( empty( $config_data ) || (isset($_POST['reset_submit']) && $_POST['reset_submit'] == "reset" ) ){
		$jsonFile = file_get_contents( OSTC_DIR .'/assets/json/config.json');					
		$config_data = json_decode($jsonFile,true);
		update_option(OSTC_META_PREFIX . '_config', serialize($config_data) );
	} 
    if(isset($_POST['export_submit']) && $_POST['export_submit'] == "export" ){
        header('Content-disposition: attachment; filename='.OSTC_META_PREFIX.'config.json');
        header('Content-type: application/json');
        echo json_encode($config_data);
        exit();
    }
	if ( is_admin() ) {
		require_once( OSTC_DIR . '/inc/admin/class.' . OSTC_PREFIX . '.admin.php' );
		require_once( OSTC_DIR . '/inc/admin/class.' . OSTC_PREFIX . '.admin.action.php' );
		require_once( OSTC_DIR . '/inc/admin/class.' . OSTC_PREFIX . '.admin.filter.php' );
	} else {
		require_once( OSTC_DIR . '/inc/front/class.' . OSTC_PREFIX . '.front.php' );
		require_once( OSTC_DIR . '/inc/front/class.' . OSTC_PREFIX . '.front.action.php' );
		require_once( OSTC_DIR . '/inc/front/class.' . OSTC_PREFIX . '.front.filter.php' );
	}

	require_once( OSTC_DIR . '/inc/lib/class.' . OSTC_PREFIX . '.lib.php' );

	//Initialize all the things.
	require_once( OSTC_DIR . '/inc/class.' . OSTC_PREFIX . '.php' );
}

function tutsplus_excerpt_in_product_archives() {
      
    echo '<p class="product_box_desc_info">'.get_the_excerpt().'</p>';
          
}
add_action( 'woocommerce_shop_loop_item_title', 'tutsplus_excerpt_in_product_archives', 40 );

remove_action('woocommerce_shop_loop_item_title', 'woocommerce_template_loop_product_title', 10);
function loop_title() { 
global $post;?>

    <?php 
    $terms = get_the_terms( $post->ID, 'product_cat' );
    if ( $terms && ! is_wp_error( $terms ) ) :
        if ( ! empty( $terms ) ) {
            echo "<p class='product_box_category'>".$terms[0]->name."</p>";
        }?>
    <?php endif;?>

<?php }
add_action('woocommerce_shop_loop_item_title', 'loop_title', 10);
if (!function_exists('ostc_commonPriceHtml')) {

    function ostc_commonPriceHtml($price_amt, $regular_price, $sale_price) {
        $html_price = '<p class="price">';
        //if product is in sale
        if (($price_amt == $sale_price) && ($sale_price != 0)) {
            $html_price .= '<ins>' . wc_price($sale_price) . '</ins>';
            $html_price .= '<del>' . wc_price($regular_price) . '</del>';
        }
        //in sale but free
        else if (($price_amt == $sale_price) && ($sale_price == 0)) {
            $html_price .= '<ins>Free!</ins>';
            $html_price .= '<del>' . wc_price($regular_price) . '</del>';
        }
        //not is sale
        else if (($price_amt == $regular_price) && ($regular_price != 0)) {
            $html_price .= '<ins>' . wc_price($regular_price) . '</ins>';
        }
        //for free product
        else if (($price_amt == $regular_price) && ($regular_price == 0)) {
            $html_price .= '<ins>Free!</ins>';
        }
        $html_price .= '</p>';
        return $html_price;
    }

}

add_filter('woocommerce_get_price_html', 'ostc_simple_product_price_html', 100, 2);

function ostc_simple_product_price_html($price, $product) {
    if ($product->is_type('simple')) {
        $regular_price = $product->get_regular_price();
        $sale_price = $product->get_sale_price();
        $price_amt = $product->get_price();
        return ostc_commonPriceHtml($price_amt, $regular_price, $sale_price);
    } else {
        return $price;
    }
}

add_filter('woocommerce_variation_sale_price_html', 'ostc_variable_product_price_html', 10, 2);
add_filter('woocommerce_variation_price_html', 'ostc_variable_product_price_html', 10, 2);

function ostc_variable_product_price_html($price, $variation) {
    $variation_id = $variation->variation_id;
    //creating the product object
    $variable_product = new WC_Product($variation_id);

    $regular_price = $variable_product->get_regular_price();
    $sale_price = $variable_product->get_sale_price();
    $price_amt = $variable_product->get_price();

    return ostc_commonPriceHtml($price_amt, $regular_price, $sale_price);
}

add_filter('woocommerce_variable_sale_price_html', 'ostc_variable_product_minmax_price_html', 10, 2);
add_filter('woocommerce_variable_price_html', 'ostc_variable_product_minmax_price_html', 10, 2);

function ostc_variable_product_minmax_price_html($price, $product) {
    $variation_min_price = $product->get_variation_price('min', true);
    $variation_max_price = $product->get_variation_price('max', true);
    $variation_min_regular_price = $product->get_variation_regular_price('min', true);
    $variation_max_regular_price = $product->get_variation_regular_price('max', true);

    if (($variation_min_price == $variation_min_regular_price) && ($variation_max_price == $variation_max_regular_price)) {
        $html_min_max_price = $price;
    } else {
        $html_price = '<p class="price">';
        $html_price .= '<ins>' . wc_price($variation_min_price) . '-' . wc_price($variation_max_price) . '</ins>';
        $html_price .= '<del>' . wc_price($variation_min_regular_price) . '-' . wc_price($variation_max_regular_price) . '</del>';
        $html_min_max_price = $html_price;
    }

    return $html_min_max_price;
}

add_action('woocommerce_before_add_to_cart_button', 'ostc_woocommerce_before_add_to_cart_button', 10, 2);
add_action('woocommerce_after_add_to_cart_button', 'ostc_after_add_to_cart_button', 10, 2);

function ostc_woocommerce_before_add_to_cart_button() {
    return "<div>";
}

function ostc_after_add_to_cart_button() {
    return "</div>";
}



