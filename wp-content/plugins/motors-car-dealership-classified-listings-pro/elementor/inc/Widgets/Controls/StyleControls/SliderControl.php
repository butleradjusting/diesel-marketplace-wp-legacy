<?php

namespace Motors_Elementor_Widgets\Widgets\Controls\StyleControls;

use Elementor\Controls_Manager;
use Motors_Elementor_Widgets\Widgets\Controls\Control;

trait SliderControl {
	use Control;

	protected function stm_ew_add_slider( $id, $config ) {

		$def_config                = $this->stm_ew_get_preset_default_values();
		$def_config['default']     = array();
		$def_config['label_block'] = true;

		$config = array_merge( $def_config, $config );

		$this->add_responsive_control(
			$id,
			array(
				'label'       => $config['label'],
				'type'        => Controls_Manager::SLIDER,
				'description' => $config['description'],
				'show_label'  => $config['show_label'],
				'label_block' => $config['label_block'],
				'separator'   => $config['separator'],
				'size_units'  => $config['size_units'],
				'range'       => $config['range'],
				'default'     => $config['default'],
				'selectors'   => $config['selectors'],
				'condition'   => $config['condition'],
				'conditions'   => $config['conditions'],
			)
		);
	}

	protected function stm_ew_add_responsive_slider( $id, $config ) {

		$def_config                = $this->stm_ew_get_preset_default_values();
		$def_config['default']     = array();
		$def_config['label_block'] = true;

		$config = array_merge( $def_config, $config );

		$this->add_responsive_control(
			$id,
			array(
				'label'          => $config['label'],
				'type'           => Controls_Manager::SLIDER,
				'description'    => $config['description'],
				'show_label'     => $config['show_label'],
				'label_block'    => $config['label_block'],
				'separator'      => $config['separator'],
				'size_units'     => $config['size_units'],
				'range'          => $config['range'],
				'default'        => $config['default'],
				'tablet_default' => $config['tablet_default'],
				'mobile_default' => $config['mobile_default'],
				'condition'      => $config['condition'],
				'selectors'      => $config['selectors'],
				'devices'        => $config['devices'],
			)
		);

	}
}
