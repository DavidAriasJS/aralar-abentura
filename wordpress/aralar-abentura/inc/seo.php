<?php
/**
 * SEO/GEO: title, meta, Open Graph, hreflang, JSON-LD y sitemap.
 *
 * Réplica de lo que emitía el proyecto Next.js, con tres correcciones:
 *   1. hreflang real — cada URL alternativa sirve HTML en ese idioma (antes el
 *      cambio era solo en cliente y los cuatro hreflang de la portada
 *      apuntaban además a la misma URL).
 *   2. `openingHoursSpecification` con `dayOfWeek` y los dos tramos reales
 *      (antes: un único tramo 10:00–19:00 sin días, factualmente falso).
 *   3. `<html lang>` acorde al idioma servido (antes: siempre "es").
 *
 * @package AralarAbentura
 */

defined( 'ABSPATH' ) || exit;

/**
 * Coordenadas del negocio.
 *
 * OJO: heredadas del proyecto Next.js y sin verificar sobre mapa. Conviene
 * comprobarlas en Google Maps y, si procede, dar coordenadas propias a cada
 * actividad (Beigorri está en el robledal de Aritzalde; el kayak sale de la
 * presa de Alli). Se pueden sobreescribir con el filtro `ab_geo`.
 */
function ab_geo( $activity = '' ) {
	return apply_filters(
		'ab_geo',
		array(
			'latitude'  => 43.0012,
			'longitude' => -1.8838,
		),
		$activity
	);
}

/**
 * Perfiles oficiales del negocio en otras plataformas (`sameAs` del JSON-LD).
 *
 * PARA AÑADIR REDES SOCIALES: descomenta las líneas y pon las URLs reales.
 * Le dice a Google que esas cuentas son de este mismo negocio, lo que refuerza
 * la entidad y ayuda a que aparezca el panel de información en las búsquedas.
 *
 * A julio de 2026 el negocio no tiene perfiles, así que está vacío — y estando
 * vacío la propiedad no se emite, que es lo correcto (mejor omitirla que
 * declararla en blanco).
 */
function ab_same_as() {
	$profiles = array(
		// 'https://www.instagram.com/aralarabentura',
		// 'https://www.facebook.com/aralarabentura',
		// 'https://www.tripadvisor.es/...',
		// Ficha de Google Business, si la hay.
	);

	return array_filter( (array) apply_filters( 'ab_same_as', $profiles ) );
}

