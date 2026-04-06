(function ($) {
	$(document).on(
		'click',
		'.stm-inventory-pro-filter-mobile-apparent .filter-handle',
		function (e) {
			$('body').toggleClass('pro-filter-open');
			$('.stm-inventory-pro-filter').toggleClass('show');
		}
	);

	$(document).on(
		'click',
		'.stm-inventory-pro-filter-mobile-header .filter-close, .show-results',
		function (e) {
			$('body').removeClass('pro-filter-open');
			$('.stm-inventory-pro-filter').removeClass('show');
		}
	);

	$(document).on(
		'click',
		'.stm-pro-filter-field--aside .stm-pro-filter-handle',
		function (e) {
			$('#' + $(this).attr('data-dropdown')).toggleClass('show')
				.find('select').select2('open');
		}
	);

	$(document).on(
		'click',
		'.stm-filter-pro-item-heading.aside',
		function (e) {
			$(this).next('.stm-filter-pro-item-content.aside').toggleClass('show')
				.find('select').select2('open');
		}
	);

	$(document).on(
		'click',
		'.stm-pro-filter-field--slide_down .stm-pro-filter-handle',
		function (e) {
			let box = $('#' + $(this).attr('data-dropdown'));
			let select = box.find('select');
			box.toggleClass('show');
			if (select.select2('isOpen')) {
				//select.select2('close');
			} else {
				select.select2('open');
			}
			/*let data = $('#' + $(this).attr('data-dropdown')).find('select').data('select2').isOpen();
			console.log(data);
			$('#' + $(this).attr('data-dropdown')).toggleClass('show').find('select').select2('open');*/
		}
	);

	$(document).on(
		'click',
		function () {
			$('.stm-filter-item').each(function () {
				if (!$(this).is(':hover')) {
					$(this).find('.stm-filter-pro-item-content').removeClass('show');
				}
			});
		}
	);

	$(document).on(
		'click',
		'body.pro-filter-open',
		function () {
			if ($('.stm-inventory-pro-filter:hover').length < 1 && window.outerWidth > 768) {
				$(this).removeClass('pro-filter-open');
				$('.stm-inventory-pro-filter').removeClass('show');
			}
		}
	);

	$(document).on(
		'click',
		'.action-reset',
		function () {
			let _box = $(this).closest('.stm-filter-item');
			_box.find('.stm-filter-pro-options-list label input[type="checkbox"]:checked').prop('checked', false);
			_box.find('select').val('').trigger('change');
			_box.find('input[type="text"]').val('').trigger('change');
			_box.find('.stm-slider-filter-type-unit .stm-search_radius-range').slider('value', 0);
			_box.find('.stm-slider-filter-type-unit .stm-current-slider-labels').html('0');
			_box.find('.stm-filter-chosen-units li .stm-clear-listing-one-unit').click();
			_box.find('.checkbox-options-search').val('').keyup();
			_box.find('.stm-filter-numeric-skin-3 input[type=number]').val('');
			_box.find('.stm-filter-pro-item-heading').removeClass('selected').find('.results-count').html('0');
			//_box.find('.stm-filter-pro-item-content.aside').removeClass('show');

			let price = _box.find('.stm-price-range');
			if (typeof price !== 'undefined') {
				/*let min_price = price.attr('data-min');
				let max_price = price.attr('data-max');*/
				let min_price = $('#stm_filter_min_price').attr('placeholder');
				let max_price = $('#stm_filter_max_price').attr('placeholder');

				price.slider('values', [min_price, max_price]);
				$('#stm_filter_min_price').val(min_price).removeClass('filled');
				$('#stm_filter_max_price').val(max_price).removeClass('filled');
			}

			$(this).closest('form').trigger('submit');
		}
	);

	$(document).on(
		'click',
		'.show-all',
		function () {
			$(this).hide().parent().find('.show-less').show();
			let labels = $(this).parent().find('.stm-filter-pro-options-list label');
			labels.removeClass('stashed');
		}
	);

	$(document).on(
		'click',
		'.show-less',
		function () {
			$(this).css('display', 'inline-block').parent().find('.show-all').show();
			let labels = $(this).parent().find('.stm-filter-pro-options-list label');
			labels.each(function (index) {
				if (index >= 8) {
					$(this).addClass('stashed');
				}
			});
			$(this).hide();
		}
	);
	$(document).on(
		'keyup',
		'.checkbox-options-search',
		function () {
			let query = $(this).val().toUpperCase();
			let list = $(this).closest('.stm-filter-item').find('.stm-filter-pro-options-list');
			if (query.length) {
				list.find('label').each(function () {
					let title = $(this).attr('data-title');
					if (title.toUpperCase().indexOf(query) > -1) {
						this.style.display = 'flex';
					} else {
						this.style.display = 'none';
					}
				});
				$(this).closest('.stm-filter-item').find('.show-all').hide();
			} else {
				list.find('label').removeAttr('style');
				$(this).closest('.stm-filter-item').find('.show-all').show();
			}
		});

	$('.stm-inventory-pro-filter select[data-theme="pro"]').each(function () {
		let val = $(this).val();
		if (val.length) {
			$(this).addClass('filled');
		} else {
			$(this).removeClass('filled');
		}
	});

	$('.stm-inventory-pro-filter select, .stm-inventory-pro-filter input').on('change', function () {
		$(this).closest('form').trigger('submit');
	});

	$('.stm-inventory-pro-filter select[data-theme="pro"]').on('change', function () {
		let val = $(this).val();
		if (val.length) {
			$(this).addClass('filled');
		} else {
			$(this).removeClass('filled');
		}
	});

	$('.stm-filter-pro-item-content').find('select').on('change', function () {
		let value = $(this).val();
		let heading = $(this).closest('.stm-filter-item').find('.stm-filter-pro-item-heading');

		if (value.length > 0) {
			let count = 1;
			if (Array.isArray(value)) {
				count = value.length;
			}
			heading.addClass('selected').find('.results-count').html(count);
		} else {
			heading.removeClass('selected').find('.results-count').html('0');
		}

	});

	$('.stm-filter-pro-item-content').find('input[type="checkbox"]').on('change', function () {
		let heading = $(this).closest('.stm-filter-item').find('.stm-filter-pro-item-heading');
		let name = $(this).attr('name');
		let count = $(this).closest('.stm-filter-pro-item-content').find('[name="' + name + '"]:checked').length;

		if (count > 0) {
			heading.addClass('selected').find('.results-count').html(count);
		} else {
			heading.removeClass('selected').find('.results-count').html('0');
		}
	});

	let filterApparent = $('.stm-inventory-pro-filter-mobile-apparent');
	let filterOffset = filterApparent.offset().top;
	let originalPosition = filterApparent.parent();
	let footer = $('footer');
	let isSticky = false;

	$(window).scroll(function () {
		if ($(window).scrollTop() > filterOffset && !isSticky) {
			filterApparent.detach().insertBefore(footer);
			filterApparent.addClass('mvl-filter-sticky');
			isSticky = true;
		} else if ($(window).scrollTop() <= filterOffset && isSticky) {
			filterApparent.detach().prependTo(originalPosition);
			filterApparent.removeClass('mvl-filter-sticky');
			isSticky = false;
		}
	});

	$(document).ready(function () {
		$('.stm-inventory-pro-filter-fields').find('input[type="number"], input[type="text"]').each(function () {
			if ($(this).val() !== '') {
				$(this).addClass('filled-field');
			} else {
				$(this).removeClass('filled-field');
			}
		}).on('input', function () {
			if ($(this).val() !== '') {
				$(this).addClass('filled-field');
			} else {
				$(this).removeClass('filled-field');
			}
		});
	});

	$(document).on('slidestop', '.stm-number-range', function () {
		let slider = $(this);
		let min_value = slider.slider('values', 0);
		let max_value = slider.slider('values', 1);
		slider.closest('.stm-filter-numeric-skin-3').find('.stm-filter-numeric-min').val(min_value);
		slider.closest('.stm-filter-numeric-skin-3').find('.stm-filter-numeric-max').val(max_value);
	});

	$(document).on('change', '.stm-filter-numeric-min, .stm-filter-numeric-max', function () {
		let input = $(this);
		let container = input.closest('.stm-filter-numeric-skin-3');
		let slider = container.find('.stm-number-range');
		let minInput = container.find('.stm-filter-numeric-min');
		let maxInput = container.find('.stm-filter-numeric-max');

		let minValue = parseInt(minInput.val()) || parseInt(minInput.attr('min'));
		let maxValue = parseInt(maxInput.val()) || parseInt(maxInput.attr('max'));

		slider.slider('values', [minValue, maxValue]);
	});

})(jQuery)
