<?php
/**
 * Actualidad (la "Página de entradas" de Ajustes → Lectura).
 *
 * @package aedem
 */

get_header();
$aedem_page = (int) get_option( 'page_for_posts' );
get_template_part(
	'template-parts/listing',
	null,
	array(
		'title' => $aedem_page ? aedem_nice_title( get_the_title( $aedem_page ) ) : __( 'Actualidad', 'aedem' ),
		'intro' => ( $aedem_page && has_excerpt( $aedem_page ) ) ? get_the_excerpt( $aedem_page ) : __( 'Noticias, actividades, cuestaciones y encuentros de AEDEMCR.', 'aedem' ),
	)
);
get_footer();
