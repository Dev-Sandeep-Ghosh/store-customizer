<h2><?php _e("Sale Badge Setting:") ?></h2>
<tr>
    <th scope="row"><?php _e("Badge Border Radius", "omnistore-customizer"); ?>:</th>
    <td>
        <input type="number" min="0" min="0" max="100" name="<?php echo $option_group; ?>[sale_badge][sale_badge_radius]" value="<?php echo str_replace("px", "", $config_data['sale_badge']['sale_badge_radius']); ?>" /> px
    </td>
</tr>
<tr>
    <th scope="row"><?php _e("Badge Font Weight", "omnistore-customizer"); ?>:</th>
    <td>
        <select name="<?php echo $option_group; ?>[sale_badge][sale_badge_font_weight]">
            <option value="normal" <?php echo $config_data['sale_badge']['sale_badge_font_weight'] == "normal" ? "selected": ""; ?> ><?php _e("Normal", "omnistore-customizer") ?></option>
            <option value="light" <?php echo $config_data['sale_badge']['sale_badge_font_weight'] == "light" ? "selected": ""; ?> ><?php _e("Light", "omnistore-customizer") ?></option>
            <option value="bold" <?php echo $config_data['sale_badge']['sale_badge_font_weight'] == "bold" ? "selected": ""; ?> ><?php _e("Bold", "omnistore-customizer") ?></option>
        </select>
    </td>
</tr>
<tr>
    <th scope="row"><?php _e("Badge Background Color", "omnistore-customizer"); ?>:</th>
    <td>
        <input type="text" name="<?php echo $option_group; ?>[sale_badge][sale_badge_bg_color]" value="<?php echo $config_data['sale_badge']['sale_badge_bg_color']; ?>" class="ostc_shop_customizer_color" >
    </td>
</tr>
<tr>
    <th scope="row"><?php _e("Badge Position", "omnistore-customizer"); ?>:</th>
    <td>
        <select name="<?php echo $option_group; ?>[sale_badge][position]">
            <option value="top_left" <?php echo $config_data['sale_badge']['position'] == "top_left" ? "selected": ""; ?> ><?php _e("Top Left", "omnistore-customizer") ?></option>
            <option value="top_right" <?php echo $config_data['sale_badge']['position'] == "top_right" ? "selected": ""; ?> ><?php _e("Top Right", "omnistore-customizer") ?></option>
            <option value="bottom_left" <?php echo $config_data['sale_badge']['position'] == "bottom_left" ? "selected": ""; ?> ><?php _e("Bottom Left", "omnistore-customizer") ?></option>
            <option value="bottom_right" <?php echo $config_data['sale_badge']['position'] == "bottom_right" ? "selected": ""; ?> ><?php _e("Bottom Right", "omnistore-customizer") ?></option>
        </select>
    </td>
</tr>
<tr>
    <th scope="row"><?php _e("Badge Fonts Style", "omnistore-customizer"); ?>:</th>
    <td>
        <select name="<?php echo $option_group; ?>[sale_badge][sale_badge_font_style]">
            <option value="normal" <?php echo $config_data['sale_badge']['sale_badge_font_style'] == "normal" ? "selected": ""; ?> ><?php _e("Normal", "omnistore-customizer") ?></option>
            <option value="italic" <?php echo $config_data['sale_badge']['sale_badge_font_style'] == "italic" ? "selected": ""; ?> ><?php _e("Italic", "omnistore-customizer") ?></option>
        </select>
        <p class="description"><?php _e("Choose a font style.", "omnistore-customizer"); ?></p>
    </td>
</tr>
<tr>
    <th scope="row"><?php _e("Badge Fonts Size", "omnistore-customizer"); ?>:</th>
    <td>
        <input type="number" min="0" name="<?php echo $option_group; ?>[sale_badge][sale_badge_font_d_size]" value="<?php echo str_replace("px", "", $config_data['sale_badge']['sale_badge_font_d_size']); ?>" > px
        <p class="description"><?php _e("Desktop", "omnistore-customizer"); ?></p>
    </td>
    <td>
        <input type="number" min="0" name="<?php echo $option_group; ?>[sale_badge][sale_badge_font_t_size]" value="<?php echo str_replace("px", "", $config_data['sale_badge']['sale_badge_font_t_size']); ?>" > px
        <p class="description"><?php _e("Tablet", "omnistore-customizer"); ?></p>
    </td>
    <td>
        <input type="number" min="0" name="<?php echo $option_group; ?>[sale_badge][sale_badge_font_m_size]" value="<?php echo str_replace("px", "", $config_data['sale_badge']['sale_badge_font_m_size']); ?>" > px
        <p class="description"><?php _e("Mobile", "omnistore-customizer"); ?></p>
    </td>
</tr>
<tr>
    <th scope="row"><?php _e("Badge Fonts Color", "omnistore-customizer"); ?>:</th>
    <td>
        <input type="text" name="<?php echo $option_group; ?>[sale_badge][sale_badge_font_color]" value="<?php echo $config_data['sale_badge']['sale_badge_font_color']; ?>" class="ostc_shop_customizer_color" >
    </td>
</tr>



