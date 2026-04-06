<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\Config\System;

use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\TemplateConfig;
use MotorsVehiclesListing\Pro\Addons\EmailManager\SmartTags\SmartTags;

class DealerMembershipPaid extends TemplateConfig {
	public function name(): string {
		return esc_html__( 'Dealer Membership Paid', 'stm_vehicles_listing' );
	}

	public function title(): string {
		return esc_html__( 'Dealer Membership Paid Template', 'stm_vehicles_listing' );
	}

	public function subject(): string {
		return esc_html__( 'Dealer Membership Paid', 'stm_vehicles_listing' );
	}

	public function heading(): string {
		return esc_html__( 'Dealer Membership Paid', 'stm_vehicles_listing' );
	}

	public function template(): string {
		return '<p>' . esc_html__( 'User paid for Dealer Membership. User ID:', 'stm_vehicles_listing' ) . ' {{user_id}}</p>';
	}
}
