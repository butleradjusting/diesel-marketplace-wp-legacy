<?php


namespace Motors_Elementor_Widgets\Widgets\Controls\ContentControls;

use Elementor\Controls_Manager;
use Motors_Elementor_Widgets\Widgets\Controls\Control;

trait SelectControl {
	use Control;

	protected function stm_ew_add_select( $id, $config ) {

		$def_config = $this->stm_ew_get_preset_default_values();

		$config = array_merge( $def_config, $config );

		$this->add_control(
			$id,
			array(
				'type'        => Controls_Manager::SELECT,
				'label'       => $config['label'],
				'description' => $config['description'],
				'show_label'  => $config['show_label'],
				'label_block' => $config['label_block'],
				'separator'   => $config['separator'],
				'options'     => $config['options'],
				'default'     => $config['default'],
				'condition'   => $config['condition'],
				'selectors'   => $config['selectors'],
			)
		);
	}
}
