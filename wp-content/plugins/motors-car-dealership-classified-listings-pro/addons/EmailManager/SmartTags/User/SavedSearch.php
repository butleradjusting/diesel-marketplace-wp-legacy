<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\SmartTags\User;

use MotorsVehiclesListing\Pro\Addons\EmailManager\SmartTags\SmartTags;

class SavedSearch extends SmartTags {
	protected string $search_data = '';
	protected string $search_url  = '';
	protected array $listings_ids = array();

	protected static function tags_list( string $context = '', string $config_slug = '' ): array {
		$smart_tags = array_merge(
			array(
				'site_name'    => esc_html__( 'Site Name', 'motors-car-dealership-classified-listings-pro' ),
				'user_id'      => esc_html__( 'User ID', 'motors-car-dealership-classified-listings-pro' ),
				'user_login'   => esc_html__( 'User Login', 'motors-car-dealership-classified-listings-pro' ),
				'listings_ids' => esc_html__( 'Listings IDs', 'motors-car-dealership-classified-listings-pro' ),
				'search_data'  => esc_html__( 'Search Data', 'motors-car-dealership-classified-listings-pro' ),
				'search_url'   => esc_html__( 'Search URL', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		if ( 'template' !== $context ) {
			unset( $smart_tags['listings_ids'] );
			unset( $smart_tags['search_data'] );
			unset( $smart_tags['search_url'] );
		}

		return $smart_tags;
	}

	protected function smart_tag_listings_ids(): string {
		return implode( ', ', $this->listings_ids );
	}

	protected function smart_tag_search_data(): string {
		return $this->search_data;
	}

	protected function smart_tag_search_url(): string {
		return $this->search_url;
	}
}
