<?php
/**
 * Helpers: idioma, URLs y utilidades de plantilla.
 *
 * @package AralarAbentura
 */

defined( 'ABSPATH' ) || exit;

/** URL absoluta de un asset del tema (rutas relativas a `assets/`). */
function ab_asset( $rel ) {
	return get_template_directory_uri() . '/assets/' . ltrim( $rel, '/' );
}

/**
 * Anchos de las variantes WebP generadas para cada JPEG.
 *
 * Se generan con `tools/build-webp.sh`. Una imagen solo tiene las variantes que
 * no superan su ancho original, así que la existencia se comprueba en disco.
 */
function ab_image_widths() {
	return array( 640, 1024, 1440, 2000 );
}

/**
 * `srcset` de las variantes WebP de una imagen, o '' si no hay ninguna.
 *
 * @param string $rel Ruta del JPEG relativa a `assets/`, p. ej. 'img/beigorri-01.jpg'.
 */
function ab_srcset( $rel ) {
	static $cache = array();

	if ( isset( $cache[ $rel ] ) ) {
		return $cache[ $rel ];
	}

	$base    = preg_replace( '/\.jpe?g$/i', '', ltrim( $rel, '/' ) );
	$sources = array();

	foreach ( ab_image_widths() as $w ) {
		$candidate = $base . '-' . $w . '.webp';

		if ( file_exists( get_theme_file_path( 'assets/' . $candidate ) ) ) {
			$sources[] = esc_url( ab_asset( $candidate ) ) . ' ' . $w . 'w';
		}
	}

	$cache[ $rel ] = implode( ', ', $sources );

	return $cache[ $rel ];
}

/**
 * Imagen responsive: WebP por `srcset` con el JPEG original como reserva.
 *
 * Se emite un `<picture>` para que un navegador sin soporte de WebP reciba el
 * JPEG. El CSS neutraliza la caja del `<picture>` con `display: contents`, de
 * modo que el `<img>` conserva exactamente el mismo comportamiento que antes.
 *
 * Si no hay variantes WebP, devuelve un `<img>` suelto: el tema sigue
 * funcionando aunque falten los assets generados.
 *
 * @param string $rel  Ruta del JPEG relativa a `assets/`.
 * @param string $alt  Texto alternativo; '' para imagen decorativa.
 * @param array  $args class, sizes, loading, fetchpriority, decoding, aria_hidden.
 */
function ab_picture( $rel, $alt = '', $args = array() ) {
	$a = wp_parse_args(
		$args,
		array(
			'class'         => '',
			'sizes'         => '100vw',
			'loading'       => 'lazy',
			'decoding'      => 'async',
			'fetchpriority' => '',
			'aria_hidden'   => false,
		)
	);

	$attrs = sprintf( ' src="%s" alt="%s"', esc_url( ab_asset( $rel ) ), esc_attr( $alt ) );

	if ( '' !== $a['class'] ) {
		$attrs .= sprintf( ' class="%s"', esc_attr( $a['class'] ) );
	}
	if ( $a['aria_hidden'] ) {
		$attrs .= ' aria-hidden="true"';
	}
	// Una imagen prioritaria no debe llevar loading="lazy": se contradicen.
	if ( '' !== $a['fetchpriority'] ) {
		$attrs .= sprintf( ' fetchpriority="%s"', esc_attr( $a['fetchpriority'] ) );
	} elseif ( '' !== $a['loading'] ) {
		$attrs .= sprintf( ' loading="%s"', esc_attr( $a['loading'] ) );
	}
	if ( '' !== $a['decoding'] ) {
		$attrs .= sprintf( ' decoding="%s"', esc_attr( $a['decoding'] ) );
	}

	$srcset = ab_srcset( $rel );

	if ( '' === $srcset ) {
		return '<img' . $attrs . ' />';
	}

	return sprintf(
		'<picture><source type="image/webp" srcset="%s" sizes="%s" /><img%s /></picture>',
		esc_attr( $srcset ),
		esc_attr( $a['sizes'] ),
		$attrs
	);
}

/**
 * Idioma activo de la petición.
 *
 * Se resuelve en servidor a partir de `?lang=`, de modo que cada idioma se
 * entrega ya renderizado en el HTML (a diferencia de la versión Next.js, donde
 * el cambio era solo en cliente y Google recibía siempre castellano).
 */