/** Metadatos SEO por actividad (textos curados en castellano, como en Next.js). */
function ab_seo_activity_data() {
	return apply_filters(
		'ab_seo_activity_data',
		array(
			'beigorri' => array(
				'title'             => 'Beigorri Abentura Parkea — Parque de aventura en Lekunberri',
				'description'       => 'Parque de aventura en Lekunberri (Navarra): 4 circuitos de tirolinas y juegos entre robles centenarios. Desde 12 €. Aventura en familia en la Sierra de Aralar.',
				'image'             => 'img/beigorri/portada.jpg',
				'schemaName'        => 'Beigorri Abentura Parkea',
				'schemaDescription' => 'Parque de aventura en el robledal de Aritzalde, Lekunberri. 4 circuitos con tirolinas a distintas alturas para todas las edades desde 2001.',
				'price'             => '12',
				'offerName'         => 'Beigorri Abentura Parkea',
				'offerDescription'  => 'Desde 12 € / persona (un circuito, tarifa reducida). Todos los circuitos 22 € (2 h). IVA incluido.',
				'touristType'       => array( 'Familias', 'Grupos', 'Escolares', 'Empresas' ),
				'faq'               => array(
					array(
						'q' => '¿Cuánto cuesta Beigorri Abentura Parkea?',
						'a' => 'Todos los circuitos (2 horas): 22 € tarifa general / 20 € tarifa reducida. Un único circuito (~20 min): 14 € tarifa general / 12 € tarifa reducida. Precios por persona con IVA incluido. La tarifa reducida aplica a empadronados en Lekunberri y a grupos de 20 o más personas.',
					),
					array(
						'q' => '¿Cuántos circuitos tiene el parque Beigorri?',
						'a' => 'Beigorri tiene 4 circuitos: Galtzagorri (~60 m, apto para todas las edades), Jentila (~100 m, altura mínima 1,40 m), Sorgina (~140 m, altura mínima 1,40 m) y Ortzi (~160 m, altura mínima 1,40 m). Cada uno lleva el nombre de un ser de la mitología vasca.',
					),
					array(
						'q' => '¿Cuándo abre Beigorri en verano?',
						'a' => 'En julio y agosto Beigorri abre de miércoles a domingo (lunes y martes cerrado), en horario de mañanas de 10:00 a 13:00 y tardes de 16:00 a 19:00. En abril, mayo, junio, septiembre y octubre abre fines de semana y festivos.',
					),
					array(
						'q' => '¿Hay límite de altura o edad en Beigorri?',
						'a' => 'Los circuitos Jentila, Sorgina y Ortzi requieren una altura mínima de 1,40 m. El circuito Galtzagorri es apto para todas las edades. Quienes no alcancen 1,40 m pueden acceder a los circuitos de altura acompañados de una persona más alta y responsable (1 adulto por cada 2 personas).',
					),
				),
			),
			'plazaola' => array(
				// Sin repetir «Plazaola»: con el sufijo de marca, el título completo
				// pasaba de 86 caracteres y se cortaba en el resultado de búsqueda.
				'title'             => 'Plazaola Biziz Bizi — Alquiler de bicis en la Vía Verde',
				'description'       => 'Recorre la Vía Verde del Plazaola en bici de montaña o eléctrica. 78 km de túneles y bosque desde 23 €/media jornada. Centro cicloturista en Lekunberri, Navarra.',
				'image'             => 'img/plazaola-02.jpg',
				'schemaName'        => 'Plazaola Biziz Bizi',
				'schemaDescription' => 'Alquiler de bicicletas de montaña y eléctricas para recorrer la Vía Verde del Plazaola. 78 km de ruta entre Lekunberri y Donostia por túneles y bosques.',
				'price'             => '23',
				'offerName'         => 'Plazaola Biziz Bizi — Alquiler de bicis',
				'offerDescription'  => 'Desde 23 € / medio día. Incluye seguro y asistencia.',
				'touristType'       => array( 'Familias', 'Grupos', 'Ciclistas' ),
				'faq'               => array(
					array(
						'q' => '¿Cuánto cuesta alquilar una bicicleta en Plazaola Biziz Bizi?',
						'a' => 'El alquiler de bicicletas en Plazaola Biziz Bizi empieza desde 23 € la media jornada. Consulta las tarifas completas según tipo de bicicleta (montaña, eléctrica, adaptada o handbike) y duración en nuestra página.',
					),
					array(
						'q' => '¿Qué tipos de bicicleta tienen disponibles?',
						'a' => 'Plazaola Biziz Bizi dispone de bicicletas de montaña, bicicletas eléctricas, bicis adaptadas y handbikes para personas con movilidad reducida. También tienen duchas en el local.',
					),
					array(
						'q' => '¿Cuántos kilómetros tiene la Vía Verde del Plazaola?',
						'a' => 'La Vía Verde del Plazaola tiene 78 km en total, desde Lekunberri (Navarra) hasta Donostia / San Sebastián (Gipuzkoa), atravesando túneles históricos y bosques de gran belleza.',
					),
					array(
						'q' => '¿Se necesita experiencia previa para hacer la Vía Verde del Plazaola en bici?',
						'a' => 'No se necesita experiencia previa. La Vía Verde del Plazaola es una ruta sin tráfico, sobre antiguo trazado ferroviario, apta para todas las edades y niveles. Es una de las rutas cicloturistas más populares del País Vasco y Navarra.',
					),
				),
			),
			'larraun'  => array(
				'title'             => 'Larraun Kayak — Kayak en el río Larraun, Navarra',
				'description'       => 'Navegación en kayak por aguas tranquilas del río Larraun entre bosques. Desde 20 €/persona, hasta la cascada de Ixkier. Ideal para familias. Lekunberri, Navarra.',
				'image'             => 'img/larraun/portada.jpg',
				'schemaName'        => 'Larraun Kayak',
				'schemaDescription' => 'Actividad de kayak en aguas tranquilas del río Larraun entre hayedos y robledales. Ruta hasta la cascada de Ixkier, apta para todas las edades.',
				'price'             => '20',
				'offerName'         => 'Larraun Kayak',
				// Los 20 € son la tarifa de grupos de 12 a 20 personas; de 1 a 6
				// son 25 €. Se mantiene «desde 20 €» por coherencia con el resto
				// del sitio, que ya anuncia ese precio.
				'offerDescription'  => 'Desde 20 € / persona. Recorrido Alli → Mugiro.',
				'touristType'       => array( 'Familias', 'Grupos' ),
				'faq'               => array(
					array(
						'q' => '¿Cuánto cuesta el kayak en el río Larraun?',
						'a' => 'El kayak en el río Larraun cuesta desde 20 € por persona, con el equipo incluido (kayak, paddle y chaleco salvavidas).',
					),
					array(
						'q' => '¿Es apto para principiantes y niños el kayak en el Larraun?',
						'a' => 'Sí, el río Larraun tiene aguas tranquilas y es perfectamente apto para principiantes, familias y niños. No se necesita experiencia previa en kayak.',
					),
					array(
						'q' => '¿Dónde va la ruta de kayak del río Larraun?',
						'a' => 'La ruta de kayak navega desde Lekunberri a lo largo del río Larraun entre hayedos y robledales, hasta llegar a la cascada de Ixkier. Es un recorrido de gran belleza natural en plena Sierra de Aralar.',
					),
					array(
						'q' => '¿Qué equipo hay que llevar para el kayak en Larraun?',
						'a' => 'Larraun Kayak proporciona kayak, paddle y chaleco salvavidas. Se recomienda llevar ropa que se pueda mojar, calzado que se sujete al pie (no chanclas), protector solar, gorra y agua.',
					),
				),
			),
		)
	);
}

