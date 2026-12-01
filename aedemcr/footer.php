<?php
/**
 * Pie.
 *
 * @package aedem
 */
?>
</main>

<footer class="site-footer">
	<div class="container">
		<div class="site-footer__top">
			<p class="site-footer__claim" data-split><?php esc_html_e( 'Nos movemos porque tú nos mueves.', 'aedem' ); ?></p>
			<a class="btn btn--accent" data-magnetic href="<?php echo esc_url( aedem_page_url( 'colabora/socio', '/#colabora' ) ); ?>"><span><?php esc_html_e( 'Hazte socio/a', 'aedem' ); ?></span><?php echo aedem_icon( 'arrow' ); // phpcs:ignore ?></a>
		</div>

		<div class="site-footer__grid">
			<div class="site-footer__logo">
				<?php echo aedem_full_logo( true ); // phpcs:ignore ?>
			</div>
			<div>
				<h2 class="site-footer__title"><?php esc_html_e( 'Sede', 'aedem' ); ?></h2>
				<p><?php echo nl2br( esc_html( aedem_opt( 'address' ) ) ); ?></p>
				<?php if ( aedem_opt( 'hours' ) ) : ?>
					<p class="site-footer__muted"><?php echo esc_html( aedem_opt( 'hours' ) ); ?></p>
				<?php endif; ?>
			</div>
			<div>
				<h2 class="site-footer__title"><?php esc_html_e( 'Contacto', 'aedem' ); ?></h2>
				<p>
					<?php foreach ( array( 'phone1', 'phone2' ) as $aedem_ph ) : ?>
						<?php if ( aedem_opt( $aedem_ph ) ) : ?>
							<a href="<?php echo esc_attr( aedem_tel( aedem_opt( $aedem_ph ) ) ); ?>"><?php echo esc_html( aedem_opt( $aedem_ph ) ); ?></a><br>
						<?php endif; ?>
					<?php endforeach; ?>
					<a href="mailto:<?php echo esc_attr( antispambot( aedem_opt( 'email' ) ) ); ?>"><?php echo esc_html( antispambot( aedem_opt( 'email' ) ) ); ?></a>
				</p>
			</div>
			<div>
				<h2 class="site-footer__title"><?php esc_html_e( 'Navegación', 'aedem' ); ?></h2>
				<?php
				if ( has_nav_menu( 'footer' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'footer',
							'container'      => false,
							'menu_class'     => 'footer-menu',
							'depth'          => 1,
						)
					);
				} else {
					echo '<ul class="footer-menu">';
					foreach ( aedem_menu_items() as $aedem_item ) {
						printf( '<li><a href="%s">%s</a></li>', esc_url( $aedem_item[1] ), esc_html( $aedem_item[0] ) );
					}
					echo '</ul>';
				}
				?>
			</div>
			<div>
				<h2 class="site-footer__title"><?php esc_html_e( 'Síguenos', 'aedem' ); ?></h2>
				<?php echo aedem_social_links(); // phpcs:ignore ?>
				<p class="site-footer__muted site-footer__aedem"><?php esc_html_e( 'Delegación provincial de AEDEM-COCEMFE', 'aedem' ); ?></p>
			</div>
		</div>

		<div class="site-footer__word" aria-hidden="true" data-footer-word><span>AEDEM</span><b>CR</b></div>

		<div class="site-footer__bottom">
			<span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> AEDEMCR · <?php esc_html_e( 'Asociación de Esclerosis Múltiple de Ciudad Real', 'aedem' ); ?></span>
			<nav class="legal" aria-label="<?php esc_attr_e( 'Información legal', 'aedem' ); ?>">
				<?php
				$aedem_legal_links = array(
					'aviso-legal'                       => __( 'Aviso legal', 'aedem' ),
					'politica-privacidad'               => __( 'Privacidad', 'aedem' ),
					'politica-de-cookies'               => __( 'Cookies', 'aedem' ),
					'politica-de-uso-de-redes-sociales' => __( 'Redes sociales', 'aedem' ),
				);
				foreach ( $aedem_legal_links as $aedem_slug => $aedem_label ) {
					$aedem_pg = get_page_by_path( $aedem_slug );
					if ( $aedem_pg ) {
						printf( '<a href="%s">%s</a>', esc_url( get_permalink( $aedem_pg ) ), esc_html( $aedem_label ) );
					}
				}
				?>
				<button type="button" class="link-button" data-cookies-open><?php esc_html_e( 'Configurar cookies', 'aedem' ); ?></button>
			</nav>
			<a href="#contenido" class="to-top" data-to-top><?php esc_html_e( 'Arriba', 'aedem' ); ?> <?php echo aedem_icon( 'arrow-up' ); // phpcs:ignore ?></a>
		</div>
	</div>
</footer>

<div class="cursor" aria-hidden="true"><span class="cursor__label"></span></div>
<?php wp_footer(); ?>
</body>
</html>
