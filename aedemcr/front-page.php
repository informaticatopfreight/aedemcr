<?php
/**
 * Portada.
 *
 * @package aedem
 */

get_header();

$aedem_news = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => 8,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
?>

<section class="hero" id="inicio" data-hero>
	<canvas class="hero__canvas" data-neurons aria-hidden="true"></canvas>
	<div class="hero__glow" aria-hidden="true"></div>
	<div class="hero__tri" aria-hidden="true" data-hero-tri><?php echo aedem_mark( 'hero__tri-svg' ); // phpcs:ignore ?></div>

	<div class="container hero__inner">
		<p class="eyebrow hero__eyebrow" data-hero-fade><span class="dot" aria-hidden="true"></span><?php echo esc_html( aedem_opt( 'hero_eyebrow' ) ); ?></p>
		<h1 class="hero__title" data-hero-title><?php echo aedem_em_last_word( aedem_opt( 'hero_title' ) ); // phpcs:ignore ?></h1>

		<div class="hero__bottom">
			<p class="hero__text" data-hero-fade><?php echo esc_html( aedem_opt( 'hero_text' ) ); ?></p>
			<div class="hero__actions" data-hero-fade>
				<?php if ( aedem_opt( 'hero_btn1' ) ) : ?>
					<a class="btn btn--accent" data-magnetic href="<?php echo esc_url( aedem_link( aedem_opt( 'hero_btn1_url' ) ) ); ?>"><span><?php echo esc_html( aedem_opt( 'hero_btn1' ) ); ?></span><?php echo aedem_icon( 'arrow' ); // phpcs:ignore ?></a>
				<?php endif; ?>
				<?php if ( aedem_opt( 'hero_btn2' ) ) : ?>
					<a class="btn btn--ghost" data-magnetic href="<?php echo esc_url( aedem_link( aedem_opt( 'hero_btn2_url' ) ) ); ?>"><span><?php echo esc_html( aedem_opt( 'hero_btn2' ) ); ?></span></a>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<div class="hero__badge" data-badge aria-hidden="true">
		<svg viewBox="0 0 200 200">
			<defs><path id="badge-circle" d="M100,100 m-78,0 a78,78 0 1,1 156,0 a78,78 0 1,1 -156,0"/></defs>
			<text><textPath href="#badge-circle"><?php echo esc_html( mb_strtoupper( aedem_opt( 'hero_badge' ) ) ); ?> · <?php echo esc_html( mb_strtoupper( aedem_opt( 'hero_badge' ) ) ); ?> ·</textPath></text>
		</svg>
		<span class="hero__badge-core"><?php echo aedem_icon( 'heart' ); // phpcs:ignore ?></span>
	</div>

	<a class="hero__scroll" href="#quienes-somos" data-hero-fade>
		<span><?php esc_html_e( 'Descubre', 'aedem' ); ?></span>
		<span class="hero__scroll-line" aria-hidden="true"></span>
	</a>
</section>

<div class="marquee" data-marquee aria-hidden="true">
	<div class="marquee__track">
		<?php for ( $aedem_i = 0; $aedem_i < 2; $aedem_i++ ) : ?>
			<div class="marquee__group">
				<?php foreach ( aedem_list( aedem_opt( 'marquee' ) ) as $aedem_word ) : ?>
					<span class="marquee__item"><?php echo esc_html( $aedem_word ); ?></span>
					<?php echo aedem_mark( 'marquee__sep' ); // phpcs:ignore ?>
				<?php endforeach; ?>
			</div>
		<?php endfor; ?>
	</div>
</div>

