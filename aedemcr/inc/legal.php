<?php
/**
 * Textos legales actualizados (LSSI-CE, RGPD, LOPDGDD y guía de cookies de la AEPD).
 *
 * Si está marcado Personalizar → AEDEMCR → Textos legales → "Mostrar los textos legales actualizados del tema"
 * (por defecto, sí), las páginas Aviso legal, Política de privacidad y Política de cookies muestran estos
 * textos, que se rellenan solos con los datos de la asociación (nombre, NIF, dirección, email…).
 * El texto antiguo de esas páginas NO se borra: si se desmarca la casilla, vuelve a verse.
 *
 * @package aedem
 */

defined( 'ABSPATH' ) || exit;

/**
 * Slug de página → función que genera el texto.
 */
function aedem_legal_pages() {
	return array(
		'aviso-legal'         => 'aedem_legal_aviso',
		'politica-privacidad' => 'aedem_legal_privacidad',
		'politica-de-cookies' => 'aedem_legal_cookies',
	);
}

/**
 * ¿Es una página legal con texto del tema?
 */
function aedem_is_theme_legal_page() {
	if ( ! aedem_opt( 'legal_theme' ) || ! is_page() ) {
		return false;
	}
	$slug = get_post_field( 'post_name', get_queried_object_id() );
	return isset( aedem_legal_pages()[ $slug ] ) ? $slug : false;
}

