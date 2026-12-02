<?php
/**
 * Textos de la sección "Esclerosis múltiple".
 *
 * Solo se usan si el tema se instala en un WordPress nuevo y esas páginas no existen.
 * En aedemcr.org las páginas ya existen y se muestra su propio texto.
 * Contenido divulgativo: revisar con el equipo de AEDEMCR antes de publicarlo.
 *
 * @package aedem
 */

defined( 'ABSPATH' ) || exit;

/**
 * Slug de la página => contenido HTML.
 */
function aedem_em_texts() {
	$aviso = '<p><em>Esta información es divulgativa y no sustituye la consulta con tu neurólogo o tu equipo sanitario.</em></p>';

	return array(
		'que-es-la-esclerosis-multiple' => '
<p>La esclerosis múltiple (EM) es una enfermedad crónica del sistema nervioso central, es decir, del cerebro, la médula espinal y los nervios ópticos. Es una enfermedad autoinmune: el propio sistema de defensas del organismo ataca por error a la mielina.</p>
<h2>La mielina</h2>
<p>La mielina es la capa que envuelve y protege las fibras nerviosas, como el aislante de un cable. Gracias a ella, los impulsos nerviosos viajan rápido entre el cerebro y el resto del cuerpo. Cuando se inflama o se daña, aparecen zonas de lesión (placas o "esclerosis") en distintos puntos, y de ahí el nombre de la enfermedad. Los mensajes llegan más lentos, distorsionados o no llegan.</p>
<h2>Algunos datos</h2>
<ul>
<li>Suele diagnosticarse entre los 20 y los 40 años. Es la causa más frecuente de discapacidad neurológica no traumática en adultos jóvenes.</li>
<li>Es más frecuente en mujeres, aproximadamente dos o tres veces más que en hombres.</li>
<li>En España hay más de 55.000 personas con EM, según la Sociedad Española de Neurología.</li>
<li>No es contagiosa ni hereditaria en sentido estricto, aunque existe cierta predisposición genética.</li>
<li>No es una enfermedad mortal. La mayoría de las personas con EM tienen una esperanza de vida similar a la de la población general.</li>
</ul>
<h2>¿Por qué aparece?</h2>
<p>Todavía no se conoce la causa exacta. Se cree que intervienen varios factores a la vez: predisposición genética, algunas infecciones víricas (sobre todo el virus de Epstein-Barr), niveles bajos de vitamina D y el tabaco.</p>
<p>Cada persona vive la EM de una manera distinta. Por eso, la información, el tratamiento y el acompañamiento tienen que ser personalizados.</p>' . $aviso,

		'tipos-de-esclerosis-multiple'  => '
<p>La esclerosis múltiple no evoluciona igual en todas las personas. Según cómo se comporta a lo largo del tiempo, se distinguen varias formas.</p>
<h2>Síndrome clínico aislado (SCA)</h2>
<p>Es un primer episodio de síntomas neurológicos que dura al menos 24 horas y que puede ser el inicio de una EM. No todas las personas que lo tienen desarrollan después la enfermedad.</p>
<h2>EM remitente-recurrente (EMRR)</h2>
<p>Es la forma más frecuente al inicio: alrededor del 85 % de los diagnósticos. Se caracteriza por <strong>brotes</strong> (aparición de síntomas nuevos o empeoramiento de los existentes durante días o semanas) seguidos de periodos de recuperación total o parcial, llamados <strong>remisiones</strong>.</p>
<h2>EM secundaria progresiva (EMSP)</h2>
<p>Con los años, parte de las personas con la forma remitente-recurrente pasan a una fase en la que la discapacidad aumenta de forma gradual, con o sin brotes.</p>
<h2>EM primaria progresiva (EMPP)</h2>
<p>Afecta a entre el 10 y el 15 % de las personas con EM. Desde el principio, los síntomas avanzan de forma progresiva, sin brotes claros. Suele diagnosticarse algo más tarde y afecta por igual a hombres y mujeres.</p>
<p>Hoy, los neurólogos describen además si la enfermedad está <em>activa</em> (con brotes o lesiones nuevas) y si está <em>progresando</em>. Esto ayuda a elegir el tratamiento más adecuado en cada momento.</p>' . $aviso,

		'sintomas'                      => '
<p>Los síntomas de la esclerosis múltiple dependen de la zona del sistema nervioso afectada, por lo que varían mucho de una persona a otra e incluso en la misma persona con el tiempo. Muchos son <strong>invisibles</strong> para los demás, y por eso a veces cuesta que se comprendan.</p>
<h2>Los más frecuentes</h2>
<ul>
<li><strong>Fatiga:</strong> un cansancio intenso que no se corresponde con el esfuerzo realizado. Es uno de los síntomas más habituales y que más afectan al día a día.</li>
<li><strong>Alteraciones de la sensibilidad:</strong> hormigueos, adormecimiento, sensación de quemazón o de "corriente".</li>
<li><strong>Problemas visuales:</strong> visión borrosa o doble, o dolor al mover el ojo (neuritis óptica).</li>
<li><strong>Debilidad y problemas de movilidad:</strong> en brazos o piernas, rigidez muscular (espasticidad) y dificultad para caminar.</li>
<li><strong>Problemas de equilibrio y coordinación,</strong> mareo o vértigo.</li>
<li><strong>Alteraciones urinarias e intestinales:</strong> urgencia, frecuencia o dificultad para vaciar la vejiga.</li>
<li><strong>Cambios cognitivos:</strong> en la memoria, la atención o la velocidad para procesar información.</li>
<li><strong>Cambios emocionales:</strong> ansiedad o depresión, que también forman parte de la enfermedad y tienen tratamiento.</li>
<li><strong>Dolor</strong> y <strong>sensibilidad al calor:</strong> los síntomas pueden empeorar de forma temporal con las temperaturas altas.</li>
</ul>
<p>Tener alguno de estos síntomas no significa tener EM. Si aparecen, lo importante es consultarlo con el médico.</p>' . $aviso,

		'diagnostico'                   => '
<p>No existe una única prueba que confirme la esclerosis múltiple. El diagnóstico lo hace el <strong>neurólogo</strong>, que reúne la historia clínica, la exploración y los resultados de varias pruebas, y descarta otras enfermedades que pueden dar síntomas parecidos.</p>
<h2>Las pruebas más habituales</h2>
<ul>
<li><strong>Resonancia magnética (RM)</strong> del cerebro y de la médula: es la prueba principal. Permite ver las lesiones y comprobar si afectan a distintas zonas (diseminación en el espacio) y si aparecen en momentos distintos (diseminación en el tiempo).</li>
<li><strong>Punción lumbar:</strong> el análisis del líquido cefalorraquídeo busca signos de inflamación en el sistema nervioso, como las bandas oligoclonales.</li>
<li><strong>Potenciales evocados:</strong> miden la velocidad a la que viajan los impulsos nerviosos, por ejemplo, de la vista.</li>
<li><strong>Análisis de sangre:</strong> sirven para descartar otras causas.</li>
</ul>
<p>Los neurólogos siguen unos criterios internacionales, los de McDonald, que permiten hoy hacer un diagnóstico más temprano. Diagnosticar pronto es importante, porque los tratamientos funcionan mejor en las primeras fases.</p>
<h2>Después del diagnóstico</h2>
<p>Recibir el diagnóstico remueve muchas cosas. En AEDEMCR te acompañamos desde el primer momento, a ti y a tu familia, con información, apoyo psicológico y orientación social.</p>' . $aviso,

		'tratamientos'                  => '
<p>Hoy la esclerosis múltiple no tiene cura, pero sí tratamientos que han cambiado mucho su evolución en los últimos años. El tratamiento es siempre individual y lo decide el neurólogo junto con la persona.</p>
<h2>Tratamientos modificadores de la enfermedad</h2>
<p>Actúan sobre el sistema inmunitario para reducir el número y la intensidad de los brotes, frenar la aparición de lesiones nuevas y retrasar la progresión de la discapacidad. Los hay inyectables, orales y en infusión intravenosa, y con distintos niveles de eficacia.</p>
<h2>Tratamiento de los brotes</h2>
<p>Cuando hay un brote importante, se suelen usar corticoides durante unos días para reducir la inflamación y acelerar la recuperación.</p>
<h2>Tratamiento de los síntomas</h2>
<p>Hay tratamientos específicos para la fatiga, la espasticidad, el dolor, los problemas urinarios o los cambios de ánimo. Se combinan con la rehabilitación.</p>
<h2>Hábitos que ayudan</h2>
<ul>
<li>Hacer ejercicio físico adaptado de forma regular.</li>
<li>No fumar.</li>
<li>Llevar una alimentación equilibrada y cuidar el descanso.</li>
<li>Mantener la vida social y pedir apoyo cuando haga falta.</li>
</ul>' . $aviso,

		'rehabilitacion'                => '
<p>La rehabilitación es una parte fundamental del tratamiento de la esclerosis múltiple. Su objetivo es mantener o mejorar la autonomía, la movilidad y la calidad de vida en cada etapa de la enfermedad.</p>
<h2>Un trabajo de equipo</h2>
<ul>
<li><strong>Fisioterapia:</strong> trabaja la fuerza, el equilibrio, la marcha, la espasticidad y la fatiga.</li>
<li><strong>Terapia ocupacional:</strong> adapta las actividades del día a día y el entorno para ganar independencia.</li>
<li><strong>Logopedia:</strong> trata las dificultades del habla y de la deglución.</li>
<li><strong>Neuropsicología:</strong> estimula la memoria, la atención y otras funciones cognitivas.</li>
<li><strong>Psicología:</strong> ayuda a afrontar el diagnóstico y los cambios, para la persona y su familia.</li>
<li><strong>Trabajo social:</strong> orienta sobre recursos, ayudas, discapacidad y dependencia.</li>
</ul>
<p>La rehabilitación funciona mejor cuando es <strong>continuada y adaptada</strong> a cada persona. En AEDEMCR ofrecemos fisioterapia, atención psicológica y trabajo social, y te ayudamos a encontrar lo que necesites.</p>' . $aviso,
	);
}
