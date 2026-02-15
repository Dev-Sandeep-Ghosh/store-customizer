<h2><?php _e("Product Description Setting:") ?></h2>

<!-- Product Description Box Outer -->
<tr>
    <th scope="row"><?php _e("Product Description Box", "omnistore-customizer"); ?>:</th>
    <td>
        <input type="number" min="0" max="100" name="<?php echo $option_group; ?>[product_box][product_box_inner_space]" value="<?php echo str_replace("px", "", $config_data['product_box']['product_box_inner_space'] ) ?>" /> px
        <p class="description"><?php _e("Inner space.", "omnistore-customizer"); ?></p>
    </td>
    <td>
        <input type="number" min="0" max="100" name="<?php echo $option_group; ?>[product_box][product_box_radius]" value="<?php echo str_replace("px", "", $config_data['product_box']['product_box_radius']); ?>" /> px
        <p class="description"><?php _e("Radius.", "omnistore-customizer"); ?></p>
    </td>
    <td>
        <input type="text" name="<?php echo $option_group; ?>[product_box][product_box_background_color]" value="<?php echo $config_data['product_box']['product_box_background_color']; ?>" class="ostc_shop_customizer_color" >
        <p class="description"><?php _e("Background color.", "omnistore-customizer"); ?></p>
    </td>
    <td>
        <input type="text" name="<?php echo $option_group; ?>[product_box][product_box_shadow_color]" value="<?php echo $config_data['product_box']['product_box_shadow_color']; ?>" class="ostc_shop_customizer_color" >
        <p class="description"><?php _e("Shadow color.", "omnistore-customizer"); ?></p>
    </td>
</tr>

<!-- Product Description Box Title -->
<tr>
    <th scope="row"><?php _e("Product Description Box Title", "omnistore-customizer"); ?>:</th>
    <td>
        <select name="<?php echo $option_group; ?>[product_box][title_font_style]">
            <option value="normal" <?php echo $config_data['product_box']['title_font_style'] == "normal" ? "selected": ""; ?> ><?php _e("Normal", "omnistore-customizer") ?></option>
            <option value="italic" <?php echo $config_data['product_box']['title_font_style'] == "italic" ? "selected": ""; ?> ><?php _e("Italic", "omnistore-customizer") ?></option>
        </select>
        <p class="description"><?php _e("Font style", "omnistore-customizer"); ?></p>
    </td>
    <td>
        <select name="<?php echo $option_group; ?>[product_box][title_font_weight]">
            <option value="normal" <?php echo $config_data['product_box']['title_font_weight'] == "normal" ? "selected": ""; ?> ><?php _e("Normal", "omnistore-customizer") ?></option>
            <option value="light" <?php echo $config_data['product_box']['title_font_weight'] == "light" ? "selected": ""; ?> ><?php _e("Light", "omnistore-customizer") ?></option>
            <option value="bold" <?php echo $config_data['product_box']['title_font_weight'] == "bold" ? "selected": ""; ?> ><?php _e("Bold", "omnistore-customizer") ?></option>
        </select>
        <p class="description"><?php _e("Font weight", "omnistore-customizer"); ?></p>
    </td>
</tr>
<tr>
    <th scope="row"></th>
    <td >
        <input type="number" min="0" name="<?php echo $option_group; ?>[product_box][title_font_d_size]" value="<?php echo str_replace("px", "", $config_data['product_box']['title_font_d_size'] ); ?>" > px
        <p class="description"><?php _e("Desktop font size", "omnistore-customizer"); ?></p>
    </td>
    <td>
        <input type="number" min="0" name="<?php echo $option_group; ?>[product_box][title_font_t_size]" value="<?php echo str_replace("px", "", $config_data['product_box']['title_font_t_size'] ); ?>" > px
        <p class="description"><?php _e("Tablet font size", "omnistore-customizer"); ?></p>
    </td>
    <td>
        <input type="number" min="0" name="<?php echo $option_group; ?>[product_box][title_font_m_size]" value="<?php echo str_replace("px", "", $config_data['product_box']['title_font_m_size'] ); ?>" > px
        <p class="description"><?php _e("Mobile font size", "omnistore-customizer"); ?></p>
    </td>
