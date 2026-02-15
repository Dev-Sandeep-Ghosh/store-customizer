jQuery(function ($) {
	$(".wt_post_load_more_btn").click(function () {
		var button = $(this);
		var post_type = button.attr("data-post-type");
		var data = {
			'action': 'wt_post_loadmore',
			'query': wt_loadmore_params.posts,
			'page': wt_loadmore_params.current_page,
			'post_type': post_type,
		};
        var url = new URL(window.location.href);
        var search_params = url.searchParams;
        search_params.set('paged', ++wt_loadmore_params.current_page);
        url.search = search_params.toString();
        var new_url = url.toString();
		$.ajax({ // you can also use $.post here
			url: new_url, // AJAX handler
			type: 'POST',
			beforeSend: function (xhr) {
				button.text('Loading...').css("pointer-events", "none"); // change the button text, you can also add a preloader image
			},
			success: function (data) {
				if (data) {
                    console.log(data);
					button.text('View more').css("pointer-events", "all");
					$('.ostc_sc_wrapper .products').append($(data).find('.ostc_sc_wrapper .products').html());  // insert new posts
					if (wt_loadmore_params.current_page == wt_loadmore_params.max_page){
						button.remove(); // if last page, remove the button
                    }
                    jQuery('.woocommerce-result-count').text('Showing 1–'+$('.ostc_sc_wrapper .products li').length+' of '+ wt_loadmore_params.found_posts +' results');
				} else {
					button.remove(); // if no data, remove the button as well
				}
			}
		});
	});
});




