<?php
/**
 * Textos editables de la portada y datos de la asociación.
 * Se cambian en Apariencia → Personalizar → AEDEMCR.
 *
 * @package aedem
 */

defined( 'ABSPATH' ) || exit;

/**
 * Valores por defecto (sacados de aedemcr.org). Los marcados (CONFIRMAR) hay que revisarlos con la asociación.
 */
function aedem_defaults() {
	return array(
		// Portada · cabecera.
		'hero_eyebrow'   => 'Asociación de Esclerosis Múltiple · Ciudad Real',
		'hero_title'     => 'Siempre a tu lado.',
		'hero_text'      => 'Nuestra mayor prioridad eres tú. Acompañamos a las personas con esclerosis múltiple y a sus familias en toda la provincia de Ciudad Real.',
		'hero_btn1'      => 'Pide información',
		'hero_btn1_url'  => '#contacto',
		'hero_btn2'      => 'Hazte socio/a',
		'hero_btn2_url'  => '/colabora/socio/',
		'hero_badge'     => 'Nos movemos porque tú nos mueves',

		// Cinta en movimiento.
		'marquee'        => 'Fisioterapia, Psicología, Trabajo social, Información, Familia, Voluntariado, Derechos',

		// Quiénes somos.
		'about_kicker'   => 'Quiénes somos',
		'about_text'     => 'AEDEMCR es la delegación provincial de la Asociación Española de Esclerosis Múltiple. Sin ánimo de lucro, defendemos los derechos y la calidad de vida de las personas con esclerosis múltiple y de quienes las cuidan. Ya formas parte de esta gran familia.',
		'stat1_num'      => '1995',
		'stat1_suffix'   => '',
		'stat1_label'    => 'año en que nació AEDEMCR, de la mano de personas afectadas de Valdepeñas y Ciudad Real',
		'stat2_num'      => '300',
		'stat2_suffix'   => '+',
		'stat2_label'    => 'socios y socias que hacen posible nuestro trabajo',
		'stat3_num'      => '18',
		'stat3_suffix'   => ' dic',
		'stat3_label'    => 'Día Nacional de la Esclerosis Múltiple',

		// Fotos de "Quiénes somos" (por defecto, fotos de AEDEM incluidas en el tema; se pueden cambiar).
		'about_img1'     => AEDEM_URI . '/assets/img/fotos/actividad-fisica.jpg',
		'about_img2'     => AEDEM_URI . '/assets/img/fotos/fisioterapia.jpg',
		'about_img3'     => AEDEM_URI . '/assets/img/fotos/dia-mundial-ciudad-real.jpg',

		// Colabora.
		'cta_title'      => 'No hay barreras, sino metas que alcanzar',

		// Banda final.
		'band_title'     => 'Defendiendo nuestros derechos y nuestra calidad de vida.',

		// Datos de la asociación (se usan en el pie, Contacto y los textos legales).
		'legal_name'     => 'Asociación Española de Esclerosis Múltiple. Delegación Provincial de Ciudad Real (AEDEMCR)',
		'nif'            => 'G13225735',
		'address'        => "Calle Pozo Dulce, 19\n13001 Ciudad Real",
		'phone1'         => '926 92 20 93',
		'phone2'         => '610 45 59 93',
		'email'          => 'aedemcr@aedemcr.org',
		'hours'          => 'Lunes a viernes, de 10:30 a 14:00',
		'maps_query'     => 'Calle Pozo Dulce 19, 13001 Ciudad Real',
		'facebook'       => 'https://www.facebook.com/Aedemcr/',
		'instagram'      => 'https://www.instagram.com/aedemcr/',
		'x'              => 'https://twitter.com/aedemcr',
		'youtube'        => 'https://www.youtube.com/channel/UCb_EP_D-fc9ulNPguBr40NA',
		'paypal'         => 'https://www.paypal.com/cgi-bin/webscr?cmd=_s-xclick&hosted_button_id=QFA3HV47EWU98&source=url',
		'iban'           => '',
		'registry'       => '', // Registro de asociaciones (CONFIRMAR): nº de inscripción.

		// Textos legales del tema.
		'legal_theme'    => 1,
		'legal_updated'  => '1 de diciembre de 2026',
	);
}

/**
 * Lee una opción con su valor por defecto.
 */
