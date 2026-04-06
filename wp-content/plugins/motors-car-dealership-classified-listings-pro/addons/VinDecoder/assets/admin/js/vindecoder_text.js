Vue.component('vindecoder_text', {
	props: [
		'fields',
		'field_label',
		'field_name',
		'field_id',
		'field_value',
		'field_readonly',
		'placeholder_text',
		'copied_text',
		'api_type',
		'test_vin',
		'vin_eu_api',
		'vin_eu_secret',
		'username',
		'password',
	],
	data: function () {
		return {
			value: '',
			showTooltip: false,
			timeout: null,
			shouldSendAjax: false,
			loading: false,
			status_class: '',
			checked: '<svg width="18" height="14" viewBox="0 0 18 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M17.6328 1.11719C18.1211 1.60547 18.1211 2.39844 17.6328 2.88672L7.63281 12.8867C7.14453 13.375 6.35156 13.375 5.86328 12.8867L0.863281 7.88672C0.375 7.39844 0.375 6.60547 0.863281 6.11719C1.35156 5.62891 2.14453 5.62891 2.63281 6.11719L6.75 10.2305L15.8672 1.11719C16.3555 0.628906 17.1484 0.628906 17.6367 1.11719H17.6328Z" fill="#18D551"/></svg>'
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
                    :disabled="loading"
                    v-model="value"
                    @click="handleInputClick"
                    @input="onUserInput"
                />
                <div v-if="showTooltip" class="readonly-tooltip">{{ copied_text }}</div>
                <div class="vindecoder_api_status_ok" :class="field_name + '_status_ok'" v-html="checked"></div>
            </div>

            <wpcfto_fields_aside_after :fields="fields"></wpcfto_fields_aside_after>
        </div>
    `,
	mounted: function () {
		this.value = this.field_value;
	},
	methods: {
		handleInputClick() {
			if (this.field_readonly) {
				const inputField = document.getElementById(this.field_id)
				inputField.select()
				document.execCommand('copy')
				this.showTooltip = true
				setTimeout(() => {
					this.showTooltip = false
				}, 2000)
			}
		},
		hideStatusMsg() {
			jQuery('#' + this.field_name + '_status').removeClass('error');
			jQuery('#' + this.field_name + '_status').html('');
			jQuery('#' + this.field_name + '_status').hide();
		},
		sendAjaxRequest() {
			var vm = this;
			let keys = vm.value;
			if ( this.field_name === 'vin-eu' || this.field_name === 'israel-vin' || this.field_name === 'vin-eu-history' ) {
				if ( this.api_type === 'secret' || this.api_type === 'other' ) {
					keys = {
						key: this.vin_eu_api.value,
						secret: keys,
					}
				}
				if ( this.api_type === 'api' || this.api_type === 'list' ) {
					keys = {
						key: keys,
						secret: this.vin_eu_secret.value,
					}
				}
				if (!keys.key) {
					return;
				}
				if (!keys.secret) {
					return;
				}
			}
			if ( this.field_name === 'vin-audit-history' ) {
				if ( this.api_type === 'api' ) {
					keys = {
						key: keys,
						username: this.username.value,
						password: this.password.value,
					}
				}
				if ( this.api_type === 'username' ) {
					keys = {
						key: this.vin_eu_api.value,
						username: keys,
						password: this.password.value,
					}
				}
				if ( this.api_type === 'password' ) {
					keys = {
						key: this.vin_eu_api.value,
						username: this.username.value,
						password: keys,
					}
				}
				if (!keys.key) {
					return;
				}
				if (!keys.username) {
					return;
				}
				if (!keys.password) {
					return;
				}
			}

			this.hideStatusMsg();
			jQuery('.' + this.field_name + '_status_ok').hide();
			jQuery.ajax({
				url: vindecoder_ajax_url,
				method: 'POST',
				data: {
					action: 'mvl_vin_decoder_check_keys',
					api: keys,
					nonce: vindecoder_security_nonce,
					key: vm.field_name,
					vin: vm.test_vin,
				},
				beforeSend: function () {
					vm.loading = true;
				},
				success: function (response) {
					vm.loading = false;
					if (response.status === 401) {
						jQuery('#' + vm.field_name + '_status').addClass('error');
						jQuery('#' + vm.field_name + '_status').html(vindecoder_api_status_error_msg);
						jQuery('#' + vm.field_name + '_status').show();
						setTimeout(() => {
							vm.hideStatusMsg();
						}, 5000);
					} else {
						jQuery('.' + vm.field_name + '_status_ok').show();
					}
				},
				error: function (error) {
					vm.loading = false;
					console.error('AJAX error:', error);
				}
			});
		},
		onUserInput() {
			this.shouldSendAjax = true;
		}
	},
	watch: {
		value: function (value, oldValue) {
			if (this.shouldSendAjax && this.test_vin && value) {
				clearTimeout(this.timeout);
				this.timeout = setTimeout(() => {
					this.sendAjaxRequest();
				}, 500);
			}
			this.$emit('wpcfto-get-value', value)
		},
	},
})
