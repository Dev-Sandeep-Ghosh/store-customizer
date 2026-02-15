<?php
/**
 * ostc_Front_Filter Class
 *
 * Handles the Frontend Filters.
 *
 * @package WordPress
 * @subpackage Plugin name
 * @since 1.0
 */

// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;

if ( !class_exists( 'ostc_Front_Filter' ) ) {

	/**
	 *  The ostc_Front_Filter Class
	 */
	class ostc_Front_Filter {

		function __construct() {
			if( class_exists('WooCommerce') ){
				remove_action("woocommerce_before_shop_loop_item", "woocommerce_template_loop_product_link_open");
				remove_action("woocommerce_shop_loop_item_title", "woocommerce_template_loop_product_title");
				remove_action("woocommerce_before_shop_loop_item_title", "woocommerce_show_product_loop_sale_flash", 10);
				// filter to add class in body
				add_filter('body_class', function($classes) {					
					if(is_shop()) {
						//only add these classes if we're on a shop page.
						$classes = array_merge(['ostc_shop_customizer'], $classes);
					}
					return $classes;
				},10,3);

				// filter to add class in product box
				add_filter('post_class', function($classes, $class, $product_id) {					
					if(is_shop()) {
						//only add these classes if we're on a product category page.
						$classes = array_merge(['ostc_product_box_style1'], $classes);
					}
					return $classes;
				},10,3);

				
				add_action( 'woocommerce_before_shop_loop', function() {
					global $config_data;
					if (!empty($config_data['woo_settings']['pre_list_content'])) {
						echo stripslashes($config_data['woo_settings']['pre_list_content']);
					}
				}, 1 );

				add_action( 'woocommerce_after_shop_loop', function() {
					global $config_data;
					if (!empty($config_data['woo_settings']['post_list_content'])) {
						echo stripslashes($config_data['woo_settings']['post_list_content']);
					}
				}, 100 );

				add_action( 'woocommerce_before_shop_loop', function() {
					global $product, $config_data;
					$check_class = ( $config_data["woo_settings"]["grid_list_view"] == "grid_view" ) ? "ds-grid" : "ds-list ".$config_data["woo_settings"]["list_view_style"];
					echo "<div class='ostc_sc_wrapper $check_class'>";
				}, 100 );
				add_action( 'woocommerce_after_shop_loop', function() {
					echo '</div>';
				}, 1 );

				add_action( 'woocommerce_before_shop_loop', function() {
					echo "<div class='ostc_pagination_wrapper'>";
				}, 10 );
				add_action( 'woocommerce_before_shop_loop', function() {
					echo "</div>";
				}, 40 );

				add_action( 'woocommerce_after_shop_loop', function() {
					echo "<div class='ostc_pagination_wrapper'>";
				}, 10 );
				add_action( 'woocommerce_after_shop_loop', function() {
					echo "</div>";
				}, 40 );

				add_action( 'woocommerce_before_shop_loop', function() {
					echo "<div class='ostc_ordering_wrapper'>";
				}, 11 );
				add_action( 'woocommerce_before_shop_loop', function() {
					echo "</div>";
				}, 30 );

				add_action( 'woocommerce_after_shop_loop', function() {
					echo "<div class='ostc_ordering_wrapper'>";
				}, 10 );
				add_action( 'woocommerce_after_shop_loop', function() {
					echo "</div>";
				}, 30 );
				
				add_action( 'woocommerce_before_shop_loop_item', function() {
					global $product, $config_data;
					echo "<div class='product_main_box_wrapper'><div class='as_ratio'><div class='ostc_sc_img_box'>";
					$link = apply_filters( 'woocommerce_loop_product_link', get_the_permalink(), $product );
					echo '<a href="' . esc_url( $link ) . '" class="woocommerce-LoopProduct-link woocommerce-loop-product__link">';
				}, 1 );
				add_action( 'woocommerce_shop_loop_item_title', function() {
					global $post, $product, $config_data;
					echo '</a>';
					if ( $product->is_on_sale() ) : 
						echo apply_filters( 'woocommerce_sale_flash', '<span class="onsale">' . esc_html__( 'Sale!', 'woocommerce' ) . '</span>', $post, $product );
					endif;
					echo '</div></div>';
					$attchment_id = isset($config_data['product_image']['celebration_icon']) ? $config_data['product_image']['celebration_icon'] : "";
					$attachment_url = (!empty($attchment_id) ? wp_get_attachment_url($attchment_id) : "");
					$celebration_icon_align = isset($config_data['product_image']['celebration_icon_align']) ? $config_data['product_image']['celebration_icon_align'] : "";
					if (!empty($attachment_url)) {
						echo '<div class="celebration_icon '.$celebration_icon_align.'" style="background: url('.$attachment_url.') no-repeat center center / contain;"></div>';
					}
				}, 5 );
				add_action( 'woocommerce_shop_loop_item_title', function() {
					global $product;
						echo '
					<div class="ostc_sc_desc_box" >';
					$link = apply_filters( 'woocommerce_loop_product_link', get_the_permalink(), $product );
					echo '<a href="' . esc_url( $link ) . '"  class="' . esc_attr( apply_filters( 'woocommerce_product_loop_title_classes', 'woocommerce-loop-product__title' ) ) . '">' . get_the_title() . '</a>';
				}, 9 );
				add_action( 'woocommerce_after_shop_loop_item', function() {
					global $config_data;

					echo "<div class='ostc_add_to_cart_".$config_data['product_box']['purchase_btn_width_style']."'>";
				}, 9 );
				add_action( 'woocommerce_after_shop_loop_item', function() {
					echo '</div>';
				}, 11 );
				add_action( 'woocommerce_after_shop_loop_item', function() {
					echo '</div></div>';
				}, 15 );
				add_action( 'woocommerce_after_shop_loop_item_title', function() {
					global $post, $product;
					if($product->get_review_count() != 0 ){
						echo '<div class="ostc_review_container">';
					}
				}, 4 );
				add_action( 'woocommerce_after_shop_loop_item_title', function() {
					global $post, $product;
					if($product->get_review_count() != 0 ){
						echo '</div>';
					}
				}, 6 );
			}
		}
		/**
		 * Filter the cart template path to use cart.php in this plugin instead of the one in WooCommerce.
		 *
		 * @param string $template      Default template file path.
		 * @param string $template_name Template file slug.
		 * @param string $template_path Template file name.
		 *
		 * @return string The new Template file path.
		 */
		
		/*
		######## #### ##       ######## ######## ########   ######
		##        ##  ##          ##    ##       ##     ## ##    ##
		##        ##  ##          ##    ##       ##     ## ##
		######    ##  ##          ##    ######   ########   ######
		##        ##  ##          ##    ##       ##   ##         ##
		##        ##  ##          ##    ##       ##    ##  ##    ##
		##       #### ########    ##    ######## ##     ##  ######
		*/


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

	add_action( 'plugins_loaded', function() {
		ostc()->front->filter = new ostc_Front_Filter;
	} );
}