function ab_current_lang() {
	static $lang = null;

	if ( null !== $lang ) {
		return $lang;
	}

	$langs = ab_langs();
	$raw   = isset( $_GET['lang'] ) ? sanitize_key( wp_unslash( $_GET['lang'] ) ) : '';
	$lang  = in_array( $raw, $langs, true ) ? $raw : $langs[0];

	return $lang;
}

/** ¿Es el idioma por defecto (el que no lleva parámetro en la URL)? */
function ab_is_default_lang( $lang = null ) {
	$langs = ab_langs();
	return ( null === $lang ? ab_current_lang() : $lang ) === $langs[0];
}

/** Código BCP-47 para el atributo `lang` y para hreflang. */
function ab_lang_attr( $lang = null ) {
	$map  = array(
		'es' => 'es-ES',
		'eu' => 'eu-ES',
		'en' => 'en-GB',
	);
	$lang = null === $lang ? ab_current_lang() : $lang;

	return isset( $map[ $lang ] ) ? $map[ $lang ] : $lang;
}

/**
 * Enlace interno con el idioma activo preservado.
 *
 * @param string $path     Ruta relativa, p. ej. '/' o '/aventura/beigorri'.
 * @param string $fragment Ancla sin '#', p. ej. 'aventuras'.
 * @param string $lang     Idioma; por defecto, el activo.
 */
function ab_link( $path = '/', $fragment = '', $lang = null ) {
	$lang = null === $lang ? ab_current_lang() : $lang;
	$url  = home_url( $path );

	if ( ! ab_is_default_lang( $lang ) ) {
		$url = add_query_arg( 'lang', $lang, $url );
	}

	if ( '' !== $fragment ) {
		$url .= '#' . $fragment;
	}

	return $url;
}

/**
 * URL de la página de una actividad.
 *
 * Con barra final, que es la forma que el sitio ya tiene indexada. Las URLs sin
 * barra redirigen aquí con un 301 (ver ab_prepare_activity_request()).
 */
function ab_activity_link( $id, $lang = null ) {
	return ab_link( ab_activity_path( $id ), '', $lang );
}

/** Ruta canónica de una actividad, con barra final. */
function ab_activity_path( $id ) {
	return '/aventura/' . $id . '/';
}

/**
 * URL de la petición actual con otro idioma.
 *
 * Se reconstruye desde la ruta conocida (portada o actividad) en lugar de
 * reutilizar la query string entrante, para no reflejar parámetros ajenos.
 */
function ab_lang_switch_link( $lang ) {
	$activity = ab_current_activity();

	return $activity ? ab_activity_link( $activity, $lang ) : ab_link( '/', '', $lang );
}

/** URL de WhatsApp con mensaje prerellenado. */
function ab_wa_link( $message ) {
	$contact = ab_contact();

	return 'https://wa.me/' . $contact['wa'] . '?text=' . rawurlencode( $message );
}

/** Slug de la actividad de la petición actual, o '' si no es una. */
function ab_current_activity() {
	$id = get_query_var( 'ab_activity' );

	return ( $id && in_array( $id, ab_activity_order(), true ) ) ? $id : '';
}

/** Cadenas de interfaz del idioma activo. */
function ab_ui() {
	$strings = ab_ui_strings();

	return $strings[ ab_current_lang() ];
}

/** Contenido de portada del idioma activo. */
function ab_home() {
	$content = ab_home_content();

	return $content[ ab_current_lang() ];
}

/** Enlaces del nav principal, con el idioma activo preservado. */
function ab_nav_links( $labels ) {
	return array(
		array(
			'href'  => ab_link( '/', 'aventuras' ),
			'label' => $labels['activities'],
		),
		array(
			'href'  => ab_link( '/', 'nosotros' ),
			'label' => $labels['about'],
		),
		array(
			'href'  => ab_link( '/', 'contacto' ),
			'label' => $labels['contact'],
		),
	);
}

/** Siguiente actividad en el orden canónico (para el bloque «siguiente aventura»). */
function ab_next_activity( $id ) {
	$order = ab_activity_order();
	$idx   = array_search( $id, $order, true );

	if ( false === $idx ) {
		return $order[0];
	}

	return $order[ ( $idx + 1 ) % count( $order ) ];
}

/**
 * Imprime el número de orden con cero delante, como en el diseño original ("01").
 *
 * @param int $i Índice base 0.
 */
function ab_num( $i ) {
	return '0' . ( $i + 1 );
}
