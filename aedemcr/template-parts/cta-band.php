<?php
/**
 * Banda final de las páginas interiores: invitación a colaborar.
 *
 * @package aedem
 */
?>
<section class="cta-band">
	<div class="container cta-band__inner">
		<p class="cta-band__title" data-split><?php echo aedem_em_last_word( __( '¿Caminamos juntos?', 'aedem' ) ); // phpcs:ignore ?></p>
		<div class="cta-band__actions" data-reveal>
			<a class="btn btn--accent" data-magnetic href="<?php echo esc_url( aedem_page_url( 'colabora/socio', '/#colabora' ) ); ?>"><span><?php esc_html_e( 'Hazte socio/a', 'aedem' ); ?></span><?php echo aedem_icon( 'arrow' ); // phpcs:ignore ?></a>
			<a class="btn btn--light" data-magnetic href="<?php echo esc_url( aedem_page_url( 'contacto', '/#contacto' ) ); ?>"><span><?php esc_html_e( 'Contacta', 'aedem' ); ?></span></a>
		</div>
	</div>
	<?php echo aedem_pulse_svg( 'cta-band__pulse' ); // phpcs:ignore ?>
</section>