function aedem_opt( $key ) {
	$defaults = aedem_defaults();
	return get_theme_mod( 'aedem_' . $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
}

/**
 * Registro en el Personalizador.
 */
function aedem_customize_register( $wp_customize ) {
	$d = aedem_defaults();

	$wp_customize->add_panel(
		'aedem',
		array(
			'title'    => __( 'AEDEMCR', 'aedem' ),
			'priority' => 20,
		)
	);

	$sections = array(
		'aedem_hero'    => array(
			'title'  => __( 'Portada · Cabecera', 'aedem' ),
			'fields' => array(
				'hero_eyebrow'  => array( __( 'Texto pequeño superior', 'aedem' ), 'text' ),
				'hero_title'    => array( __( 'Título grande', 'aedem' ), 'text' ),
				'hero_text'     => array( __( 'Texto', 'aedem' ), 'textarea' ),
				'hero_btn1'     => array( __( 'Botón 1 · texto', 'aedem' ), 'text' ),
				'hero_btn1_url' => array( __( 'Botón 1 · enlace', 'aedem' ), 'text' ),
				'hero_btn2'     => array( __( 'Botón 2 · texto', 'aedem' ), 'text' ),
				'hero_btn2_url' => array( __( 'Botón 2 · enlace', 'aedem' ), 'text' ),
				'hero_badge'    => array( __( 'Sello que gira', 'aedem' ), 'text' ),
				'marquee'       => array( __( 'Cinta en movimiento (palabras separadas por comas)', 'aedem' ), 'text' ),
			),
		),
		'aedem_about'   => array(
			'title'  => __( 'Portada · Quiénes somos y cifras', 'aedem' ),
			'fields' => array(
				'about_kicker' => array( __( 'Etiqueta', 'aedem' ), 'text' ),
				'about_text'   => array( __( 'Texto destacado', 'aedem' ), 'textarea' ),
				'stat1_num'    => array( __( 'Cifra 1 · número', 'aedem' ), 'text' ),
				'stat1_suffix' => array( __( 'Cifra 1 · sufijo', 'aedem' ), 'text' ),
				'stat1_label'  => array( __( 'Cifra 1 · texto', 'aedem' ), 'text' ),
				'stat2_num'    => array( __( 'Cifra 2 · número', 'aedem' ), 'text' ),
				'stat2_suffix' => array( __( 'Cifra 2 · sufijo', 'aedem' ), 'text' ),
				'stat2_label'  => array( __( 'Cifra 2 · texto', 'aedem' ), 'text' ),
				'stat3_num'    => array( __( 'Cifra 3 · número', 'aedem' ), 'text' ),
				'stat3_suffix' => array( __( 'Cifra 3 · sufijo', 'aedem' ), 'text' ),
				'stat3_label'  => array( __( 'Cifra 3 · texto', 'aedem' ), 'text' ),
				'about_img1'   => array( __( 'Foto 1 (grande)', 'aedem' ), 'image' ),
				'about_img2'   => array( __( 'Foto 2', 'aedem' ), 'image' ),
				'about_img3'   => array( __( 'Foto 3', 'aedem' ), 'image' ),
			),
		),
		'aedem_more'    => array(
			'title'  => __( 'Portada · Colabora y banda final', 'aedem' ),
			'fields' => array(
				'cta_title'  => array( __( 'Título de Colabora', 'aedem' ), 'text' ),
				'band_title' => array( __( 'Frase de la banda final', 'aedem' ), 'text' ),
			),
		),
		'aedem_contact' => array(
			'title'  => __( 'Datos de la asociación, contacto y redes', 'aedem' ),
			'fields' => array(
				'legal_name' => array( __( 'Nombre legal', 'aedem' ), 'text' ),
				'nif'        => array( __( 'NIF', 'aedem' ), 'text' ),
				'registry'   => array( __( 'Inscripción en el registro de asociaciones (opcional)', 'aedem' ), 'text' ),
				'address'    => array( __( 'Dirección', 'aedem' ), 'textarea' ),
				'phone1'     => array( __( 'Teléfono 1', 'aedem' ), 'text' ),
				'phone2'     => array( __( 'Teléfono 2', 'aedem' ), 'text' ),
				'email'      => array( __( 'Email (recibe los formularios)', 'aedem' ), 'email' ),
				'hours'      => array( __( 'Horario', 'aedem' ), 'text' ),
				'maps_query' => array( __( 'Dirección para el mapa', 'aedem' ), 'text' ),
				'facebook'   => array( __( 'Facebook', 'aedem' ), 'url' ),
				'instagram'  => array( __( 'Instagram', 'aedem' ), 'url' ),
				'x'          => array( __( 'X (Twitter)', 'aedem' ), 'url' ),
				'youtube'    => array( __( 'YouTube', 'aedem' ), 'url' ),
				'paypal'     => array( __( 'Enlace de donativos (PayPal)', 'aedem' ), 'url' ),
				'iban'       => array( __( 'IBAN para donativos (opcional)', 'aedem' ), 'text' ),
			),
		),
		'aedem_legal'   => array(
			'title'  => __( 'Textos legales', 'aedem' ),
			'fields' => array(
				'legal_theme'   => array( __( 'Mostrar los textos legales actualizados del tema en Aviso legal, Privacidad y Cookies (recomendado)', 'aedem' ), 'checkbox' ),
				'legal_updated' => array( __( 'Fecha de última actualización', 'aedem' ), 'text' ),
			),
		),
	);

	foreach ( $sections as $section_id => $section ) {
		$wp_customize->add_section(
			$section_id,
			array(
				'title' => $section['title'],
				'panel' => 'aedem',
			)
		);
		foreach ( $section['fields'] as $key => $field ) {
			list( $label, $type ) = $field;
			$sanitize = 'sanitize_text_field';
			if ( 'textarea' === $type ) {
				$sanitize = 'sanitize_textarea_field';
			} elseif ( 'url' === $type || 'image' === $type ) {
				$sanitize = 'esc_url_raw';
			} elseif ( 'email' === $type ) {
				$sanitize = 'sanitize_email';
			} elseif ( 'checkbox' === $type ) {
				$sanitize = fn( $v ) => $v ? 1 : 0;
			}
			$wp_customize->add_setting(
				'aedem_' . $key,
				array(
					'default'           => $d[ $key ] ?? '',
					'sanitize_callback' => $sanitize,
				)
			);
			if ( 'image' === $type ) {
				$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'aedem_' . $key, array( 'label' => $label, 'section' => $section_id ) ) );
				continue;
			}
			$wp_customize->add_control(
				'aedem_' . $key,
				array(
					'label'   => $label,
					'section' => $section_id,
					'type'    => $type,
				)
			);
		}
	}
}
add_action( 'customize_register', 'aedem_customize_register' );
