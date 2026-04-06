<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\SmartTags;

use MotorsVehiclesListing\Libs\Traits\ArgsSetter;
use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\ConfigGroup;

class SmartTags {
	use ArgsSetter;

	/** @var int */
	protected int $user_id = 0;
	/** @var int */
	protected int $listing_id = 0;
	/** @var array */
	protected array $payload = array();
	/** @var string */
	protected static string $form_source_slug = '';

	/** @var array */
	protected static $custom_tags = array();

	/** @var ConfigGroup|null */
	protected $config_group = null;

	public function __construct( array $args = array() ) {
		$this->payload = $args;
		$this->set_args( $args );
	}

	protected function set_config_group( ConfigGroup $config_group ): void {
		$this->config_group = $config_group;
	}

	public static function list( string $context = '', string $config_slug = '' ): array {
		$smart_tags = array_merge(
			array(
				'site_name'  => esc_html__( 'Site Name', 'motors-car-dealership-classified-listings-pro' ),
				'user_id'    => esc_html__( 'User ID', 'motors-car-dealership-classified-listings-pro' ),
				'user_login' => esc_html__( 'User Login', 'motors-car-dealership-classified-listings-pro' ),
			),
			static::tags_list( $context, $config_slug )
		);

		return $smart_tags;
	}

	protected static function tags_list( string $context = '', string $config_slug = '' ): array {
		return static::$custom_tags;
	}

	public function values( string $context = 'template' ): array {
		$values = array();
		foreach ( static::list( $context ) as $smart_tag => $smart_tag_label ) {
			$function = 'smart_tag_' . $smart_tag;
			if ( method_exists( $this, $function ) ) {
				$values[ '{{' . $smart_tag . '}}' ] = $this->$function();
			}
		}

		// Fallback to payload for dynamic tags without dedicated methods.
		if ( $this->config_group ) {
			$permitted = $this->config_group->smart_tags( $context );

			foreach ( $permitted as $smart_tag_slug => $smart_tag_label ) {
				$placeholder = '{{' . $smart_tag_slug . '}}';

				if ( isset( $values[ $placeholder ] ) ) {
					continue;
				}

				if ( isset( $this->payload[ $smart_tag_slug ] ) ) {
					$raw_value              = $this->payload[ $smart_tag_slug ];
					$values[ $placeholder ] = is_array( $raw_value ) ? implode( ', ', $raw_value ) : (string) $raw_value;
				}
			}
		}

		return $values;
	}

	public function apply( string $content, string $context = 'template' ): string {
		$permitted = $this->config_group->smart_tags( $context );
		$values    = $this->values( $context );

		foreach ( $values as $smart_tag => $value ) {
			$smart_tag_slug = strtr(
				$smart_tag,
				array(
					'{{' => '',
					'}}' => '',
				)
			);

			if ( ! isset( $permitted[ $smart_tag_slug ] ) ) {
				unset( $values[ $smart_tag ] );
			}
		}
		return strtr( $content, $values );
	}

	protected function smart_tag_site_name(): string {
		return get_bloginfo( 'name' );
	}

	protected function smart_tag_user_login(): string {
		return $this->smart_tag_user_id() ? get_userdata( $this->smart_tag_user_id() )->user_login : '';
	}

	protected function smart_tag_listing_id(): string {
		return (string) $this->listing_id;
	}

	protected function smart_tag_user_id(): string {
		return (string) $this->user_id;
	}

	protected function smart_tag_listing_title(): string {
		return $this->listing_id ? get_the_title( $this->listing_id ) : '';
	}

	protected function smart_tag_listing_url(): string {
		return $this->listing_id ? get_the_permalink( $this->listing_id ) : '';
	}

	protected function smart_tag_listing_status(): string {
		return $this->listing_id ? get_post_status( $this->listing_id ) : '';
	}

	protected function smart_tag_revision_link(): string {
		return $this->listing_id ? getRevisionLink( $this->listing_id ) : '';
	}
}
