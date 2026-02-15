<?php
/**
 * ostc_Front_Action Class
 *
 * Handles the Frontend Actions.
 *
 * @package WordPress
 * @subpackage Plugin name
 * @since 1.0
 */

// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;

if ( !class_exists( 'ostc_Front_Action' ) ){

	/**
	 *  The ostc_Front_Action Class
	 */
	class ostc_Front_Action {

		private $position = array(
			"top_left" => array(
				"top" => '15px',
				"left" => '15px',
				"right" => "auto",
				"bottom" => "auto"
			),
			"top_right" => array(
				"top" => '15px',
				"left" => "auto",
				"right" => '15px',
				"bottom" => "auto"
			),
			"bottom_left" => array(
				"top" => "auto",
				"left" => '15px',
				"right" => "auto",
				"bottom" => '15px'
			),
			"bottom_right" => array(
				"top" => "auto",
				"left" => "auto",
				"right" => '15px',
				"bottom" => '15px'
			),
		);
		function __construct()  {
			global $config_data;
			add_action( 'wp_enqueue_scripts', array( $this, 'action__wp_enqueue_scripts' ) );
			add_action( 'wp_head', array( $this, 'action__ostc_add_inline_css' ) );
			if( $config_data["woo_settings"]["pagination_type"] == "loadmore" ){
				add_action('wp_ajax_wt_post_loadmore', array( $this , 'ostc_post_loadmore_ajax_handler') );
				function storefront_woocommerce_pagination() { return false; }
				function woocommerce_pagination() { return false; }
				add_action( 'woocommerce_after_shop_loop', array( $this, 'paulc_display_shortcode'  ), 31 );
			}
			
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
		 * Action: wp_enqueue_scripts
		 *
		 * - enqueue script in front side
		 *
		 */
		function action__wp_enqueue_scripts() {
			if( is_shop()  ){
				global $wp_query;
				wp_enqueue_style( OSTC_PREFIX . '_front_css', OSTC_URL . 'assets/css/front.css', array(), OSTC_VERSION  );
				wp_enqueue_script( OSTC_PREFIX . '_front_js', OSTC_URL . 'assets/js/front.js', array( 'jquery-core' ), OSTC_VERSION, true );
				wp_localize_script(OSTC_PREFIX . '_front_js' , 'wt_loadmore_params', array(
					'ajaxurl' => site_url() . '/wp-admin/admin-ajax.php', // WordPress AJAX
					'posts' => json_encode($wp_query->query_vars), // everything about your loop is here
					'current_page' => get_query_var('paged') ? get_query_var('paged') : 1,
					'found_posts' => $wp_query->found_posts ? $wp_query->found_posts : 1,
					'max_page' => $wp_query->max_num_pages
				));
			}
		}
		function paulc_display_shortcode() {
			if( is_shop() ) {
				global $wp_query;
				$per_page = $GLOBALS['wp_query']->get('posts_per_page');  
				if ($per_page < wc_get_loop_prop('total')) { ?>
		
						<div class="text-center" style="text-align: center;" >
							<button type="button"  data-post-type="product" class="wt_post_load_more_btn common-button view-more outline-button mt-0"><?php _e("view more", "storefront"); ?></button>
						</div>
				<?php }
			}
		}
		function action__ostc_add_inline_css() {
			global $config_data,$ratio_group,$ratio_value;
			$sale_badge_radius = $config_data['sale_badge']['sale_badge_radius'];
			$sale_badge_bgcolor = $config_data['sale_badge']['sale_badge_bg_color'];
			$sale_badge_position = $config_data['sale_badge']['position'];
			$sale_badge_font_color = $config_data['sale_badge']['sale_badge_font_color'];
			$sale_badge_font_d_size = $config_data['sale_badge']['sale_badge_font_d_size'];
			$sale_badge_font_t_size = $config_data['sale_badge']['sale_badge_font_t_size'];
			$sale_badge_font_m_size = $config_data['sale_badge']['sale_badge_font_m_size'];
			$sale_badge_font_style = $config_data['sale_badge']['sale_badge_font_style'];
			$sale_badge_font_weight = $config_data['sale_badge']['sale_badge_font_weight'];
			$sale_badge_position_array = $this->position[$sale_badge_position];
			ob_start();
			?>
			<style>
			:root{
				/* Grid View Columns Count */
				--grid-box-d-columns: 3; /* need to change value direct here */
				--grid-box-t-columns: 2; /* need to change value direct here */
				--grid-box-m-columns: 1; /* need to change value direct here */
				/* Grid View Columns Gap Count */
				--grid-box-d-gap: <?php echo $config_data['woo_settings']['grid_view_d_gap']?>px; /* need to change value direct here */
				--grid-box-t-gap: <?php echo $config_data['woo_settings']['grid_view_t_gap']?>px; /* need to change value direct here */
				--grid-box-m-gap: <?php echo $config_data['woo_settings']['grid_view_m_gap']?>px; /* need to change value direct here */
				/* List View Row Gap Count */
				--list-box-d-gap: <?php echo $config_data['woo_settings']['grid_view_d_gap']?>px; /* need to change value direct here */
				--list-box-t-gap: <?php echo $config_data['woo_settings']['grid_view_t_gap']?>px; /* need to change value direct here */
				--list-box-m-gap: <?php echo $config_data['woo_settings']['grid_view_m_gap']?>px; /* need to change value direct here */
				/* Some Common Parameter Design */
				/* Font Color Default */
				--font_color_s: #000;
				/* Font Align */
				--font_align_l: left;
				--font_align_c: center;
				--font_align_r: right;
				--font_align_j: justify;
				/* Font Style */
				--font_style_b: bold;
				--font_style_u: underline;
				--font_style_i: italic;
				--font_style_n: normal;
				/* Aspect Ratio Style */
				--aspec_ratio_169: 56.25%;
				--aspec_ratio_916: 177%;
				--aspec_ratio_43: 75%;
				--aspec_ratio_34: 133%;
				--aspec_ratio_11: 100%;
				/* Grid View Box Design */
				--product_main_box_radius: <?php echo $config_data['product_box']['product_box_radius']?>; /* need to change value direct here */
				--product_main_box_hover: 0px 0px 10px 0px <?php echo $config_data['product_box']['product_box_shadow_color']?>;
				--product_desc_box_desc_inner_space: <?php echo $config_data['product_box']['product_box_inner_space']?>; /* need to change value direct here */
				--product_desc_box_desc_background: <?php echo $config_data['product_box']['product_box_background_color']?>; /* need to change value direct here */
					/* --- Product Image Box---- */
				--product_image_box_aspect_ratio: var(<?php echo $ratio_value[ $config_data['product_image']['product_image_aspect_ratio'] ] ?> );				
					/* --- Product Image ---- */
				--product_image_box_background: <?php echo $config_data['product_image']['product_image_bgcolor']?>; /* need to change value direct here */
				--product_image_box_image_size: <?php echo $config_data['product_image']['product_image_size']?>; /* need to change value direct here */
			
					/* --- Product Offer Badge ---- */
				--product_image_box_badge_btn_border_radius: <?php echo $sale_badge_radius; ?>; 
				--product_image_box_badge_btn_background_color: <?php echo $sale_badge_bgcolor; ?>;
				--product_image_box_badge_btn_font_d_size: <?php echo $sale_badge_font_d_size; ?>;
				--product_image_box_badge_btn_font_t_size: <?php echo $sale_badge_font_t_size; ?>;
				--product_image_box_badge_btn_font_m_size: <?php echo $sale_badge_font_m_size; ?>;
				--product_image_box_badge_btn_font_d_line_height: calc(1.5 * var(--product_image_box_badge_btn_font_d_size));
				--product_image_box_badge_btn_font_t_line_height: calc(1.5 * var(--product_image_box_badge_btn_font_t_size));
				--product_image_box_badge_btn_font_m_line_height: calc(1.5 * var(--product_image_box_badge_btn_font_m_size));
				--product_image_box_badge_btn_font_color: <?php echo $sale_badge_font_color; ?>;
				--product_image_box_badge_btn_font_style: <?php echo $sale_badge_font_style; ?>;
				--product_image_box_badge_btn_font_weight: <?php echo $sale_badge_font_weight; ?>;
			
			
					/* --- Product Title ---- */
				--product_desc_box_title_font_size_d: <?php echo $config_data['product_box']['title_font_d_size']?>; /* need to change value direct here */
				--product_desc_box_title_font_line_height_d: calc(1.5 * var(--product_desc_box_title_font_size_d));
				--product_desc_box_title_font_size_t: <?php echo $config_data['product_box']['title_font_t_size']?>; /* need to change value direct here */
				--product_desc_box_title_font_line_height_t: calc(1.5 * var(--product_desc_box_title_font_size_t));
				--product_desc_box_title_font_size_m: <?php echo $config_data['product_box']['title_font_m_size']?>; /* need to change value direct here */
				--product_desc_box_title_font_line_height_m: calc(1.5 * var(--product_desc_box_title_font_size_m));
				--product_desc_box_title_font_color: <?php echo $config_data['product_box']['title_font_color']?>; /* need to change value direct here */
				--product_desc_box_title_font_style: <?php echo $config_data['product_box']['title_font_style']?>; /* need to change value direct here */
				--product_desc_box_title_font_align: <?php echo $config_data['product_box']['title_font_align']?>; /* need to change value direct here */
				--product_desc_box_title_font_weight: <?php echo $config_data['product_box']['title_font_weight']?>; /* need to change value direct here */
				--product_desc_box_title_line: <?php echo $config_data['product_box']['title_line']?>; /* need to change value direct here */
				
					/* --- Product category ---- */
				--product_desc_box_category_font_size_d: <?php echo $config_data['product_box']['category_font_d_size']?>; /* need to change value direct here */
				--product_desc_box_category_font_line_height_d: calc(1.5 * var(--product_desc_box_category_font_size_d));
				--product_desc_box_category_font_size_t: <?php echo $config_data['product_box']['category_font_t_size']?>; /* need to change value direct here */
				--product_desc_box_category_font_line_height_t: calc(1.5 * var(--product_desc_box_category_font_size_t));
				--product_desc_box_category_font_size_m: <?php echo $config_data['product_box']['category_font_m_size']?>; /* need to change value direct here */
				--product_desc_box_category_font_line_height_m: calc(1.5 * var(--product_desc_box_category_font_size_m));
				--product_desc_box_category_font_color: <?php echo $config_data['product_box']['category_font_color']?>; /* need to change value direct here */
				--product_desc_box_category_font_style: <?php echo $config_data['product_box']['category_font_style']?>; /* need to change value direct here */
				--product_desc_box_category_font_align: <?php echo $config_data['product_box']['category_font_align']?>; /* need to change value direct here */
				--product_desc_box_category_font_weight: <?php echo $config_data['product_box']['category_font_weight']?>; /* need to change value direct here */
					/* --- Product Rating ---- */
				--product_desc_box_ratings_color: <?php echo $config_data['product_box']['rating_font_color']?>; /* need to change value direct here */
				--product_desc_box_ratings_align: <?php echo $config_data['product_box']['rating_font_align']?>; /* need to change value direct here */
					/* --- Product Description ---- */
				--product_desc_box_desc_font_size_d: <?php echo $config_data['product_box']['desc_font_d_size']?>; /* need to change value direct here */
				--product_desc_box_desc_font_line_height_d: calc(1.5 * var(--product_desc_box_desc_font_size_d));
				--product_desc_box_desc_font_size_t: <?php echo $config_data['product_box']['desc_font_t_size']?>; /* need to change value direct here */
				--product_desc_box_desc_font_line_height_t: calc(1.5 * var(--product_desc_box_desc_font_size_t));
				--product_desc_box_desc_font_size_m: <?php echo $config_data['product_box']['desc_font_m_size']?>; /* need to change value direct here */
				--product_desc_box_desc_font_line_height_m: calc(1.5 * var(--product_desc_box_desc_font_size_m));
				--product_desc_box_desc_font_color: <?php echo $config_data['product_box']['desc_font_color']?>; /* need to change value direct here */
				--product_desc_box_desc_font_style: <?php echo $config_data['product_box']['desc_font_style']?>; /* need to change value direct here */
				--product_desc_box_desc_font_align: <?php echo $config_data['product_box']['desc_font_align']?>; /* need to change value direct here */
				--product_desc_box_desc_font_weight: <?php echo $config_data['product_box']['desc_font_weight']?>; /* need to change value direct here */
				--product_desc_box_desc_line: <?php echo $config_data['product_box']['desc_line']?>;
					/* --- Product Price ---- */
				--product_desc_box_price_font_size_d: <?php echo $config_data['product_box']['price_font_d_size']?>; /* need to change value direct here */
				--product_desc_box_price_font_line_height_d: calc(1.5 * var(--product_desc_box_price_font_size_d));
				--product_desc_box_price_font_size_t: <?php echo $config_data['product_box']['price_font_t_size']?>; /* need to change value direct here */
				--product_desc_box_price_font_line_height_t: calc(1.5 * var(--product_desc_box_price_font_size_t));
				--product_desc_box_price_font_size_m: <?php echo $config_data['product_box']['price_font_m_size']?>; /* need to change value direct here */
				--product_desc_box_price_font_line_height_m: calc(1.5 * var(--product_desc_box_price_font_size_m));
				--product_desc_box_price_font_color: <?php echo $config_data['product_box']['price_font_color']?>; /* need to change value direct here */
				--product_desc_box_price_font_style: <?php echo $config_data['product_box']['price_font_style']?>; /* need to change value direct here */
				--product_desc_box_price_font_weight: <?php echo $config_data['product_box']['price_font_weight']?>; /* need to change value direct here */
				--product_desc_box_price_font_align: <?php echo $config_data['product_box']['price_font_align']?>; /* need to change value direct here */
				
					/* --- Product Purchase button ---- */
				--product_desc_box_purchase_btn_border_radius: <?php echo $config_data['product_box']['purchase_btn_radius']?>; /* need to change value direct here */
				--product_desc_box_purchase_btn_background_color: <?php echo $config_data['product_box']['purchase_btn_font_default_bgcolor']?>; /* need to change value direct here */
				--product_desc_box_purchase_btn_hover_background_color: <?php echo $config_data['product_box']['purchase_btn_font_hover_bgcolor']?>; /* need to change value direct here */
				--product_desc_box_purchase_btn_font_size_d: <?php echo $config_data['product_box']['purchase_btn_font_d_size']?>; /* need to change value direct here */
				--product_desc_box_purchase_btn_font_line_height_d: calc(1.5 * var(--product_desc_box_purchase_btn_font_size_d));
				--product_desc_box_purchase_btn_font_size_t: <?php echo $config_data['product_box']['purchase_btn_font_t_size']?>; /* need to change value direct here */
				--product_desc_box_purchase_btn_font_line_height_t: calc(1.5 * var(--product_desc_box_purchase_btn_font_size_t));
				--product_desc_box_purchase_btn_font_size_m: <?php echo $config_data['product_box']['purchase_btn_font_m_size']?>; /* need to change value direct here */
				--product_desc_box_purchase_btn_font_line_height_m: calc(1.5 * var(--product_desc_box_purchase_btn_font_size_m));
				--product_desc_box_purchase_btn_font_color: <?php echo $config_data['product_box']['purchase_btn_font_default_color']?>; /* need to change value direct here */
				--product_desc_box_purchase_btn_hover_font_color: <?php echo $config_data['product_box']['purchase_btn_font_hover_color']?>; /* need to change value direct here */
				--product_desc_box_purchase_btn_font_style: <?php echo $config_data['product_box']['purchase_btn_font_style']?>; /* need to change value direct here */
				--product_desc_box_purchase_btn_align: <?php echo $config_data['product_box']['purchase_btn_align']?>; /* need to change value direct here */
				--product_desc_box_purchase_btn_font_weight: <?php echo $config_data['product_box']['purchase_btn_font_weight']?>; /* need to change value direct here */
			}
			.ds-grid ul { display: grid; grid-template-columns: repeat(<?php echo get_option( 'woocommerce_catalog_columns', 4 )?:3; ?>, 1fr);}
			.ostc_sc_img_box span {
				top : <?php echo $sale_badge_position_array['top'] ?> !important;
				left : <?php echo $sale_badge_position_array['left'] ?> !important;
				right : <?php echo $sale_badge_position_array['right'] ?> !important;
				bottom : <?php echo $sale_badge_position_array['bottom'] ?> !important;
			}
			</style>
			<?php
			echo ob_get_clean();
			
		}
		function wt_post_loadmore_ajax_handler()
		{

			// prepare our arguments for the query
			$post_type = $_POST['post_type']; // we need next page to be loaded
			$args = json_decode(stripslashes($_POST['query']), true);
			$args['paged'] = $_POST['page'] + 1; // we need next page to be loaded
			$args['post_status'] = 'publish';

			// it is always better to use WP_Query but not here
			query_posts($args);

			if (have_posts()) :

				// run the loop
				while (have_posts()) : the_post();

					if ($post_type == "product") {
						wc_get_template_part('content', 'product');
					} else {
						get_template_part('content', get_post_format());
					}

				endwhile;

			endif;
			exit(); // here we exit the script and even no wp_reset_query() required!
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

	add_action( 'plugins_loaded', function() {

			ostc()->front->action = new ostc_Front_Action;
	} );
}