</tr>
<tr>
    <th scope="row"></th>
    <td>
        <input type="text" name="<?php echo $option_group; ?>[product_box][title_font_color]" value="<?php echo $config_data['product_box']['title_font_color']; ?>" class="ostc_shop_customizer_color" >
        <p class="description"><?php _e("Font color", "omnistore-customizer"); ?></p>
    </td>
    <td>
        <select name="<?php echo $option_group; ?>[product_box][title_font_align]">
            <option value="left" <?php echo $config_data['product_box']['title_font_align'] == "left" ? "selected": ""; ?> ><?php _e("Left", "omnistore-customizer") ?></option>
            <option value="right" <?php echo $config_data['product_box']['title_font_align'] == "right" ? "selected": ""; ?> ><?php _e("Right", "omnistore-customizer") ?></option>
            <option value="center" <?php echo $config_data['product_box']['title_font_align'] == "center" ? "selected": ""; ?> ><?php _e("Center", "omnistore-customizer") ?></option>
        </select>
        <p class="description"><?php _e("Font alignment", "omnistore-customizer"); ?></p>
    </td>
    <td>
        <input type="number" min="0" min="1" max="3" name="<?php echo $option_group; ?>[product_box][title_line]" value="<?php echo $config_data['product_box']['title_line']; ?>" >
        <p class="description"><?php _e("Title maximum line", "omnistore-customizer"); ?></p>
    </td>
</tr>

<!-- Product Description Box Category -->
<tr>
    <th scope="row"><?php _e("Product Description Box Category", "omnistore-customizer"); ?>:</th>
    <td>
        <select name="<?php echo $option_group; ?>[product_box][category_font_style]">
            <option value="normal" <?php echo $config_data['product_box']['category_font_style'] == "normal" ? "selected": ""; ?> ><?php _e("Normal", "omnistore-customizer") ?></option>
            <option value="italic" <?php echo $config_data['product_box']['category_font_style'] == "italic" ? "selected": ""; ?> ><?php _e("Italic", "omnistore-customizer") ?></option>
        </select>
        <p class="description"><?php _e("Font style", "omnistore-customizer"); ?></p>
    </td>
    <td>
        <select name="<?php echo $option_group; ?>[product_box][category_font_weight]">
            <option value="normal" <?php echo $config_data['product_box']['category_font_weight'] == "normal" ? "selected": ""; ?> ><?php _e("Normal", "omnistore-customizer") ?></option>
            <option value="light" <?php echo $config_data['product_box']['category_font_weight'] == "light" ? "selected": ""; ?> ><?php _e("Light", "omnistore-customizer") ?></option>
            <option value="bold" <?php echo $config_data['product_box']['category_font_weight'] == "bold" ? "selected": ""; ?> ><?php _e("Bold", "omnistore-customizer") ?></option>
        </select>
        <p class="description"><?php _e("Font weight", "omnistore-customizer"); ?></p>
    </td>
</tr>
<tr>
    <th scope="row"></th>
    <td >
        <input type="number" min="0" name="<?php echo $option_group; ?>[product_box][category_font_d_size]" value="<?php echo str_replace("px", "", $config_data['product_box']['category_font_d_size']); ?>" > px
        <p class="description"><?php _e("Desktop font size", "omnistore-customizer"); ?></p>
    </td>
    <td>
        <input type="number" min="0" name="<?php echo $option_group; ?>[product_box][category_font_t_size]" value="<?php echo str_replace("px", "", $config_data['product_box']['category_font_t_size']); ?>" > px
        <p class="description"><?php _e("Tablet font size", "omnistore-customizer"); ?></p>
    </td>
    <td>
        <input type="number" min="0" name="<?php echo $option_group; ?>[product_box][category_font_m_size]" value="<?php echo str_replace("px", "", $config_data['product_box']['category_font_m_size']); ?>" > px
        <p class="description"><?php _e("Mobile font size", "omnistore-customizer"); ?></p>
    </td>
