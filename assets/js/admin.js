( function($) {
	"use strict";
	$( window ).load(function() {
		$('.ostc_shop_customizer_color').wpColorPicker();
	});
	jQuery('select[name="ostc__config[product_box][purchase_btn_width_style]"]').change( function(event){
		if(event.target.value == "full_width"){
			jQuery('select[name="ostc__config[product_box][purchase_btn_align]"]').parent().css("opacity","0");
		} else {
			jQuery('select[name="ostc__config[product_box][purchase_btn_align]"]').parent().css("opacity","1");
		}
	});
	if(jQuery('select[name="ostc__config[product_box][purchase_btn_width_style]"]').val() == "full_width"){
		jQuery('select[name="ostc__config[product_box][purchase_btn_align]"]').parent().css("opacity","0");
	}
} )( jQuery );




