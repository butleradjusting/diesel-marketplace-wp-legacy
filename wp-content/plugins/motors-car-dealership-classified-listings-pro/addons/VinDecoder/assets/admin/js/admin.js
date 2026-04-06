(function($) {
	$( document ).ready(
		function() {

			$( document ).on(
				'click',
				'.vin_decoder_general_service_link',
				function(e) {
					e.preventDefault();
					var serviceId   = $( this ).data( 'service' );
					var serviceType = $( this ).data( 'type' );
					var activeNav   = 'vin_decoder_providers';
					if ( serviceType === 'history' ) {
						activeNav = 'vin_decoder_providers_history';
					}
					window.location.href = '?page=vin_decoders_settings#' + activeNav;

					$( '.wpcfto-tab-nav--inner .wpcfto-nav' ).removeClass( 'active' );

					$( '.wpcfto-tab-nav--inner .wpcfto-nav .wpcfto-nav-title' ).each(
						function() {
							var section = $( this ).data( 'section' );
							if (section === activeNav) {
								$( this ).parent().addClass( 'active' );
								$( this ).parent().find( '.wpcfto-submenus div' ).each(
									function() {
										$( this ).removeClass( 'active' );
										if ($( this ).data( 'submenu' ) === serviceId) {
											$( this ).addClass( 'active' );
										}
									}
								);
							}
						}
					);
					$( '#' + activeNav ).addClass( 'active' );
					$( '#vin_decoder_general' ).removeClass( 'active' );
					$( '#' + activeNav + ' .wpcfto-box' ).each(
						function (e) {
							if ($( this ).hasClass( serviceId )) {
								$( this ).show();
								$( this ).find( '.wpcfto-box-child' ).show();
							} else {
								$( this ).hide();
							}
						}
					)
				}
			);
		}
	);
}(jQuery));