</tr>
<tr>
    <th scope="row"></th>
    <td>
        <input type="text" name="<?php echo $option_group; ?>[product_box][category_font_color]" value="<?php echo $config_data['product_box']['category_font_color']; ?>" class="ostc_shop_customizer_color" >
        <p class="description"><?php _e("Font color", "omnistore-customizer"); ?></p>
    </td>
    <td>
        <select name="<?php echo $option_group; ?>[product_box][category_font_align]">
            <option value="left" <?php echo $config_data['product_box']['category_font_align'] == "left" ? "selected": ""; ?> ><?php _e("Left", "omnistore-customizer") ?></option>
            <option value="right" <?php echo $config_data['product_box']['category_font_align'] == "right" ? "selected": ""; ?> ><?php _e("Right", "omnistore-customizer") ?></option>
            <option value="center" <?php echo $config_data['product_box']['category_font_align'] == "center" ? "selected": ""; ?> ><?php _e("Center", "omnistore-customizer") ?></option>
        </select>
        <p class="description"><?php _e("Font alignment", "omnistore-customizer"); ?></p>
    </td>
</tr>

<!-- Product Description Box Rating -->
<tr>
    <th scope="row"><?php _e("Product Description Box Rating", "omnistore-customizer"); ?>:</th>
    <td>
        <input type="text" name="<?php echo $option_group; ?>[product_box][rating_font_color]" value="<?php echo $config_data['product_box']['rating_font_color']; ?>" class="ostc_shop_customizer_color" >
        <p class="description"><?php _e("Font color", "omnistore-customizer"); ?></p>
    </td>
    <td>
        <select name="<?php echo $option_group; ?>[product_box][rating_font_align]">
            <option value="left" <?php echo $config_data['product_box']['rating_font_align'] == "left" ? "selected": ""; ?> ><?php _e("Left", "omnistore-customizer") ?></option>
            <option value="right" <?php echo $config_data['product_box']['rating_font_align'] == "right" ? "selected": ""; ?> ><?php _e("Right", "omnistore-customizer") ?></option>
            <option value="center" <?php echo $config_data['product_box']['rating_font_align'] == "center" ? "selected": ""; ?> ><?php _e("Center", "omnistore-customizer") ?></option>
        </select>
        <p class="description"><?php _e("Font alignment", "omnistore-customizer"); ?></p>
    </td>
</tr>

<!-- Product Description Box Content -->
<tr>
    <th scope="row"><?php _e("Description Content", "omnistore-customizer"); ?>:</th>
    <td>
        <select name="<?php echo $option_group; ?>[product_box][desc_font_style]">
            <option value="normal" <?php echo $config_data['product_box']['desc_font_style'] == "normal" ? "selected": ""; ?> ><?php _e("Normal", "omnistore-customizer") ?></option>
            <option value="italic" <?php echo $config_data['product_box']['desc_font_style'] == "italic" ? "selected": ""; ?> ><?php _e("Italic", "omnistore-customizer") ?></option>
        </select>
        <p class="description"><?php _e("Font style", "omnistore-customizer"); ?></p>
    </td>
    <td>
        <select name="<?php echo $option_group; ?>[product_box][desc_font_weight]">
            <option value="normal" <?php echo $config_data['product_box']['desc_font_weight'] == "normal" ? "selected": ""; ?> ><?php _e("Normal", "omnistore-customizer") ?></option>
            <option value="light" <?php echo $config_data['product_box']['desc_font_weight'] == "light" ? "selected": ""; ?> ><?php _e("Light", "omnistore-customizer") ?></option>
            <option value="bold" <?php echo $config_data['product_box']['desc_font_weight'] == "bold" ? "selected": ""; ?> ><?php _e("Bold", "omnistore-customizer") ?></option>
        </select>
        <p class="description"><?php _e("Font weight", "omnistore-customizer"); ?></p>
    </td>
