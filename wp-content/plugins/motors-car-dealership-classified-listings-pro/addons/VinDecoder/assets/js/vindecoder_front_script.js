(function ($) {
	$( document ).ready(
		function() {
			var active_provider = $( '#active_provider' ).val();
			var test_vin        = $( '#test_vin' ).val();

			$( '.vindecoder_widget_try_vin' ).on(
				'click',
				function (e) {
					e.preventDefault();
					if (test_vin) {
						$( '.vindecoder_widget__form input' ).val( test_vin );
					}
				}
			);

			$( '#vindecoder_widget_btn' ).on(
				'click',
				function (e) {
					e.preventDefault();
					var vin = $( '.vindecoder_widget__form input' ).val();
					if (active_provider && vin) {
						$.ajax(
							{
								url: vindecoder_ajax_url,
								method: 'POST',
								data: {
									action: 'mvl_vin_decoder_ajax_callback',
									active_provider: active_provider,
									vin: vin,
									nonce: vindecoder_security_nonce,
								},
								beforeSend: function () {
									$( '#vindec oder_result' ).html( '' );
									$( '#vindecoder_widget' ).addClass( 'disabled' );
									$( '.vindecoder_widget_loading' ).show();
									$( '#vindecoder_widget_btn' ).prop( "disabled", true );
									$( '#vindecoder_error' ).hide();
								},
								success: function (response) {
									$( '.vindecoder_widget_loading' ).hide();
									$( '#vindecoder_widget_btn' ).prop( "disabled", false );
									$( '#vindecoder_widget' ).removeClass( 'disabled' );

									$( '#vindecoder_widget_btn' ).text( recheck_text );
									if (response == null || response == 'undefined') {
										$( '#vindecoder_error' ).show();
										return;
									}
									if ((typeof response) === "object" && Object.keys( response ).length) {
										showResultHtml( response );
									} else {
										$( '#vindecoder_error' ).show();
									}
								},
								error: function (error) {
									$( '.vindecoder_widget_loading' ).hide();
									$( '#vindecoder_widget_btn' ).prop( "disabled", false );
									$( '#vindecoder_widget' ).removeClass( 'disabled' );
									$( '#vindecoder_error' ).hide();
								}
							}
						);
					}
				}
			);

			function showResultHtml(data) {
				let html = '';

				let count = 0;
				jQuery.each(
					data,
					function (title, colum) {
						let ctr       = 0;
						let classeqip = '';
						let _head     = '';
						html         += '<div class="vindecoder_result_item"><div class="vindecoder_result_item_title"><h5>' + title.toUpperCase() + '</h5></div>';
						html         += '<div class="stm-single-car-listing-data">';
						html         += '<table class="stm-table-main"><tbody>';
						let trin      = [];

						count++;
						classeqip = title;

						jQuery.each(
							colum,
							function (index, elem) {
								let elemlength = Object.keys( elem ).length;
								for (i = 0; i < elemlength; i = i + 2) {
									trin[i] = i;
								}

								jQuery.each(
									elem,
									function (key, value) {
										if ((value != '') && (key != 'icons')) {
											if (jQuery.inArray( ctr, trin ) > -1) {
												_head += '<tr>';
											}
											_head += '<td><table class="inner-table  ' + classeqip + '"><tbody><tr><td class="label-td">';
											_head += key.split( /(?=[A-Z])/ ).join( " " ).toUpperCase() + '</td>';
											_head += '<td class="heading-font">' + value + '</td></tr></tbody></table></td><td class="divider-td"></td>';
											ctr++;
											if (jQuery.inArray( ctr, trin ) > -1) {
												_head += '</tr>';
											}
										}
									}
								);
							}
						);
						html += _head + '</tbody></table></div></div>';
					}
				);
				$( '#vindecoder_result' ).html( html );
			}
		}
	);
}(jQuery));
