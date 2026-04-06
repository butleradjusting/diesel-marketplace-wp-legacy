<table width="100%" border="0" cellspacing="0" cellpadding="0" align="center" style="max-width: 460px;">
				<tr>
					<td align="center" valign="middle" style="padding:30px 15px 50px; font-family:<?php echo esc_attr( $font_family ); ?>; color:<?php echo esc_attr( $text_color ); ?>; font-size:16px; font-weight:normal; line-height:1.5;">
<!--[if mso]>
<v:roundrect xmlns:v="urn:schemas-microsoft-com:vml" 
	xmlns:w="urn:schemas-microsoft-com:office:word" 
	href="<?php echo esc_url( $button_url ); ?>" 
	style="height:50px;v-text-anchor:middle;width:200px;" 
	arcsize="10%" stroke="f" fillcolor="<?php echo esc_attr( $accent_color ); ?>">
	<w:anchorlock/>
	<center style="color:#ffffff;font-family:<?php echo esc_attr( $font_family ); ?>;font-size:16px;font-weight:bold;">
		<?php echo esc_html( $button_text ); ?>
	</center>
</v:roundrect>
<![endif]-->
<!--[if !mso]><!-- -->
<table class="button" bgcolor="<?php echo esc_attr( $accent_color ); ?>" width="200" border="0" cellspacing="0" cellpadding="0" role="presentation" style="width:200px; border-radius:5px; color:#fff; 
					font-family:<?php echo esc_attr( $font_family ); ?>; font-size:15px; font-weight:bold; 
					line-height:50px; text-align:center; text-decoration:none;">
	<tr>
		<td align="center" valign="middle" role="presentation">
		<a width="200" href="<?php echo esc_url( $button_url ); ?>" 
			style="padding:15px;text-decoration:none;color:#fff;font-family:<?php echo esc_attr( $font_family ); ?>; font-size:15px; font-weight:bold;">
				&nbsp;&nbsp;&nbsp;<?php echo esc_html( str_replace( ' ', '&nbsp;', $button_text ) ); ?>&nbsp;&nbsp;&nbsp;
			</a>
		</td>
	</tr>
</table>
<!--<![endif]-->
</td>
				</tr>
			</table>
