<?php
/**
 * Página no encontrada.
 *
 * @package aedem
 */

get_header();
?>
<section class="notfound">
	<div class="container">
		<p class="notfound__code" data-hero-title>404</p>
		<?php echo aedem_pulse_svg( 'notfound__pulse' ); // phpcs:ignore ?>
		<h1 class="notfound__title" data-hero-fade><?php esc_html_e( 'Esta página se ha perdido por el camino.', 'aedem' ); ?></h1>
		<p data-hero-fade><?php esc_html_e( 'Puede que la dirección haya cambiado con la nueva web.', 'aedem' ); ?></p>
		<div class="notfound__actions" data-hero-fade>
			<a class="btn btn--accent" data-magnetic href="<?php echo esc_url( home_url( '/' ) ); ?>"><span><?php esc_html_e( 'Ir al inicio', 'aedem' ); ?></span><?php echo aedem_icon( 'arrow' ); // phpcs:ignore ?></a>
			<a class="btn btn--ghost" data-magnetic href="<?php echo esc_url( aedem_news_url() ); ?>"><span><?php esc_html_e( 'Ver la actualidad', 'aedem' ); ?></span></a>
		</div>
		<form role="search" method="get" class="notfound__search" action="<?php echo esc_url( home_url( '/' ) ); ?>" data-hero-fade>
			<label class="screen-reader-text" for="s404"><?php esc_html_e( 'Buscar', 'aedem' ); ?></label>
			<input id="s404" type="search" name="s" placeholder="<?php esc_attr_e( 'Buscar en la web…', 'aedem' ); ?>">
			<button type="submit" class="btn btn--sm btn--dark"><span><?php esc_html_e( 'Buscar', 'aedem' ); ?></span></button>
		</form>
	</div>
</section>
<?php
get_footer();
