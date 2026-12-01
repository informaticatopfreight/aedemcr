<?php
/**
 * Cabecera de página interior.
 * Args: 'kicker', 'title', 'lead', 'image' (bool, usa la imagen destacada).
 *
 * @package aedem
 */

$aedem_title  = $args['title'] ?? get_the_title();
$aedem_kicker = $args['kicker'] ?? '';
$aedem_lead   = $args['lead'] ?? '';
$aedem_parent = is_page() ? wp_get_post_parent_id( get_the_ID() ) : 0;
if ( ! $aedem_kicker && $aedem_parent ) {
	$aedem_kicker = get_the_title( $aedem_parent );
}
$aedem_img = ! empty( $args['image'] ) && has_post_thumbnail() ? get_post_thumbnail_id() : 0;
?>
<header class="page-hero<?php echo $aedem_img ? ' page-hero--image' : ''; ?>">
	<?php echo aedem_pulse_svg( 'page-hero__pulse' ); // phpcs:ignore ?>
	<div class="container">
		<?php if ( $aedem_kicker ) : ?>
			<p class="kicker" data-hero-fade>
				<?php if ( $aedem_parent ) : ?>
					<a href="<?php echo esc_url( get_permalink( $aedem_parent ) ); ?>"><?php echo esc_html( aedem_nice_title( $aedem_kicker ) ); ?></a>
				<?php else : ?>
					<?php echo esc_html( aedem_nice_title( $aedem_kicker ) ); ?>
				<?php endif; ?>
			</p>
		<?php endif; ?>
		<h1 class="page-hero__title" data-hero-title><?php echo esc_html( aedem_nice_title( $aedem_title ) ); ?></h1>
		<?php if ( $aedem_lead ) : ?>
			<p class="page-hero__lead" data-hero-fade><?php echo esc_html( $aedem_lead ); ?></p>
		<?php endif; ?>
	</div>
	<?php if ( $aedem_img ) : ?>
		<div class="container">
			<figure class="page-hero__media" data-parallax-wrap>
				<?php echo wp_get_attachment_image( $aedem_img, 'aedem-wide', false, array( 'loading' => 'eager', 'data-parallax' => '' ) ); ?>
			</figure>
		</div>
	<?php endif; ?>
</header>
