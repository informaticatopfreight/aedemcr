<?php
/**
 * Páginas.
 *
 * Todas las páginas usan esta plantilla. Según la dirección (slug) se añaden extras:
 * - Páginas "madre" (AEDEMCR, Esclerosis múltiple, Servicios, Colabora): tarjetas con sus subpáginas.
 * - Contacto: datos, formulario y mapa (diseño propio; el texto antiguo de la página no se muestra).
 * - Socio, Voluntariado y Bolsa de empleo: su texto + el formulario correspondiente.
 * - Dona: su texto + botón de donativo (PayPal) e IBAN si se ha puesto en Personalizar.
 * - Subpáginas: al final, enlaces al resto de la sección.
 *
 * @package aedem
 */

get_header();

while ( have_posts() ) :
	the_post();

	$aedem_slug     = get_post_field( 'post_name' );
	$aedem_children = get_pages(
		array(
			'parent'      => get_the_ID(),
			'sort_column' => 'menu_order,post_title',
		)
	);
	$aedem_forms    = array(
		'socio'           => 'socio',
		'voluntariado'    => 'voluntariado',
		'bolsa-de-empleo' => 'empleo',
	);
	$aedem_is_legal = aedem_is_theme_legal_page() || in_array( $aedem_slug, array( 'aviso-legal', 'politica-privacidad', 'politica-de-cookies', 'politica-de-uso-de-redes-sociales' ), true );

	if ( 'contacto' === $aedem_slug ) :
		get_template_part( 'template-parts/page-hero', null, array( 'kicker' => __( 'Contacto', 'aedem' ), 'title' => __( 'Hablemos', 'aedem' ), 'lead' => __( 'Si te acaban de diagnosticar, si eres familiar o si quieres ayudar: escríbenos, llámanos o ven a vernos.', 'aedem' ) ) );
		?>
		<section class="section section--tight">
			<div class="container contact__grid">
				<div class="contact__info">
					<?php get_template_part( 'template-parts/contact-data' ); ?>
					<div class="contact__social" data-reveal>
						<p class="kicker"><?php esc_html_e( 'Síguenos', 'aedem' ); ?></p>
						<?php echo aedem_social_links(); // phpcs:ignore ?>
					</div>
				</div>
				<div class="contact__form" data-reveal>
					<?php echo aedem_form( 'contacto' ); // phpcs:ignore ?>
				</div>
			</div>
			<div class="container">
				<div class="map" data-reveal>
					<?php echo aedem_consent_placeholder( 'https://www.google.com/maps?q=' . rawurlencode( aedem_opt( 'maps_query' ) ) . '&output=embed', 'Google Maps', __( 'Mapa de la sede de AEDEMCR', 'aedem' ), 'maps' ); // phpcs:ignore ?>
				</div>
			</div>
		</section>
		<?php
		continue;
	endif;

	get_template_part( 'template-parts/page-hero', null, array( 'image' => ! $aedem_is_legal ) );

	$aedem_content = trim( get_the_content() );
	?>
	<article <?php post_class( 'page-body section section--tight' . ( $aedem_is_legal ? ' page-body--legal' : '' ) ); ?>>
		<?php if ( '' !== $aedem_content || aedem_is_theme_legal_page() ) : ?>
			<div class="container container--narrow prose" data-prose>
				<?php the_content(); ?>
				<?php wp_link_pages(); ?>
			</div>
		<?php endif; ?>

		<?php if ( 'dona' === $aedem_slug ) : ?>
			<div class="container container--narrow">
				<div class="donate" data-reveal>
					<div class="donate__icon"><?php echo aedem_icon( 'heart' ); // phpcs:ignore ?></div>
					<h2 class="donate__title"><?php esc_html_e( 'Ayuda con el corazón', 'aedem' ); ?></h2>
					<p><?php esc_html_e( 'Cada aportación se convierte en sesiones de fisioterapia, apoyo psicológico y actividades para las personas con esclerosis múltiple de nuestra provincia.', 'aedem' ); ?></p>
					<?php if ( aedem_opt( 'paypal' ) ) : ?>
						<a class="btn btn--accent" data-magnetic href="<?php echo esc_url( aedem_opt( 'paypal' ) ); ?>" target="_blank" rel="noopener"><span><?php esc_html_e( 'Donar con PayPal o tarjeta', 'aedem' ); ?></span><?php echo aedem_icon( 'arrow-up' ); // phpcs:ignore ?></a>
					<?php endif; ?>
					<?php if ( aedem_opt( 'iban' ) ) : ?>
						<p class="donate__iban"><span><?php esc_html_e( 'Transferencia', 'aedem' ); ?></span> <strong><?php echo esc_html( aedem_opt( 'iban' ) ); ?></strong> <button type="button" class="link-button" data-copy="<?php echo esc_attr( preg_replace( '/\s+/', '', aedem_opt( 'iban' ) ) ); ?>"><?php echo aedem_icon( 'copy' ); // phpcs:ignore ?> <?php esc_html_e( 'Copiar', 'aedem' ); ?></button></p>
					<?php endif; ?>
				</div>
			</div>
		<?php endif; ?>

		<?php if ( isset( $aedem_forms[ $aedem_slug ] ) ) : ?>
			<div class="container container--narrow">
				<div class="form-card" data-reveal>
					<h2 class="form-card__title"><?php echo esc_html( 'empleo' === $aedem_forms[ $aedem_slug ] ? __( 'Envíanos tu currículum', 'aedem' ) : ( 'socio' === $aedem_forms[ $aedem_slug ] ? __( 'Solicitud de alta', 'aedem' ) : __( 'Quiero ser voluntario/a', 'aedem' ) ) ); ?></h2>
					<?php echo aedem_form( $aedem_forms[ $aedem_slug ] ); // phpcs:ignore ?>
				</div>
			</div>
		<?php endif; ?>

		<?php if ( $aedem_children ) : ?>
			<div class="container">
				<div class="child-grid">
					<?php foreach ( $aedem_children as $aedem_n => $aedem_child ) : ?>
						<a class="child-card" href="<?php echo esc_url( get_permalink( $aedem_child ) ); ?>" data-reveal data-cursor="<?php esc_attr_e( 'Ver', 'aedem' ); ?>">
							<span class="child-card__num"><?php echo esc_html( sprintf( '%02d', $aedem_n + 1 ) ); ?></span>
							<span class="child-card__title"><?php echo esc_html( aedem_nice_title( $aedem_child->post_title ) ); ?></span>
							<?php $aedem_excerpt = wp_trim_words( wp_strip_all_tags( strip_shortcodes( $aedem_child->post_content ) ), 20 ); ?>
							<?php if ( $aedem_excerpt ) : ?>
								<span class="child-card__text"><?php echo esc_html( $aedem_excerpt ); ?></span>
							<?php endif; ?>
							<span class="child-card__arrow"><?php echo aedem_icon( 'arrow' ); // phpcs:ignore ?></span>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>

		<?php
		$aedem_parent = wp_get_post_parent_id( get_the_ID() );
		if ( $aedem_parent && ! $aedem_children ) :
			$aedem_siblings = get_pages( array( 'parent' => $aedem_parent, 'sort_column' => 'menu_order,post_title', 'exclude' => array( get_the_ID() ) ) );
			if ( $aedem_siblings ) :
				?>
				<nav class="container siblings" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: sección */ __( 'Más en %s', 'aedem' ), aedem_nice_title( get_the_title( $aedem_parent ) ) ) ); ?>">
					<p class="kicker"><?php echo esc_html( sprintf( /* translators: %s: sección */ __( 'Más en %s', 'aedem' ), aedem_nice_title( get_the_title( $aedem_parent ) ) ) ); ?></p>
					<ul class="siblings__list">
						<?php foreach ( $aedem_siblings as $aedem_sib ) : ?>
							<li data-reveal><a href="<?php echo esc_url( get_permalink( $aedem_sib ) ); ?>"><span><?php echo esc_html( aedem_nice_title( $aedem_sib->post_title ) ); ?></span><?php echo aedem_icon( 'arrow' ); // phpcs:ignore ?></a></li>
						<?php endforeach; ?>
					</ul>
				</nav>
				<?php
			endif;
		endif;
		?>
	</article>
	<?php
	if ( ! $aedem_is_legal ) {
		get_template_part( 'template-parts/cta-band' );
	}
endwhile;

get_footer();