/** Preguntas frecuentes de la portada (castellano). */
function ab_seo_home_faq() {
	return apply_filters(
		'ab_seo_home_faq',
		array(
			array(
				'q' => '¿Qué actividades ofrece Aralar Abentura?',
				'a' => 'Aralar Abentura ofrece tres actividades de turismo activo en Lekunberri (Navarra): Beigorri Abentura Parkea, el primer parque de aventura de la Península Ibérica con 4 circuitos de tirolinas; Plazaola Biziz Bizi, alquiler de bicicletas de montaña y eléctricas para recorrer los 78 km de la Vía Verde del Plazaola; y Larraun Kayak, navegación en kayak por las aguas tranquilas del río Larraun hasta la cascada de Ixkier.',
			),
			array(
				'q' => '¿Dónde está Aralar Abentura?',
				'a' => 'Aralar Abentura está en Lekunberri, en la Sierra de Aralar (Navarra), a 40 km de Pamplona y a 50 km de San Sebastián / Donostia.',
			),
			array(
				'q' => '¿Cuándo está abierto Aralar Abentura?',
				'a' => 'Las actividades de Aralar Abentura abren de marzo a noviembre. En temporada alta (julio y agosto) Beigorri abre de miércoles a domingo. En primavera y otoño abre fines de semana y festivos. Los grupos de más de 10 personas pueden reservar cualquier día del año con reserva previa.',
			),
			array(
				'q' => '¿Cómo se puede reservar en Aralar Abentura?',
				'a' => 'Se puede reservar por WhatsApp o teléfono al 689 222 475 o al 621 283 429, o enviando un email a info@aralarabentura.eus.',
			),
		)
	);
}

/**
 * Título del documento para la petición actual.
 *
 * @param string $title Título que trae WordPress; se devuelve tal cual fuera de
 *                      las vistas del tema, para no titular «Aralar Abentura —
 *                      Turismo activo…» una entrada de ejemplo.
 */