<section class="about section" id="quienes-somos">
	<div class="container">
		<div class="about__grid">
			<div class="about__copy">
				<p class="kicker" data-reveal><?php echo esc_html( aedem_opt( 'about_kicker' ) ); ?></p>
				<p class="about__text" data-highlight><?php echo esc_html( aedem_opt( 'about_text' ) ); ?></p>
				<a class="link-arrow" href="<?php echo esc_url( aedem_page_url( 'aedemcr/aedemcr-aedem-ciudad-real', '/' ) ); ?>" data-reveal><?php esc_html_e( 'Conoce la asociación', 'aedem' ); ?> <?php echo aedem_icon( 'arrow' ); // phpcs:ignore ?></a>
			</div>
			<div class="about__photos" aria-hidden="true">
				<?php foreach ( array( 1 => 0.12, 2 => -0.18, 3 => 0.3 ) as $aedem_i => $aedem_speed ) : ?>
					<?php if ( aedem_opt( "about_img{$aedem_i}" ) ) : ?>
						<figure class="about__photo about__photo--<?php echo esc_attr( $aedem_i ); ?>" data-speed="<?php echo esc_attr( $aedem_speed ); ?>"><img src="<?php echo esc_url( aedem_opt( "about_img{$aedem_i}" ) ); ?>" alt="" loading="lazy"></figure>
					<?php endif; ?>
				<?php endforeach; ?>
				<?php echo aedem_mark( 'about__tri' ); // phpcs:ignore ?>
			</div>
		</div>

		<dl class="stats">
			<?php for ( $aedem_i = 1; $aedem_i <= 3; $aedem_i++ ) : ?>
				<?php if ( aedem_opt( "stat{$aedem_i}_num" ) ) : ?>
					<div class="stat" data-reveal>
						<dt class="stat__num"><span data-count="<?php echo esc_attr( preg_replace( '/\D/', '', aedem_opt( "stat{$aedem_i}_num" ) ) ); ?>"><?php $aedem_n = (int) preg_replace( '/\D/', '', aedem_opt( "stat{$aedem_i}_num" ) ); echo esc_html( $aedem_n < 10000 ? (string) $aedem_n : number_format_i18n( $aedem_n ) ); ?></span><small><?php echo esc_html( aedem_opt( "stat{$aedem_i}_suffix" ) ); ?></small></dt>
						<dd class="stat__label"><?php echo esc_html( aedem_opt( "stat{$aedem_i}_label" ) ); ?></dd>
					</div>
				<?php endif; ?>
			<?php endfor; ?>
		</dl>
	</div>
</section>

<section class="em section section--dark" id="esclerosis-multiple" data-em>
	<div class="container em__grid">
		<div class="em__intro">
			<p class="kicker kicker--light" data-reveal><?php esc_html_e( 'Esclerosis múltiple', 'aedem' ); ?></p>
			<h2 class="section-title" data-split><?php esc_html_e( 'Entenderla es el primer paso.', 'aedem' ); ?></h2>
			<div class="nerve" aria-hidden="true">
				<svg viewBox="0 0 400 120" class="nerve__svg">
					<path class="nerve__axon" d="M10 60 C 80 20, 140 100, 200 60 S 320 20, 390 60"/>
					<path class="nerve__myelin" data-myelin d="M10 60 C 80 20, 140 100, 200 60 S 320 20, 390 60"/>
					<circle class="nerve__signal" r="7" cx="10" cy="60" data-signal/>
				</svg>
				<p class="nerve__caption"><span data-nerve-label><?php esc_html_e( 'La mielina protege los nervios y permite que el impulso viaje.', 'aedem' ); ?></span></p>
			</div>
		</div>

		<ol class="em__list">
			<?php foreach ( aedem_em_topics() as $aedem_n => $aedem_topic ) : ?>
				<li class="em__item" data-reveal>
					<a href="<?php echo esc_url( aedem_page_url( 'em/' . $aedem_topic[0], '/' ) ); ?>" data-cursor="<?php esc_attr_e( 'Ver', 'aedem' ); ?>">
						<span class="em__num"><?php echo esc_html( sprintf( '%02d', $aedem_n + 1 ) ); ?></span>
						<span class="em__title"><?php echo esc_html( $aedem_topic[1] ); ?></span>
						<span class="em__text"><?php echo esc_html( $aedem_topic[2] ); ?></span>
						<span class="em__arrow"><?php echo aedem_icon( 'arrow' ); // phpcs:ignore ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

