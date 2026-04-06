<table class="header-default" width="100%" border="0" cellspacing="0" cellpadding="0" align="center">
	<tr>
		<td class="header" align="center" 
		bgcolor="<?php echo esc_attr( $header_bg_color ); ?>"
		background="<?php echo esc_url( $header_bg_image ); ?>" 
		style="background-image:url('<?php echo esc_url( $header_bg_image ); ?>');background-size:cover;background-position:center;background-repeat:no-repeat;">
			<!--[if gte mso 9]>
			<v:rect xmlns:v="urn:schemas-microsoft-com:vml" fill="true" stroke="false" style="width:600px;height:100%;">
				<v:fill type="frame" src="<?php echo esc_url( $header_bg_image ); ?>" color="<?php echo esc_attr( $header_bg_color ); ?>" />
				<v:textbox inset="0,0,0,0">
			<![endif]-->
			<table height="96" width="100%" border="0" cellspacing="0" cellpadding="0" align="center" style="max-width: 600px;">
				<tr>
					<td class="logo-wrap" align="center" valign="middle" style="padding:25px; font-family:<?php echo esc_attr( $font_family ); ?>; color:<?php echo esc_attr( $text_color ); ?>; font-size:18px; font-weight:bold;">
						<?php if ( $header_logo ) : ?>
						<img class="logo" height="45" src="<?php echo esc_url( $header_logo ); ?>" alt="<?php echo esc_attr( $heading ); ?>" />
						<?php endif ?>
					</td>
				</tr>
			</table>
			<!--[if gte mso 9]>
				</v:textbox>
				</v:rect>
			<![endif]-->
		</td>
	</tr>
</table>
<table class="header-default" width="100%" border="0" cellspacing="0" cellpadding="0" align="center" style="max-width: 460px;">
	<tr>
		<td class="text heading" align="center" valign="middle" style="padding:50px 15px 0; font-family:<?php echo esc_attr( $font_family ); ?>; color:<?php echo esc_attr( $text_color ); ?>; font-size:24px; font-weight:bold;line-height:1.6;">
			<?php echo esc_html( $heading ); ?>
		</td>
	</tr>
</table>
