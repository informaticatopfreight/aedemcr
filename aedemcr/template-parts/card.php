<?php
/**
 * Tarjeta de noticia.
 * Args: 'class' (string), 'size' (tamaño de imagen), 'eager' (bool).
 *
 * @package aedem
 */

$aedem_class  = $args['class'] ?? '';
$aedem_size   = $args['size'] ?? 'aedem-card';
$aedem_cat    = aedem_primary_category();
$aedem_photos = aedem_photo_count();
?>
<article <?php post_class( 'card ' . $aedem_class ); ?>>
	<a class="card__link" href="<?php the_permalink(); ?>" data-cursor="<?php esc_attr_e( 'Leer', 'aedem' ); ?>">
		<div class="card__media">
			<?php echo aedem_post_image_html( null, $aedem_size, ! empty( $args['eager'] ) ? array( 'loading' => 'eager' ) : array() ); // phpcs:ignore ?>
			<?php if ( $aedem_photos > 1 ) : ?>
				<span class="card__photos"><?php echo aedem_icon( 'camera' ); // phpcs:ignore ?> <?php echo esc_html( $aedem_photos ); ?></span>
			<?php endif; ?>
		</div>
		<div class="card__body">
			<p class="card__meta">
				<?php if ( $aedem_cat ) : ?>
					<span class="tag"><?php echo esc_html( $aedem_cat->name ); ?></span>
				<?php endif; ?>
				<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( aedem_date( 'j M Y' ) ); ?></time>
			</p>
			<h3 class="card__title"><?php the_title(); ?></h3>
			<?php if ( ! empty( $args['excerpt'] ) ) : ?>
				<p class="card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 26 ) ); ?></p>
			<?php endif; ?>
			<span class="card__more"><?php esc_html_e( 'Leer noticia', 'aedem' ); ?> <?php echo aedem_icon( 'arrow' ); // phpcs:ignore ?></span>
		</div>
	</a>
</article>
