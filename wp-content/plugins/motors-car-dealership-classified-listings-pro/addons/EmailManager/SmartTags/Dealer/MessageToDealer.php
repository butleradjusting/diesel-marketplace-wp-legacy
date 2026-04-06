<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\SmartTags\Dealer;

use MotorsVehiclesListing\Pro\Addons\EmailManager\SmartTags\ListingSmartTags;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\Config as FormsConfig;

class MessageToDealer extends ListingSmartTags {

	protected string $name    = '';
	protected string $email   = '';
	protected string $phone   = '';
	protected string $message = '';

	protected static function tags_list( string $context = '', string $config_slug = '' ): array {
		$base_tags = array(
			'name' => esc_html__( 'Name', 'motors-car-dealership-classified-listings-pro' ),
		);

		if ( 'template' === $context ) {
			$base_tags['message'] = esc_html__( 'Message', 'motors-car-dealership-classified-listings-pro' );
			$base_tags['email']   = esc_html__( 'Email', 'motors-car-dealership-classified-listings-pro' );
			$base_tags['phone']   = esc_html__( 'Phone', 'motors-car-dealership-classified-listings-pro' );
		}

		$form_tags = array();
		/** @var \MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\FormConfig|null $form_config */
		$form_config = FormsConfig::instance_of( 'contact_dealer' );
		if ( $form_config instanceof \MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\FormConfig ) {
			$form_tags = $form_config->smart_tags();
		}

		if ( ! empty( $form_tags ) ) {
			return $form_tags;
		}

		return $base_tags;
	}

	protected function smart_tag_name(): string {
		return $this->name;
	}

	protected function smart_tag_email(): string {
		return $this->email;
	}

	protected function smart_tag_phone(): string {
		return $this->phone;
	}

	protected function smart_tag_message(): string {
		return $this->message;
	}
}
