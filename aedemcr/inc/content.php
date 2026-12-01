<?php
/**
 * Contenido fijo del tema: estructura de páginas, temas de "Esclerosis múltiple",
 * servicios y formas de colaborar. Un solo archivo, ordenado, para editarlo fácilmente.
 *
 * Las páginas de aedemcr.org ya existen con estas mismas direcciones: el tema muestra su contenido
 * tal cual. Los textos de 'content' solo se usan si se instala el tema en un WordPress nuevo.
 *
 * @package aedem
 */

defined( 'ABSPATH' ) || exit;

/**
 * Estructura de la web (igual que aedemcr.org).
 */
function aedem_site_map() {
	return array(
		'aedemcr'             => array(
			'title'    => 'AEDEMCR',
			'order'    => 1,
			'children' => array(
				'aedemcr-aedem-ciudad-real' => array(
					'title'   => 'AEDEM Ciudad Real',
					'order'   => 1,
					'content' => '<p>AEDEMCR es la delegación provincial en Ciudad Real de la Asociación Española de Esclerosis Múltiple (AEDEM-COCEMFE), una entidad sin ánimo de lucro.</p><p>Trabajamos para mejorar la calidad de vida de las personas con esclerosis múltiple y de sus familias: información, atención profesional, apoyo y defensa de sus derechos.</p>',
				),
				'junta-directiva'           => array( 'title' => 'Junta directiva', 'order' => 2 ),
				'delegaciones'              => array( 'title' => 'Delegaciones', 'order' => 3 ),
			),
		),
		'em'                  => array(
			'title'    => 'Esclerosis múltiple',
			'order'    => 2,
			'children' => array(
				'que-es-la-esclerosis-multiple' => array( 'title' => '¿Qué es la esclerosis múltiple?', 'order' => 1, 'content' => '<p>La esclerosis múltiple (EM) es una enfermedad crónica del sistema nervioso central (cerebro y médula espinal). El propio sistema inmunitario daña la mielina, la capa que protege las fibras nerviosas, y eso altera la transmisión de los impulsos nerviosos.</p><p>No es contagiosa ni mortal. Suele diagnosticarse entre los 20 y los 40 años y es más frecuente en mujeres.</p>' ),
				'tipos-de-esclerosis-multiple'  => array( 'title' => 'Tipos de esclerosis múltiple', 'order' => 2 ),
				'sintomas'                      => array( 'title' => 'Síntomas', 'order' => 3 ),
				'diagnostico'                   => array( 'title' => 'Diagnóstico', 'order' => 4 ),
				'tratamientos'                  => array( 'title' => 'Tratamientos', 'order' => 5 ),
				'rehabilitacion'                => array( 'title' => 'Rehabilitación', 'order' => 6 ),
			),
		),
		'servicios'           => array(
			'title'    => 'Servicios',
			'order'    => 3,
			'children' => array(
				'fisioterapia'                => array( 'title' => 'Fisioterapia', 'order' => 1 ),
				'asistencia-asicologica'      => array( 'title' => 'Asistencia psicológica', 'order' => 2 ),
				'servicios-de-trabajo-social' => array( 'title' => 'Trabajo social', 'order' => 3 ),
			),
		),
		'em-valor'            => array( 'title' => 'EM Valor', 'order' => 4 ),
		'colabora'            => array(
			'title'    => 'Colabora',
			'order'    => 5,
			'children' => array(
				'socio'           => array( 'title' => 'Hazte socio/a', 'order' => 1 ),
				'voluntariado'    => array( 'title' => 'Voluntariado', 'order' => 2 ),
				'dona'            => array( 'title' => 'Dona', 'order' => 3 ),
				'bolsa-de-empleo' => array( 'title' => 'Bolsa de empleo', 'order' => 4 ),
			),
		),
		'contacto'            => array( 'title' => 'Contacto', 'order' => 6 ),
		'aviso-legal'         => array( 'title' => 'Aviso legal', 'order' => 90 ),
		'politica-privacidad' => array( 'title' => 'Política de privacidad', 'order' => 91 ),
		'politica-de-cookies' => array( 'title' => 'Política de cookies', 'order' => 92 ),
	);
}

/**
 * Bloque "Esclerosis múltiple" de la portada: cada tema enlaza a su página.
 */
function aedem_em_topics() {
	return array(
		array( 'que-es-la-esclerosis-multiple', '¿Qué es?', 'Una enfermedad crónica del sistema nervioso central: el sistema inmunitario daña la mielina que protege los nervios.' ),
		array( 'tipos-de-esclerosis-multiple', 'Tipos', 'Remitente-recurrente, secundaria progresiva y primaria progresiva. Cada persona la vive de una forma.' ),
		array( 'sintomas', 'Síntomas', 'Fatiga, hormigueos, problemas de visión, de equilibrio o de movilidad… Son muy variables y a menudo invisibles.' ),
		array( 'diagnostico', 'Diagnóstico', 'Lo hace el neurólogo con la exploración, la resonancia magnética y otras pruebas.' ),
		array( 'rehabilitacion', 'Rehabilitación', 'Fisioterapia, logopedia, psicología… para mantener la autonomía y la calidad de vida.' ),
	);
}

/**
 * Servicios (portada y página Servicios).
 */
function aedem_services() {
	return array(
		array(
			'slug'  => 'fisioterapia',
			'title' => 'Fisioterapia',
			'text'  => 'Sesiones individuales y en grupo para trabajar la movilidad, el equilibrio, la fuerza y la fatiga. A tu ritmo.',
			'icon'  => 'move',
			'tags'  => array( 'Movilidad', 'Equilibrio', 'Fatiga' ),
		),
		array(
			'slug'  => 'asistencia-asicologica',
			'title' => 'Psicología',
			'text'  => 'Apoyo psicológico para la persona con EM y su familia: el diagnóstico, los cambios, los días difíciles.',
			'icon'  => 'mind',
			'tags'  => array( 'Individual', 'Familias', 'Grupos' ),
		),
		array(
			'slug'  => 'servicios-de-trabajo-social',
			'title' => 'Trabajo social',
			'text'  => 'Información y gestión de ayudas, discapacidad, dependencia, empleo y recursos. Te acompañamos en los trámites.',
			'icon'  => 'hands',
			'tags'  => array( 'Ayudas', 'Discapacidad', 'Trámites' ),
		),
	);
}

/**
 * Formas de colaborar (portada y página Colabora).
 */
function aedem_collaborate() {
	return array(
		array( 'socio', 'Hazte socio/a', 'Forma parte de la familia AEDEMCR y accede a todos los servicios.', 'heart' ),
		array( 'voluntariado', 'Voluntariado', 'Tu tiempo puede ser el apoyo que otra persona necesita.', 'people' ),
		array( 'dona', 'Dona', 'Cada aportación se convierte en sesiones de fisioterapia, apoyo y actividades.', 'gift' ),
		array( 'bolsa-de-empleo', 'Trabaja con nosotros', 'Envíanos tu currículum y únete a un equipo con valores.', 'doc' ),
	);
}
