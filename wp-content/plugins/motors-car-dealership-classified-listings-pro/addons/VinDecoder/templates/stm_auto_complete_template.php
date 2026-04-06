<?php
wp_enqueue_style( 'vindecoder_autocomplete' );
$options         = get_option( 'stm_vin_decoders_settings' );
$active_provider = $options['vin_decoder_api_active'];
?>
<div class="stm_motors_vin_decoder_front">
	<h4 class="vin_title">
		<?php esc_html_e( 'Enter your VIN to autocomplete vehicle details', 'motors-car-dealership-classified-listings-pro' ); ?>
	</h4>
	<div id="stm_motors_vin_decoder">
		<span></span>
		<input type="text" class="vin" class="form-control" required placeholder="<?php esc_html_e( 'Enter VIN...', 'motors-car-dealership-classified-listings-pro' ); ?>">
		<button id="checkVin">
			<?php esc_html_e( 'APPLY', 'motors-car-dealership-classified-listings-pro' ); ?>
		</button>
		<div class="vindecoder_widget_loading" style="display: none;"></div>
	</div>
	<div id="vindecoder_autocomplete_error" style="display: none;"><?php esc_html_e( 'Whoops, looks like something went wrong. Please try again', 'motors-car-dealership-classified-listings-pro' ); ?></div>
	<input type="hidden" id="active_provider" value="<?php echo esc_attr( $active_provider ); ?>">
</div>

<script>

	(function ($) {
		$('.vin').on('input', function () {
			$('.vindecoder_widget_loading').hide();
			$('#vindecoder_autocomplete_error').hide();
			$('.stm_add_car_form').removeClass('stm_motors_vin_decoder_loading');
			$('.vin').removeClass('error');
			$('.vin').removeClass('success');
		});

		function stm_vin_error() {
			$('.vindecoder_widget_loading').hide();
			$('#vindecoder_autocomplete_error').show();
			$('.stm_add_car_form').removeClass('stm_motors_vin_decoder_loading');
			$('.vin').addClass('error');
			$('.vin').removeClass('success');
		}

		$('#checkVin').click(function (e) {
			e.preventDefault();
			let vin = $('.vin').val();
			var active_provider = $( '#active_provider' ).val();

			if (!vin.trim()) return;

			$('.vindecoder_widget_loading').show();
			$('.stm_add_car_form').addClass('stm_motors_vin_decoder_loading');
			$('.vin').removeClass('error');
			$('.vin').removeClass('success');

			$.ajax({
				url: ajaxurl,
				type: 'POST',
				data: {
					action: 'mvl_vin_decoder_ajax_callback',
					active_provider: active_provider,
					vin: vin,
					nonce: vindecoder_security_nonce,
					autocomplete: true,
				},

				success: function (data) {
					$('.vindecoder_widget_loading').hide();
					$('.stm_add_car_form').removeClass('stm_motors_vin_decoder_loading');
					$('.vin').addClass('success');

					if ((typeof data) === "object" && Object.keys(data).length) {

						for (let key in data) {
							if (data[key].original_slug === 'engine') {
								data[key].value = parseFloat(data[key].value);
							}

							let value = data[key].value;
							let slug = data[key].original_slug;
							let preSlug = data[key].pre_slug;

							let prefix_s_s = $('[name="stm_s_s_' + slug + '"]');
							let prefix_f_s = $('[name="stm_f_s[' + slug + ']"]');

							if (prefix_s_s.length > 0 || prefix_f_s.length > 0) {

								if (prefix_f_s[0] && prefix_f_s[0].tagName) {
									toChangeValue(prefix_f_s[0], prefix_f_s, value);
								} else {
									toChangeValue(prefix_s_s[0], prefix_s_s, value);
								}
							} else {

								let prefix_pre_f_s = $('[name="stm_f_s[' + preSlug + ']"]');

								if (prefix_pre_f_s[0] && prefix_pre_f_s[0].tagName) {
									toChangeValue(prefix_pre_f_s[0], prefix_pre_f_s, value);
								} else {
									toChangeValue(prefix_pre_f_s[0], prefix_pre_f_s, value);
								}
							}
						}

						$('[name=stm_vin]').val(vin);

					} else {
						stm_vin_error();
					}

					function toChangeValue(tag, selector, value) {
						if (tag && tag.tagName === "INPUT") {
							if (typeof value == 'string' && value.search('/miles/') !== -1) {
								value = value[0] + '' + value[1];
							}
							selector.val(value);
						} else {
							let value_lower = typeof value === 'string' ? value.replace(' ', '-').toLowerCase() : value;

							if (selector.find("option[value='" + value + "']").length) {
								selector.val(value).trigger('change');
							} else {
								let newOption = new Option(value, value_lower, true, true);
								selector.append(newOption).trigger('change');
							}
						}
					}
				},

				error: function () {
					stm_vin_error();
				}
			});
		});
	})(jQuery)
</script>