function ab_document_title( $title = '' ) {
	if ( ! ab_is_theme_view() ) {
		return $title;
	}

	$lang     = ab_current_lang();
	$activity = ab_current_activity();

	if ( $activity ) {
		if ( ab_is_default_lang() ) {
			$data = ab_seo_activity_data();
			return $data[ $activity ]['title'] . ' | Aralar Abentura';
		}

		$detail = ab_activity_detail();
		return $detail[ $activity ][ $lang ]['hero']['title'] . ' | Aralar Abentura';
	}

	if ( ab_is_default_lang() ) {
		return 'Aralar Abentura — Turismo activo en la Sierra de Aralar, Navarra';
	}

	$ui = ab_ui();
	return 'Aralar Abentura — ' . rtrim( $ui['footerTagline'], '.' );
}

/** Meta description para la petición actual. */
function ab_meta_description() {
	$lang     = ab_current_lang();
	$activity = ab_current_activity();

	if ( $activity ) {
		if ( ab_is_default_lang() ) {
			$data = ab_seo_activity_data();
			return $data[ $activity ]['description'];
		}

		$detail = ab_activity_detail();
		return $detail[ $activity ][ $lang ]['hero']['subtitle'];
	}

	if ( ab_is_default_lang() ) {
		return 'Parque de aventura, alquiler de bicis y kayak en Lekunberri (Navarra). Beigorri, Plazaola Biziz Bizi y Larraun Kayak: tres experiencias únicas en la Sierra de Aralar.';
	}

	$home = ab_home();
	return $home['intro']['body'];
}

/** Imagen social (og:image) para la petición actual. */
function ab_social_image() {
	$activity = ab_current_activity();

	if ( $activity ) {
		$data = ab_seo_activity_data();
		return ab_asset( $data[ $activity ]['image'] );
	}

	return ab_asset( 'og-image.jpg' );
}

/**
 * URL canónica (sin el parámetro de idioma: el canónico es el castellano).
 *
 * Con barra final, coincidiendo con las URLs que el sitio ya tiene indexadas.
 */
function ab_canonical_url() {
	$activity = ab_current_activity();

	return $activity
		? home_url( ab_activity_path( $activity ) )
		: home_url( '/' );
}

add_filter( 'pre_get_document_title', 'ab_document_title' );

/**
 * `<html lang>` acorde al idioma servido, no al locale de WordPress.
 *
 * En la versión Next.js estaba fijo en "es" incluso al mostrar euskera o inglés.
 */
function ab_language_attributes( $output ) {
	return 'lang="' . esc_attr( ab_lang_attr() ) . '"';
}
add_filter( 'language_attributes', 'ab_language_attributes' );

// El canónico y los hreflang los emite el tema; se retira el de WP para no duplicar.
remove_action( 'wp_head', 'rel_canonical' );

/**
 * ¿Es una de las vistas propias del tema (portada o página de actividad)?
 *
 * Todo lo demás —una entrada, un archivo de autor, la categoría por defecto—
 * queda fuera del sitio real. Antes recibía los metadatos y el JSON-LD de la
 * portada, de modo que se declaraba una FAQPage sobre contenido que no la
 * contiene; Google exige que el marcado corresponda a lo visible en la página,
 * y ese desajuste puede invalidar el resultado enriquecido de todo el dominio.
 */
function ab_is_theme_view() {
	return ab_current_activity() || is_front_page();
}

/**
 * Fuera de las vistas propias: noindex y ningún metadato heredado.
 *
 * `follow` para que los enlaces del pie sigan transmitiendo señal a la portada
 * y a las actividades.
 */
function ab_head_meta_offsite() {
	echo "<meta name=\"robots\" content=\"noindex, follow\" />\n";
}

