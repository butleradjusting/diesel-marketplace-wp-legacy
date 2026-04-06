<?php


namespace Motors_Elementor_Widgets\Widgets\Controls\StyleControls;

use Motors_Elementor_Widgets\Widgets\Controls\Control;

trait DividerControl {
	use Control;

	protected function stm_ew_add_divider( $id ) {
		$this->add_control(
			$id,
			array(
				'type' => \Elementor\Controls_Manager::DIVIDER,
			)
		);
	}
}
