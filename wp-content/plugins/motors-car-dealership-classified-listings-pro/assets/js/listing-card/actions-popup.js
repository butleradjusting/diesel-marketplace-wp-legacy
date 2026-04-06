jQuery(document).ready(function ($) {
	$(document).on('click', '.mvl-actions-popup-button', function (event) {
		event.stopPropagation()

		const $popupContainer = $(this).closest('.mvl-actions-popup')
		const $popupContent = $popupContainer.find('.mvl-actions-popup-content')

		$('.mvl-actions-popup-content').not($popupContent).removeClass('show')
		$('.actions_hover').toggleClass(
			'popup_actions_active',
			!$popupContent.hasClass('show')
		)
		$popupContent.toggleClass('show')
	})

	$(document).on('click', function (event) {
		if (!$(event.target).closest('.mvl-actions-popup').length) {
			$('.mvl-actions-popup-content').removeClass('show')
			$('.actions_hover').removeClass('popup_actions_active')
		}
	})
})