/** Cabecera: description, canonical, hreflang, Open Graph y Twitter. */
function ab_head_meta() {
	if ( ! ab_is_theme_view() ) {
		ab_head_meta_offsite();

		return;
	}

	$lang        = ab_current_lang();
	$canonical   = ab_canonical_url();
	$description = ab_meta_description();
	$title       = ab_document_title();
	$image       = ab_social_image();
	$activity    = ab_current_activity();
	$path        = $activity ? ab_activity_path( $activity ) : '/';

	printf(
		"<meta name=\"description\" content=\"%s\" />\n",
		esc_attr( $description )
	);
	printf(
		"<link rel=\"canonical\" href=\"%s\" />\n",
		esc_url( $canonical )
	);

	// hreflang: cada URL sirve realmente ese idioma (ver cabecera del archivo).
	foreach ( ab_langs() as $code ) {
		printf(
			"<link rel=\"alternate\" hreflang=\"%s\" href=\"%s\" />\n",
			esc_attr( ab_lang_attr( $code ) ),
			esc_url( ab_link( $path, '', $code ) )
		);
	}
	printf(
		"<link rel=\"alternate\" hreflang=\"x-default\" href=\"%s\" />\n",
		esc_url( ab_link( $path, '', ab_langs()[0] ) )
	);

	$og_locales = array(
		'es' => 'es_ES',
		'eu' => 'eu_ES',
		'en' => 'en_GB',
	);

	printf( "<meta property=\"og:site_name\" content=\"Aralar Abentura\" />\n" );
	printf( "<meta property=\"og:type\" content=\"website\" />\n" );
	printf( "<meta property=\"og:title\" content=\"%s\" />\n", esc_attr( $title ) );
	printf( "<meta property=\"og:description\" content=\"%s\" />\n", esc_attr( $description ) );
	printf( "<meta property=\"og:url\" content=\"%s\" />\n", esc_url( ab_link( $path ) ) );
	printf( "<meta property=\"og:locale\" content=\"%s\" />\n", esc_attr( $og_locales[ $lang ] ) );

	foreach ( $og_locales as $code => $locale ) {
		if ( $code !== $lang ) {
			printf( "<meta property=\"og:locale:alternate\" content=\"%s\" />\n", esc_attr( $locale ) );
		}
	}

	printf( "<meta property=\"og:image\" content=\"%s\" />\n", esc_url( $image ) );
	printf( "<meta property=\"og:image:width\" content=\"1200\" />\n" );
	printf( "<meta property=\"og:image:height\" content=\"630\" />\n" );
	printf(
		"<meta property=\"og:image:alt\" content=\"%s\" />\n",
		esc_attr( $activity ? $title : 'Hayedo de la Sierra de Aralar — Aralar Abentura' )
	);
	printf( "<meta name=\"twitter:card\" content=\"summary_large_image\" />\n" );
	printf( "<meta name=\"twitter:image\" content=\"%s\" />\n", esc_url( $image ) );
}
add_action( 'wp_head', 'ab_head_meta', 2 );

