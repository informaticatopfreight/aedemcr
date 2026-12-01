<?php
/**
 * Noticia.
 *
 * @package aedem
 */

get_header();

while ( have_posts() ) :
	the_post();
	$aedem_url    = rawurlencode( get_permalink() );
	$aedem_title  = rawurlencode( get_the_title() );
	$aedem_cat    = aedem_primary_category();
	$aedem_photos = aedem_photo_count();
	?>
	<article <?php post_class( 'single' ); ?>>
		<header class="single__head">
			<?php echo aedem_pulse_svg( 'page-hero__pulse' ); // phpcs:ignore ?>
			<div class="container container--narrow">
				<a class="back" href="<?php echo esc_url( aedem_news_url() ); ?>" data-hero-fade><?php echo aedem_icon( 'chevron-l' ); // phpcs:ignore ?> <?php esc_html_e( 'Actualidad', 'aedem' ); ?></a>
				<div class="single__meta" data-hero-fade>
					<?php if ( $aedem_cat ) : ?>
						<a class="tag" href="<?php echo esc_url( get_category_link( $aedem_cat ) ); ?>"><?php echo esc_html( $aedem_cat->name ); ?></a>
					<?php endif; ?>
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( aedem_date( 'j \d\e F \d\e Y' ) ); ?></time>
					<?php if ( $aedem_photos > 1 ) : ?>
						<span class="single__photos"><?php echo aedem_icon( 'camera' ); // phpcs:ignore ?> <?php /* translators: %d: número de fotos */ printf( esc_html( _n( '%d foto', '%d fotos', $aedem_photos, 'aedem' ) ), (int) $aedem_photos ); ?></span>
					<?php endif; ?>
				</div>
				<h1 class="single__title" data-hero-title><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="single__lead" data-hero-fade><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</div>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="single__cover container" data-cover>
				<div class="single__cover-inner">
					<?php the_post_thumbnail( 'aedem-hero', array( 'data-lightbox-src' => get_the_post_thumbnail_url( null, 'full' ), 'loading' => 'eager' ) ); ?>
				</div>
			</figure>
		<?php endif; ?>

		<div class="container container--narrow">
			<div class="prose entry-content" data-lightbox-scope data-prose>
				<?php the_content(); ?>
				<?php wp_link_pages(); ?>
			</div>

			<div class="share" aria-label="<?php esc_attr_e( 'Compartir', 'aedem' ); ?>">
				<span class="share__label"><?php esc_html_e( 'Compartir', 'aedem' ); ?></span>
				<a class="share__btn" target="_blank" rel="noopener" href="https://wa.me/?text=<?php echo $aedem_title . '%20' . $aedem_url; // phpcs:ignore ?>" aria-label="WhatsApp"><?php echo aedem_icon( 'whatsapp' ); // phpcs:ignore ?></a>
				<a class="share__btn" target="_blank" rel="noopener" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $aedem_url; // phpcs:ignore ?>" aria-label="Facebook"><?php echo aedem_icon( 'facebook' ); // phpcs:ignore ?></a>
				<a class="share__btn" target="_blank" rel="noopener" href="https://twitter.com/intent/tweet?text=<?php echo $aedem_title; // phpcs:ignore ?>&url=<?php echo $aedem_url; // phpcs:ignore ?>" aria-label="X"><?php echo aedem_icon( 'x' ); // phpcs:ignore ?></a>
				<button class="share__btn" type="button" data-copy="<?php echo esc_url( get_permalink() ); ?>" aria-label="<?php esc_attr_e( 'Copiar enlace', 'aedem' ); ?>"><?php echo aedem_icon( 'link' ); // phpcs:ignore ?></button>
			</div>
		</div>

		<?php
		$aedem_prev = get_previous_post();
		$aedem_next = get_next_post();
		if ( $aedem_prev || $aedem_next ) :
			?>
			<nav class="post-nav container" aria-label="<?php esc_attr_e( 'Más noticias', 'aedem' ); ?>">
				<?php if ( $aedem_prev ) : ?>
					<a class="post-nav__link post-nav__link--prev" href="<?php echo esc_url( get_permalink( $aedem_prev ) ); ?>">
						<span class="post-nav__dir"><?php echo aedem_icon( 'chevron-l' ); // phpcs:ignore ?> <?php esc_html_e( 'Anterior', 'aedem' ); ?></span>
						<span class="post-nav__title"><?php echo esc_html( get_the_title( $aedem_prev ) ); ?></span>
					</a>
				<?php else : ?>
					<span></span>
				<?php endif; ?>
				<?php if ( $aedem_next ) : ?>
					<a class="post-nav__link post-nav__link--next" href="<?php echo esc_url( get_permalink( $aedem_next ) ); ?>">
						<span class="post-nav__dir"><?php esc_html_e( 'Siguiente', 'aedem' ); ?> <?php echo aedem_icon( 'chevron-r' ); // phpcs:ignore ?></span>
						<span class="post-nav__title"><?php echo esc_html( get_the_title( $aedem_next ) ); ?></span>
					</a>
				<?php endif; ?>
			</nav>
		<?php endif; ?>
	</article>

	<?php
	$aedem_related = new WP_Query(
		array(
			'posts_per_page'      => 3,
			'post__not_in'        => array( get_the_ID() ),
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
	if ( $aedem_related->have_posts() ) :
		?>
		<section class="section related">
			<div class="container">
				<div class="news__head">
					<h2 class="section-title section-title--sm" data-split><?php esc_html_e( 'Más actualidad', 'aedem' ); ?></h2>
					<a class="btn btn--ghost" data-magnetic href="<?php echo esc_url( aedem_news_url() ); ?>"><span><?php esc_html_e( 'Ver todas', 'aedem' ); ?></span><?php echo aedem_icon( 'arrow' ); // phpcs:ignore ?></a>
				</div>
				<div class="news-grid news-grid--3">
					<?php
					while ( $aedem_related->have_posts() ) :
						$aedem_related->the_post();
						get_template_part( 'template-parts/card' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
		<?php
	endif;
endwhile;

get_footer();
