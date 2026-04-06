jQuery(window).on('elementor/frontend/init', function () {
	elementorFrontend.hooks.addAction(
		'frontend/element_ready/motors-multiple-currencies.default',
		function () {
			var $select = jQuery('.stm-multiple-currency-wrap select')

			if ($select.find('option').length > 0) {
				$select.select2({
					minimumResultsForSearch: Infinity,
					templateResult: formatOption,
					templateSelection: formatOption,
				})

				$select.on('select2:open', function () {
					jQuery('.select2-dropdown').addClass('multiple-currency-dropdown')
				})
			}

			function formatOption(state) {
				if (!state.id) {
					return state.text
				}

				var $icon = jQuery(state.element).data('icon')
				var $label = jQuery(state.element).data('label')

				var $content = ''
				if ($icon) {
					$content += '<span class="currency-icon">' + $icon + '</span>'
				}
				if ($label) {
					$content += '<span class="currency-label">' + $label + '</span>'
				}
				$content += '<span class="currency-text">' + state.text + '</span>'

				return jQuery('<span>' + $content + '</span>')
			}
		}
	)
})
