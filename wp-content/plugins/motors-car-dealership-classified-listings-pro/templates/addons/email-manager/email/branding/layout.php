<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" style="height:100%;<?php echo esc_attr( $preview_mode ? 'display:none;' : '' ); ?>">
<?php
//Duplicate Head Becouse GMail has a bug which remove first <head> tag
?>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title><?php echo esc_html( $subject ); ?></title>
	<style type="text/css">
	body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
	table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
	img { -ms-interpolation-mode: bicubic; }
	body { margin: 0; padding: 0; }
	</style>
</head>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title><?php echo esc_html( $subject ); ?></title>
	<style type="text/css">
	h1,h2,h3,h4,h5,h6,p,ul,ol { margin: 12px 0; }
	body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
	table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
	img { -ms-interpolation-mode: bicubic; }
	body { margin: 0; padding: 0; }
	</style>
</head>
<body class="<?php echo esc_attr( $header_style ); ?>" bgcolor="#EFF4FB" style="margin:0; padding:0; font-family:<?php echo esc_attr( $font_family ); ?>; height:100%">
<table height="100%" width="100%" border="0" cellspacing="0" cellpadding="0" align="center" style="padding:15px;max-width: 600px;"  data-branding="<?php echo esc_attr( $branding_enable ) ? 'on' : ''; ?>">
	<tr>
	<td align="center" valign="middle">
		<table width="100%" border="0" cellspacing="0" cellpadding="0" align="center" style="padding:0;max-width: 600px;">
		<tr>
			<td bgcolor="<?php echo esc_attr( $bg_color ); ?>" class="main" align="center" background="<?php echo esc_url( $bg_image ); ?>" 
				style="background-image:url('<?php echo esc_url( $bg_image ); ?>');">
			<!--[if gte mso 9]>
			<v:rect xmlns:v="urn:schemas-microsoft-com:vml" fill="true" stroke="false" style="width:600px;height:100%;">
				<v:fill type="frame" src="<?php echo esc_url( $bg_image ); ?>" color="<?php echo esc_attr( $bg_color ); ?>" />
				<v:textbox inset="0,0,0,0">
			<![endif]-->
			<?php
			if ( $preview_mode ) {
				$header_style = 'modern';
				do_action(
					'stm_listings_load_template',
					'addons/email-manager/email/branding/header/default',
					array(
						'header_logo'         => $header_logo,
						'heading'             => $heading,
						'font_family'         => $font_family,
						'text_color'          => $text_color,
						'header_bg_color'     => $header_bg_color,
						'header_bg_image'     => $header_bg_image,
						'header_border_color' => $header_border_color,
					)
				);
			}

			do_action(
				'stm_listings_load_template',
				'addons/email-manager/email/branding/header/' . $header_style,
				array(
					'header_logo'         => $header_logo,
					'heading'             => $heading,
					'font_family'         => $font_family,
					'text_color'          => $text_color,
					'header_bg_color'     => $header_bg_color,
					'header_bg_image'     => $header_bg_image,
					'header_border_color' => $header_border_color,
				)
			);
			do_action(
				'stm_listings_load_template',
				'addons/email-manager/email/branding/content',
				array(
					'content'     => $content,
					'font_family' => $font_family,
					'text_color'  => $text_color,
				)
			);
			?>
			<table width="100%" border="0" cellspacing="0" cellpadding="0" align="center" style="max-width: 430px;">
				<tr>
					<td height="1" bgcolor="<?php echo esc_attr( $bg_color ); ?>" style="line-height:1px; font-size:0;">&nbsp;</td>
				</tr>
			</table>
			<?php
			do_action(
				'stm_listings_load_template',
				'addons/email-manager/email/branding/footer',
				array(
					'footer_text' => $footer_text,
					'font_family' => $font_family,
					'text_color'  => $text_color,
				)
			);
			?>
			<!--[if gte mso 9]>
				</v:textbox>
			</v:rect>
			<![endif]-->
			</td>
		</tr>
		</table>
	</td>
</tr>
</table>
</body>
</html>
