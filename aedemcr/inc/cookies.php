<?php
/**
 * Aviso de cookies propio, sin plugins y conforme a la guía de la AEPD (2023):
 * - La web solo usa lo técnicamente necesario. No hay analítica ni publicidad.
 * - El contenido de terceros (vídeos de YouTube/Vimeo, mapas de Google, publicaciones de Facebook/Instagram)
 *   NO se carga hasta que la persona lo acepta. Hasta entonces se ve un recuadro con un botón para cargarlo.
 * - "Aceptar" y "Rechazar" están al mismo nivel, y la elección se puede cambiar en cualquier momento
 *   (enlace "Configurar cookies" del pie).
 * - La elección se guarda en el propio navegador (localStorage "aedem_consent"), durante 12 meses.
 *
 * @package aedem
 */

defined( 'ABSPATH' ) || exit;

/**
 * Proveedores externos que se bloquean hasta tener consentimiento.
 */
function aedem_external_providers() {
	return array(
		'youtube'   => array( 'YouTube', '#(youtube\.com|youtube-nocookie\.com|youtu\.be)#i' ),
		'vimeo'     => array( 'Vimeo', '#vimeo\.com#i' ),
		'maps'      => array( 'Google Maps', '#(google\.[a-z.]+/maps|maps\.google)#i' ),
		'facebook'  => array( 'Facebook', '#facebook\.com#i' ),
		'instagram' => array( 'Instagram', '#instagram\.com#i' ),
		'twitter'   => array( 'X (Twitter)', '#(twitter\.com|x\.com)/#i' ),
	);
}

/**
 * Cambia un <iframe> de terceros por un recuadro "Cargar contenido".
 */
function aedem_block_iframe( $html ) {
	return preg_replace_callback(
		'#<iframe\b([^>]*)\bsrc=(["\'])([^"\']+)\2([^>]*)>\s*</iframe>#i',
		function ( $m ) {
			$src = html_entity_decode( $m[3] );
			foreach ( aedem_external_providers() as $key => $p ) {
				if ( preg_match( $p[1], $src ) ) {
					if ( 'youtube' === $key ) {
						$src = preg_replace( '#//(www\.)?youtube\.com/#i', '//www.youtube-nocookie.com/', $src );
					}
					$title = preg_match( '#title=(["\'])([^"\']*)\1#i', $m[1] . $m[4], $t ) ? $t[2] : $p[0];
					return aedem_consent_placeholder( $src, $p[0], $title, $key );
				}
			}
			return $m[0];
		},
		(string) $html
	);
}
add_filter( 'the_content', 'aedem_block_iframe', 99 );
add_filter( 'embed_oembed_html', 'aedem_block_iframe', 99 );

/**
 * Recuadro de contenido bloqueado.
 */
function aedem_consent_placeholder( $src, $provider, $title = '', $key = '' ) {
	$icon = 'maps' === $key ? 'map' : ( in_array( $key, array( 'youtube', 'vimeo' ), true ) ? 'play' : 'link' );
	return sprintf(
		'<div class="consent-embed consent-embed--%5$s" data-consent-src="%1$s" data-consent-title="%3$s"><div class="consent-embed__inner">%4$s<p><strong>%2$s</strong></p><p class="consent-embed__text">%6$s</p><button type="button" class="btn btn--accent btn--sm" data-consent-load><span>%7$s</span></button><a href="%1$s" target="_blank" rel="noopener" class="consent-embed__link">%8$s</a></div></div>',
		esc_url( $src ),
		esc_html( sprintf( /* translators: %s: proveedor */ __( 'Contenido de %s', 'aedem' ), $provider ) ),
		esc_attr( $title ),
		aedem_icon( $icon ),
		esc_attr( $key ),
		esc_html( sprintf( /* translators: %s: proveedor */ __( 'Al cargarlo, %s puede usar cookies. Más información en la política de cookies.', 'aedem' ), $provider ) ),
		esc_html__( 'Aceptar y cargar', 'aedem' ),
		esc_html__( 'Abrir en una pestaña nueva', 'aedem' )
	);
}

/**
 * Panel de cookies (se muestra la primera vez; luego, desde "Configurar cookies").
 */
function aedem_cookie_panel() {
	$policy = aedem_page_url( 'politica-de-cookies', '' );
	?>
	<div class="cookies" data-cookies hidden role="dialog" aria-modal="false" aria-labelledby="cookies-title">
		<div class="cookies__icon"><?php echo aedem_icon( 'cookie' ); // phpcs:ignore ?></div>
		<div class="cookies__body">
			<p class="cookies__title" id="cookies-title"><?php esc_html_e( 'Tu privacidad, tu decisión', 'aedem' ); ?></p>
			<p><?php esc_html_e( 'Esta web no usa cookies de analítica ni de publicidad. Solo te pedimos permiso para mostrar contenido de otras plataformas (vídeos de YouTube, mapas de Google, publicaciones de redes sociales), que puede instalar sus propias cookies.', 'aedem' ); ?>
				<?php if ( $policy ) : ?>
					<a href="<?php echo esc_url( $policy ); ?>"><?php esc_html_e( 'Política de cookies', 'aedem' ); ?></a>
				<?php endif; ?>
			</p>
			<div class="cookies__prefs" data-cookies-prefs hidden>
				<label class="switch switch--locked"><input type="checkbox" checked disabled><span class="switch__ui" aria-hidden="true"></span><span><strong><?php esc_html_e( 'Necesarias', 'aedem' ); ?></strong> · <?php esc_html_e( 'para que la web funcione. Siempre activas.', 'aedem' ); ?></span></label>
				<label class="switch"><input type="checkbox" data-cookies-external><span class="switch__ui" aria-hidden="true"></span><span><strong><?php esc_html_e( 'Contenido externo', 'aedem' ); ?></strong> · <?php esc_html_e( 'YouTube, Vimeo, Google Maps, Facebook, Instagram y X.', 'aedem' ); ?></span></label>
			</div>
		</div>
		<div class="cookies__actions">
			<button type="button" class="btn btn--ghost btn--sm" data-cookies-reject><span><?php esc_html_e( 'Rechazar', 'aedem' ); ?></span></button>
			<button type="button" class="btn btn--ghost btn--sm" data-cookies-config><span><?php esc_html_e( 'Configurar', 'aedem' ); ?></span></button>
			<button type="button" class="btn btn--ghost btn--sm" data-cookies-save hidden><span><?php esc_html_e( 'Guardar selección', 'aedem' ); ?></span></button>
			<button type="button" class="btn btn--accent btn--sm" data-cookies-accept><span><?php esc_html_e( 'Aceptar', 'aedem' ); ?></span></button>
		</div>
	</div>
	<?php
}
add_action( 'wp_footer', 'aedem_cookie_panel', 5 );