</tr>
<tr>
    <th scope="row"></th>
    <td >
        <input type="number" min="0" name="<?php echo $option_group; ?>[product_box][desc_font_d_size]" value="<?php echo str_replace("px", "", $config_data['product_box']['desc_font_d_size']); ?>" > px
        <p class="description"><?php _e("Desktop font size", "omnistore-customizer"); ?></p>
    </td>
    <td>
        <input type="number" min="0" name="<?php echo $option_group; ?>[product_box][desc_font_t_size]" value="<?php echo str_replace("px", "", $config_data['product_box']['desc_font_t_size']); ?>" > px
        <p class="description"><?php _e("Tablet font size", "omnistore-customizer"); ?></p>
    </td>
    <td>
        <input type="number" min="0" name="<?php echo $option_group; ?>[product_box][desc_font_m_size]" value="<?php echo str_replace("px", "", $config_data['product_box']['desc_font_m_size']); ?>" > px
        <p class="description"><?php _e("Mobile font size", "omnistore-customizer"); ?></p>
    </td>
</tr>
<tr>
    <th scope="row"></th>
    <td>
        <input type="text" name="<?php echo $option_group; ?>[product_box][desc_font_color]" value="<?php echo $config_data['product_box']['desc_font_color']; ?>" class="ostc_shop_customizer_color" >
        <p class="description"><?php _e("Font color", "omnistore-customizer"); ?></p>
    </td>
    <td>
        <select name="<?php echo $option_group; ?>[product_box][desc_font_align]">
            <option value="left" <?php echo $config_data['product_box']['desc_font_align'] == "left" ? "selected": ""; ?> ><?php _e("Left", "omnistore-customizer") ?></option>
            <option value="right" <?php echo $config_data['product_box']['desc_font_align'] == "right" ? "selected": ""; ?> ><?php _e("Right", "omnistore-customizer") ?></option>
            <option value="center" <?php echo $config_data['product_box']['desc_font_align'] == "center" ? "selected": ""; ?> ><?php _e("Center", "omnistore-customizer") ?></option>
        </select>
        <p class="description"><?php _e("Font alignment", "omnistore-customizer"); ?></p>
    </td>
    <td>
        <input type="number" min="0" min="1" max="3" name="<?php echo $option_group; ?>[product_box][desc_line]" value="<?php echo $config_data['product_box']['desc_line']; ?>" >
        <p class="description"><?php _e("Title maximum line", "omnistore-customizer"); ?></p>
    </td>
</tr>

<!-- Product Description Box Content -->
<tr>
    <th scope="row"><?php _e("Product Description Box Price", "omnistore-customizer"); ?>:</th>
    <td>
        <select name="<?php echo $option_group; ?>[product_box][price_font_style]">
            <option value="normal" <?php echo $config_data['product_box']['price_font_style'] == "normal" ? "selected": ""; ?> ><?php _e("Normal", "omnistore-customizer") ?></option>
            <option value="italic" <?php echo $config_data['product_box']['price_font_style'] == "italic" ? "selected": ""; ?> ><?php _e("Italic", "omnistore-customizer") ?></option>
        </select>
        <p class="description"><?php _e("Font style", "omnistore-customizer"); ?></p>
    </td>
    <td>
        <select name="<?php echo $option_group; ?>[product_box][price_font_weight]">
            <option value="normal" <?php echo $config_data['product_box']['price_font_weight'] == "normal" ? "selected": ""; ?> ><?php _e("Normal", "omnistore-customizer") ?></option>
            <option value="light" <?php echo $config_data['product_box']['price_font_weight'] == "light" ? "selected": ""; ?> ><?php _e("Light", "omnistore-customizer") ?></option>
            <option value="bold" <?php echo $config_data['product_box']['price_font_weight'] == "bold" ? "selected": ""; ?> ><?php _e("Bold", "omnistore-customizer") ?></option>
        </select>
        <p class="description"><?php _e("Font weight", "omnistore-customizer"); ?></p>
    </td>
