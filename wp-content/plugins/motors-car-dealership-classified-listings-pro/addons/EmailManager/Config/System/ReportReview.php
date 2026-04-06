<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\Config\System;

use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\TemplateConfig;

class ReportReview extends TemplateConfig {
	public function name(): string {
		return esc_html__( 'Report Review', 'motors-car-dealership-classified-listings-pro' );
	}

	public function title(): string {
		return esc_html__( 'Report Review', 'motors-car-dealership-classified-listings-pro' );
	}

	public function description(): string {
		return esc_html__( 'Sent to the admin when a dealer review has been reported by a user for moderation.', 'motors-car-dealership-classified-listings-pro' );
	}

	public function subject(): string {
		return esc_html__( 'New Dealer Rating Report Submitted', 'motors-car-dealership-classified-listings-pro' );
	}

	public function heading(): string {
		return esc_html__( 'Report Review Completed', 'motors-car-dealership-classified-listings-pro' );
	}

	public function template(): string {
		$content  = '<p>' . esc_html__( 'Hi Admin,', 'motors-car-dealership-classified-listings-pro' ) . '</p>';
		$content .= '<p>' . esc_html__( 'A new dealer rating report has been submitted on your website. Please review the report and take appropriate action.', 'motors-car-dealership-classified-listings-pro' ) . '</p>';
		$content .= '<p>' . esc_html__( 'Review with ID: {{report_id}}', 'motors-car-dealership-classified-listings-pro' ) . '<br/>';
		$content .= esc_html__( 'Review content: {{review_content}}', 'motors-car-dealership-classified-listings-pro' ) . '</p>';
		$content .= '<p>' . esc_html__( 'Best regards,', 'motors-car-dealership-classified-listings-pro' ) . '<br><a href="{{site_url}}">{{site_name}}</a></p>';
		return $content;
	}
}
