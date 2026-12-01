<?php
/**
 * Formularios del tema: contacto, hazte socio/a, voluntariado y bolsa de empleo (con currículum).
 * Envían un email a la dirección de Personalizar → AEDEMCR → Datos de la asociación.
 *
 * RGPD: casilla de aceptación obligatoria (sin marcar), información básica de protección de datos
 * junto al botón (primera capa) y enlace a la política de privacidad completa (segunda capa).
 * No se guardan los datos en la web: solo se envían por email.
 * Antispam sin captcha: nonce, campo trampa, tiempo mínimo y límite de envíos por IP.
 *
 * @package aedem
 */

defined( 'ABSPATH' ) || exit;

/**
 * Tipos de formulario: título, texto del botón, asunto del email, finalidad (para el aviso RGPD) y campos.
 * Campos: clave => [etiqueta, tipo, obligatorio, ancho (full|half), opciones].
 */
function aedem_forms() {
	$base = array(
		'nombre'   => array( __( 'Nombre y apellidos', 'aedem' ), 'text', true, 'full' ),
		'telefono' => array( __( 'Teléfono', 'aedem' ), 'tel', true, 'half' ),
		'email'    => array( __( 'Email', 'aedem' ), 'email', true, 'half' ),
	);
	return array(
		'contacto'     => array(
			'button'  => __( 'Enviar mensaje', 'aedem' ),
			'subject' => 'Nuevo mensaje de contacto',
			'ok'      => __( '¡Gracias! Hemos recibido tu mensaje y te responderemos lo antes posible.', 'aedem' ),
			'purpose' => __( 'responder a tu consulta', 'aedem' ),
			'fields'  => array(
				'nombre'   => $base['nombre'],
				'telefono' => array( __( 'Teléfono', 'aedem' ), 'tel', false, 'half' ),
				'email'    => $base['email'],
				'asunto'   => array( __( 'Asunto', 'aedem' ), 'select', true, 'full', array( 'Información general', 'Quiero hacerme socio/a', 'Servicios (fisioterapia, psicología, trabajo social)', 'Voluntariado', 'Otro' ) ),
				'mensaje'  => array( __( 'Mensaje', 'aedem' ), 'textarea', true, 'full' ),
			),
		),
		'socio'        => array(
			'button'  => __( 'Quiero ser socio/a', 'aedem' ),
			'subject' => 'Nueva solicitud de socio/a',
			'ok'      => __( '¡Bienvenido/a! Hemos recibido tu solicitud: te llamaremos para completar el alta.', 'aedem' ),
			'purpose' => __( 'tramitar tu alta como socio/a y gestionar la relación asociativa', 'aedem' ),
			'fields'  => array(
				'nombre'    => $base['nombre'],
				'dni'       => array( __( 'DNI / NIE', 'aedem' ), 'text', true, 'half' ),
				'telefono'  => $base['telefono'],
				'email'     => array( __( 'Email', 'aedem' ), 'email', false, 'half' ),
				'direccion' => array( __( 'Dirección', 'aedem' ), 'text', true, 'half' ),
				'localidad' => array( __( 'Localidad', 'aedem' ), 'text', true, 'half' ),
				'cuota'     => array( __( 'Forma de pago preferida', 'aedem' ), 'select', false, 'half', array( 'Domiciliación bancaria', 'Transferencia', 'En la sede' ) ),
				'mensaje'   => array( __( '¿Algo que quieras contarnos? (opcional)', 'aedem' ), 'textarea', false, 'full' ),
			),
		),
		'voluntariado' => array(
			'button'  => __( 'Quiero ser voluntario/a', 'aedem' ),
			'subject' => 'Nueva solicitud de voluntariado',
			'ok'      => __( '¡Gracias por dar el paso! Nos pondremos en contacto contigo muy pronto.', 'aedem' ),
			'purpose' => __( 'gestionar tu participación como voluntario/a', 'aedem' ),
			'fields'  => array(
				'nombre'         => $base['nombre'],
				'telefono'       => $base['telefono'],
				'email'          => $base['email'],
				'localidad'      => array( __( 'Localidad', 'aedem' ), 'text', true, 'half' ),
				'disponibilidad' => array( __( 'Disponibilidad', 'aedem' ), 'select', false, 'half', array( 'Mañanas', 'Tardes', 'Fines de semana', 'Eventos puntuales' ) ),
				'mensaje'        => array( __( '¿Qué te gustaría aportar?', 'aedem' ), 'textarea', false, 'full' ),
			),
		),
		'empleo'       => array(
			'button'  => __( 'Enviar currículum', 'aedem' ),
			'subject' => 'Nueva candidatura (bolsa de empleo)',
			'ok'      => __( '¡Gracias! Hemos recibido tu candidatura y la tendremos en cuenta en próximos procesos.', 'aedem' ),
			'purpose' => __( 'valorar tu candidatura en los procesos de selección de AEDEMCR. Conservaremos tu currículum un máximo de un año', 'aedem' ),
			'fields'  => array(
				'nombre'   => $base['nombre'],
				'telefono' => $base['telefono'],
				'email'    => $base['email'],
				'puesto'   => array( __( 'Puesto o perfil', 'aedem' ), 'select', true, 'half', array( 'Fisioterapia', 'Psicología', 'Trabajo social', 'Logopedia', 'Terapia ocupacional', 'Otro' ) ),
				'cv'       => array( __( 'Currículum (PDF o Word, máx. 5 MB)', 'aedem' ), 'file', true, 'full' ),
				'mensaje'  => array( __( 'Cuéntanos algo de ti (opcional)', 'aedem' ), 'textarea', false, 'full' ),
			),
		),
	);
}