</tr>
<tr>
    <th scope="row"></th>
    <td >
        <input type="number" min="0" name="<?php echo $option_group; ?>[product_box][price_font_d_size]" value="<?php echo str_replace("px", "", $config_data['product_box']['price_font_d_size']); ?>" > px
        <p class="description"><?php _e("Desktop font size", "omnistore-customizer"); ?></p>
    </td>
    <td>
        <input type="number" min="0" name="<?php echo $option_group; ?>[product_box][price_font_t_size]" value="<?php echo str_replace("px", "", $config_data['product_box']['price_font_t_size']); ?>" > px
        <p class="description"><?php _e("Tablet font size", "omnistore-customizer"); ?></p>
    </td>
    <td>
        <input type="number" min="0" name="<?php echo $option_group; ?>[product_box][price_font_m_size]" value="<?php echo str_replace("px", "", $config_data['product_box']['price_font_m_size']); ?>" > px
        <p class="description"><?php _e("Mobile font size", "omnistore-customizer"); ?></p>
    </td>
</tr>
<tr>
    <th scope="row"></th>
    <td>
        <input type="text" name="<?php echo $option_group; ?>[product_box][price_font_color]" value="<?php echo $config_data['product_box']['price_font_color']; ?>" class="ostc_shop_customizer_color" >
        <p class="description"><?php _e("Font color", "omnistore-customizer"); ?></p>
    </td>
    <td>
        <select name="<?php echo $option_group; ?>[product_box][price_font_align]">
            <option value="left" <?php echo $config_data['product_box']['price_font_align'] == "left" ? "selected": ""; ?> ><?php _e("Left", "omnistore-customizer") ?></option>
            <option value="right" <?php echo $config_data['product_box']['price_font_align'] == "right" ? "selected": ""; ?> ><?php _e("Right", "omnistore-customizer") ?></option>
            <option value="center" <?php echo $config_data['product_box']['price_font_align'] == "center" ? "selected": ""; ?> ><?php _e("Center", "omnistore-customizer") ?></option>
        </select>
        <p class="description"><?php _e("Font alignment", "omnistore-customizer"); ?></p>
    </td>
</tr>

<!-- Product Description Box Add To Cart Button -->
<tr>
    <th scope="row"><?php _e("Product Description Box Cart Button", "omnistore-customizer"); ?>:</th>
    <td>
        <select onChange="hideTheAlignmemnt(this)" name="<?php echo $option_group; ?>[product_box][purchase_btn_width_style]">
            <option value="default" <?php echo $config_data['product_box']['purchase_btn_width_style'] == "default" ? "selected": ""; ?> ><?php _e("Default", "omnistore-customizer") ?></option>
            <option value="full_width" <?php echo $config_data['product_box']['purchase_btn_width_style'] == "full_width" ? "selected": ""; ?> ><?php _e("Full width", "omnistore-customizer") ?></option>
        </select>
        <p class="description"><?php _e("Font style", "omnistore-customizer"); ?></p>
    </td>
    <td>
        <select name="<?php echo $option_group; ?>[product_box][purchase_btn_font_style]">
            <option value="normal" <?php echo $config_data['product_box']['purchase_btn_font_style'] == "normal" ? "selected": ""; ?> ><?php _e("Normal", "omnistore-customizer") ?></option>
            <option value="italic" <?php echo $config_data['product_box']['purchase_btn_font_style'] == "italic" ? "selected": ""; ?> ><?php _e("Italic", "omnistore-customizer") ?></option>
        </select>
        <p class="description"><?php _e("Font style", "omnistore-customizer"); ?></p>
    </td>
    <td>
        <select name="<?php echo $option_group; ?>[product_box][purchase_btn_font_weight]">
            <option value="normal" <?php echo $config_data['product_box']['purchase_btn_font_weight'] == "normal" ? "selected": ""; ?> ><?php _e("Normal", "omnistore-customizer") ?></option>
            <option value="light" <?php echo $config_data['product_box']['purchase_btn_font_weight'] == "light" ? "selected": ""; ?> ><?php _e("Light", "omnistore-customizer") ?></option>
            <option value="bold" <?php echo $config_data['product_box']['purchase_btn_font_weight'] == "bold" ? "selected": ""; ?> ><?php _e("Bold", "omnistore-customizer") ?></option>
        </select>
        <p class="description"><?php _e("Font weight", "omnistore-customizer"); ?></p>
    </td>
