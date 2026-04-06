Vue.component('vindecoder_active', {
	props: [
		'fields',
		'field_label',
		'field_name',
		'field_id',
		'field_value',
		'field_readonly',
		'placeholder_text',
		'copied_text',
	],
	data: function () {
		return {
			value: '',
		}
	},
	template: `
        <div class="wpcfto_generic_field wpcfto_generic_field_flex_input wpcfto_generic_field__text vindecoder_api_input">
            <wpcfto_fields_aside_before :fields="fields" :field_label="field_label"></wpcfto_fields_aside_before>

            <div class="wpcfto-field-content">
                <input type="text"
                    v-bind:name="field_name"
                    v-bind:placeholder="fields.placeholder ? fields.placeholder : placeholder_text + ' ' + field_label "
                    v-bind:id="field_id"
                    v-bind:readonly="field_readonly"
                    v-model="value"
                />
            </div>

            <wpcfto_fields_aside_after :fields="fields"></wpcfto_fields_aside_after>
        </div>
    `,
	mounted: function () {
		this.value = this.field_value;
		jQuery(document).on('click', '.vin_decoder_active_api', function (e) {
			var active_provider;
			var $target = jQuery(e.target);

			if ($target.parent().hasClass('active')) {
				$target.parent().removeClass('active');
				active_provider = null;
			} else {
				jQuery('.vin_decoder_active_api').parent().removeClass('active');
				$target.parent().addClass('active');
				active_provider = $target.val();
			}

			jQuery('.vin_decoder_active_api').not(e.target).prop('checked', false);

			// Update Vue data
			this.updateActiveApi(active_provider);
		}.bind(this));
	},
	methods: {
		updateActiveApi(api) {
			this.value = api;
		}
	},
	watch: {
		value: function (value, oldValue) {
			this.$emit('wpcfto-get-value', value)
		},
	},
})
