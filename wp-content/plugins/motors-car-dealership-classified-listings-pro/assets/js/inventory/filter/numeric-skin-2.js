(function($) {
	$('.select_range').on('change', function(){
		let _select = $(this);
		let selectedIndex = _select.find('option:selected').index();
		$('.' + _select.attr('data-entangled-higher') + ' option').each(function(index){
			$(this).prop('disabled', (index <= selectedIndex && index !== 0));
		});
		$('.' + _select.attr('data-entangled-lower') + ' option').each(function(index){
			$(this).prop('disabled', (index >= selectedIndex && index !== 0));
		});
	});

	$('.action-reset').on('click', function(){
		$(this).closest('.stm-filter-pro-item-heading').parent()
			.find('.select_range').val(null).trigger('change')
			.find('option').prop('disabled',false);
	});
})(jQuery)
