<?php 
    global $config_data;
    $image_size_array = array(
        "cover"     => "Cover",
        "contain"   => "Contain"
    );
    $hover_ani_array = array(
        "an_default" => "None",
        "an_zoomin" => "Zoom-in",
        // "an_shine" => "Shine"
    );
?>
<tr>
    <th scope="row"><?php _e("Celebration Icon", "omnistore-customizer"); ?>:</th>
    <td>
        <?php
        $attchment_id = isset($config_data['product_image']['celebration_icon']) ? $config_data['product_image']['celebration_icon'] : "";
        $attachment_url = (!empty($attchment_id) ? wp_get_attachment_url($attchment_id) : "");
        ?>
        <label for="upload_image">
            <p class="sfcp-logo-img">
                <?php if (!empty($attachment_url)) { ?>
                    <img src="<?php echo $attachment_url; ?>" alt="">
                <?php } ?>
            </p>
            <p class="sfcp-logo-section">
                <button type="button" class="button remove-sfcp-logo" style="<?php echo empty($attachment_url) ? 'display: none;' : '';  ?>">Remove Media</button>
                <button type="button" class="button sfcp-logo" style="<?php echo !empty($attachment_url) ? 'display: none;' : '';  ?>">Add Media</button>
                <input id="sfcp_logo" type="hidden" name="<?php echo $option_group; ?>[product_image][celebration_icon]" value="<?php echo $attchment_id; ?>">
            </p>
        </label>
        <script type="text/javascript">
            jQuery(document).ready(function ($) {
                var frame;
                $('.sfcp-logo').on('click', function (event) {
                    event.preventDefault();
                    if (frame) {
                        frame.open();
                        return;
                    }

                    frame = wp.media({
                        library: {
                            type: 'image'
                        }
                    });
                    frame.on('select', function () {
                        var attachment = frame.state().get('selection').first().toJSON();
                        $('#sfcp_logo').val(attachment.id);
                        $('.sfcp-logo-img ').html('<img src="' + attachment.url + '" alt="" />');
                        $('.remove-sfcp-logo').show();
                        $('.sfcp-logo').hide();
                    });

                    frame.open();
                });
                $('.remove-sfcp-logo').on('click', function () {
                    $('.sfcp-logo-img img').remove();
                    $('#sfcp_logo').val('');
                    $('.remove-sfcp-logo').hide();
                    $('.sfcp-logo').show();
                });
            });
        </script>
    </td>
</tr>
<tr>
    <th scope="row"><?php _e("Celebration Icon Alignment", "omnistore-customizer"); ?>:</th>
    <td>
        <select name="<?php echo $option_group; ?>[product_image][celebration_icon_align]">
            <option value="lalign" <?php echo $config_data['product_image']['celebration_icon_align'] == "lalign" ? "selected": ""; ?> >Left Align</option>
            <option value="ralign" <?php echo $config_data['product_image']['celebration_icon_align'] == "ralign" ? "selected": ""; ?> >Right Align</option>
        </select>
    </td>
</tr>
<tr>
    <th scope="row"><?php _e("Image aspect box ratio", "omnistore-customizer"); ?>:</th>
    <td>
        <select name="<?php echo $option_group; ?>[product_image][product_image_aspect_ratio]">
            <?php foreach ($ratio_group as $ratio_key => $ratio_value) { ?>
            <option value="<?php echo $ratio_key ?>" <?php echo $config_data['product_image']['product_image_aspect_ratio'] == $ratio_key ? "selected": ""; ?> ><?php echo $ratio_value; ?></option>
            <?php } ?>
        </select>
    </td>
</tr>
<tr>
    <th scope="row"><?php _e("Image aspect box ratio", "omnistore-customizer"); ?>:</th>
    <td>
        <select name="<?php echo $option_group; ?>[product_image][product_image_aspect_ratio]">
            <?php foreach ($ratio_group as $ratio_key => $ratio_value) { ?>
            <option value="<?php echo $ratio_key ?>" <?php echo $config_data['product_image']['product_image_aspect_ratio'] == $ratio_key ? "selected": ""; ?> ><?php echo $ratio_value; ?></option>
            <?php } ?>
        </select>
    </td>
</tr>
<tr>
    <th scope="row"><?php _e("Product image background color", "omnistore-customizer"); ?>:</th>
    <td>
        <input class="ostc_shop_customizer_color" type="text" name="<?php echo $option_group; ?>[product_image][product_image_bgcolor]; ?>" value="<?php echo $config_data['product_image']['product_image_bgcolor'];  ?>" >
    </td>
</tr>
<tr>
    <th scope="row"><?php _e("Product Image Size", "omnistore-customizer"); ?>:</th>
    <td>
        <?php foreach( $image_size_array as $single_value => $single_label ): ?>
        <label for="ostc_image_size_<?php echo $single_value; ?>"> <?php echo $single_label; ?>
            <input id="ostc_image_size_<?php echo $single_value; ?>" type="radio" name="<?php echo $option_group; ?>[product_image][product_image_size]" value="<?php echo $single_value; ?>" <?php  echo ( $config_data["product_image"]["product_image_size"] == $single_value ) ? " checked":"" ; ?>  >
        </label>
        <?php endforeach; ?>
    </td>
</tr>
<!-- <tr>
    <th scope="row"><?php _e("Hover animation", "omnistore-customizer"); ?>:</th>
    <td>
        <select name="<?php echo $option_group; ?>[product_image][product_image_hover_animation]" >
            <?php foreach($hover_ani_array as $hover_val => $hover_label  ): ?>
                <option value="<?php echo $hover_val;  ?>" <?php echo ( $config_data["product_image"]["product_image_hover_animation"] ==  $hover_val ) ? " selected" : ""; ?>><?php echo $hover_label; ?></option>
            <?php endforeach; ?>
        </select>
    </td>
</tr> -->



