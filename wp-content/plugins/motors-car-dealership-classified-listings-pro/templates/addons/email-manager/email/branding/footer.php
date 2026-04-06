<?php
use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\Config;
?>
<table width="100%" border="0" cellspacing="0" cellpadding="0" align="center" style="max-width: 460px;">
	<tr>
		<td class="text footer" align="center" valign="middle" style="padding:26px 15px 0; font-family:<?php echo esc_attr( $font_family ); ?>; color:<?php echo esc_attr( $text_color ); ?>; font-size:14px; font-weight:normal; line-height:1.5;">
			<?php echo $footer_text;//phpcs:ignore ?>
		</td>
	</tr>
</table>
<table width="100%" border="0" cellspacing="0" cellpadding="0" align="center" style="max-width: 460px;">
	<tr>
		<td class="text caption" align="center" valign="middle" style="padding:22px 15px 40px; font-family:<?php echo esc_attr( $font_family ); ?>; color:<?php echo esc_attr( $text_color ); ?>; font-size:13px; font-weight:normal; line-height:1.5;">
			<?php echo esc_html( Config::value( 'sender_name' ) ); ?></span> © <?php echo esc_html( date( 'Y' ) ) . ' ' . esc_html__( 'All rights reserved.', 'stm_vehicles_listing' ); ?>
		</td>
	</tr>
</table>
