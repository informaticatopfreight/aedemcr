# AEDEMCR · tema de WordPress

Tema a medida para **AEDEMCR**, la Asociación de Esclerosis Múltiple de Ciudad Real (delegación provincial de AEDEM-COCEMFE).

La idea que lo recorre todo es **el movimiento**: *«Nos movemos porque tú nos mueves»*. Usa el **logo oficial**, el triángulo rojo con el monograma EM, y sus colores, rojo y negro. Un **hilo rojo** hace de impulso nervioso y atraviesa la web, y el triángulo del logo aparece como motivo gráfico. En la portada, una red de neuronas reacciona al ratón y se ven impulsos que saltan de una neurona a otra. Si haces clic, disparas uno tú.

![Portada](aedemcr/screenshot.png)

---

## 1. Cambiar aedemcr.org a este tema

No hay que copiar ni reescribir nada: **las 164 noticias y todas las páginas se quedan como están**, y el tema las muestra con el diseño nuevo.

1. **Copia de seguridad** de la web (con el plugin que uséis o desde el panel del hosting).
2. Descarga `aedemcr.zip`: en GitHub → **Actions** → «Empaquetar tema» → artefacto **aedemcr-tema**, o ejecuta `./tools/build-zip.sh`.
3. **Apariencia → Temas → Añadir nuevo → Subir tema** → `aedemcr.zip` → **Activar**.
4. **Desactiva el plugin del aviso de cookies antiguo** (el de la barra «ACEPTO»). El tema trae uno propio que cumple la normativa, y si no lo desactivas saldrán dos avisos.
5. Si había un plugin de formularios (Contact Form 7 u otro), ya no hace falta para Contacto, Socio, Voluntariado ni Bolsa de empleo, porque el tema lleva sus propios formularios.
6. Instala **WP Mail SMTP** (o el SMTP de vuestro hosting) para que los correos de los formularios no acaben en spam.
7. Revisa la portada, una noticia antigua y las páginas. Si algo no convence, basta con volver a activar el tema anterior: no se ha borrado nada.

Al activarse, el tema hace estos ajustes **una sola vez**:

| Antes | Después |
|---|---|
| Portada con «ÚLTIMAS ENTRADAS» | Portada nueva con la sección **Actualidad** (carrusel horizontal de noticias) |
| Página BLOG (`/blog/`) | Listado **Actualidad** en `/actualidad/`. `/blog/` redirige solo |
| Menú en mayúsculas con «BLOG» | Menú del tema: Asociación · Esclerosis múltiple · Servicios · Actualidad · Colabora · Contacto. El antiguo se conserva en Apariencia → Menús |
| Títulos en MAYÚSCULAS («SERVICIOS», «EM VALOR») | Se muestran en formato normal («Servicios», «EM Valor») sin tocar la base de datos |
| Aviso de cookies «si continúa navegando…» | Aviso propio con Aceptar / Rechazar / Configurar (ver punto 4) |

Las direcciones de siempre (`/em/sintomas/`, `/colabora/socio/`…) no cambian, así que no se pierden enlaces ni posicionamiento en Google.

## 2. Qué se edita y dónde

| Qué | Dónde |
|---|---|
| **Noticias** | Entradas → **★ Nueva noticia (fácil)** (ver punto 3) |
| Portada: titular, botones, sello que gira, cinta en movimiento, cifras | Apariencia → Personalizar → **AEDEMCR** |
| Dirección, teléfonos, email (recibe los formularios), horario, redes, PayPal, IBAN | Personalizar → AEDEMCR → **Datos de la asociación, contacto y redes** |
| Textos de los apartados «Esclerosis múltiple», servicios y formas de colaborar de la portada | `aedemcr/inc/content.php` |
| Texto de cada página (Fisioterapia, Síntomas, Junta directiva…) | Páginas → editar, como siempre |
| Logo | Ya va el oficial de AEDEMCR: el símbolo en la cabecera, el logo completo en el pie y en la intro, y el icono de la pestaña. Para cambiarlo: Personalizar → Identidad del sitio → Logo |
| Fotos de «Quiénes somos» | Personalizar → AEDEMCR → Portada · Quiénes somos y cifras (fotos 1, 2 y 3) |
| Menú | Por defecto, el del tema. Para usar uno propio: Apariencia → Menús → marcar «Menú principal» |

**Formularios**: Contacto, Hazte socio/a, Voluntariado y Bolsa de empleo (con currículum adjunto, en PDF o Word de hasta 5 MB). Llegan al email de Personalizar. No guardan datos en la web y tienen antispam sin captcha. También se pueden poner en cualquier página con `[aedem_contacto]`, `[aedem_socio]`, `[aedem_voluntariado]` o `[aedem_empleo]`.

## 3. Publicar una noticia

**Entradas → ★ Nueva noticia (fácil)**: título, fecha, texto (se puede pegar desde Word o Facebook, porque se limpia solo) y fotos (la primera es la portada y las demás forman una galería que se abre a pantalla completa). Sale sola en la portada y en Actualidad.

## 4. Requisitos legales (RGPD, LOPDGDD, LSSI)

- **Aviso legal, Política de privacidad y Política de cookies**: el tema muestra textos **nuevos y actualizados** que se rellenan solos con los datos de Personalizar (nombre, NIF, dirección, email). Los textos antiguos no se borran: si se desmarca *Personalizar → AEDEMCR → Textos legales*, vuelven a verse.
- **Cookies**: la web no usa analítica ni publicidad. YouTube, Google Maps y las publicaciones de redes **no se cargan hasta que la persona acepta**. Mientras tanto se ve un recuadro con el botón «Aceptar y cargar». Aceptar y Rechazar están al mismo nivel, y la elección se puede cambiar en «Configurar cookies», en el pie. Así lo pide la guía de la AEPD de 2023.
- **Formularios**: casilla de privacidad obligatoria y sin marcar, información básica de protección de datos junto al botón (responsable, finalidad, legitimación, destinatarios y derechos) y enlace a la política completa.

