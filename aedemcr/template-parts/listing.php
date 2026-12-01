<?php
/**
 * Listado de Actualidad. Lo usan home.php, archive.php y search.php.
 * Args: 'title', 'intro'.
 *
 * @package aedem
 */

$aedem_title = $args['title'] ?? __( 'Actualidad', 'aedem' );
$aedem_intro = $args['intro'] ?? '';
$aedem_paged = max( 1, get_query_var( 'paged' ) );
$aedem_cats  = get_categories( array( 'hide_empty' => true, 'exclude' => array( (int) get_option( 'default_category' ) ) ) );
?>
<header class="page-hero page-hero--news">
	<?php echo aedem_pulse_svg( 'page-hero__pulse' ); // phpcs:ignore ?>
	<div class="container">
		<p class="kicker" data-hero-fade>AEDEMCR</p>
		<h1 class="page-hero__title" data-hero-title><?php echo esc_html( $aedem_title ); ?></h1>
		<?php if ( $aedem_intro ) : ?>
			<p class="page-hero__lead" data-hero-fade><?php echo wp_kses_post( $aedem_intro ); ?></p>
		<?php endif; ?>

		<?php if ( count( $aedem_cats ) > 1 && ! is_search() ) : ?>
			<nav class="filters" aria-label="<?php esc_attr_e( 'Categorías', 'aedem' ); ?>" data-hero-fade>
				<a class="filters__item<?php echo is_home() ? ' is-active' : ''; ?>" href="<?php echo esc_url( aedem_news_url() ); ?>"><?php esc_html_e( 'Todo', 'aedem' ); ?></a>
				<?php foreach ( $aedem_cats as $aedem_c ) : ?>
					<a class="filters__item<?php echo is_category( $aedem_c->term_id ) ? ' is-active' : ''; ?>" href="<?php echo esc_url( get_category_link( $aedem_c ) ); ?>"><?php echo esc_html( $aedem_c->name ); ?> <small><?php echo esc_html( $aedem_c->count ); ?></small></a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>
	</div>
</header>

<section class="section section--tight">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="news-grid" data-load-target>
				<?php
				$aedem_n = 0;
				while ( have_posts() ) :
					the_post();
					$aedem_featured = ( 0 === $aedem_n && 1 === $aedem_paged && ! is_search() );
					get_template_part(
						'template-parts/card',
						null,
						array(
							'class'   => $aedem_featured ? 'card--featured' : '',
							'size'    => $aedem_featured ? 'aedem-wide' : 'aedem-card',
							'excerpt' => $aedem_featured,
							'eager'   => $aedem_n < 2,
						)
					);
					$aedem_n++;
				endwhile;
				?>
			</div>

			<?php if ( get_next_posts_link() ) : ?>
				<div class="load-more">
					<a class="btn btn--accent" data-load-more href="<?php echo esc_url( next_posts( 0, false ) ); ?>"><span><?php esc_html_e( 'Ver más noticias', 'aedem' ); ?></span><?php echo aedem_icon( 'arrow-dn' ); // phpcs:ignore ?></a>
				</div>
			<?php endif; ?>

			<div class="pagination" data-pagination>
				<?php
				the_posts_pagination(
					array(
						'mid_size'  => 1,
						'prev_text' => aedem_icon( 'chevron-l' ) . '<span class="screen-reader-text">' . __( 'Anterior', 'aedem' ) . '</span>',
						'next_text' => '<span class="screen-reader-text">' . __( 'Siguiente', 'aedem' ) . '</span>' . aedem_icon( 'chevron-r' ),
					)
				);
				?>
			</div>
		<?php else : ?>
			<div class="empty">
				<?php echo aedem_mark( 'empty__mark' ); // phpcs:ignore ?>
				<p><?php echo is_search() ? esc_html__( 'No hemos encontrado nada con esa búsqueda.', 'aedem' ) : esc_html__( 'Todavía no hay nada publicado aquí.', 'aedem' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</section>
