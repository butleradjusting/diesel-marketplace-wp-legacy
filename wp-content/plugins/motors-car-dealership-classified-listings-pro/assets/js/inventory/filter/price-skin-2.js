(function($) {
	let range = $('.stm-price-range');
	let min = range.attr('data-min');
	let max = range.attr('data-max');
	range.on( 'slidecreate', function( event, ui ) {
		updateBallons(min,max);
	}).on( 'slide', function( event, ui ) {
		updateBallons(ui.values[0],ui.values[1]);
		$('#stm_filter_min_price').addClass('filled');
		$('#stm_filter_max_price').addClass('filled');
	});

	function updateBallons(min,max) {
		range.find('.ui-slider-handle:eq(0)').empty().append('<span class="ballon">' + min + '</span>');
		range.find('.ui-slider-handle:eq(1)').empty().append('<span class="ballon">' + max + '</span>');
	}

	$( document ).on(
		'click',
		'.action-reset',
		function(){

		}
	);
})(jQuery)