</tr>
<tr>
    <th scope="row"></th>
    <td >
        <input type="number" min="0" name="<?php echo $option_group; ?>[product_box][purchase_btn_font_d_size]" value="<?php echo str_replace("px", "", $config_data['product_box']['purchase_btn_font_d_size']); ?>" > px
        <p class="description"><?php _e("Desktop font size", "omnistore-customizer"); ?></p>
    </td>
    <td>
        <input type="number" min="0" name="<?php echo $option_group; ?>[product_box][purchase_btn_font_t_size]" value="<?php echo str_replace("px", "", $config_data['product_box']['purchase_btn_font_t_size']); ?>" > px
        <p class="description"><?php _e("Tablet font size", "omnistore-customizer"); ?></p>
    </td>
    <td>
        <input type="number" min="0" name="<?php echo $option_group; ?>[product_box][purchase_btn_font_m_size]" value="<?php echo str_replace("px", "", $config_data['product_box']['purchase_btn_font_m_size']); ?>" > px
        <p class="description"><?php _e("Mobile font size", "omnistore-customizer"); ?></p>
    </td>
</tr>
<tr>
    <th scope="row"></th>
    <td>
        <input type="text" name="<?php echo $option_group; ?>[product_box][purchase_btn_font_default_bgcolor]" value="<?php echo $config_data['product_box']['purchase_btn_font_default_bgcolor']; ?>" class="ostc_shop_customizer_color" >
        <p class="description"><?php _e("Button background color", "omnistore-customizer"); ?></p>
    </td>
    <td>
        <input type="text" name="<?php echo $option_group; ?>[product_box][purchase_btn_font_hover_bgcolor]" value="<?php echo $config_data['product_box']['purchase_btn_font_hover_bgcolor']; ?>" class="ostc_shop_customizer_color" >
        <p class="description"><?php _e("Button background hover color", "omnistore-customizer"); ?></p>
    </td>
</tr>
<tr>
    <th scope="row"></th>
    <td>
        <input type="text" name="<?php echo $option_group; ?>[product_box][purchase_btn_font_default_color]" value="<?php echo $config_data['product_box']['purchase_btn_font_default_color']; ?>" class="ostc_shop_customizer_color" >
        <p class="description"><?php _e("Text color", "omnistore-customizer"); ?></p>
    </td>
    <td>
        <input type="text" name="<?php echo $option_group; ?>[product_box][purchase_btn_font_hover_color]" value="<?php echo $config_data['product_box']['purchase_btn_font_hover_color']; ?>" class="ostc_shop_customizer_color" >
        <p class="description"><?php _e("Button hover text color", "omnistore-customizer"); ?></p>
    </td>
</tr>
<tr>
    <th scope="row"></th>
    <td >
        <input type="number" min="0" name="<?php echo $option_group; ?>[product_box][purchase_btn_radius]" value="<?php echo str_replace("px", "", $config_data['product_box']['purchase_btn_radius']); ?>" > px
        <p class="description"><?php _e("Radius", "omnistore-customizer"); ?></p>
    </td>
    <td>
        <select name="<?php echo $option_group; ?>[product_box][purchase_btn_align]">
            <option value="left" <?php echo $config_data['product_box']['purchase_btn_align'] == "left" ? "selected": ""; ?> ><?php _e("Left", "omnistore-customizer") ?></option>
            <option value="right" <?php echo $config_data['product_box']['purchase_btn_align'] == "right" ? "selected": ""; ?> ><?php _e("Right", "omnistore-customizer") ?></option>
            <option value="center" <?php echo $config_data['product_box']['purchase_btn_align'] == "center" ? "selected": ""; ?> ><?php _e("Center", "omnistore-customizer") ?></option>
        </select>
        <p class="description"><?php _e("Button alignment", "omnistore-customizer"); ?></p>
    </td>
</tr>



