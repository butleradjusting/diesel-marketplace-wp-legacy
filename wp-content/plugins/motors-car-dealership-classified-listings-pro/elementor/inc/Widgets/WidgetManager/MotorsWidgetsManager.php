<?php

namespace Motors_Elementor_Widgets\Widgets\WidgetManager;

use Motors_Elementor_Widgets\Widgets\HeroBanner;
use Motors_Elementor_Widgets\Widgets\HeroSlider;
use Motors_Elementor_Widgets\Widgets\ListingsMap;
use Motors_Elementor_Widgets\Widgets\PostsGrid;
use Motors_Elementor_Widgets\Widgets\PlayVideo;
use Motors_Elementor_Widgets\Widgets\SingleListing\Actions;
use Motors_Elementor_Widgets\Widgets\SingleListing\CarGuru;
use Motors_Elementor_Widgets\Widgets\SingleListing\CarMPG;
use Motors_Elementor_Widgets\Widgets\SingleListing\ContactInfo;
use Motors_Elementor_Widgets\Widgets\SingleListing\GalleryMosaic;
use Motors_Elementor_Widgets\Widgets\SingleListing\GalleryCarousel;
use Motors_Elementor_Widgets\Widgets\SingleListing\GalleryCarouselMini;
use Motors_Elementor_Widgets\Widgets\SingleListing\ListingData;
use Motors_Elementor_Widgets\Widgets\SingleListing\ListingMap;
use Motors_Elementor_Widgets\Widgets\SingleListing\ListingSellersNotes;
use Motors_Elementor_Widgets\Widgets\SingleListing\ListingSpecifications;
use Motors_Elementor_Widgets\Widgets\SingleListing\Price;
use Motors_Elementor_Widgets\Widgets\SingleListing\SearchResults;
use Motors_Elementor_Widgets\Widgets\SingleListing\TradeInButton;
use Motors_Elementor_Widgets\Widgets\SingleListing\Classified\UserDataAdvanced;
use Motors_Elementor_Widgets\Widgets\SingleListing\WhatsApp;
use Motors_Elementor_Widgets\Widgets\SingleListing\AttributeBoxes;
use Motors_Elementor_Widgets\Widgets\Info;
use Motors_Elementor_Widgets\Widgets\CarListingTabs;
use Motors_Elementor_Widgets\Widgets\LoanCalculator;
use Motors_Elementor_Widgets\Widgets\ContactTabs;
use Motors_Elementor_Widgets\Widgets\ListingsCarousel;
use Motors_Elementor_Widgets\Widgets\ListingsGrid;
use Motors_Elementor_Widgets\Widgets\ListingsList;
use Motors_Elementor_Widgets\Widgets\ListingsCategoriesMasonry;
use Motors_Elementor_Widgets\Widgets\ImageCarousel;
use Motors_Elementor_Widgets\Widgets\TestimonialsCarousel;
use Motors_Elementor_Widgets\Widgets\ArrowBanner;
use Motors_Elementor_Widgets\Widgets\SellYourCar;
use Motors_Elementor_Widgets\Widgets\HeaderFooter\MultipleCurrencies;
use Motors_Elementor_Widgets\Widgets\SingleListing\SellOnlineButton;

class MotorsWidgetsManager {

	private static $instance = array();

	protected function __construct() {
	}

	protected function __clone() {
	}

	public static function getInstance() {
		$cls = static::class;
		if ( ! isset( self::$instance[ $cls ] ) ) {
			self::$instance[ $cls ] = new static();
		}

		return self::$instance[ $cls ];
	}

	public function stm_ew_get_all_registered_widgets() {
		$widgets = array(
			HeroBanner::class,
			HeroSlider::class,
			LoanCalculator::class,
			CarListingTabs::class,
			ContactInfo::class,
			ListingsCarousel::class,
			ListingsGrid::class,
			ListingsList::class,
			ListingsCategoriesMasonry::class,
			ImageCarousel::class,
			TestimonialsCarousel::class,
			Actions::class,
			CarGuru::class,
			CarMPG::class,
			GalleryMosaic::class,
			GalleryCarousel::class,
			GalleryCarouselMini::class,
			ListingData::class,
			ListingSpecifications::class,
			Info::class,
			Price::class,
			SearchResults::class,
			ListingSellersNotes::class,
			ContactTabs::class,
			TradeInButton::class,
			WhatsApp::class,
			AttributeBoxes::class,
			ArrowBanner::class,
			PostsGrid::class,
			ListingMap::class,
			PlayVideo::class,
			SellYourCar::class,
			MultipleCurrencies::class,
			SellOnlineButton::class,
		);

		/* For classified */
		$widgets = array_merge(
			array(
				UserDataAdvanced::class,
				ListingsMap::class,
			),
			$widgets
		);

		return $widgets;
	}
}
