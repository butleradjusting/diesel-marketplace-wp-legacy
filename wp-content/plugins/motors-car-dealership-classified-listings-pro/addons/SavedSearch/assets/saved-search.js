'use strict'
;(function ($) {
	$(document).ready(function () {
		$('.mvl-saved-search').on('click', function (e) {
			e.preventDefault()
			let searchUrl = window.location.href
			let url = new URL(searchUrl)
			let sort_order = $('input[name="sort_order"]').val();
			url.searchParams.delete('new-saved-search-listings')
			url.searchParams.delete('view_type')
			url.searchParams.delete('sort_order')
			searchUrl = url.toString()
			let post_type = $('.mvl-saved-search-widget').data('post-type')
			let listingIds = []
			$('.listing-list-loop, .stm-directory-grid-loop').each(function () {
				let id = $(this).data('listing-id')
				if (id) {
					listingIds.push(id)
				}
			})
			listingIds = JSON.stringify(listingIds)

			$(this).addClass('preload');

			$.ajax({
				url: savedSearch.ajaxurl,
				type: 'POST',
				data: {
					action: 'save_search',
					search_url: searchUrl,
					post_type: post_type,
					listings_ids: listingIds,
					_ajax_nonce: savedSearch.save_search_nonce,
				},
				success: function (response) {
					if (response.success && response.data.status === 'added') {
						setTimeout(function () {
							$('.mvl-saved-search').removeClass('preload')
							$('.saved-search-success-popup').addClass('active')
							setTimeout(function () {
								$('.saved-search-success-popup').removeClass('active')
							}, 1000)
						}, 300)
						updateAllUsersSavedSearches()
					} else if (response.data && response.data.status === 'exists') {
						setTimeout(function () {
							$('.mvl-saved-search').removeClass('preload')
							$('.saved-search-exists-popup').addClass('active')
						}, 300)
					} else if (response.data && response.data.status === 'no_limit') {
						setTimeout(function () {
							$('.mvl-saved-search').removeClass('preload')
							$('.saved-search-no-limit-popup').addClass('active')
						}, 300)
					} else if (response.data.status === 'guest') {
						setTimeout(function () {
							$('.mvl-saved-search').removeClass('preload')
							$('.mvl-saved-search-widget .stm-login-form-unregistered'
							).addClass('active')
						}, 300)
					} else if ( response.data && response.data.status === 'no_inventory' ) {
						setTimeout(function () {
							$('.mvl-saved-search').removeClass('preload')
							$('.saved-search-no-inventory-popup').addClass('active')
						}, 300)
					}
				},
			})
		})

		$(document).on('click', '.mvl-remove-saved-search', function (e) {
			e.preventDefault()
			let searchUrl = $(this).data('search-url')
			let $this = $(this)
			$.ajax({
				url: savedSearch.ajaxurl,
				type: 'POST',
				data: {
					action: 'remove_search',
					search_url: searchUrl,
					post_type: savedSearch.post_type,
					_ajax_nonce: savedSearch.remove_search_nonce,
				},
				success: function (response) {
					if (response.success) {
						$this.closest('.mvl-saved-searches-item').remove()
						$('.mvl-saved-searches-item[data-search-item="' + searchUrl + '"]').remove()
					}
					if ($('.mvl-saved-searches-item').length === 0) {
						$('.mvl-saved-search-empty-title').removeClass('hide')
					}
					updateNewListingsCount()
					updateAllUsersSavedSearches()
				},
			})
		})

		$(document).on('click', '.mvl-saved-search-link', function (e) {
			e.preventDefault()

			var searchUrl = $(this).data('search-url')
			var ajaxNonce = savedSearch.reset_search_count_nonce
			var linkElement = $(this)
			var originalUrl = linkElement.attr('href')
			var redirectedFromUrl = $(this).data('new-listings-ids')

			$.ajax({
				url: savedSearch.ajaxurl,
				type: 'POST',
				dataType: 'json',
				data: {
					action: 'reset_new_listing_count',
					search_url: searchUrl,
					_ajax_nonce: ajaxNonce,
				},
				success: function (response) {
					if (response.success) {
						updateNewListingsCount()
						window.location.href =
							originalUrl +
							(originalUrl.includes('?') ? '&' : '?') +
							'new-saved-search-listings=' +
							encodeURIComponent(redirectedFromUrl)
					} else {
						alert(response.data.message)
					}
				},
			})
		})

		function updateNewListingsCount() {
			$.ajax({
				url: savedSearch.ajaxurl,
				type: 'POST',
				dataType: 'json',
				data: {
					action: 'get_new_listings_count',
				},
				success: function (response) {
					if (response.success) {
						$('.mvl-saved-search-new-listing-count').text(
							response.data.new_listings_count
						)
						if (response.data.new_listings_count === 0) {
							$('.mvl-saved-search-new-listing-count').remove();
						}
					}
				},
			})
		}

		function updateAllUsersSavedSearches() {
			$.ajax({
				url: savedSearch.ajaxurl,
				type: 'POST',
				dataType: 'json',
				data: {
					action: 'get_all_saved_searches',
				},
				success: function (response) {
					if (response.success) {
						$('.saved-searches-count').text(response.data.saved_searches)
					}
				},
			})
		}

		function markNewSavedSearchListings(selector) {
			$(selector).each(function() {
				var listingId = $(this).data('listing-id');
				var newSavedSearchListings = getParameterByName('new-saved-search-listings');
				
				if (newSavedSearchListings && newSavedSearchListings.includes(listingId)) {
					$(this).addClass('new-save-search-listing');
				}
			});
		}

		function getParameterByName(name) {
			name = name.replace(/[\[\]]/g, '\\$&')
			var regex = new RegExp('[?&]' + name + '(=([^&#]*)|&|#|$)')
			var results = regex.exec(window.location.href)

			if (!results) return null
			if (!results[2]) return ''

			return decodeURIComponent(results[2].replace(/\+/g, ' '))
		}


		markNewSavedSearchListings('#listings-result .listing-list-loop');
		markNewSavedSearchListings('#listings-result .stm-directory-grid-loop');

		$('body').on('click', function (event) {
			if (!$(event.target).closest('.saved-search-popup').length) {
				$('.saved-search-popup').removeClass('active')
			}
		})
		$('body').on('click', function (event) {
			if (
				!$(event.target).closest(
					'.mvl-saved-search-widget .stm-login-form-unregistered'
				).length
			) {
				$('.mvl-saved-search-widget .stm-login-form-unregistered').removeClass(
					'active'
				)
			}
		})
		$('.saved-search-close-popup-button').on('click', function () {
			$('.saved-search-no-limit-popup').removeClass('active')
			$('.stm-login-form-unregistered').removeClass('active')
			$('.saved-search-exists-popup').removeClass('active')
			$('.saved-search-no-inventory-popup').removeClass('active')
		})
		if ($('.mvl-saved-searches-item').length !== 0) {
			$('.mvl-saved-search-empty-title').addClass('hide')
		}
		
		function adjustPopupPosition() {
			const popup = $('.stm-login-form-unregistered')

			if (!popup.length) return

			const rect = popup.get(0).getBoundingClientRect()
			const bodyHeight = document.body.scrollHeight
			const popupTop = rect.top + window.scrollY

			const isBelow80Percent = popupTop > bodyHeight * 0.5

			if (isBelow80Percent) {
				popup.addClass('popup-top').removeClass('popup-bottom')
			} else {
				popup.removeClass('popup-top')
			}
		}

		$(document).ready(adjustPopupPosition)
		$(window).on('scroll', adjustPopupPosition)

		$('.mvl-saved-search-new-listing-count').hover(
			function () {
				$('.save-search-count-tooltip').addClass('active')
			},
			function () {
				$('.save-search-count-tooltip').removeClass('active')
			}
		)

		
	})
})(jQuery)
