<div class="stm-car_dealer-buttons heading-font">
	<a href="#trade-in" data-toggle="modal" data-target="#trade-in">
		<span class="label"><?php echo esc_html( $tif_btn_label ); ?></span>
		<?php echo wp_kses( apply_filters( 'stm_dynamic_icon_output', $tif_btn_icon ), apply_filters( 'stm_ew_kses_svg', array() ) ); ?>
	</a>
</div>
