<?php
global $config_data,$ratio_group,$ratio_value;
$option_group = OSTC_META_PREFIX . "_config";
$active_tab = isset($_GET["tab"]) ? $_GET["tab"] : "general";
$active_general = ($active_tab == 'general' ? 'nav-tab-active' : '');
$active_display = ($active_tab == 'product-settings' ? 'nav-tab-active' : '');
$active_tool = ($active_tab == 'product-tools' ? 'nav-tab-active' : '');
$section = isset($_GET["section"]) ? $_GET["section"] : "";
?>
<div class="wrap">
<h1><?php echo get_admin_page_title(); ?></h1>
<h2 class="nav-tab-wrapper">
    <a href="?page=ostc_option&tab=general" class="nav-tab <?php echo $active_general; ?>"><?php _e('General', 'omnistore-customizer'); ?></a>
    <a href="?page=ostc_option&tab=product-settings" class="nav-tab <?php echo $active_display; ?>"><?php _e('Product Settings', 'omnistore-customizer'); ?></a>
    <a href="?page=ostc_option&tab=product-tools" class="nav-tab <?php echo $active_tool; ?>"><?php _e('Tools', 'omnistore-customizer'); ?></a>
</h2>
<form action="" method="post" enctype="multipart/form-data" >
<table class="form-table">
    <tbody>
        <?php if ($active_tab == "general") { ?>
        <tr>
            <th scope="row"><?php _e("Select layout", "omnistore-customizer"); ?>:</th>
            <td>
                <select name="<?php echo $option_group; ?>[woo_settings][layout]">
                    <option value="full_width" <?php echo $config_data['woo_settings']['layout'] == "full_width" ? "selected": ""; ?> ><?php _e("Full width", "omnistore-customizer") ?></option>
                    <option value="boxed" <?php echo $config_data['woo_settings']['layout'] == "boxed" ? "selected": ""; ?> ><?php _e("Boxed", "omnistore-customizer") ?></option>
                </select>
            </td>
        </tr>
        <tr>
            <th scope="row"><?php _e("Content before product listing", "omnistore-customizer"); ?>:</th>
            <td>
                <?php wp_editor($config_data['woo_settings']['pre_list_content'], "pre_list_content", $settings = array('textarea_rows' => '10')); ?>
                <p class="description"><?php _e("Enter a editor content", "omnistore-customizer"); ?></p>
            </td>
        </tr>
        <tr>
            <th scope="row"><?php _e("Content after product listing", "omnistore-customizer"); ?>:</th>
            <td>
            <?php wp_editor($config_data['woo_settings']['post_list_content'], "post_list_content", $settings = array('textarea_rows' => '10')); ?>
                <p class="description"><?php _e("Enter a editor content", "omnistore-customizer"); ?></p>
            </td>
        </tr>
        <tr>
            <th scope="row"><?php _e("Select Pagniation Type", "omnistore-customizer"); ?>:</th>
            <td>
                <select name="<?php echo $option_group; ?>[woo_settings][pagination_type]">
                    <option value="numbers" <?php echo $config_data['woo_settings']['pagination_type'] == "numbers" ? "selected": ""; ?> ><?php _e("Numbers", "omnistore-customizer") ?></option>
                    <option value="loadmore" <?php echo $config_data['woo_settings']['pagination_type'] == "loadmore" ? "selected": ""; ?> ><?php _e("Loadmore", "omnistore-customizer") ?></option>
                </select>
            </td>
        </tr>
        <tr>
            <th scope="row"><?php _e("Grid view/List view", "omnistore-customizer"); ?>:</th>
            <td>
                <select name="<?php echo $option_group; ?>[woo_settings][grid_list_view]">
                    <option value="grid_view" <?php echo $config_data['woo_settings']['grid_list_view'] == "grid_view" ? "selected": ""; ?> ><?php _e("Grid view", "omnistore-customizer") ?></option>
                    <option value="list_view" <?php echo $config_data['woo_settings']['grid_list_view'] == "list_view" ? "selected": ""; ?> ><?php _e("List view", "omnistore-customizer") ?></option>
                </select>
            </td>
        </tr>
        <tr>
            <th scope="row"><?php _e("List view Style", "omnistore-customizer"); ?>:</th>
            <td>
                <select name="<?php echo $option_group; ?>[woo_settings][list_view_style]">
                    <option value="lalign_list" <?php echo $config_data['woo_settings']['list_view_style'] == "lalign_list" ? "selected": ""; ?> ><?php _e("Left Image", "omnistore-customizer") ?></option>
                    <option value="ralign_list" <?php echo $config_data['woo_settings']['list_view_style'] == "ralign_list" ? "selected": ""; ?> ><?php _e("Right Image", "omnistore-customizer") ?></option>
                    <option value="alternate_list" <?php echo $config_data['woo_settings']['list_view_style'] == "alternate_list" ? "selected": ""; ?> ><?php _e("Alternate Image", "omnistore-customizer") ?></option>
                </select>
            </td>
        </tr>
        <tr>
            <th scope="row"><?php _e("Grid/List view Gap", "omnistore-customizer"); ?>:</th>
            <td >
                <input type="number" name="<?php echo $option_group; ?>[woo_settings][grid_view_d_gap]" value="<?php echo str_replace("px", "", $config_data['woo_settings']['grid_view_d_gap'] ); ?>" > px
                <p class="description"><?php _e("Desktop Gap", "omnistore-customizer"); ?></p>
                <br />
                <input type="number" name="<?php echo $option_group; ?>[woo_settings][grid_view_t_gap]" value="<?php echo str_replace("px", "", $config_data['woo_settings']['grid_view_t_gap'] ); ?>" > px
                <p class="description"><?php _e("Tablet Gap", "omnistore-customizer"); ?></p>
                <br />
                <input type="number" name="<?php echo $option_group; ?>[woo_settings][grid_view_m_gap]" value="<?php echo str_replace("px", "", $config_data['woo_settings']['grid_view_m_gap'] ); ?>" > px
                <p class="description"><?php _e("Mobile Gap", "omnistore-customizer"); ?></p>
            </td>
        </tr>
        <?php } else if ($active_tab == "product-settings") { ?>
            <ul class="subsubsub">
                <li><a href="<?php echo admin_url(); ?>?page=ostc_option&tab=product-settings&section=" class="<?php echo $section == "" ? "current" : ""; ?>">Sales Badge</a> | </li>
                <li><a href="<?php echo admin_url(); ?>?page=ostc_option&tab=product-settings&section=product-image" class="<?php echo $section == "product-image" ? "current" : ""; ?>">Product Image</a> | </li>
                <li><a href="<?php echo admin_url(); ?>?page=ostc_option&tab=product-settings&section=product-desc" class="<?php echo $section == "product-desc" ? "current" : ""; ?>">Product Description</a> </li>
            </ul>
            <br class="clear">
            <?php 
            if ($section == "") { 
                require_once 'ostc_sale_badge_settings.php';
            } else if ($section == "product-image") {
                require_once 'ostc_product_image_setting.php';
            } else if ($section == "product-desc") { 
                require_once 'ostc_product_description_setting.php';
            }
            ?>
        <?php } else if ($active_tab == "product-tools") { ?>
            <br class="clear">
            <tr>
                <th scope="row"><?php _e("Reset Settings", "omnistore-customizer"); ?>:</th>
                <td>
                    <button type="submit" class="button button-primary" name="reset_submit" value="reset">Reset Settings</button>
                </td>
            </tr>
            <tr>
                <th scope="row"><?php _e("Export Setttings", "omnistore-customizer"); ?>:</th>
                <td>
                    <button type="submit" class="button button-primary" name="export_submit" value="export">Export Settings</button>
                </td>
            </tr>
            <tr>
                <th scope="row"><?php _e("Import Setttings", "omnistore-customizer"); ?>:</th>
                <td>
                    <input type="file" name="josn_config" accept=".json" />
                    <?php if(isset($_POST['import_submit'])  && isset($_FILES['josn_config']) && empty($_FILES['josn_config'])){
                        echo "<p class='error-message'>please upload josn file.</p>";
                    }?>
                    <p>upload your json config file here.</p>
                    <br class="clear">
                    <button type="submit" class="button button-primary" name="import_submit" value="import">Import Settings</button>
                    <?php if(isset($_POST['import_submit']) && isset($_FILES['josn_config']) && !empty($_FILES['josn_config']) ){
                        $content = file_get_contents($_FILES['josn_config']['tmp_name']);
                        $uploadedJsonData = json_decode($content, true);
                        if($uploadedJsonData === null){
                            echo '<p class="error-message">Its not a valid Json file.</p>';
                        } else { 
                            if( isset($uploadedJsonData['sale_badge']) && 
                              isset($uploadedJsonData['product_image']) && 
                              isset($uploadedJsonData['product_box']) &&
                              isset($uploadedJsonData['woo_settings']) ){
                                update_option(OSTC_META_PREFIX . '_config', serialize($uploadedJsonData) );
                                $config_data = $uploadedJsonData;
                                echo '<p style=" color: green; font-weight: 600; ">Settings imported successfully.</p>';
                            } else {
                                echo '<p class="error-message">Its not a valid Json file.</p>';
                            }                       
                        }
                        
                    } ?>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>
<?php
if ($active_tab != "product-tools")
    submit_button(); ?>
</form>
</div>