/** Nodo LocalBusiness/TouristAttraction de la organización. */
function ab_schema_organization() {
	$contact = ab_contact();
	$geo     = ab_geo();
	$base    = untrailingslashit( home_url( '/' ) );

	$node = array(
		'@type'                     => array( 'LocalBusiness', 'TouristAttraction' ),
		'@id'                       => $base . '/#organization',
		'name'                      => 'Aralar Abentura',
		'description'               => 'Turismo activo en la Sierra de Aralar, Navarra. Parque de aventura Beigorri, alquiler de bicis Plazaola Biziz Bizi y kayak en el río Larraun.',
		'url'                       => $base,
		'image'                     => ab_asset( 'img/beigorri-01.jpg' ),
		'telephone'                 => '+34689222475',
		'email'                     => $contact['email'],
		'address'                   => array(
			'@type'           => 'PostalAddress',
			'addressLocality' => 'Lekunberri',
			'addressRegion'   => 'Navarra',
			'postalCode'      => '31870',
			'addressCountry'  => 'ES',
		),
		'geo'                       => array_merge( array( '@type' => 'GeoCoordinates' ), $geo ),
		// Dos tramos diarios (cierra de 13:00 a 16:00) y los días reales de cada
		// periodo, según el apartado «Temporada y horario» de Beigorri.
		'openingHoursSpecification' => array(
			array(
				'@type'        => 'OpeningHoursSpecification',
				'dayOfWeek'    => array( 'Saturday', 'Sunday' ),
				'opens'        => '10:00',
				'closes'       => '13:00',
				'validFrom'    => '2026-03-28',
				'validThrough' => '2026-11-01',
			),
			array(
				'@type'        => 'OpeningHoursSpecification',
				'dayOfWeek'    => array( 'Saturday', 'Sunday' ),
				'opens'        => '16:00',
				'closes'       => '19:00',
				'validFrom'    => '2026-03-28',
				'validThrough' => '2026-11-01',
			),
			array(
				'@type'        => 'OpeningHoursSpecification',
				'dayOfWeek'    => array( 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' ),
				'opens'        => '10:00',
				'closes'       => '13:00',
				'validFrom'    => '2026-07-01',
				'validThrough' => '2026-08-31',
			),
			array(
				'@type'        => 'OpeningHoursSpecification',
				'dayOfWeek'    => array( 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' ),
				'opens'        => '16:00',
				'closes'       => '19:00',
				'validFrom'    => '2026-07-01',
				'validThrough' => '2026-08-31',
			),
		),
		'priceRange'                => '€€',
		'currenciesAccepted'        => 'EUR',
		'inLanguage'                => ab_langs(),
		'touristType'               => array( 'Familias', 'Grupos de amigos', 'Escolares', 'Empresas' ),
		// Aralar Abentura es la marca comercial; la empresa es ED+ Zerbitzuak,
		// tal y como consta en el aviso legal del pie.
		'brand'                     => array(
			'@type' => 'Organization',
			'name'  => 'ED+ Zerbitzuak',
		),
		'areaServed'                => 'Sierra de Aralar, Lekunberri, Larraun (Nafarroa)',
		'makesOffer'                => ab_schema_offers(),
	);

	$same_as = ab_same_as();
	if ( $same_as ) {
		$node['sameAs'] = array_values( $same_as );
	}

	return $node;
}

/** Las tres ofertas del negocio, para `makesOffer` de la organización. */
function ab_schema_offers() {
	$offers = array();

	foreach ( ab_seo_activity_data() as $id => $seo ) {
		$offers[] = array(
			'@type'         => 'Offer',
			'name'          => $seo['offerName'],
			'description'   => $seo['offerDescription'],
			'url'           => home_url( ab_activity_path( $id ) ),
			'price'         => $seo['price'],
			'priceCurrency' => 'EUR',
			'availability'  => 'https://schema.org/InStock',
		);
	}

	return $offers;
}

/** JSON-LD de la portada. */
function ab_schema_home() {
	$base  = untrailingslashit( home_url( '/' ) );
	$graph = array(
		ab_schema_organization(),
		array(
			'@type'       => 'WebSite',
			'@id'         => $base . '/#website',
			'url'         => $base,
			'name'        => 'Aralar Abentura',
			'description' => 'Turismo activo en la Sierra de Aralar, Navarra',
			'publisher'   => array( '@id' => $base . '/#organization' ),
			'inLanguage'  => ab_langs(),
		),
	);

	// El FAQPage solo se emite en castellano: es el idioma en que están escritas
	// las preguntas, y marcar una FAQ en castellano sobre una página en euskera
	// o inglés sería incoherente para Google.
	if ( ab_is_default_lang() ) {
		$graph[] = ab_schema_faq( ab_seo_home_faq() );
	}

	return array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);
}

/** Construye un nodo FAQPage a partir de pares pregunta/respuesta. */
function ab_schema_faq( $faq ) {
	$questions = array();

	foreach ( $faq as $item ) {
		$questions[] = array(
			'@type'          => 'Question',
			'name'           => $item['q'],
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => $item['a'],
			),
		);
	}

	return array(
		'@type'      => 'FAQPage',
		'mainEntity' => $questions,
	);
}

