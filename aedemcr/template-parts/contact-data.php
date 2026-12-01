<?php
/**
 * Datos de contacto (portada y página Contacto).
 *
 * @package aedem
 */

$aedem_maps = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( aedem_opt( 'maps_query' ) );
?>
<ul class="contact-data">
	<li data-reveal>
		<span class="contact-data__icon"><?php echo aedem_icon( 'pin' ); // phpcs:ignore ?></span>
		<span><strong><?php esc_html_e( 'Sede', 'aedem' ); ?></strong><?php echo nl2br( esc_html( aedem_opt( 'address' ) ) ); ?><br><a href="<?php echo esc_url( $aedem_maps ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Cómo llegar', 'aedem' ); ?> ↗</a></span>
	</li>
	<li data-reveal>
		<span class="contact-data__icon"><?php echo aedem_icon( 'phone' ); // phpcs:ignore ?></span>
		<span><strong><?php esc_html_e( 'Teléfono', 'aedem' ); ?></strong>
			<?php foreach ( array( 'phone1', 'phone2' ) as $aedem_ph ) : ?>
				<?php if ( aedem_opt( $aedem_ph ) ) : ?>
					<a href="<?php echo esc_attr( aedem_tel( aedem_opt( $aedem_ph ) ) ); ?>"><?php echo esc_html( aedem_opt( $aedem_ph ) ); ?></a><br>
				<?php endif; ?>
			<?php endforeach; ?>
		</span>
	</li>
	<li data-reveal>
		<span class="contact-data__icon"><?php echo aedem_icon( 'mail' ); // phpcs:ignore ?></span>
		<span><strong><?php esc_html_e( 'Email', 'aedem' ); ?></strong><a href="mailto:<?php echo esc_attr( antispambot( aedem_opt( 'email' ) ) ); ?>"><?php echo esc_html( antispambot( aedem_opt( 'email' ) ) ); ?></a></span>
	</li>
	<?php if ( aedem_opt( 'hours' ) ) : ?>
		<li data-reveal>
			<span class="contact-data__icon"><?php echo aedem_icon( 'clock' ); // phpcs:ignore ?></span>
			<span><strong><?php esc_html_e( 'Horario', 'aedem' ); ?></strong><?php echo esc_html( aedem_opt( 'hours' ) ); ?></span>
		</li>
	<?php endif; ?>
</ul>
