<?php
/**
 * Funciones de apoyo para las plantillas.
 *
 * @package aedem
 */

defined( 'ABSPATH' ) || exit;

/**
 * Imagen principal de una entrada.
 * Orden: imagen destacada → primera imagen subida a la entrada → primera imagen del contenido.
 *
 * @return array{url:string,alt:string,id:int}|null
 */
function aedem_post_image( $post = null, $size = 'aedem-card' ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return null;
	}

	$id = get_post_thumbnail_id( $post );

	if ( ! $id ) {
		$attached = get_attached_media( 'image', $post->ID );
		if ( $attached ) {
			$first = reset( $attached );
			$id    = $first->ID;
		}
	}
	if ( ! $id && preg_match( '/wp-image-(\d+)/', $post->post_content, $m ) ) {
		$id = (int) $m[1];
	}
	if ( ! $id && preg_match( '/(?:\[gallery[^\]]*\sids|gallery_ids|\bimages?)=["\'\x{201D}\x{2033}]?(\d+)/u', $post->post_content, $m ) ) {
		$id = (int) $m[1];
	}

	if ( $id ) {
		$src = wp_get_attachment_image_src( $id, $size );
		if ( $src ) {
			return array(
				'id'  => (int) $id,
				'url' => $src[0],
				'alt' => get_post_meta( $id, '_wp_attachment_image_alt', true ),
			);
		}
	}

	if ( preg_match( '/(?:<img[^>]+src|\[et_pb_image[^\]]*src)=["\']((?![^"\']*(?:fbcdn|emoji|s\.w\.org))[^"\']+\.(?:jpe?g|png|webp|gif))["\']/i', $post->post_content, $m ) ) {
		return array(
			'id'  => 0,
			'url' => $m[1],
			'alt' => '',
		);
	}

	return null;
}

/**
 * HTML de la imagen de la tarjeta (con srcset si es un adjunto). Si no hay foto, un fondo con el "hilo".
 */
function aedem_post_image_html( $post = null, $size = 'aedem-card', $attr = array() ) {
	$img = aedem_post_image( $post, $size );
	if ( ! $img ) {
		return '<span class="media-fallback" aria-hidden="true">' . aedem_pulse_svg( 'media-fallback__pulse' ) . '</span>';
	}
	$attr = wp_parse_args(
		$attr,
		array(
			'loading' => 'lazy',
			'alt'     => $img['alt'] ? $img['alt'] : get_the_title( $post ),
		)
	);
	if ( $img['id'] ) {
		return wp_get_attachment_image( $img['id'], $size, false, $attr );
	}
	return sprintf( '<img src="%s" alt="%s" loading="%s">', esc_url( $img['url'] ), esc_attr( $attr['alt'] ), esc_attr( $attr['loading'] ) );
}

/**
 * Número de fotos de una entrada (etiqueta "12 fotos").
 */
function aedem_photo_count( $post = null ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return 0;
	}
	$content = $post->post_content;
	$count   = 0;
	if ( preg_match_all( '/<img\s[^>]*src=["\']([^"\']+)/i', $content, $m ) ) {
		foreach ( $m[1] as $src ) {
			if ( ! preg_match( '/fbcdn|emoji|s\.w\.org/i', $src ) ) {
				$count++;
			}
		}
	}
	if ( preg_match_all( '/(?:\[gallery[^\]]*\sids|gallery_ids)=["\'\x{201D}\x{2033}]?([\d,\s]+)/u', $content, $m ) ) {
		foreach ( $m[1] as $ids ) {
			$count += count( array_filter( array_map( 'trim', explode( ',', $ids ) ) ) );
		}
	}
	$count += preg_match_all( '/\[et_pb_(?:fullwidth_)?image\s/', $content );
	return $count;
}

/**
 * Categoría principal de la entrada.
 */
function aedem_primary_category( $post = null ) {
	$cats = get_the_category( $post ? get_post( $post )->ID : 0 );
	if ( empty( $cats ) ) {
		return null;
	}
	foreach ( $cats as $c ) {
		if ( 'uncategorized' !== $c->slug && 'sin-categoria' !== $c->slug ) {
			return $c;
		}
	}
	return $cats[0];
}

/**
 * Fecha en español, aunque el servidor no tenga el idioma instalado.
 */