function aedem_legal_filter( $content ) {
	if ( ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	$slug = aedem_is_theme_legal_page();
	if ( ! $slug || get_the_ID() !== get_queried_object_id() ) {
		return $content;
	}
	return call_user_func( aedem_legal_pages()[ $slug ] );
}
add_filter( 'the_content', 'aedem_legal_filter', 1 );

/**
 * Datos comunes.
 */
function aedem_legal_data() {
	$address = preg_replace( '/\s*\n\s*/', ', ', trim( aedem_opt( 'address' ) ) );
	return array(
		'name'     => aedem_opt( 'legal_name' ),
		'nif'      => aedem_opt( 'nif' ),
		'address'  => $address,
		'email'    => antispambot( aedem_opt( 'email' ) ),
		'phone'    => aedem_opt( 'phone1' ),
		'registry' => aedem_opt( 'registry' ),
		'domain'   => wp_parse_url( home_url(), PHP_URL_HOST ),
		'updated'  => aedem_opt( 'legal_updated' ),
		'privacy'  => aedem_page_url( 'politica-privacidad', '/' ),
		'cookies'  => aedem_page_url( 'politica-de-cookies', '/' ),
	);
}

function aedem_legal_aviso() {
	$d = aedem_legal_data();
	ob_start();
	?>
	<p class="legal-updated"><?php echo esc_html( 'Última actualización: ' . $d['updated'] ); ?></p>

	<h2>1. Datos identificativos</h2>
	<p>En cumplimiento del artículo 10 de la Ley 34/2002, de 11 de julio, de Servicios de la Sociedad de la Información y de Comercio Electrónico (LSSI-CE), se informa de que el sitio web <strong><?php echo esc_html( $d['domain'] ); ?></strong> es titularidad de:</p>
	<ul class="legal-data">
		<li><strong>Titular:</strong> <?php echo esc_html( $d['name'] ); ?></li>
		<li><strong>NIF:</strong> <?php echo esc_html( $d['nif'] ); ?></li>
		<li><strong>Domicilio:</strong> <?php echo esc_html( $d['address'] ); ?></li>
		<li><strong>Teléfono:</strong> <?php echo esc_html( $d['phone'] ); ?></li>
		<li><strong>Email:</strong> <a href="mailto:<?php echo esc_attr( $d['email'] ); ?>"><?php echo esc_html( $d['email'] ); ?></a></li>
		<?php if ( $d['registry'] ) : ?>
			<li><strong>Inscripción registral:</strong> <?php echo esc_html( $d['registry'] ); ?></li>
		<?php endif; ?>
	</ul>
	<p>AEDEMCR es una entidad sin ánimo de lucro, delegación provincial en Ciudad Real de la Asociación Española de Esclerosis Múltiple.</p>

	<h2>2. Objeto y aceptación</h2>
	<p>Este aviso legal regula el acceso y el uso del sitio web, cuya finalidad es informar sobre la esclerosis múltiple, sobre la asociación, sus servicios y actividades, y facilitar el contacto y la colaboración. Navegar por la web supone aceptar estas condiciones.</p>

	<h2>3. Condiciones de uso</h2>
	<p>La persona usuaria se compromete a hacer un uso adecuado de los contenidos y a no emplearlos para actividades ilícitas, contrarias a la buena fe o al orden público, ni para dañar los sistemas de la asociación o de terceros. La información que se facilite en los formularios debe ser veraz.</p>

	<h2>4. Información sobre salud</h2>
	<p>Los contenidos sobre la esclerosis múltiple tienen carácter divulgativo y no sustituyen en ningún caso el diagnóstico, el consejo ni el tratamiento de un profesional sanitario. Ante cualquier duda sobre tu salud, consulta con tu neurólogo o tu médico.</p>

	<h2>5. Propiedad intelectual e industrial</h2>
	<p>Los textos, fotografías, logotipos, diseño y demás contenidos de esta web son propiedad de AEDEMCR o de terceros que han autorizado su uso. Se permite compartir los contenidos citando la fuente y enlazando a esta web, siempre sin fines comerciales. Queda prohibida cualquier otra reproducción o transformación sin autorización.</p>
	<p>Las fotografías de actividades se publican con el consentimiento de las personas que aparecen en ellas. Si apareces en alguna imagen y quieres que la retiremos, escríbenos a <a href="mailto:<?php echo esc_attr( $d['email'] ); ?>"><?php echo esc_html( $d['email'] ); ?></a>.</p>

	<h2>6. Responsabilidad</h2>
	<p>AEDEMCR procura que la información sea correcta y esté actualizada, pero no garantiza la ausencia de errores ni la disponibilidad continua de la web, y no se responsabiliza de los daños que pudieran derivarse de su uso.</p>

	<h2>7. Enlaces a otras webs</h2>
	<p>Esta web puede incluir enlaces a otros sitios (redes sociales, administraciones, otras entidades). AEDEMCR no controla esos sitios y no se responsabiliza de sus contenidos ni de sus políticas de privacidad.</p>

	<h2>8. Protección de datos y cookies</h2>
	<p>El tratamiento de los datos personales se explica en la <a href="<?php echo esc_url( $d['privacy'] ); ?>">política de privacidad</a>, y el uso de cookies en la <a href="<?php echo esc_url( $d['cookies'] ); ?>">política de cookies</a>.</p>

	<h2>9. Legislación aplicable</h2>
	<p>Estas condiciones se rigen por la legislación española. Para cualquier controversia, las partes se someten a los juzgados y tribunales de Ciudad Real, salvo que la normativa aplicable disponga otro fuero.</p>
	<?php
	return ob_get_clean();
}

function aedem_legal_privacidad() {
	$d = aedem_legal_data();
	ob_start();
	?>
	<p class="legal-updated"><?php echo esc_html( 'Última actualización: ' . $d['updated'] ); ?></p>
	<p>En AEDEMCR nos tomamos en serio tus datos. Aquí te explicamos, de forma clara, qué datos tratamos, para qué y cuáles son tus derechos, conforme al Reglamento (UE) 2016/679 (RGPD) y a la Ley Orgánica 3/2018 de Protección de Datos Personales y garantía de los derechos digitales (LOPDGDD).</p>

	<h2>1. Responsable del tratamiento</h2>
	<ul class="legal-data">
		<li><strong>Responsable:</strong> <?php echo esc_html( $d['name'] ); ?></li>
		<li><strong>NIF:</strong> <?php echo esc_html( $d['nif'] ); ?></li>
		<li><strong>Domicilio:</strong> <?php echo esc_html( $d['address'] ); ?></li>
		<li><strong>Teléfono:</strong> <?php echo esc_html( $d['phone'] ); ?></li>
		<li><strong>Email:</strong> <a href="mailto:<?php echo esc_attr( $d['email'] ); ?>"><?php echo esc_html( $d['email'] ); ?></a></li>
	</ul>

	<h2>2. Qué datos tratamos y para qué</h2>
	<div class="legal-table-wrap">
	<table class="legal-table">
		<thead><tr><th>Cuándo</th><th>Datos</th><th>Finalidad</th><th>Base legal</th><th>Conservación</th></tr></thead>
		<tbody>
			<tr><td>Formulario de contacto, email o teléfono</td><td>Nombre, email, teléfono y lo que nos cuentes</td><td>Responder a tu consulta</td><td>Tu consentimiento (art. 6.1.a RGPD)</td><td>El tiempo necesario para atenderla y, como máximo, 1 año</td></tr>
			<tr><td>Solicitud de socio/a</td><td>Identificación, contacto, dirección y datos de pago</td><td>Tramitar el alta y gestionar la relación con la asociación (cuotas, convocatorias, información de actividades)</td><td>Tu solicitud y la relación asociativa (art. 6.1.b) y obligaciones legales (art. 6.1.c)</td><td>Mientras seas socio/a y, después, los plazos legales (fiscales y contables)</td></tr>
			<tr><td>Voluntariado</td><td>Identificación, contacto, localidad y disponibilidad</td><td>Gestionar tu participación como voluntario/a, conforme a la Ley 45/2015 del Voluntariado</td><td>Tu consentimiento y el acuerdo de voluntariado (art. 6.1.a y b)</td><td>Mientras colabores y, después, los plazos legales</td></tr>
			<tr><td>Bolsa de empleo</td><td>Datos del currículum</td><td>Valorar tu candidatura en procesos de selección</td><td>Tu consentimiento (art. 6.1.a)</td><td>1 año. Pasado ese tiempo se elimina</td></tr>
			<tr><td>Donativos</td><td>Identificación, NIF e importe</td><td>Gestionar la donación y emitir el certificado para la deducción fiscal</td><td>Obligación legal (art. 6.1.c)</td><td>Los plazos que marca la normativa tributaria</td></tr>
			<tr><td>Redes sociales de AEDEMCR</td><td>Tu perfil público y tus mensajes</td><td>Atender tus mensajes e informar de nuestras actividades</td><td>Tu consentimiento al seguirnos</td><td>Mientras nos sigas</td></tr>
		</tbody>
	</table>
	</div>

	<h2>3. Datos de salud</h2>
	<p>A través de esta web no te pedimos datos de salud. Si decides contarnos algo sobre tu salud o la de un familiar (por ejemplo, en un mensaje), lo trataremos únicamente para atender tu solicitud, con la máxima confidencialidad y sobre la base de tu consentimiento explícito al enviárnoslo (art. 9.2.a RGPD). Los datos de salud necesarios para prestar nuestros servicios (fisioterapia, psicología, trabajo social) se recogen en la sede, con su propia información y consentimiento.</p>

	<h2>4. A quién comunicamos tus datos</h2>
	<p>No cedemos tus datos a terceros, salvo obligación legal (por ejemplo, a la Agencia Tributaria en el caso de los donativos). Algunos proveedores tratan datos por cuenta de AEDEMCR para prestarnos sus servicios, como el alojamiento web y el correo electrónico. Todos ellos han firmado el correspondiente contrato de encargado del tratamiento y ofrecen garantías adecuadas. No realizamos transferencias internacionales de datos desde esta web.</p>

	<h2>5. Fotografías y vídeos de actividades</h2>
	<p>En nuestras actividades podemos hacer fotos o vídeos para difundirlas en la web y en redes sociales. Solo publicamos imágenes de personas que han dado su consentimiento, y puedes retirarlo en cualquier momento.</p>

	<h2>6. Menores de edad</h2>
	<p>Los menores de 14 años no pueden enviarnos sus datos a través de la web sin el consentimiento de sus padres o tutores.</p>

	<h2>7. Tus derechos</h2>
	<p>Puedes ejercer tus derechos de <strong>acceso, rectificación, supresión, oposición, limitación del tratamiento y portabilidad</strong>, y retirar tu consentimiento en cualquier momento, escribiendo a <a href="mailto:<?php echo esc_attr( $d['email'] ); ?>"><?php echo esc_html( $d['email'] ); ?></a> o por correo postal a <?php echo esc_html( $d['address'] ); ?>, indicando qué derecho ejerces.</p>
	<p>Si consideras que no hemos tratado bien tus datos, puedes presentar una reclamación ante la Agencia Española de Protección de Datos (<a href="https://www.aepd.es" target="_blank" rel="noopener">www.aepd.es</a>).</p>

	<h2>8. Seguridad</h2>
	<p>Aplicamos medidas técnicas y organizativas para proteger tus datos: la web funciona con conexión cifrada (HTTPS) y los formularios no guardan los datos en la web, sino que se envían directamente al correo de la asociación.</p>
	<?php
	return ob_get_clean();
}

function aedem_legal_cookies() {
	$d = aedem_legal_data();
	ob_start();
	?>
	<p class="legal-updated"><?php echo esc_html( 'Última actualización: ' . $d['updated'] ); ?></p>

	<h2>1. ¿Qué son las cookies?</h2>
	<p>Las cookies, y tecnologías similares como el almacenamiento local del navegador, son pequeños archivos que una web guarda en tu dispositivo para recordar información sobre tu visita.</p>

	<h2>2. Cookies que usa esta web</h2>
	<p>Esta web <strong>no usa cookies de analítica ni de publicidad</strong>. Solo utiliza:</p>
	<div class="legal-table-wrap">
	<table class="legal-table">
		<thead><tr><th>Nombre</th><th>Titular</th><th>Finalidad</th><th>Duración</th><th>Tipo</th></tr></thead>
		<tbody>
			<tr><td>aedem_consent (almacenamiento local)</td><td>AEDEMCR</td><td>Recordar tu elección sobre las cookies</td><td>12 meses</td><td>Técnica, necesaria</td></tr>
			<tr><td>wordpress_*, wordpress_logged_in_*, wp-settings-*</td><td>AEDEMCR</td><td>Iniciar sesión en el panel de gestión. Solo afecta a las personas que administran la web</td><td>Sesión / hasta 1 año</td><td>Técnica, necesaria</td></tr>
			<tr><td>wordpress_test_cookie</td><td>AEDEMCR</td><td>Comprobar si el navegador acepta cookies al iniciar sesión</td><td>Sesión</td><td>Técnica, necesaria</td></tr>
		</tbody>
	</table>
	</div>
	<p>Las cookies técnicas son imprescindibles para que la web funcione y no necesitan tu consentimiento (art. 22.2 LSSI-CE).</p>

	<h2>3. Contenido de otras plataformas</h2>
	<p>Algunas páginas incluyen contenido de terceros: vídeos de YouTube o Vimeo, el mapa de Google Maps y publicaciones de Facebook, Instagram o X. Estas plataformas pueden instalar sus propias cookies, por eso <strong>no se cargan hasta que das tu permiso</strong>, ya sea en el aviso de cookies o con el botón «Aceptar y cargar» de cada contenido. Puedes consultar cómo usan las cookies:</p>
	<ul>
		<li>Google (YouTube y Google Maps): <a href="https://policies.google.com/technologies/cookies?hl=es" target="_blank" rel="noopener">policies.google.com/technologies/cookies</a></li>
		<li>Vimeo: <a href="https://vimeo.com/cookie_policy" target="_blank" rel="noopener">vimeo.com/cookie_policy</a></li>
		<li>Meta (Facebook e Instagram): <a href="https://www.facebook.com/policies/cookies/" target="_blank" rel="noopener">facebook.com/policies/cookies</a></li>
		<li>X: <a href="https://help.x.com/es/rules-and-policies/x-cookies" target="_blank" rel="noopener">help.x.com/es/rules-and-policies/x-cookies</a></li>
	</ul>
	<p>Los enlaces a nuestras redes sociales del pie de la web son enlaces normales: no instalan ninguna cookie hasta que entras en la red social.</p>

	<h2>4. Cómo cambiar tu elección</h2>
	<p>Puedes cambiar o retirar tu consentimiento en cualquier momento desde <button type="button" class="link-button" data-cookies-open>Configurar cookies</button> (también en el pie de todas las páginas). Además, puedes borrar o bloquear las cookies desde la configuración de tu navegador:</p>
	<ul>
		<li><a href="https://support.google.com/chrome/answer/95647?hl=es" target="_blank" rel="noopener">Chrome</a></li>
		<li><a href="https://support.mozilla.org/es/kb/Borrar%20cookies" target="_blank" rel="noopener">Firefox</a></li>
		<li><a href="https://support.apple.com/es-es/guide/safari/sfri11471/mac" target="_blank" rel="noopener">Safari</a></li>
		<li><a href="https://support.microsoft.com/es-es/microsoft-edge" target="_blank" rel="noopener">Edge</a></li>
	</ul>

	<h2>5. Más información</h2>
	<p>Para cualquier duda, escríbenos a <a href="mailto:<?php echo esc_attr( $d['email'] ); ?>"><?php echo esc_html( $d['email'] ); ?></a>. El tratamiento de tus datos se explica en la <a href="<?php echo esc_url( $d['privacy'] ); ?>">política de privacidad</a>.</p>
	<?php
	return ob_get_clean();
}
