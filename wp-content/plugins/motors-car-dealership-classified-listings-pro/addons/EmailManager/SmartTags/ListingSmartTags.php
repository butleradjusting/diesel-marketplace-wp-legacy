<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\SmartTags;

use MotorsVehiclesListing\Libs\Traits\ArgsSetter;
use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\ConfigGroup;
use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\TemplateConfig;

class ListingSmartTags extends SmartTags {
	use ArgsSetter;

	/** @var int */
	protected int $listing_id = 0;

	public static function list( string $context = '', string $config_slug = '' ): array {
		$smart_tags = array_merge(
			parent::list( $context, $config_slug ),
			array(
				'listing_id'     => esc_html__( 'Listing ID', 'stm_vehicles_listing' ),
				'listing_title'  => esc_html__( 'Listing Title', 'stm_vehicles_listing' ),
				'listing_status' => esc_html__( 'Listing Status', 'stm_vehicles_listing' ),
			)
		);

		if ( 'template' === $context ) {
			$smart_tags['listing_url']         = esc_html__( 'Listing URL', 'stm_vehicles_listing' );
			$smart_tags['revision_link']       = esc_html__( 'Revision Link', 'stm_vehicles_listing' );
			$smart_tags['share_listing_links'] = esc_html__( 'Share Listing Links', 'stm_vehicles_listing' );
			$smart_tags['edit_listing_url']    = esc_html__( 'Edit Listing URL', 'stm_vehicles_listing' );
		}

		return $smart_tags;
	}

	protected function smart_tag_share_listing_links(): string {
		$encoded_url   = $this->smart_tag_listing_url();
		$encoded_title = $this->smart_tag_listing_title();
		$encoded_desc  = $this->smart_tag_listing_title();

		$links = array(
			'Telegram'  => "https://t.me/share/url?url={$encoded_url}&text={$encoded_title}",
			'WhatsApp'  => "https://api.whatsapp.com/send?text={$encoded_title}%20{$encoded_url}",
			'Facebook'  => "https://www.facebook.com/sharer/sharer.php?u={$encoded_url}",
			'X.COM'     => "https://x.com/intent/post?text={$encoded_title}&url={$encoded_url}",
			'Linkedin'  => "https://www.linkedin.com/sharing/share-offsite/?url={$encoded_url}",
			'VK'        => "https://vk.com/share.php?url={$encoded_url}&title={$encoded_title}&comment={$encoded_desc}",
			'Reddit'    => "https://www.reddit.com/submit?url={$encoded_url}&title={$encoded_title}",
			'Pinterest' => "https://pinterest.com/pin/create/button/?url={$encoded_url}&description={$encoded_desc}",
			'E-Mail'    => "mailto:?subject={$encoded_title}&body={$encoded_desc}%20{$encoded_url}",
			'Instagram' => "https://www.instagram.com/share?url={$encoded_url}",
		);

		$content = array();
		foreach ( $links as $key => $link ) {
			$content[] = '<a href="' . $link . '">' . $key . '</a>';
		}
		return implode( ', ', $content );
	}

	protected function smart_tag_edit_listing_url(): string {
		return apply_filters( 'stm_get_add_page_url', 'edit', $this->listing_id );
	}

	protected function smart_tag_listing_id(): string {
		return (string) $this->listing_id;
	}

	protected function smart_tag_listing_title(): string {
		return $this->listing_id ? get_the_title( $this->listing_id ) : '';
	}

	protected function smart_tag_user_id(): string {
		if ( ! $this->user_id ) {
			$this->user_id = absint( get_post_meta( $this->listing_id, 'stm_car_user', true ) );
		}

		if ( ! $this->user_id ) {
			$this->user_id = absint( get_post_field( 'post_author', $this->listing_id ) );
		}

		return (string) $this->user_id;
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
