<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\SmartTags\Dealer;

use MotorsVehiclesListing\Pro\Addons\EmailManager\SmartTags\ListingSmartTags;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\Config as FormsConfig;

class TradeOffer extends ListingSmartTags {
	protected string $name  = '';
	protected string $email = '';
	protected string $phone = '';
	protected string $price = '';

	protected static function tags_list( string $context = '', string $config_slug = '' ): array {
		$tags = array(
			'name'  => esc_html__( 'User Name', 'motors-car-dealership-classified-listings-pro' ),
			'email' => esc_html__( 'User Email', 'motors-car-dealership-classified-listings-pro' ),
			'phone' => esc_html__( 'User Phone', 'motors-car-dealership-classified-listings-pro' ),
			'price' => esc_html__( 'Trade Offer', 'motors-car-dealership-classified-listings-pro' ),
		);

		/** @var \MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\FormConfig|null $form_config */
		$form_config = FormsConfig::instance_of( 'offer_price' );
		if ( $form_config && method_exists( $form_config, 'smart_tags' ) ) {
			$form_tags = $form_config->smart_tags();
			if ( ! empty( $form_tags ) ) {
				$tags = $form_tags;
			}
		}

		return $tags;
	}


	public static function list( string $context = '', string $config_slug = '' ): array {
		$smart_tags = parent::list( $context, $config_slug );
		if ( 'template' !== $context ) {
			unset( $smart_tags['phone'] );
			unset( $smart_tags['email'] );
		}
		return $smart_tags;
	}

	public function smart_tag_name(): string {
		return $this->name;
	}
	public function smart_tag_email(): string {
		return $this->email;
	}
	public function smart_tag_phone(): string {
		return $this->phone;
	}
	public function smart_tag_price(): string {
		return $this->price;
	}

}