function aedem_date( $format = 'j M Y', $post = null ) {
	$ts     = get_post_timestamp( $post );
	$months = array( '', 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre' );
	$month  = $months[ (int) wp_date( 'n', $ts ) ];
	$esc    = fn( $text ) => preg_replace( '/(.)/u', '\\\\$1', $text );
	$out    = '';
	$len    = strlen( $format );
	for ( $i = 0; $i < $len; $i++ ) {
		$c = $format[ $i ];
		if ( '\\' === $c ) {
			$out .= $c . ( $format[ ++$i ] ?? '' );
		} elseif ( 'F' === $c ) {
			$out .= $esc( $month );
		} elseif ( 'M' === $c ) {
			$out .= $esc( mb_substr( $month, 0, 3 ) );
		} else {
			$out .= $c;
		}
	}
	return wp_date( $out, $ts );
}

/**
 * Logo: el que se suba en Personalizar → Identidad del sitio; si no, el símbolo oficial de AEDEMCR
 * (triángulo rojo y monograma EM) con el nombre al lado.
 */
function aedem_logo() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	$img = AEDEM_URI . '/assets/img/';
	printf(
		'<a class="brand" href="%1$s" rel="home" aria-label="%2$s"><span class="brand__mark"><img class="brand__mark-dark" src="%3$s" alt="" width="775" height="381"><img class="brand__mark-light" src="%4$s" alt="" width="775" height="381"></span><span class="brand__text"><span class="brand__name">AEDEM<b>CR</b></span><span class="brand__tag">%5$s</span></span></a>',
		esc_url( home_url( '/' ) ),
		esc_attr__( 'AEDEMCR, inicio', 'aedem' ),
		esc_url( $img . 'logo-simbolo.png' ),
		esc_url( $img . 'logo-simbolo-blanco.png' ),
		esc_html__( 'Esclerosis Múltiple · Ciudad Real', 'aedem' )
	);
}

/**
 * Logo completo oficial (pie, intro). $white = versión para fondo oscuro.
 */
function aedem_full_logo( $white = false, $class = '' ) {
	return sprintf(
		'<img class="%1$s" src="%2$s" alt="%3$s" width="776" height="668" loading="lazy">',
		esc_attr( $class ),
		esc_url( AEDEM_URI . '/assets/img/' . ( $white ? 'logo-aedemcr-blanco.png' : 'logo-aedemcr.png' ) ),
		esc_attr__( 'Asociación Española de Esclerosis Múltiple de Ciudad Real', 'aedem' )
	);
}

/**
 * Triángulo del logo, como motivo gráfico (separadores, estados vacíos…).
 */
function aedem_mark( $class = 'tri' ) {
	return '<svg class="' . esc_attr( $class ) . '" viewBox="0 0 100 87" aria-hidden="true" focusable="false"><path d="M50 0 100 87H0z" fill="currentColor"/></svg>';
}

/**
 * Línea de impulso (el "hilo" naranja) en SVG.
 */
function aedem_pulse_svg( $class = 'pulse' ) {
	return '<svg class="' . esc_attr( $class ) . '" viewBox="0 0 600 120" preserveAspectRatio="none" aria-hidden="true" focusable="false"><path d="M0 70 H190 L215 30 L245 105 L270 15 L300 90 L320 60 H600" fill="none" stroke="currentColor" stroke-width="6" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/></svg>';
}

/**
 * Iconos SVG sencillos.
 */
