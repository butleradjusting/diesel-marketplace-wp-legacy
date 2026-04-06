<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\SmartTags\System;

use MotorsVehiclesListing\Pro\Addons\EmailManager\SmartTags\ListingSmartTags;

class ReportReview extends ListingSmartTags {
	protected string $report_id      = '';
	protected string $review_content = '';

	protected static function tags_list( string $context = '', string $config_slug = '' ): array {
		$smart_tags = array(
			'report_id' => esc_html__( 'Report ID', 'motors-car-dealership-classified-listings-pro' ),
		);

		if ( 'template' === $context ) {
			$smart_tags['review_content'] = esc_html__( 'Review Content', 'motors-car-dealership-classified-listings-pro' );
		}

		return $smart_tags;
	}

	protected function smart_tag_report_id(): string {
		return $this->report_id;
	}

	protected function smart_tag_review_content(): string {
		return $this->review_content;
	}
}