/**
 * Pinta un formulario.
 */
function aedem_form( $type = 'contacto' ) {
	$forms = aedem_forms();
	$type  = isset( $forms[ $type ] ) ? $type : 'contacto';
	$form  = $forms[ $type ];

	$status  = isset( $_GET['aedem_form'] ) ? sanitize_key( wp_unslash( $_GET['aedem_form'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$which   = isset( $_GET['f'] ) ? sanitize_key( wp_unslash( $_GET['f'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$privacy = aedem_page_url( 'politica-privacidad', '' );
	$has_file = (bool) array_filter( $form['fields'], fn( $f ) => 'file' === $f[1] );
	ob_start();
	?>
	<form class="form" id="formulario-<?php echo esc_attr( $type ); ?>" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-form<?php echo $has_file ? ' enctype="multipart/form-data"' : ''; ?>>
		<?php if ( $which === $type && 'ok' === $status ) : ?>
			<div class="form__notice form__notice--ok" role="status"><?php echo aedem_icon( 'check' ); // phpcs:ignore ?> <?php echo esc_html( $form['ok'] ); ?></div>
		<?php elseif ( $which === $type && 'error' === $status ) : ?>
			<div class="form__notice form__notice--error" role="alert"><?php esc_html_e( 'No se ha podido enviar. Revisa los campos obligatorios (y que el archivo sea PDF o Word de menos de 5 MB) o llámanos por teléfono.', 'aedem' ); ?></div>
		<?php endif; ?>

		<input type="hidden" name="action" value="aedem_form">
		<input type="hidden" name="form_type" value="<?php echo esc_attr( $type ); ?>">
		<input type="hidden" name="form_time" value="<?php echo esc_attr( time() ); ?>">
		<input type="hidden" name="redirect" value="<?php echo esc_url( is_singular() ? get_permalink() : home_url( '/' ) ); ?>">
		<?php wp_nonce_field( 'aedem_form_' . $type, 'aedem_nonce' ); ?>
		<div class="form__trap" aria-hidden="true"><label>Web <input type="text" name="web" tabindex="-1" autocomplete="off"></label></div>

		<div class="form__grid">
			<?php foreach ( $form['fields'] as $key => $f ) : ?>
				<?php
				list( $label, $input, $required, $width ) = $f;
				$options = $f[4] ?? array();
				$id      = 'f-' . $type . '-' . $key;
				$auto    = array( 'nombre' => 'name', 'email' => 'email', 'telefono' => 'tel', 'direccion' => 'street-address', 'localidad' => 'address-level2' )[ $key ] ?? 'off';
				?>
				<div class="form__field form__field--<?php echo esc_attr( $width ); ?><?php echo 'file' === $input ? ' form__field--file' : ''; ?>">
					<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?><?php echo $required ? ' <span aria-hidden="true">*</span>' : ''; ?></label>
					<?php if ( 'textarea' === $input ) : ?>
						<textarea id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $key ); ?>" rows="4" <?php echo $required ? 'required' : ''; ?>></textarea>
					<?php elseif ( 'select' === $input ) : ?>
						<select id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $key ); ?>" <?php echo $required ? 'required' : ''; ?>>
							<option value=""><?php esc_html_e( 'Elige una opción', 'aedem' ); ?></option>
							<?php foreach ( $options as $opt ) : ?>
								<option><?php echo esc_html( $opt ); ?></option>
							<?php endforeach; ?>
						</select>
					<?php elseif ( 'file' === $input ) : ?>
						<input id="<?php echo esc_attr( $id ); ?>" type="file" name="<?php echo esc_attr( $key ); ?>" accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" <?php echo $required ? 'required' : ''; ?>>
					<?php else : ?>
						<input id="<?php echo esc_attr( $id ); ?>" type="<?php echo esc_attr( $input ); ?>" name="<?php echo esc_attr( $key ); ?>" <?php echo $required ? 'required' : ''; ?> autocomplete="<?php echo esc_attr( $auto ); ?>">
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="form__rgpd">
			<p class="form__rgpd-title"><?php esc_html_e( 'Información básica sobre protección de datos', 'aedem' ); ?></p>
			<dl>
				<dt><?php esc_html_e( 'Responsable', 'aedem' ); ?></dt><dd>AEDEMCR · <?php echo esc_html( aedem_opt( 'nif' ) ); ?></dd>
				<dt><?php esc_html_e( 'Finalidad', 'aedem' ); ?></dt><dd><?php echo esc_html( ucfirst( $form['purpose'] ) ); ?>.</dd>
				<dt><?php esc_html_e( 'Legitimación', 'aedem' ); ?></dt><dd><?php esc_html_e( 'Tu consentimiento.', 'aedem' ); ?></dd>
				<dt><?php esc_html_e( 'Destinatarios', 'aedem' ); ?></dt><dd><?php esc_html_e( 'No se cederán datos a terceros, salvo obligación legal.', 'aedem' ); ?></dd>
				<dt><?php esc_html_e( 'Derechos', 'aedem' ); ?></dt><dd><?php esc_html_e( 'Acceso, rectificación, supresión, oposición, limitación y portabilidad, escribiendo a', 'aedem' ); ?> <?php echo esc_html( antispambot( aedem_opt( 'email' ) ) ); ?>.</dd>
			</dl>
		</div>

		<label class="form__check">
			<input type="checkbox" name="privacidad" value="1" required>
			<span class="form__box" aria-hidden="true"><?php echo aedem_icon( 'check' ); // phpcs:ignore ?></span>
			<span>
				<?php
				printf(
					/* translators: %s: enlace a la política de privacidad */
					esc_html__( 'He leído y acepto la %s. *', 'aedem' ),
					$privacy ? '<a href="' . esc_url( $privacy ) . '" target="_blank">' . esc_html__( 'política de privacidad', 'aedem' ) . '</a>' : esc_html__( 'política de privacidad', 'aedem' )
				);
				?>
			</span>
		</label>

		<button class="btn btn--accent" type="submit" data-magnetic><span><?php echo esc_html( $form['button'] ); ?></span><?php echo aedem_icon( 'arrow' ); // phpcs:ignore ?></button>
	</form>
	<?php
	return ob_get_clean();
}

/**
 * Procesa el envío.
 */
function aedem_form_submit() {
	$forms    = aedem_forms();
	$type     = isset( $_POST['form_type'] ) ? sanitize_key( wp_unslash( $_POST['form_type'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$type     = isset( $forms[ $type ] ) ? $type : 'contacto';
	$form     = $forms[ $type ];
	$redirect = isset( $_POST['redirect'] ) ? esc_url_raw( wp_unslash( $_POST['redirect'] ) ) : home_url( '/' ); // phpcs:ignore WordPress.Security.NonceVerification
	$redirect = wp_validate_redirect( $redirect, home_url( '/' ) );
	$back     = function ( $status ) use ( $redirect, $type ) {
		wp_safe_redirect( add_query_arg( array( 'aedem_form' => $status, 'f' => $type ), $redirect ) . '#formulario-' . $type );
		exit;
	};

	if ( ! isset( $_POST['aedem_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['aedem_nonce'] ) ), 'aedem_form_' . $type ) ) {
		$back( 'error' );
	}
	// Robots: campo trampa relleno o envío en menos de 3 segundos → se finge éxito y no se envía.
	$elapsed = time() - ( isset( $_POST['form_time'] ) ? absint( $_POST['form_time'] ) : 0 );
	if ( ! empty( $_POST['web'] ) || $elapsed < 3 ) {
		$back( 'ok' );
	}
	// Máximo 5 envíos por hora desde la misma IP.
	$ip_key = 'aedem_form_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '' );
	$sent   = (int) get_transient( $ip_key );
	if ( $sent >= 5 ) {
		$back( 'error' );
	}
	if ( empty( $_POST['privacidad'] ) ) {
		$back( 'error' );
	}

	$lines       = array();
	$reply       = '';
	$attachments = array();
	foreach ( $form['fields'] as $key => $f ) {
		list( $label, $input, $required ) = $f;

		if ( 'file' === $input ) {
			$file = $_FILES[ $key ] ?? null; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
			if ( ! $file || UPLOAD_ERR_NO_FILE === $file['error'] ) {
				if ( $required ) {
					$back( 'error' );
				}
				continue;
			}
			$check = wp_check_filetype_and_ext( $file['tmp_name'], $file['name'], array( 'pdf' => 'application/pdf', 'doc' => 'application/msword', 'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document' ) );
			if ( UPLOAD_ERR_OK !== $file['error'] || $file['size'] > 5 * MB_IN_BYTES || ! $check['ext'] ) {
				$back( 'error' );
			}
			// Copia temporal con nombre limpio, se adjunta al email y se borra.
			$tmp = trailingslashit( get_temp_dir() ) . 'cv-' . wp_generate_password( 8, false ) . '-' . sanitize_file_name( $file['name'] );
			if ( ! @move_uploaded_file( $file['tmp_name'], $tmp ) ) { // phpcs:ignore WordPress.PHP.NoSilencedErrors
				$back( 'error' );
			}
			$attachments[] = $tmp;
			$lines[]       = $label . ': ' . sanitize_file_name( $file['name'] ) . ' (' . __( 'adjunto', 'aedem' ) . ')';
			continue;
		}

		$raw   = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		$value = 'textarea' === $input ? sanitize_textarea_field( $raw ) : sanitize_text_field( $raw );
		if ( 'select' === $input && $value && ! in_array( $value, $f[4], true ) ) {
			$value = '';
		}
		if ( 'email' === $input && $value && ! is_email( $value ) ) {
			$back( 'error' );
		}
		if ( $required && '' === trim( $value ) ) {
			$back( 'error' );
		}
		if ( 'email' === $input ) {
			$reply = $value;
		}
		$lines[] = $label . ': ' . ( '' === $value ? '—' : $value );
	}

	$to      = aedem_opt( 'email' ) ? aedem_opt( 'email' ) : get_option( 'admin_email' );
	$subject = '[Web AEDEMCR] ' . $form['subject'];
	$body    = implode( "\n", $lines ) . "\n\n— " . __( 'Enviado desde', 'aedem' ) . ' ' . $redirect . "\n" . __( 'Aceptó la política de privacidad', 'aedem' ) . ': ' . wp_date( 'd/m/Y H:i' );
	$headers = $reply ? array( 'Reply-To: ' . $reply ) : array();

	$ok = wp_mail( $to, $subject, $body, $headers, $attachments );
	foreach ( $attachments as $path ) {
		wp_delete_file( $path );
	}
	set_transient( $ip_key, $sent + 1, HOUR_IN_SECONDS );
	$back( $ok ? 'ok' : 'error' );
}
add_action( 'admin_post_aedem_form', 'aedem_form_submit' );
add_action( 'admin_post_nopriv_aedem_form', 'aedem_form_submit' );

/**
 * Shortcodes para poner un formulario en cualquier página:
 * [aedem_contacto] [aedem_socio] [aedem_voluntariado] [aedem_empleo]
 */
foreach ( array( 'contacto', 'socio', 'voluntariado', 'empleo' ) as $aedem_form_type ) {
	add_shortcode( 'aedem_' . $aedem_form_type, fn() => aedem_form( $aedem_form_type ) );
}

/**
 * En las páginas que ya llevan un formulario del tema (Socio, Voluntariado, Bolsa de empleo),
 * se quitan los formularios antiguos de plugins para que no salgan dos.
 */
function aedem_remove_old_forms( $content ) {
	if ( is_page( array( 'socio', 'voluntariado', 'bolsa-de-empleo', 'contacto' ) ) && in_the_loop() ) {
		$content = preg_replace( '#\[(contact-form-7|contact-form|wpforms|ninja_form|ninja_forms|caldera_form|gravityform|formidable|cf7form|fluentform|et_pb_contact_form)\b[^\]]*\](?:.*?\[/\1\])?#is', '', $content );
	}
	return $content;
}
add_filter( 'the_content', 'aedem_remove_old_forms', 5 );
