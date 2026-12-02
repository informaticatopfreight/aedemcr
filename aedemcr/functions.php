<?php
/**
 * Tema AEDEMCR — funciones principales.
 *
 * @package aedem
 */

defined( 'ABSPATH' ) || exit;

define( 'AEDEM_VERSION', '1.0.0' );
define( 'AEDEM_DIR', get_template_directory() );
define( 'AEDEM_URI', get_template_directory_uri() );

require AEDEM_DIR . '/inc/customizer.php';
require AEDEM_DIR . '/inc/template-tags.php';
require AEDEM_DIR . '/inc/textos-em.php';
require AEDEM_DIR . '/inc/content.php';
require AEDEM_DIR . '/inc/legacy-compat.php';
require AEDEM_DIR . '/inc/forms.php';
require AEDEM_DIR . '/inc/legal.php';
require AEDEM_DIR . '/inc/cookies.php';
require AEDEM_DIR . '/inc/quick-post.php';

/**
 * Configuración del tema.
 */
function aedem_setup() {
	load_theme_textdomain( 'aedem', AEDEM_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 160,
			'width'       => 400,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_editor_style( 'assets/css/editor.css' );

	// Paleta del editor, para que lo que se escriba encaje con la web.
	add_theme_support(
		'editor-color-palette',
		array(
			array( 'name' => __( 'Rojo AEDEM', 'aedem' ), 'slug' => 'rojo', 'color' => '#e1000f' ),
			array( 'name' => __( 'Rosa suave', 'aedem' ), 'slug' => 'rosa-suave', 'color' => '#fde4e1' ),
			array( 'name' => __( 'Negro', 'aedem' ), 'slug' => 'negro', 'color' => '#161514' ),
			array( 'name' => __( 'Crema', 'aedem' ), 'slug' => 'crema', 'color' => '#f7f3ed' ),
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Menú principal', 'aedem' ),
			'footer'  => __( 'Menú del pie', 'aedem' ),
		)
	);

	add_image_size( 'aedem-card', 900, 675, true );
	add_image_size( 'aedem-wide', 1600, 900, true );
	add_image_size( 'aedem-hero', 2200, 1240, false );
}
add_action( 'after_setup_theme', 'aedem_setup' );

/**
 * Al activar el tema (una vez por versión) se ordena lo que venía de la web anterior.
 * Todo se puede cambiar después desde el escritorio de WordPress.
 */
function aedem_on_activation() {
	if ( get_option( 'aedem_setup_done' ) === AEDEM_VERSION ) {
		return;
	}

	// Categoría principal "Noticias" (ya existe en aedemcr.org; en un WordPress nuevo se crea).
	if ( ! term_exists( 'noticias', 'category' ) ) {
		wp_insert_term( 'Noticias', 'category', array( 'slug' => 'noticias' ) );
	}

	// Listado de noticias en /actualidad/ (sustituye a "Últimas entradas" y a la página BLOG).
	$news = get_page_by_path( 'actualidad' );
	if ( ! $news ) {
		$news_id = wp_insert_post(
			array(
				'post_title'  => 'Actualidad',
				'post_name'   => 'actualidad',
				'post_type'   => 'page',
				'post_status' => 'publish',
			)
		);
	} else {
		$news_id = $news->ID;
	}
	if ( $news_id && ! is_wp_error( $news_id ) ) {
		update_option( 'page_for_posts', $news_id );
	}

	// Portada fija.
	$front = (int) get_option( 'page_on_front' );
	if ( 'page' !== get_option( 'show_on_front' ) || ! $front || $front === (int) $news_id ) {
		$home    = get_page_by_path( 'inicio' );
		$home_id = $home ? $home->ID : wp_insert_post(
			array(
				'post_title'  => 'Inicio',
				'post_name'   => 'inicio',
				'post_type'   => 'page',
				'post_status' => 'publish',
			)
		);
		if ( $home_id && ! is_wp_error( $home_id ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $home_id );
		}
	}

	aedem_create_pages();

	// El menú antiguo (en mayúsculas, con "BLOG") se deja guardado, pero se muestra el menú del tema.
	// Para volver a usar uno propio: Apariencia → Menús → marcar "Menú principal".
	if ( ! get_option( 'aedem_menu_reset' ) ) {
		$locations = get_theme_mod( 'nav_menu_locations', array() );
		unset( $locations['primary'] );
		set_theme_mod( 'nav_menu_locations', $locations );
		update_option( 'aedem_menu_reset', 1 );
	}

	update_option( 'aedem_setup_done', AEDEM_VERSION );
}
add_action( 'after_switch_theme', 'aedem_on_activation' );

/**
 * Crea las páginas que usa el tema si no existen (útil en un WordPress recién instalado).
 * En aedemcr.org ya existen todas con las mismas direcciones, así que no se toca nada.
 */
function aedem_create_pages() {
	foreach ( aedem_site_map() as $parent_slug => $parent ) {
		$parent_page = get_page_by_path( $parent_slug );
		$parent_id   = $parent_page ? $parent_page->ID : wp_insert_post(
			array(
				'post_title'   => $parent['title'],
				'post_name'    => $parent_slug,
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_content' => $parent['content'] ?? '',
				'menu_order'   => $parent['order'] ?? 0,
			)
		);
		foreach ( $parent['children'] ?? array() as $child_slug => $child ) {
			if ( get_page_by_path( $parent_slug . '/' . $child_slug ) ) {
				continue;
			}
			wp_insert_post(
				array(
					'post_title'   => $child['title'],
					'post_name'    => $child_slug,
					'post_parent'  => (int) $parent_id,
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_content' => $child['content'] ?? '',
					'menu_order'   => $child['order'] ?? 0,
				)
			);
		}
	}

	// Página de privacidad: la del tema en lugar del borrador que crea WordPress.
	$privacy = get_page_by_path( 'politica-privacidad' );
	$current = get_post( (int) get_option( 'wp_page_for_privacy_policy' ) );
	if ( $privacy && ( ! $current || 'publish' !== $current->post_status ) ) {
		update_option( 'wp_page_for_privacy_policy', $privacy->ID );
		if ( $current && 'draft' === $current->post_status && $current->ID !== $privacy->ID ) {
			wp_delete_post( $current->ID, true );
		}
	}

	// Contenido de ejemplo de una instalación nueva, si no se ha tocado.
	foreach ( array( array( 'post', array( 'hola-mundo', 'hello-world' ) ), array( 'page', array( 'pagina-ejemplo', 'sample-page' ) ) ) as $sample ) {
		foreach ( $sample[1] as $slug ) {
			$found = get_posts( array( 'name' => $slug, 'post_type' => $sample[0], 'post_status' => 'any', 'numberposts' => 1 ) );
			if ( $found && $found[0]->post_modified === $found[0]->post_date && (int) get_option( 'page_on_front' ) !== $found[0]->ID ) {
				wp_delete_post( $found[0]->ID, true );
			}
		}
	}

	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
	flush_rewrite_rules();
}

/**
 * Las direcciones antiguas del blog llevan a Actualidad.
 */
function aedem_redirect_old_blog() {
	if ( ! is_page( array( 'blog', 'b-l-o-g' ) ) ) {
		return;
	}
	$news = (int) get_option( 'page_for_posts' );
	if ( $news && get_post_field( 'post_name', $news ) !== get_post_field( 'post_name', get_queried_object_id() ) ) {
		wp_safe_redirect( get_permalink( $news ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'aedem_redirect_old_blog' );

/**
 * CSS y JS.
 */
function aedem_assets() {
	$uri = AEDEM_URI . '/assets';
	$ver = AEDEM_VERSION;

	wp_enqueue_style( 'aedem-lenis', $uri . '/vendor/lenis.css', array(), '1.3.27' );
	wp_enqueue_style( 'aedem', $uri . '/css/main.css', array(), $ver );

	wp_enqueue_script( 'gsap', $uri . '/vendor/gsap.min.js', array(), '3.15.1', true );
	wp_enqueue_script( 'gsap-scrolltrigger', $uri . '/vendor/ScrollTrigger.min.js', array( 'gsap' ), '3.15.1', true );
	wp_enqueue_script( 'gsap-splittext', $uri . '/vendor/SplitText.min.js', array( 'gsap' ), '3.15.1', true );
	wp_enqueue_script( 'lenis', $uri . '/vendor/lenis.min.js', array(), '1.3.27', true );
	wp_enqueue_script( 'aedem', $uri . '/js/main.js', array( 'gsap', 'gsap-scrolltrigger', 'gsap-splittext', 'lenis' ), $ver, true );

	wp_localize_script(
		'aedem',
		'AEDEM',
		array(
			'i18n' => array(
				'close'   => __( 'Cerrar', 'aedem' ),
				'prev'    => __( 'Anterior', 'aedem' ),
				'next'    => __( 'Siguiente', 'aedem' ),
				'copied'  => __( '¡Enlace copiado!', 'aedem' ),
				'loading' => __( 'Cargando…', 'aedem' ),
				'read'    => __( 'Leer', 'aedem' ),
				'view'    => __( 'Ver', 'aedem' ),
				'drag'    => __( 'Arrastra', 'aedem' ),
			),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'aedem_assets' );

/**
 * Precarga de fuentes (alojadas en el tema: sin Google Fonts, sin problemas de RGPD).
 */
function aedem_head_early() {
	foreach ( array( 'bricolage.woff2', 'dm-sans.woff2' ) as $font ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( AEDEM_URI . '/assets/fonts/' . $font ) );
	}
	// Marca que hay JS lo antes posible. Si en 3 s no ha arrancado, se muestra todo sin animación.
	echo "<script>document.documentElement.classList.add('js');setTimeout(function(){if(!window.AEDEM_READY)document.documentElement.classList.add('anim-off')},3000);</script>\n";
}
add_action( 'wp_head', 'aedem_head_early', 1 );

remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

add_filter( 'excerpt_length', fn() => 24 );
add_filter( 'excerpt_more', fn() => '…' );

/**
 * Actualidad muestra 10 noticias por página (1 destacada + rejilla).
 */
function aedem_posts_per_page( $query ) {
	if ( ! is_admin() && $query->is_main_query() && ( $query->is_home() || $query->is_category() || $query->is_tag() || $query->is_date() ) ) {
		$query->set( 'posts_per_page', 10 );
	}
}
add_action( 'pre_get_posts', 'aedem_posts_per_page' );

/**
 * Clases del body.
 */
function aedem_body_class( $classes ) {
	if ( is_front_page() ) {
		$classes[] = 'is-home';
	}
	return $classes;
}
add_filter( 'body_class', 'aedem_body_class' );

/**
 * Las galerías enlazan a la imagen grande para poder usar el visor del tema.
 */
add_filter(
	'shortcode_atts_gallery',
	function ( $out ) {
		$out['link'] = 'file';
		$out['size'] = 'large';
		return $out;
	}
);

add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );

/**
 * Enlaces de los botones: "/pagina/" → URL completa; "#seccion" → sección de la portada.
 */
function aedem_link( $url ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return '';
	}
	if ( 0 === strpos( $url, '#' ) ) {
		return is_front_page() ? $url : home_url( '/' . $url );
	}
	if ( 0 === strpos( $url, '/' ) && 0 !== strpos( $url, '//' ) ) {
		return home_url( $url );
	}
	return $url;
}

/**
 * Favicon por defecto (si no se ha elegido uno en Personalizar → Identidad del sitio).
 */
function aedem_default_site_icon() {
	if ( has_site_icon() ) {
		return;
	}
	$img = AEDEM_URI . '/assets/img/';
	printf( '<link rel="icon" href="%s" sizes="32x32">' . "\n", esc_url( $img . 'icono-32.png' ) );
	printf( '<link rel="icon" href="%s" sizes="192x192">' . "\n", esc_url( $img . 'icono-192.png' ) );
	printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( $img . 'icono-180.png' ) );
}
add_action( 'wp_head', 'aedem_default_site_icon', 2 );
add_action( 'admin_head', 'aedem_default_site_icon', 2 );
add_action( 'login_head', 'aedem_default_site_icon', 2 );
