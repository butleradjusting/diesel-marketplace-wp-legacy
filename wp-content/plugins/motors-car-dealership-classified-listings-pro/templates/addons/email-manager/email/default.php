<?php if ( $preview_mode ) : ?>
<div class="email-default" data-branding="<?php echo esc_attr( $branding_enable ) ? 'on' : ''; ?>" style="padding: 15px">
	<div style="padding: 30px">
<?php endif; ?>
		<table width="100%" border="0" cellspacing="0" cellpadding="0" style="max-width: 100%;">
			<tr>
				<td valign="middle">
					<?php echo esc_html( $heading ); ?>
				</td>
			</tr>
		</table>
		<table width="100%" border="0" cellspacing="0" cellpadding="0" style="max-width: 100%;">
			<tr>
				<td valign="middle">
					<?php echo $content;//phpcs:ignore ?>
				</td>
			</tr>
		</table>
<?php if ( $preview_mode ) : ?>
	</div>
</div>
<?php endif; ?>
