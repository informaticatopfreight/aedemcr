<?php
/**
 * Resultados de búsqueda.
 *
 * @package aedem
 */

get_header();
get_template_part(
	'template-parts/listing',
	null,
	array(
		/* translators: %s: término buscado */
		'title' => sprintf( __( 'Resultados: «%s»', 'aedem' ), get_search_query() ),
		'intro' => '',
	)
);
get_footer();