function aedem_icon( $name ) {
	$icons = array(
		'arrow'     => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'arrow-up'  => '<path d="M7 17 17 7M8 7h9v9"/>',
		'arrow-dn'  => '<path d="M12 5v14M6 13l6 6 6-6"/>',
		'heart'     => '<path d="M12 20s-7-4.35-7-10a4 4 0 0 1 7-2.65A4 4 0 0 1 19 10c0 5.65-7 10-7 10Z"/>',
		'people'    => '<circle cx="8" cy="8" r="3"/><circle cx="17" cy="9" r="2.5"/><path d="M2.5 19c.8-3.4 3-5 5.5-5s4.7 1.6 5.5 5M14 14.5c2.6-.6 5.6.6 6.5 4.5"/>',
		'gift'      => '<rect x="4" y="9" width="16" height="11" rx="1.5"/><path d="M3 9h18M12 9v11M12 9c-1.5-3-5-4-5-1.5S10 9 12 9Zm0 0c1.5-3 5-4 5-1.5S14 9 12 9Z"/>',
		'move'      => '<circle cx="13" cy="4.5" r="2"/><path d="m9 21 2.5-6.5L14 17v4M7 12l3-4.5 4 .5 3 4M11.5 14.5 10 8"/>',
		'mind'      => '<path d="M9 21v-3.5A7 7 0 1 1 18.5 11L20 14h-2v3a2 2 0 0 1-2 2h-2v2"/><path d="M11 9.5a2 2 0 1 1 3 1.7V12"/>',
		'hands'     => '<path d="M3 13l4-4 4 1 3-3 3 1 4 4"/><path d="M3 13l6 6h4l8-8M9 13l2 2M12 11l2 2"/>',
		'info'      => '<circle cx="12" cy="12" r="9"/><path d="M12 11v6M12 7.5v.5"/>',
		'phone'     => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z"/>',
		'mail'      => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
		'pin'       => '<path d="M12 21s-7-6.2-7-12a7 7 0 0 1 14 0c0 5.8-7 12-7 12Z"/><circle cx="12" cy="9" r="2.5"/>',
		'clock'     => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		'camera'    => '<path d="M4 8h3l2-3h6l2 3h3v11H4z"/><circle cx="12" cy="13" r="3.5"/>',
		'facebook'  => '<path d="M14 8h3V4h-3a4 4 0 0 0-4 4v2H7v4h3v7h4v-7h3l1-4h-4V8z"/>',
		'instagram' => '<rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5v.01"/>',
		'x'         => '<path d="M4 4l16 16M20 4 4 20"/>',
		'youtube'   => '<rect x="2.5" y="5.5" width="19" height="13" rx="4"/><path d="m10 9 5 3-5 3z"/>',
		'whatsapp'  => '<path d="M4 20l1.3-4A8 8 0 1 1 8 18.7z"/><path d="M9 9.5c.5 2.5 2.5 4.5 5 5l1.2-1.3 2 1-.5 1.5c-3.5.5-8-4-7.5-7.5l1.5-.5 1 2z"/>',
		'link'      => '<path d="M10 14a4 4 0 0 0 5.7 0l3-3a4 4 0 0 0-5.7-5.7l-1 1M14 10a4 4 0 0 0-5.7 0l-3 3a4 4 0 0 0 5.7 5.7l1-1"/>',
		'close'     => '<path d="M6 6l12 12M18 6 6 18"/>',
		'doc'       => '<path d="M7 3h7l5 5v13H7z"/><path d="M14 3v5h5M10 13h6M10 17h6"/>',
		'upload'    => '<path d="M12 16V5m0 0L7.5 9.5M12 5l4.5 4.5M5 20h14"/>',
		'copy'      => '<rect x="8" y="8" width="12" height="12" rx="2"/><path d="M16 8V5a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h3"/>',
		'check'     => '<path d="m5 12.5 4.5 4.5L19 7.5"/>',
		'play'      => '<path d="M8 5.5v13l11-6.5z"/>',
		'calendar'  => '<rect x="3.5" y="5" width="17" height="15" rx="2"/><path d="M3.5 10h17M8 3v4M16 3v4"/>',
		'chevron-l' => '<path d="m15 5-7 7 7 7"/>',
		'chevron-r' => '<path d="m9 5 7 7-7 7"/>',
		'chevron-d' => '<path d="m6 9 6 6 6-6"/>',
		'cookie'    => '<path d="M20.5 12.5A8.5 8.5 0 1 1 11.5 3.5a3 3 0 0 0 4 4 3 3 0 0 0 5 5Z"/><path d="M8.5 9.5v.01M9 15v.01M14 15.5v.01M12 12v.01"/>',
		'map'       => '<path d="m3 6 6-2 6 2 6-2v14l-6 2-6-2-6 2z"/><path d="M9 4v14M15 6v14"/>',
	);
	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}
	return '<svg class="icon icon-' . esc_attr( $name ) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $icons[ $name ] . '</svg>';
}

/**
 * URL de una página por su ruta ("colabora/socio"); si no existe, la alternativa.
 */
function aedem_page_url( $path, $fallback = '/' ) {
	$page = get_page_by_path( $path );
	if ( ! $page && false === strpos( $path, '/' ) ) {
		// Buscar por slug en cualquier nivel.
		$found = get_posts( array( 'name' => $path, 'post_type' => 'page', 'numberposts' => 1, 'post_status' => 'publish' ) );
		$page  = $found ? $found[0] : null;
	}
	return $page ? get_permalink( $page ) : home_url( $fallback );
}

/**
 * URL del listado de Actualidad.
 */
function aedem_news_url() {
	$page_for_posts = (int) get_option( 'page_for_posts' );
	if ( $page_for_posts ) {
		return get_permalink( $page_for_posts );
	}
	return home_url( '/?post_type=post' );
}

/**
 * Menú del tema (se usa mientras no se asigne uno en Apariencia → Menús → "Menú principal").
 * Misma estructura que aedemcr.org, con "Actualidad" en lugar de "Blog".
 */