⚠️ **Revisar con la asociación** (están en Personalizar y se cambian en un momento):
- **Dirección**: el pie y Contacto de la web antigua dicen *Calle Pozo Dulce 19, 13001*, pero la política de privacidad antigua decía *C/ Santa Teresa 2, 13003*. El tema usa Pozo Dulce. Hay que confirmarla.
- **Teléfonos**: 926 92 20 93 y 610 45 59 93. La privacidad antigua añadía el 677 82 88 89.
- **Horario**: lunes a viernes, de 10:30 a 14:00 (sacado de Contacto).
- **Nº de inscripción** en el registro de asociaciones (opcional, para el aviso legal).
- **IBAN** para donativos, si queréis que aparezca en Dona.
- **Cifras de la portada**: «1995, año de fundación», «más de 300 socios» (datos de aedemcr.org) y «18 de diciembre, Día Nacional de la EM».

## 5. Qué incluye

- **Portada**: intro con el impulso dibujándose (solo la primera visita), red de neuronas interactiva, titular letra a letra, sello que gira con el scroll, cinta de palabras que acelera al bajar, «Quiénes somos» con el texto que se enciende al leer, cifras con contador, **la mielina explicada con una animación** (sana → dañada → rehabilitación) mientras bajas, servicios en tarjetas que se apilan, **Actualidad en horizontal**, Colabora con burbuja que sigue al ratón, banda con frases que se cruzan y contacto.
- **Actualidad**: noticia destacada, filtros por categoría (Noticias, Eventos, EMocionarte, EMvalor) y «Ver más noticias» sin recargar.
- **Noticia**: cabecera grande, foto que se abre al entrar, galería con visor a pantalla completa, botones para compartir, anterior/siguiente y más actualidad.
- **Páginas**: las secciones (AEDEMCR, Esclerosis múltiple, Servicios, Colabora) muestran tarjetas con sus subpáginas, y cada subpágina enlaza con el resto de su sección. Dona lleva el botón de PayPal.
- **Accesibilidad**: si el sistema pide reducir el movimiento, la web se ve sin animaciones. Si el JavaScript falla, el contenido se muestra igualmente. Navegable con teclado.
- **Rendimiento y RGPD**: fuentes (Bricolage Grotesque y DM Sans) y librerías (GSAP, Lenis) incluidas en el tema, sin Google Fonts ni CDNs.
- **Compatibilidad**: galerías antiguas `[gallery]` y contenido maquetado con Divi, WPBakery u otros maquetadores. Si quedaran sus códigos `[vc_row]` en el texto, se limpian solos.

## 6. Estructura

```
aedemcr/                   ← el tema (esta carpeta es la que va en el .zip)
├── style.css              ← cabecera del tema
├── functions.php          ← configuración, scripts y ajustes al activar
├── inc/customizer.php     ← textos y datos editables (Personalizar → AEDEMCR)
├── inc/content.php        ← estructura de páginas, temas de EM, servicios y Colabora
├── inc/template-tags.php  ← funciones de apoyo (imagen automática, iconos, menú, fechas…)
├── inc/forms.php          ← formularios (contacto, socio, voluntariado, empleo)
├── inc/legal.php          ← aviso legal, privacidad y cookies
├── inc/cookies.php        ← aviso de cookies y bloqueo de contenido externo
├── inc/legacy-compat.php  ← limpia el contenido antiguo de maquetadores
├── inc/quick-post.php     ← «★ Nueva noticia (fácil)»
├── front-page.php         ← portada
├── page.php               ← páginas (con extras según la dirección)
├── home.php / archive.php / search.php → template-parts/listing.php   ← Actualidad
├── single.php, 404.php
├── template-parts/        ← tarjeta, cabecera de página, contacto, banda final
└── assets/
    ├── css/main.css       ← todos los estilos (colores en :root)
    ├── js/main.js         ← animaciones e interacción
    └── fonts/  vendor/  img/
tools/build-zip.sh         ← genera aedemcr.zip
```

Colores (`assets/css/main.css`, bloque `:root`): rojo del logo `#e1000f`, negro `#161514`, crema `#f7f3ed`, rosa suave `#fde4e1` y piedra `#ebe5dc`.

**Fotos incluidas** (`assets/img/fotos/`): vienen de aedem.org (sala de fisioterapia, actividad física al aire libre y el collage del Día Mundial de Ciudad Real). Conviene confirmar con AEDEM que se pueden usar, o cambiarlas por fotos propias desde Personalizar.

## Licencias

Tema GPL-2.0-or-later. GSAP (licencia estándar gratuita de GSAP), Lenis (MIT), Bricolage Grotesque y DM Sans (SIL Open Font License).

## Textos de la sección «Esclerosis múltiple»

`aedemcr/inc/textos-em.php` tiene textos divulgativos para *¿Qué es?*, *Tipos*, *Síntomas*, *Diagnóstico*, *Tratamientos* y *Rehabilitación*. Solo se usan si el tema se instala en un WordPress nuevo. En aedemcr.org esas páginas ya existen y se muestra su propio texto. Si queréis usar los textos nuevos, se pueden copiar y pegar en cada página.
