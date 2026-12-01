<?php
/**
 * Cabecera.
 *
 * @package aedem
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#f7f3ed">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#contenido"><?php esc_html_e( 'Saltar al contenido', 'aedem' ); ?></a>

<?php if ( is_front_page() ) : ?>
	<div class="loader" aria-hidden="true">
		<div class="loader__inner">
			<?php echo aedem_pulse_svg( 'loader__pulse' ); // phpcs:ignore ?>
			<?php echo aedem_full_logo( true, 'loader__logo' ); // phpcs:ignore ?>
		</div>
	</div>
<?php endif; ?>

<div class="progress" aria-hidden="true"><span data-progress></span></div>

<header class="site-header" data-header>
	<div class="site-header__inner">
		<div class="site-header__brand"><?php aedem_logo(); ?></div>

		<nav class="nav" aria-label="<?php esc_attr_e( 'Principal', 'aedem' ); ?>" id="site-nav">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'menu',
						'depth'          => 2,
					)
				);
			} else {
				aedem_menu_fallback();
			}
			?>
			<div class="nav__footer">
				<?php if ( aedem_opt( 'phone1' ) ) : ?>
					<a href="<?php echo esc_attr( aedem_tel( aedem_opt( 'phone1' ) ) ); ?>"><?php echo aedem_icon( 'phone' ); // phpcs:ignore ?> <?php echo esc_html( aedem_opt( 'phone1' ) ); ?></a>
				<?php endif; ?>
				<?php if ( aedem_opt( 'email' ) ) : ?>
					<a href="mailto:<?php echo esc_attr( antispambot( aedem_opt( 'email' ) ) ); ?>"><?php echo aedem_icon( 'mail' ); // phpcs:ignore ?> <?php echo esc_html( antispambot( aedem_opt( 'email' ) ) ); ?></a>
				<?php endif; ?>
				<?php echo aedem_social_links(); // phpcs:ignore ?>
			</div>
		</nav>

		<a class="btn btn--accent btn--sm site-header__cta" data-magnetic href="<?php echo esc_url( aedem_page_url( 'colabora/dona', '/#colabora' ) ); ?>">
			<?php echo aedem_icon( 'heart' ); // phpcs:ignore ?><span><?php esc_html_e( 'Colabora', 'aedem' ); ?></span>
		</a>

		<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-nav" data-menu-toggle>
			<span class="menu-toggle__label"><?php esc_html_e( 'Menú', 'aedem' ); ?></span>
			<span class="menu-toggle__lines" aria-hidden="true"><i></i><i></i></span>
		</button>
	</div>
</header>

<main id="contenido" class="site-main">
