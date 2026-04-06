<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\SmartTags\Dealer;

use MotorsVehiclesListing\Pro\Addons\EmailManager\SmartTags\ListingSmartTags;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\Config as FormsConfig;

class TestDrive extends ListingSmartTags {

	protected static $custom_tags = array(
		'name'  => 'Name',
		'email' => 'Email',
		'phone' => 'Phone',
		'date'  => 'Date',
	);

	protected string $name  = '';
	protected string $email = '';
	protected string $phone = '';
	protected string $date  = '';

	protected static function tags_list( string $context = '', string $config_slug = '' ): array {
		$tags = static::$custom_tags;

		/** @var \MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\FormConfig|null $form_config */
		$form_config = FormsConfig::instance_of( 'test_drive' );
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
		unset( $smart_tags['revision_link'] );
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
	public function smart_tag_date(): string {
		return $this->date;
	}
}