<section class="services section" id="servicios">
	<div class="container">
		<div class="section-head">
			<p class="kicker" data-reveal><?php esc_html_e( 'Servicios', 'aedem' ); ?></p>
			<h2 class="section-title" data-split><?php echo aedem_em_last_word( __( 'Cómo te ayudamos cada día', 'aedem' ) ); // phpcs:ignore ?></h2>
		</div>
		<div class="stack" data-stack>
			<?php foreach ( aedem_services() as $aedem_n => $aedem_s ) : ?>
				<a class="stack__card stack__card--<?php echo esc_attr( $aedem_n + 1 ); ?>" href="<?php echo esc_url( aedem_page_url( 'servicios/' . $aedem_s['slug'], '/servicios/' ) ); ?>" data-cursor="<?php esc_attr_e( 'Ver', 'aedem' ); ?>">
					<span class="stack__num"><?php echo esc_html( sprintf( '%02d', $aedem_n + 1 ) ); ?></span>
					<span class="stack__icon"><?php echo aedem_icon( $aedem_s['icon'] ); // phpcs:ignore ?></span>
					<span class="stack__title"><?php echo esc_html( $aedem_s['title'] ); ?></span>
					<span class="stack__text"><?php echo esc_html( $aedem_s['text'] ); ?></span>
					<span class="stack__tags">
						<?php foreach ( $aedem_s['tags'] as $aedem_tag ) : ?>
							<span class="tag tag--line"><?php echo esc_html( $aedem_tag ); ?></span>
						<?php endforeach; ?>
					</span>
					<span class="stack__more"><?php esc_html_e( 'Más información', 'aedem' ); ?> <?php echo aedem_icon( 'arrow' ); // phpcs:ignore ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php if ( $aedem_news->have_posts() ) : ?>
	<section class="news section" id="actualidad" data-hscroll>
		<div class="container news__head">
			<div>
				<p class="kicker" data-reveal><?php esc_html_e( 'Actualidad', 'aedem' ); ?></p>
				<h2 class="section-title" data-split><?php echo aedem_em_last_word( __( 'Lo que está pasando', 'aedem' ) ); // phpcs:ignore ?></h2>
			</div>
			<a class="btn btn--ghost" data-magnetic href="<?php echo esc_url( aedem_news_url() ); ?>"><span><?php esc_html_e( 'Todas las noticias', 'aedem' ); ?></span><?php echo aedem_icon( 'arrow' ); // phpcs:ignore ?></a>
		</div>
		<div class="news__viewport" data-hscroll-viewport>
			<div class="news__track" data-hscroll-track>
				<?php
				while ( $aedem_news->have_posts() ) :
					$aedem_news->the_post();
					get_template_part( 'template-parts/card', null, array( 'class' => 'card--slide' ) );
				endwhile;
				wp_reset_postdata();
				?>
				<a class="news__all" href="<?php echo esc_url( aedem_news_url() ); ?>" data-cursor="<?php esc_attr_e( 'Ver', 'aedem' ); ?>">
					<span><?php esc_html_e( 'Ver todas', 'aedem' ); ?></span>
					<?php echo aedem_icon( 'arrow' ); // phpcs:ignore ?>
				</a>
			</div>
		</div>
		<div class="container news__progress" aria-hidden="true"><span data-hscroll-bar></span></div>
	</section>
<?php endif; ?>

<section class="collab section" id="colabora">
	<div class="container">
		<div class="section-head">
			<p class="kicker" data-reveal><?php esc_html_e( 'Colabora', 'aedem' ); ?></p>
			<h2 class="section-title" data-split><?php echo aedem_em_last_word( aedem_opt( 'cta_title' ) ); // phpcs:ignore ?></h2>
		</div>
		<ul class="collab__list" data-follow-list>
			<?php foreach ( aedem_collaborate() as $aedem_n => $aedem_c ) : ?>
				<li class="collab__item" data-reveal>
					<a href="<?php echo esc_url( aedem_page_url( 'colabora/' . $aedem_c[0], '/colabora/' ) ); ?>" data-follow="<?php echo esc_attr( $aedem_n ); ?>">
						<span class="collab__title"><?php echo esc_html( $aedem_c[1] ); ?></span>
						<span class="collab__text"><?php echo esc_html( $aedem_c[2] ); ?></span>
						<span class="collab__arrow"><?php echo aedem_icon( 'arrow-up' ); // phpcs:ignore ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
		<div class="collab__float" aria-hidden="true" data-follow-float>
			<?php foreach ( aedem_collaborate() as $aedem_n => $aedem_c ) : ?>
				<span class="collab__bubble collab__bubble--<?php echo esc_attr( $aedem_n + 1 ); ?>"><?php echo aedem_icon( $aedem_c[3] ); // phpcs:ignore ?></span>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="band" data-band aria-label="<?php echo esc_attr( aedem_opt( 'band_title' ) ); ?>">
	<?php echo aedem_pulse_svg( 'band__pulse' ); // phpcs:ignore ?>
	<div class="band__rows" aria-hidden="true">
		<div class="band__row" data-band-row="1"><?php echo esc_html( str_repeat( aedem_opt( 'band_title' ) . ' — ', 3 ) ); ?></div>
		<div class="band__row band__row--outline" data-band-row="-1"><?php echo esc_html( str_repeat( aedem_opt( 'hero_badge' ) . ' — ', 3 ) ); ?></div>
	</div>
</section>

<section class="contact section" id="contacto">
	<div class="container contact__grid">
		<div class="contact__info">
			<p class="kicker" data-reveal><?php esc_html_e( 'Contacto', 'aedem' ); ?></p>
			<h2 class="section-title" data-split><?php echo aedem_em_last_word( __( 'Hablemos, estamos aquí', 'aedem' ) ); // phpcs:ignore ?></h2>
			<p class="contact__lead" data-reveal><?php esc_html_e( 'Si te acaban de diagnosticar, si eres familiar o si quieres ayudar: escríbenos, llámanos o ven a vernos.', 'aedem' ); ?></p>
			<?php get_template_part( 'template-parts/contact-data' ); ?>
		</div>
		<div class="contact__form" data-reveal>
			<?php echo aedem_form( 'contacto' ); // phpcs:ignore ?>
		</div>
	</div>
</section>

<?php
get_footer();
