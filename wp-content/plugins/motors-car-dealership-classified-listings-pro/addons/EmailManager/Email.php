<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager;

use MotorsVehiclesListing\Libs\Traits\ArgsSetter;
use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\Config;
use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\TemplateConfig;
use MotorsVehiclesListing\Libs\Traits\ProtectedHooks;

class Email {
	use ArgsSetter;
	use ProtectedHooks;

	protected array $headers         = array();
	protected array $files           = array();
	protected array $attachment_ids  = array();
	protected string $to             = '';
	protected array $smart_tags_args = array();
	protected bool $test_mode        = false;
	protected bool $preview_mode     = false;

	protected $template_config = null;

	public function __construct( array $args = array() ) {
		$this->set_args( $args );
		$this->to      = $this->to ? $this->to : wp_get_current_user()->user_email;
		$this->headers = array(
			'From: ' . Config::value( 'sender_name' ) . ' <' . Config::value( 'sender_email' ) . '>',
			'Content-Type: text/html; charset=UTF-8',
		);
	}

	protected function set_config( string $config_name ): void {
		$this->template_config = Config::instance_of( $config_name );
	}

	public function send(): void {
		if ( null === $this->template_config ) {
			return;
		}

		$enabled = $this->template_config->get_value( $this->template_config->get_snake_case_class_name() . '_enabled' );

		if ( 'on' === $enabled || $this->test_mode ) {
			$html    = $this->get_html();
			$subject = $this->template_config->get_value( $this->template_config->get_snake_case_class_name() . '_subject', $this->smart_tags_args() );

			if ( $this->test_mode ) {
				$subject = esc_html__( '[Test Email]', 'motors-car-dealership-classified-listings-pro' ) . ' ' . $subject;
			}

			$this->add_filter( 'wp_mail_content_type' );

			if ( ! empty( $this->files ) ) {
				wp_mail( $this->to, $subject, $html, $this->headers, $this->files );
			} else {
				wp_mail( $this->to, $subject, $html, $this->headers );
			}

			$this->remove_filter( 'wp_mail_content_type' );

			// Delete temporary attachments after email is sent
			// This is for forms like test_drive, offer_price, etc. that don't need files in media library
			if ( ! empty( $this->attachment_ids ) && is_array( $this->attachment_ids ) ) {
				foreach ( $this->attachment_ids as $attachment_id ) {
					if ( ! empty( $attachment_id ) && is_numeric( $attachment_id ) ) {
						wp_delete_attachment( $attachment_id, true );
					}
				}
			}
		}
	}

	protected function wp_mail_content_type(): string {
		return 'text/html';
	}

	public function get_html(): string {
		$paths = array();

		if ( $this->preview_mode ) {
			$paths[] = 'addons/email-manager/email/branding/layout';
			$paths[] = 'addons/email-manager/email/default';
		} else {
			if ( mvl_is_addon_enabled( false, 'email_manager' ) && 'on' === Config::value( 'branding_enable' ) ) {
				$paths[] = 'addons/email-manager/email/branding/layout';
			} else {
				$paths[] = 'addons/email-manager/email/default';
			}
		}

		ob_start();

		foreach ( $paths as $path ) {
			do_action(
				'stm_listings_load_template',
				$path,
				array(
					'font_family'         => Config::value( 'font_family' )['label'],
					'bg_image'            => Config::value( 'bg_image' )['url'],
					'header_logo'         => Config::value( 'header_logo' )['url'],
					'header_bg_image'     => Config::value( 'header_bg_image' )['url'],
					'text_color'          => Config::value( 'text_color' ),
					'bg_color'            => Config::value( 'bg_color' ),
					'header_bg_color'     => Config::value( 'header_bg_color' ),
					'accent_color'        => Config::value( 'accent_color' ),
					'header_bg_color'     => Config::value( 'header_bg_color' ),
					'sender_name'         => Config::value( 'sender_name' ),
					'footer_text'         => Config::value( 'footer_text', $this->smart_tags_args() ),
					'header_style'        => Config::value( 'header_style' ),
					'header_border_color' => Config::value( 'header_border_color' ),
					'branding_enable'     => 'on' === Config::value( 'branding_enable' ) && mvl_is_addon_enabled( false, 'email_manager' ),
					'preview_mode'        => $this->preview_mode,
					'config'              => $this->template_config,
					'content'             => $this->template_config->get_value( $this->template_config->get_snake_case_class_name() . '_template', array_merge( $this->smart_tags_args(), array( 'context' => 'template' ) ) ),
					'heading'             => $this->template_config->get_value( $this->template_config->get_snake_case_class_name() . '_heading', array_merge( $this->smart_tags_args(), array( 'context' => 'heading' ) ) ),
					'subject'             => $this->template_config->get_value( $this->template_config->get_snake_case_class_name() . '_subject', array_merge( $this->smart_tags_args(), array( 'context' => 'subject' ) ) ),
				),
			);
		}

		return ob_get_clean();
	}

	public function get_subject(): string {
		return $this->template_config->get_value( 'subject', $this->smart_tags_args() );
	}

	protected function smart_tags_args(): array {
		return $this->smart_tags_args;
	}
}
