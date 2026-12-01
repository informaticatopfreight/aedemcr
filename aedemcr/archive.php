<?php
/**
 * Categorías, etiquetas y fechas.
 *
 * @package aedem
 */

get_header();
get_template_part(
	'template-parts/listing',
	null,
	array(
		'title' => get_the_archive_title(),
		'intro' => get_the_archive_description(),
	)
);
get_footer();
