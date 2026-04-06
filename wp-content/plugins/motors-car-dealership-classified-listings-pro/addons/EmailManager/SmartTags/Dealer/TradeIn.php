<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\SmartTags\Dealer;

use MotorsVehiclesListing\Pro\Addons\EmailManager\SmartTags\ListingSmartTags;

class TradeIn extends ListingSmartTags {
	protected string $first_name         = '';
	protected string $last_name          = '';
	protected string $email              = '';
	protected string $phone              = '';
	protected string $make               = '';
	protected string $model              = '';
	protected string $year               = '';
	protected string $transmission       = '';
	protected string $mileage            = '';
	protected string $vin                = '';
	protected string $exterior_color     = '';
	protected string $interior_color     = '';
	protected string $exterior_condition = '';
	protected string $interior_condition = '';
	protected string $owner              = '';
	protected string $accident           = '';
	protected string $video_url          = '';
	protected string $image_urls         = '';
	protected string $comments           = '';

	protected static function tags_list( string $context = '', string $config_slug = '' ): array {
		$base_tags = array(
			'first_name'         => esc_html__( 'First Name', 'motors-car-dealership-classified-listings-pro' ),
			'last_name'          => esc_html__( 'Last Name', 'motors-car-dealership-classified-listings-pro' ),
			'email'              => esc_html__( 'User Email', 'motors-car-dealership-classified-listings-pro' ),
			'phone'              => esc_html__( 'User Phone', 'motors-car-dealership-classified-listings-pro' ),
			'make'               => esc_html__( 'Make', 'motors-car-dealership-classified-listings-pro' ),
			'model'              => esc_html__( 'Model', 'motors-car-dealership-classified-listings-pro' ),
			'year'               => esc_html__( 'Year', 'motors-car-dealership-classified-listings-pro' ),
			'transmission'       => esc_html__( 'Transmission', 'motors-car-dealership-classified-listings-pro' ),
			'mileage'            => esc_html__( 'Mileage', 'motors-car-dealership-classified-listings-pro' ),
			'vin'                => esc_html__( 'Vin', 'motors-car-dealership-classified-listings-pro' ),
			'exterior_color'     => esc_html__( 'Exterior Color', 'motors-car-dealership-classified-listings-pro' ),
			'interior_color'     => esc_html__( 'Interior Color', 'motors-car-dealership-classified-listings-pro' ),
			'exterior_condition' => esc_html__( 'Exterior Condition', 'motors-car-dealership-classified-listings-pro' ),
			'interior_condition' => esc_html__( 'Interior Condition', 'motors-car-dealership-classified-listings-pro' ),
			'owner'              => esc_html__( 'Owner', 'motors-car-dealership-classified-listings-pro' ),
			'accident'           => esc_html__( 'Accident', 'motors-car-dealership-classified-listings-pro' ),
		);

		if ( 'template' === $context ) {
			$base_tags['image_urls'] = esc_html__( 'Image URLs', 'motors-car-dealership-classified-listings-pro' );
			$base_tags['video_url']  = esc_html__( 'Video URL', 'motors-car-dealership-classified-listings-pro' );
			$base_tags['comments']   = esc_html__( 'Comments', 'motors-car-dealership-classified-listings-pro' );
		}

		$form_tags   = array();
		$form_config = \MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\Config::instance_of( 'trade_in' );
		if ( $form_config && method_exists( $form_config, 'smart_tags' ) ) {
			$form_tags = $form_config->smart_tags();
		}

		if ( ! empty( $form_tags ) ) {
			return $form_tags;
		}

		return $base_tags;
	}

	public static function list( string $context = '', string $config_slug = '' ): array {
		$smart_tags = parent::list( $context, $config_slug );
		unset( $smart_tags['revision_link'] );
		unset( $smart_tags['user_id'] );
		if ( 'template' !== $context ) {
			unset( $smart_tags['phone'] );
			unset( $smart_tags['email'] );
		}
		return $smart_tags;
	}

	protected function smart_tag_first_name(): string {
		return $this->first_name;
	}

	protected function smart_tag_last_name(): string {
		return $this->last_name;
	}

	protected function smart_tag_email(): string {
		return $this->email;
	}

	protected function smart_tag_phone(): string {
		return $this->phone;
	}

	protected function smart_tag_make(): string {
		return $this->make;
	}

	protected function smart_tag_model(): string {
		return $this->model;
	}

	protected function smart_tag_year(): string {
		return $this->year;
	}

	protected function smart_tag_transmission(): string {
		return $this->transmission;
	}

	protected function smart_tag_mileage(): string {
		return $this->mileage;
	}

	protected function smart_tag_vin(): string {
		return $this->vin;
	}

	protected function smart_tag_exterior_color(): string {
		return $this->exterior_color;
	}

	protected function smart_tag_interior_color(): string {
		return $this->interior_color;
	}

	protected function smart_tag_exterior_condition(): string {
		return $this->exterior_condition;
	}

	protected function smart_tag_interior_condition(): string {
		return $this->interior_condition;
	}

	protected function smart_tag_owner(): string {
		return $this->owner;
	}

	protected function smart_tag_accident(): string {
		return $this->accident;
	}

	protected function smart_tag_video_url(): string {
		return $this->video_url;
	}

	protected function smart_tag_image_urls(): string {
		return $this->image_urls;
	}

	protected function smart_tag_comments(): string {
		return $this->comments;
	}
}