function aedem_menu_items() {
	$items = array();
	$map   = aedem_site_map();
	foreach ( array( 'aedemcr' => __( 'Asociación', 'aedem' ), 'em' => __( 'Esclerosis múltiple', 'aedem' ), 'servicios' => __( 'Servicios', 'aedem' ) ) as $slug => $label ) {
		$children = array();
		foreach ( $map[ $slug ]['children'] as $child_slug => $child ) {
			if ( 'tratamientos' === $child_slug && ! get_page_by_path( $slug . '/' . $child_slug ) ) {
				continue;
			}
			$children[] = array( $child['title'], aedem_page_url( $slug . '/' . $child_slug, '/' . $slug . '/' ), is_page( $child_slug ) );
		}
		$items[] = array( $label, aedem_page_url( $slug, '/' ), is_page( $slug ) || ( is_page() && in_array( get_page_by_path( $slug ) ? get_page_by_path( $slug )->ID : -1, get_post_ancestors( get_queried_object_id() ), true ) ), $children );
	}
	$items[] = array( __( 'Actualidad', 'aedem' ), aedem_news_url(), is_home() || is_singular( 'post' ) || is_category() || is_tag() || is_date(), array() );
	$collab  = array();
	foreach ( $map['colabora']['children'] as $child_slug => $child ) {
		$collab[] = array( $child['title'], aedem_page_url( 'colabora/' . $child_slug, '/colabora/' ), is_page( $child_slug ) );
	}
	$collab[] = array( 'EM Valor', aedem_page_url( 'em-valor', '/' ), is_page( 'em-valor' ) );
	$items[]  = array( __( 'Colabora', 'aedem' ), aedem_page_url( 'colabora', '/' ), is_page( array( 'colabora', 'socio', 'voluntariado', 'dona', 'bolsa-de-empleo', 'em-valor' ) ), $collab );
	$items[]  = array( __( 'Contacto', 'aedem' ), aedem_page_url( 'contacto', '/#contacto' ), is_page( 'contacto' ), array() );
	return $items;
}

function aedem_menu_fallback() {
	echo '<ul class="menu">';
	foreach ( aedem_menu_items() as $i => $item ) {
		list( $label, $url, $current, $children ) = $item;
		$classes = 'menu-item' . ( $current ? ' current-menu-ancestor' : '' ) . ( $children ? ' menu-item-has-children' : '' );
		printf( '<li class="%s"><a href="%s">%s</a>', esc_attr( $classes ), esc_url( $url ), esc_html( $label ) );
		if ( $children ) {
			echo '<ul class="sub-menu">';
			foreach ( $children as $child ) {
				printf( '<li class="menu-item%s"><a href="%s">%s</a></li>', $child[2] ? ' current-menu-item' : '', esc_url( $child[1] ), esc_html( $child[0] ) );
			}
			echo '</ul>';
		}
		echo '</li>';
	}
	echo '</ul>';
}

/**
 * Enlaces de redes sociales.
 */
function aedem_social_links() {
	$out = '';
	foreach ( array( 'facebook' => 'Facebook', 'instagram' => 'Instagram', 'x' => 'X', 'youtube' => 'YouTube' ) as $key => $label ) {
		$url = aedem_opt( $key );
		if ( $url ) {
			$out .= sprintf( '<a class="social__link" href="%s" target="_blank" rel="noopener" aria-label="%s">%s</a>', esc_url( $url ), esc_attr( $label ), aedem_icon( $key ) );
		}
	}
	return $out ? '<div class="social">' . $out . '</div>' : '';
}

function aedem_list( $value ) {
	return array_values( array_filter( array_map( 'trim', explode( ',', (string) $value ) ) ) );
}

/**
 * Pone en cursiva (y en naranja) la última palabra de un título.
 */
function aedem_em_last_word( $text ) {
	$text  = trim( (string) $text );
	$parts = preg_split( '/\s+/u', $text );
	if ( count( $parts ) < 2 ) {
		return esc_html( $text );
	}
	$last = array_pop( $parts );
	return esc_html( implode( ' ', $parts ) ) . ' <em>' . esc_html( $last ) . '</em>';
}

function aedem_tel( $phone ) {
	return 'tel:+34' . preg_replace( '/\D+/', '', $phone );
}

/**
 * Los títulos antiguos están en MAYÚSCULAS ("SERVICIOS", "EM VALOR"): se pasan a formato normal,
 * respetando siglas. Los títulos normales no se tocan.
 */
function aedem_nice_title( $title ) {
	$title = trim( wp_strip_all_tags( (string) $title ) );
	if ( '' === $title || mb_strtoupper( $title ) !== $title || mb_strlen( $title ) <= 4 ) {
		return $title;
	}
	$keep  = array( 'AEDEMCR', 'AEDEM', 'EM', 'COCEMFE', 'CR' );
	$words = preg_split( '/(\s+)/u', mb_strtolower( $title ), -1, PREG_SPLIT_DELIM_CAPTURE );
	foreach ( $words as $i => $w ) {
		if ( in_array( mb_strtoupper( $w ), $keep, true ) ) {
			$words[ $i ] = mb_strtoupper( $w );
		}
	}
	$out = implode( '', $words );
	return mb_strtoupper( mb_substr( $out, 0, 1 ) ) . mb_substr( $out, 1 );
}
