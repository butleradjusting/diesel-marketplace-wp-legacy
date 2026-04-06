<?php

use Motors\CarDealershipClassifiedListingsPro\Addons\CarInfoAutoComplite\YMMASearchProvider;

$makes  = YMMASearchProvider::get_makes_from_provider();
$models = array(
	array(
		'slug' => '',
		'name' => esc_html__( 'Select model', 'motors-car-dealership-classified-listings-pro' ),
	),
);
$years  = array(
	array(
		'slug' => '',
		'name' => esc_html__( 'Select year', 'motors-car-dealership-classified-listings-pro' ),
	),
);

$ymmt              = apply_filters( 'motors_vl_get_nuxy_mod', '', 'make_model_auto_complete_enabled' );
$vin               = apply_filters( 'motors_vl_get_nuxy_mod', '', 'vin_search_auto_complete_enabled' );
$vin_provider_slug = apply_filters( 'motors_vl_get_nuxy_mod', '', 'vin_search_default_provider' );
$double_provider = false;
if ( $ymmt && $vin ) {
	$double_provider = true;
}
?>

<div class="mvl-options-popup-container mlv-options-popup-content">
	<div class="mvl-options-popup-container-inner">
		<?php if ( $double_provider ) : ?>
		<div class="mvl-options-settings-tabs tabs-two-columns">
			<?php if ( $ymmt ) : ?>
				<div class="mvl-options-settings-tab active" data-tab="ymmt">
					<span>
						<?php esc_html_e( 'Make/Model/Year Lookup', 'motors-car-dealership-classified-listings-pro' ); ?>
					</span>
				</div>
			<?php endif; ?>
			<?php if ( $vin ) : ?>
				<div class="mvl-options-settings-tab" data-tab="vin" data-provider="<?php echo esc_attr( $vin_provider_slug ); ?>">
					<span>
						<?php esc_html_e( 'VIN Lookup', 'motors-car-dealership-classified-listings-pro' ); ?>
					</span>
				</div>
			<?php endif; ?>
		</div>
		<?php endif; ?>
		<div class="mvl-options-settings-tab-content">
			<?php if ( $ymmt ) : ?>
				<div class="mvl-options-settings-tab-content-item active" data-tab="ymmt">
					<div class="mvl-options-settings-tab-content-item-field-group-wrapper">
						<div class="mvl-options-settings-tab-content-item-field-group mvl-fields-group-three-columns">
							<?php
							$make_options = array();
							if ( $makes && is_array( $makes ) ) {
								$make_options[] = array(
									'slug' => '',
									'name' => esc_html__( 'Select make', 'motors-car-dealership-classified-listings-pro' ),
								);

								foreach ( $makes as $make ) {
									$make_options[] = array(
										'slug' => $make,
										'name' => $make,
									);
								}
							}
							do_action(
								'stm_listings_load_template',
								'/listing-manager/parts/fields/select',
								array(
									'id'      => 'ymmt_make',
									'label'   => esc_html__( 'Make:', 'motors-car-dealership-classified-listings-pro' ),
									'options' => $make_options,
									'value'   => '',
								)
							);
							do_action(
								'stm_listings_load_template',
								'/listing-manager/parts/fields/select',
								array(
									'id'       => 'ymmt_model',
									'label'    => esc_html__( 'Model:', 'motors-car-dealership-classified-listings-pro' ),
									'options'  => $models,
									'value'    => '',
									'disabled' => true,
								)
							);
							do_action(
								'stm_listings_load_template',
								'/listing-manager/parts/fields/select',
								array(
									'id'       => 'ymmt_year',
									'label'    => esc_html__( 'Year:', 'motors-car-dealership-classified-listings-pro' ),
									'options'  => $years,
									'value'    => '',
									'disabled' => true,
								)
							);
							?>
						</div>
					</div>
					<div class="mvl-options-settings-tab-content-item-wrapper" data-tab="ymmt">
						<div class="mvl-options-settings-tab-content-item-info empty-info">
							<div class="mvl-listing-empty-info">
								<p class="mvl-listing-empty-info-text">
									<?php esc_html_e( 'Select the make, model, and year to automatically fill in the car details.', 'motors-car-dealership-classified-listings-pro' ); ?>
								</p>
								<div class="mvl-listing-empty-info-icon">
									<i class="motors-icons-car_search"></i>
								</div>
							</div>
							<div class="mvl-options-settings-tab-content-item-info-inner"></div>
						</div>
					</div>
				</div>
			<?php endif; ?>
			<?php if ( $vin ) : ?>
				<div class="mvl-options-settings-tab-content-item" data-tab="vin">
					<div class="mvl-options-settings-tab-content-item-field-group-wrapper">
						<div class="mvl-options-settings-tab-content-item-field-group column">
							<?php
							do_action(
								'stm_listings_load_template',
								'/listing-manager/parts/fields/input',
								array(
									'id'               => 'vin_search_auto_complete_vin',
									'label'            => esc_html__( 'VIN:', 'motors-car-dealership-classified-listings-pro' ),
									'type'             => 'text',
									'value'            => '',
									'class'            => 'mvl-listing-manager-field-input-vin mvl-full-width-field',
									'placeholder'      => esc_html__( 'Enter VIN', 'motors-car-dealership-classified-listings-pro' ),
									'attributes'       => array(
										'maxlength' => 17,
									),
									'description'      => esc_html__( 'Enter the full 17-character Vehicle Identification Number (VIN)', 'motors-car-dealership-classified-listings-pro' ),
									'tooltip_position' => 'right',
									'button'           => array(
										'text'  => esc_html__( 'Search', 'motors-car-dealership-classified-listings-pro' ),
										'class' => 'mvl-primary-btn disabled',
										'id'    => 'vin_search_auto_complete_vin_search_btn',
									),
								)
							);
							?>
						</div>
					</div>
					<div class="mvl-options-settings-tab-content-item-wrapper" data-tab="vin">
						<div class="mvl-options-settings-tab-content-item-info vin-info empty-info">
							<div class="mvl-listing-empty-info">
								<p class="mvl-listing-empty-info-text">
									<?php esc_html_e( 'Enter the VIN to automatically fill in the car details.', 'motors-car-dealership-classified-listings-pro' ); ?>
								</p>
								<div class="mvl-listing-empty-info-icon">
									<i class="motors-icons-car_search"></i>
								</div>
							</div>
							<div class="mvl-options-settings-tab-content-item-info-inner"></div>
						</div>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>
</div>