/** JSON-LD de una página de actividad. */
function ab_schema_activity( $id ) {
	$data   = ab_seo_activity_data();
	$seo    = $data[ $id ];
	$base   = untrailingslashit( home_url( '/' ) );
	$url    = home_url( ab_activity_path( $id ) );
	$detail = ab_activity_detail();
	$ui     = ab_ui();

	$graph = array(
		array(
			'@type'             => 'TouristAttraction',
			'@id'               => $url . '#attraction',
			'name'              => $seo['schemaName'],
			'description'       => $seo['schemaDescription'],
			'url'               => $url,
			'image'             => ab_asset( $seo['image'] ),
			'address'           => array(
				'@type'           => 'PostalAddress',
				'addressLocality' => 'Lekunberri',
				'addressRegion'   => 'Navarra',
				'addressCountry'  => 'ES',
			),
			'geo'                  => array_merge( array( '@type' => 'GeoCoordinates' ), ab_geo( $id ) ),
			'availableLanguage'    => array( 'Spanish', 'Basque', 'English' ),
			// Abierto al público pero de pago: las tres actividades tienen tarifa.
			'publicAccess'         => true,
			'isAccessibleForFree'  => false,
			'touristType'          => $seo['touristType'],
			'provider'             => array( '@id' => $base . '/#organization' ),
			'isPartOf'             => array( '@id' => $base . '/#organization' ),
			'offers'               => array(
				'@type'         => 'Offer',
				'description'   => $seo['offerDescription'],
				'price'         => $seo['price'],
				'priceCurrency' => 'EUR',
				'availability'  => 'https://schema.org/InStock',
				'url'           => $url,
			),
		),
		array(
			'@type'           => 'BreadcrumbList',
			'itemListElement' => array(
				array(
					'@type'    => 'ListItem',
					'position' => 1,
					'name'     => $ui['navHome'],
					'item'     => $base,
				),
				array(
					'@type'    => 'ListItem',
					'position' => 2,
					'name'     => $detail[ $id ][ ab_current_lang() ]['hero']['title'],
					'item'     => $url,
				),
			),
		),
	);

	if ( ab_is_default_lang() ) {
		$graph[] = ab_schema_faq( $seo['faq'] );
	}

	return array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);
}

/** Imprime el bloque JSON-LD correspondiente a la petición. */
function ab_print_schema() {
	// Solo en las vistas propias: el marcado tiene que describir lo que se ve.
	if ( ! ab_is_theme_view() ) {
		return;
	}

	$activity = ab_current_activity();
	$schema   = $activity ? ab_schema_activity( $activity ) : ab_schema_home();

	echo '<script type="application/ld+json">'
		. wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE )
		. "</script>\n";
}
add_action( 'wp_head', 'ab_print_schema', 5 );

/**
 * Añade las tres páginas de actividad al sitemap de WordPress.
 *
 * Son URLs servidas por rewrite (no son posts), así que el núcleo no las
 * conoce; sin esto quedarían fuera de wp-sitemap.xml.
 */
function ab_register_sitemap_provider() {
	if ( ! class_exists( 'WP_Sitemaps_Provider' ) || class_exists( 'AB_Sitemap_Activities' ) ) {
		return;
	}

	class AB_Sitemap_Activities extends WP_Sitemaps_Provider {

		public function __construct() {
			$this->name        = 'aventuras';
			$this->object_type = 'aventura';
		}

		public function get_url_list( $page_num, $object_subtype = '' ) {
			$urls = array();

			foreach ( ab_activity_order() as $id ) {
				$urls[] = array( 'loc' => home_url( ab_activity_path( $id ) ) );
			}

			return $urls;
		}

		public function get_max_num_pages( $object_subtype = '' ) {
			return 1;
		}
	}

	wp_register_sitemap_provider( 'aventuras', new AB_Sitemap_Activities() );
}
add_action( 'init', 'ab_register_sitemap_provider' );

/**
 * Deja fuera del sitemap los archivos de autor y de taxonomías.
 *
 * En un sitio de cuatro páginas no aportan nada, y el de autor exponía además el
 * nombre del usuario administrador en `/author/admin/`.
 *
 * @param WP_Sitemaps_Provider $provider Proveedor a registrar.
 * @param string               $name     Nombre del proveedor.
 * @return WP_Sitemaps_Provider|false
 */
function ab_filter_sitemap_providers( $provider, $name ) {
	return in_array( $name, array( 'users', 'taxonomies' ), true ) ? false : $provider;
}
add_filter( 'wp_sitemaps_add_provider', 'ab_filter_sitemap_providers', 10, 2 );
