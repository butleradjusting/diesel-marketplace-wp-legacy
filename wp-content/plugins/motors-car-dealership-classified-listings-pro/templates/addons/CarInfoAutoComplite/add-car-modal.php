<?php
/**
 * Car Info Auto Complete Modal Template.
 *
 * @package MotorsVehiclesListing\Pro\Addons\CarInfoAutoComplite
 */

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
$double_provider   = false;
if ( $ymmt && $vin ) {
	$double_provider = true;
}
?>

<div class="mvl-modal-car-autocomplete-popup" id="car-autocomplete-modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabelCarAutocomplete">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header modal-header-iconed">
				<div class="modal-header-inner">
					<i class="motors-icons-add_car1"></i>
					<h3 class="modal-title" id="myModalLabelCarAutocomplete">
						<?php esc_html_e( 'Car Details Autocomplete', 'motors-car-dealership-classified-listings-pro' ); ?>
					</h3>
					<i class="motors-icons-close-times car-autocomplete-close-modal"></i>
				</div>
			</div>
			<div class="modal-body">
				<div class="modal-body-inner">
					<?php if ( $double_provider ) : ?>
						<div class="modal-body-inner-tab-wrapper tabs-two-columns">
							<?php if ( $ymmt ) : ?>
								<div class="modal-body-inner-tab-wrapper-tab active" data-tab="ymmt">
									<?php esc_html_e( 'Make/Model/Year Lookup', 'motors-car-dealership-classified-listings-pro' ); ?>
								</div>
							<?php endif; ?>
							<?php if ( $vin ) : ?>
								<div class="modal-body-inner-tab-wrapper-tab" data-tab="vin">
									<?php esc_html_e( 'VIN Lookup', 'motors-car-dealership-classified-listings-pro' ); ?>
								</div>
							<?php endif; ?>
						</div>
					<?php endif; ?>
					<div class="modal-body-inner-tab-content">
						<?php if ( $ymmt ) : ?>
							<div class="modal-body-inner-tab-content-item active" data-tab="ymmt">
								<div class="modal-body-inner-tab-content-item-field-group-wrapper">
									<div class="modal-body-inner-tab-content-item-field-group mvl-fields-group-three-columns">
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
												'disabled' => true,
												'value'    => '',
											)
										);
										do_action(
											'stm_listings_load_template',
											'/listing-manager/parts/fields/select',
											array(
												'id'       => 'ymmt_year',
												'label'    => esc_html__( 'Year:', 'motors-car-dealership-classified-listings-pro' ),
												'options'  => $years,
												'disabled' => true,
												'value'    => '',
											)
										);
										?>
									</div>
									<div class="modal-body-inner-tab-content-item-info empty-info">
										<div class="modal-body-inner-tab-content-item-info-empty-info">
											<p class="modal-body-inner-tab-content-item-info-empty-info-text">
												<?php esc_html_e( 'Select the make, model, and year to automatically fill in the car details.', 'motors-car-dealership-classified-listings-pro' ); ?>
											</p>
											<div class="modal-body-inner-tab-content-item-info-empty-info-icon">
												<i class="motors-icons-car_search"></i>
											</div>
										</div>
										<div class="modal-body-inner-tab-content-item-info-inner"></div>
									</div>
								</div>
							</div>
						<?php endif; ?>
						<?php if ( $vin ) : ?>
							<div class="modal-body-inner-tab-content-item" data-tab="vin">
								<div class="modal-body-inner-tab-content-item-field-group-wrapper">
									<div class="modal-body-inner-tab-content-item-field-group">
										<?php
										do_action(
											'stm_listings_load_template',
											'/listing-manager/parts/fields/input',
											array(
												'id' => 'vin_search_auto_complete_vin',
												'label' => esc_html__( 'VIN:', 'motors-car-dealership-classified-listings-pro' ),
												'value' => '',
												'placeholder' => esc_html__( 'Enter VIN', 'motors-car-dealership-classified-listings-pro' ),
												'attributes' => array(
													'maxlength' => 17,
												),
												'description' => esc_html__( 'Enter the full 17-character Vehicle Identification Number (VIN)', 'motors-car-dealership-classified-listings-pro' ),
												'tooltip_position' => 'right',
												'button' => array(
													'text' => esc_html__( 'Search', 'motors-car-dealership-classified-listings-pro' ),
													'class' => 'mvl-primary-btn disabled',
													'id'   => 'vin_search_auto_complete_vin_search_btn',
												),
											)
										);
										?>
									</div>
									<div class="modal-body-inner-tab-content-item-info vin-info empty-info">
										<div class="modal-body-inner-tab-content-item-info-empty-info">
											<p class="modal-body-inner-tab-content-item-info-empty-info-text">
												<?php esc_html_e( 'Enter the VIN to automatically fill in the car details.', 'motors-car-dealership-classified-listings-pro' ); ?>
											</p>
											<div class="modal-body-inner-tab-content-item-info-empty-info-icon">
												<i class="motors-icons-car_search"></i>
											</div>
										</div>
										<div class="modal-body-inner-tab-content-item-info-inner"></div>
									</div>
								</div>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="modal-add-car-autocomplete-btn-save disabled" id="save-car-info-auto-complete-add-car-modal">
					<?php esc_html_e( 'Apply & Fill', 'motors-car-dealership-classified-listings-pro' ); ?>
				</button>
				<button type="button" class="modal-footer-btn modal-footer-btn-cancel" id="cancel-btn-car-info-auto-complete-add-car-modal">
					<?php esc_html_e( 'Cancel', 'motors-car-dealership-classified-listings-pro' ); ?>
				</button>
			</div>
		</div>
	</div>
</div>
