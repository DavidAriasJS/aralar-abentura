<?php
/**
 * Contenido del sitio — espejo literal de `lib/content.ts` del proyecto Next.js.
 *
 * Cada función devuelve su array pasado por un filtro, de modo que el contenido
 * se puede sobreescribir desde un plugin o child theme sin tocar este archivo.
 *
 * @package AralarAbentura
 */

defined( 'ABSPATH' ) || exit;

/** Orden canónico de las actividades (define también «siguiente aventura»). */
function ab_activity_order() {
	return array( 'beigorri', 'plazaola', 'larraun' );
}

/** Idiomas soportados. El primero es el idioma por defecto. */
function ab_langs() {
	return array( 'es', 'eu', 'en' );
}

/** Datos de contacto. */
function ab_contact() {
	return apply_filters(
		'ab_contact',
		array(
			'phone1' => '689 222 475',
			'phone2' => '621 283 429',
			'tel1'   => 'tel:+34689222475',
			'tel2'   => 'tel:+34621283429',
			'email'  => 'info@aralarabentura.eus',
			'area'   => 'Lekunberri · Sierra de Aralar, Nafarroa',
			'wa'     => '34689222475',
		)
	);
}

/** Metadatos visuales por actividad: color de acento e imágenes. */
function ab_activity_meta() {
	return apply_filters(
		'ab_activity_meta',
		array(
			'beigorri' => array(
				'accent'        => '#2c6c4a',
				'hero'          => 'img/beigorri/portada.jpg',
				'gallery'       => array(),
				'introImage'    => 'img/beigorri/concepto.jpg',
				'closingImage'  => 'img/beigorri/cierre.jpg',
				'sectionImages' => array(
					1 => 'img/beigorri/tarifas.jpg',
					2 => 'img/beigorri/horarios.jpg',
					3 => 'img/beigorri/contacto.jpg',
				),
			),
			'plazaola' => array(
				'accent'  => '#cf762b',
				'hero'    => 'img/plazaola-02.jpg',
				'gallery' => array(
					'img/plazaola-01.jpg',
					'img/plazaola-04.jpg',
					'img/plazaola-05.jpg',
					'img/plazaola-03.jpg',
				),
			),
			'larraun'  => array(
				'accent'        => '#1d5470',
				'hero'          => 'img/larraun/portada.jpg',
				'gallery'       => array(),
				'introImage'    => 'img/larraun/concepto.jpg',
				'sectionImages' => array(
					2 => 'img/larraun/equipo.jpg',
					3 => 'img/larraun/precaucion.jpg',
				),
			),
		)
	);
}

/** Mensajes prerellenados de WhatsApp por actividad e idioma. */
function ab_wa_messages() {
	return apply_filters(
		'ab_wa_messages',
		array(
			'beigorri' => array(
				'es' => 'Hola, me interesa el parque de aventura Beigorri. ¿Me dais más información?',
				'eu' => 'Kaixo, Beigorri abentura parkea interesatzen zait. Informazio gehiago emango didazue?',
				'en' => 'Hi, I am interested in the Beigorri adventure park. Could you send me more info?',
			),
			'plazaola' => array(
				'es' => 'Hola, me interesa el alquiler de bicis de Plazaola Biziz Bizi. ¿Me dais más información?',
				'eu' => 'Kaixo, Plazaola Biziz Biziren bizikleta-alokairua interesatzen zait. Informazio gehiago emango didazue?',
				'en' => 'Hi, I am interested in the Plazaola Biziz Bizi bike rental. Could you send me more info?',
			),
			'larraun'  => array(
				'es' => 'Hola, me interesa la actividad de kayak en el río Larraun. ¿Me dais más información?',
				'eu' => 'Kaixo, Larraun ibaiko kayak jarduera interesatzen zait. Informazio gehiago emango didazue?',
				'en' => 'Hi, I am interested in the Larraun river kayaking activity. Could you send me more info?',
			),
		)
	);
}

/** Cadenas de interfaz de las páginas de actividad. */
function ab_ui_strings() {
	return apply_filters(
		'ab_ui_strings',
		array(
			'es' => array(
				'navHome'           => 'Inicio',
				'navActivities'     => 'Aventuras',
				'navAbout'          => 'Quiénes somos',
				'navContact'        => 'Contacto',
				'book'              => 'Reservar',
				'ctaWhatsapp'       => 'Reserva por WhatsApp',
				'ctaCall'           => 'Llamar',
				'galleryLabel'      => 'Galería',
				'nextLabel'         => 'Siguiente aventura',
				'contactKicker'     => 'Reservas',
				'contactTitle'      => '¿Listos para la aventura?',
				'contactBody'       => 'Escríbenos o llámanos y te ayudamos a organizar tu día en Aralar. Reservas para grupos de 10 personas o más cualquier día del año.',
				'season'            => 'Temporada 2026',
				'seasonDetail'      => 'Del 28 de marzo al 1 de noviembre · Mañanas y tardes',
				'contactTitleShort' => 'Contacto',
				'footerTagline'     => 'Turismo activo en la Sierra de Aralar, Navarra.',
				'legalNote'         => 'Aralar Abentura es una marca de ED+ Zerbitzuak · Aldatz – Larraun, Nafarroa.',
				'langLabel'         => 'Idioma',
				'notFound'          => 'Esta página no existe.',
				'backHome'          => 'Volver al inicio',
			),
			'eu' => array(
				'navHome'           => 'Hasiera',
				'navActivities'     => 'Abenturak',
				'navAbout'          => 'Nor gara',
				'navContact'        => 'Kontaktua',
				'book'              => 'Erreserbatu',
				'ctaWhatsapp'       => 'Erreserbatu WhatsApp bidez',
				'ctaCall'           => 'Deitu',
				'galleryLabel'      => 'Galeria',
				'nextLabel'         => 'Hurrengo abentura',
				'contactKicker'     => 'Erreserbak',
				'contactTitle'      => 'Prest abenturarako?',
				'contactBody'       => 'Idatzi edo deitu eta Aralarreko zure eguna antolatzen lagunduko dizugu. 10 lagun edo gehiagoko taldeentzako erreserbak urteko edozein egunetan.',
				'season'            => '2026ko denboraldia',
				'seasonDetail'      => 'Martxoaren 28tik azaroaren 1era · Goizez eta arratsaldez',
				'contactTitleShort' => 'Kontaktua',
				'footerTagline'     => 'Turismo aktiboa Aralarren, Nafarroan.',
				'legalNote'         => 'Aralar Abentura ED+ Zerbitzuaken marka da · Aldatz – Larraun, Nafarroa.',
				'langLabel'         => 'Hizkuntza',
				'notFound'          => 'Orri hau ez da existitzen.',
				'backHome'          => 'Itzuli hasierara',
			),
			'en' => array(
				'navHome'           => 'Home',
				'navActivities'     => 'Adventures',
				'navAbout'          => 'About us',
				'navContact'        => 'Contact',
				'book'              => 'Book',
				'ctaWhatsapp'       => 'Book on WhatsApp',
				'ctaCall'           => 'Call',
				'galleryLabel'      => 'Gallery',
				'nextLabel'         => 'Next adventure',
				'contactKicker'     => 'Bookings',
				'contactTitle'      => 'Ready for the adventure?',
				'contactBody'       => 'Message or call us and we will help you plan your day in Aralar. Bookings for groups of 10 or more any day of the year.',
				'season'            => '2026 season',
				'seasonDetail'      => 'From 28 March to 1 November · Mornings and afternoons',
				'contactTitleShort' => 'Contact',
				'footerTagline'     => 'Active tourism in the Aralar mountains, Navarre.',
				'legalNote'         => 'Aralar Abentura is a brand of ED+ Zerbitzuak · Aldatz – Larraun, Navarre.',
				'langLabel'         => 'Language',
				'notFound'          => 'This page does not exist.',
				'backHome'          => 'Back to home',
			),
		)
	);
}

/** Contenido de la portada, por idioma. */
function ab_home_content() {
	return apply_filters(
		'ab_home_content',
		array(
			'es' => array(
				'nav'        => array(
					'home'       => 'Inicio',
					'about'      => 'Quiénes somos',
					'activities' => 'Aventuras',
					'contact'    => 'Contacto',
				),
				'hero'       => array(
					'kicker'         => 'Sierra de Aralar · Navarra',
					'titlePre'       => 'La aventura en el corazón de ',
					'titleHighlight' => 'Aralar',
					'titlePost'      => '',
					'subtitle'       => 'Tres formas de vivir la montaña: por las copas de los árboles, sobre dos ruedas y a ras del agua.',
					'ctaPrimary'     => 'Reserva por WhatsApp',
					'ctaSecondary'   => 'Descubre las aventuras',
					'waMessage'      => 'Hola, me gustaría reservar una actividad de Aralar Abentura.',
				),
				'intro'      => array(
					'kicker' => 'Quiénes somos',
					'title'  => 'Naturaleza viva, a medio camino entre Pamplona y San Sebastián',
					'body'   => 'En Lekunberri, en pleno valle de Larraun, te esperan tres aventuras para todas las edades entre hayedos, ríos y los túneles del viejo tren del Plazaola.',
					'points' => array(
						array(
							'title' => 'Para toda la familia',
							'text'  => 'Actividades pensadas para peques, grupos, escolares y empresas.',
						),
						array(
							'title' => 'Equipo y seguros incluidos',
							'text'  => 'Material homologado y personal especializado en cada actividad.',
						),
						array(
							'title' => 'En plena naturaleza',
							'text'  => 'Hayedos, río Larraun y la histórica Vía Verde del Plazaola.',
						),
					),
				),
				'activities' => array(
					'kicker'    => 'Tres aventuras',
					'title'     => 'Elige cómo quieres vivir Aralar',
					'intro'     => 'Ven a por una o encadénalas en un mismo día.',
					'fromLabel' => 'Desde',
					'items'     => array(
						array(
							'kicker'    => 'Parque de aventura',
							'name'      => 'Beigorri Abentura Parkea',
							'tagline'   => 'Tirolinas y juegos entre robles centenarios',
							'desc'      => 'El primer parque de aventura de la península, en el robledal de Aritzalde. 4 circuitos a distintas alturas con tirolinas y juegos que llevan nombres de la mitología vasca: Galtzagorri, Jentila, Sorgina y Ortzi.',
							'facts'     => array(
								array(
									'label' => 'Duración',
									'value' => '2 h',
								),
								array(
									'label' => 'Circuitos',
									'value' => '4 recorridos',
								),
								array(
									'label' => 'Edad',
									'value' => 'Desde peques',
								),
							),
							'priceFrom' => '12 €',
							'priceUnit' => '/ persona',
							'cta'       => 'Más información',
						),
						array(
							'kicker'    => 'Alquiler de bicis · Vía Verde',
							'name'      => 'Plazaola Biziz Bizi',
							'tagline'   => 'La primera vía verde de España, sobre dos ruedas',
							'desc'      => 'Recorre la Vía Verde del Plazaola en bici de montaña o eléctrica: 78 km de túneles, puentes y bosque por el trazado del antiguo «tren txiki» que unía Pamplona y San Sebastián.',
							'facts'     => array(
								array(
									'label' => 'Bicis',
									'value' => 'MTB y E-MTB',
								),
								array(
									'label' => 'Vía Verde',
									'value' => '78 km · Iruñea–Andoain',
								),
								array(
									'label' => 'Incluye',
									'value' => 'Seguro y asistencia',
								),
							),
							'priceFrom' => '23 €',
							'priceUnit' => '/ medio día',
							'cta'       => 'Más información',
						),
						array(
							'kicker'    => 'Kayak en el río',
							'name'      => 'Larraun Kayak',
							'tagline'   => 'Un descenso tranquilo hasta la cascada de Ixkier',
							'desc'      => 'Navega por las aguas tranquilas del río Larraun, desde la presa de Alli hasta el azud de Mugiro. Al terminar, un corto paseo te lleva a la espectacular cascada de Ixkier.',
							'facts'     => array(
								array(
									'label' => 'Duración',
									'value' => '3 h',
								),
								array(
									'label' => 'Recorrido',
									'value' => 'Alli → Mugiro',
								),
								array(
									'label' => 'Apto',
									'value' => 'Todas las edades*',
								),
							),
							'priceFrom' => '20 €',
							'priceUnit' => '/ persona',
							'cta'       => 'Más información',
						),
					),
				),
				'audience'   => array(
					'kicker' => 'Para quién',
					'title'  => 'Una aventura para cada grupo',
					'items'  => array( 'Familias', 'Grupos de amigos', 'Escolares', 'Empresas y despedidas' ),
				),
				'contact'    => array(
					'kicker'       => 'Reservas',
					'title'        => '¿Listos para la aventura?',
					'body'         => 'Escríbenos o llámanos y te ayudamos a organizar tu día en Aralar. Reservas para grupos de 10 personas o más cualquier día del año.',
					'ctaWhatsapp'  => 'Escríbenos por WhatsApp',
					'ctaCall'      => 'Llamar ahora',
					'season'       => 'Temporada 2026',
					'seasonDetail' => 'Del 28 de marzo al 1 de noviembre · Mañanas y tardes',
					'waMessage'    => 'Hola, me gustaría reservar una actividad de Aralar Abentura.',
				),
				'footer'     => array(
					'tagline'      => 'Turismo activo en la Sierra de Aralar, Navarra.',
					'contactTitle' => 'Contacto',
					'legalNote'    => 'Aralar Abentura es una marca de ED+ Zerbitzuak · Aldatz – Larraun, Nafarroa.',
					'rights'       => 'Todos los derechos reservados.',
				),
			),
			'eu' => array(
				'nav'        => array(
					'home'       => 'Hasiera',
					'about'      => 'Nor gara',
					'activities' => 'Abenturak',
					'contact'    => 'Kontaktua',
				),
				'hero'       => array(
					'kicker'         => 'Aralar · Nafarroa',
					'titlePre'       => 'Abentura ',
					'titleHighlight' => 'Aralarren',
					'titlePost'      => ' bihotzean',
					'subtitle'       => 'Mendia bizitzeko hiru modu: zuhaitzen artean, bi gurpilen gainean eta uretan.',
					'ctaPrimary'     => 'Erreserbatu WhatsApp bidez',
					'ctaSecondary'   => 'Ezagutu abenturak',
					'waMessage'      => 'Kaixo, Aralar Abenturako jarduera bat erreserbatu nahiko nuke.',
				),
				'intro'      => array(
					'kicker' => 'Nor gara',
					'title'  => 'Natura bizia, Iruñea eta Donostia erdibidean',
					'body'   => 'Lekunberrin, Larraungo bailaran, adin guztietarako hiru abentura dituzu zain: pagadien, ibaien eta Plazaolako tren zaharraren tunelen artean.',
					'points' => array(
						array(
							'title' => 'Familia osoarentzat',
							'text'  => 'Txikientzat, taldeentzat, eskolentzat eta enpresentzat pentsatutako jarduerak.',
						),
						array(
							'title' => 'Ekipoa eta aseguruak barne',
							'text'  => 'Material homologatua eta langile espezializatuak jarduera bakoitzean.',
						),
						array(
							'title' => 'Natura erdian',
							'text'  => 'Pagadiak, Larraun ibaia eta Plazaolako Bide Berde historikoa.',
						),
					),
				),
				'activities' => array(
					'kicker'    => 'Hiru abentura',
					'title'     => 'Aukeratu nola bizi Aralar',
					'intro'     => 'Etorri bat egitera edo lotu denak egun berean.',
					'fromLabel' => 'Hemendik',
					'items'     => array(
						array(
							'kicker'    => 'Abentura parkea',
							'name'      => 'Beigorri Abentura Parkea',
							'tagline'   => 'Tirolinak eta jolasak haritz handien artean',
							'desc'      => 'Penintsulako lehen abentura parkea, Aritzaldeko hariztian. 4 ibilbide altuera desberdinetan, tirolinekin eta euskal mitologiako izenak dituzten jolasekin: Galtzagorri, Jentila, Sorgina eta Ortzi.',
							'facts'     => array(
								array(
									'label' => 'Iraupena',
									'value' => '2 ordu',
								),
								array(
									'label' => 'Ibilbideak',
									'value' => '4 ibilbide',
								),
								array(
									'label' => 'Adina',
									'value' => 'Txikietatik',
								),
							),
							'priceFrom' => '12 €',
							'priceUnit' => '/ pertsona',
							'cta'       => 'Informazio gehiago',
						),
						array(
							'kicker'    => 'Bizikleta-alokairua · Bide Berdea',
							'name'      => 'Plazaola Biziz Bizi',
							'tagline'   => 'Espainiako lehen bide berdea, bi gurpilen gainean',
							'desc'      => 'Egin Plazaolako Bide Berdea mendiko edo bizikleta elektrikoan: 78 km tunel, zubi eta baso, Iruñea eta Donostia lotzen zituen «tren txikiaren» ibilbidean.',
							'facts'     => array(
								array(
									'label' => 'Bizikletak',
									'value' => 'MTB eta E-MTB',
								),
								array(
									'label' => 'Bide Berdea',
									'value' => '78 km · Iruñea–Andoain',
								),
								array(
									'label' => 'Barne',
									'value' => 'Asegurua',
								),
							),
							'priceFrom' => '23 €',
							'priceUnit' => '/ lanaldi-erdia',
							'cta'       => 'Informazio gehiago',
						),
						array(
							'kicker'    => 'Kayak ibaian',
							'name'      => 'Larraun Kayak',
							'tagline'   => 'Jaitsiera lasaia Ixkierko ur-jauziraino',
							'desc'      => 'Nabigatu Larraun ibaiaren ur lasaietan, Alliko presatik Mugiroko zubiraino. Amaitzean, ibilaldi labur batek Ixkierko ur-jauzi ikusgarrira eramango zaitu.',
							'facts'     => array(
								array(
									'label' => 'Iraupena',
									'value' => '3 ordu',
								),
								array(
									'label' => 'Ibilbidea',
									'value' => 'Alli → Mugiro',
								),
								array(
									'label' => 'Egokia',
									'value' => 'Adin guztietarako*',
								),
							),
							'priceFrom' => '20 €',
							'priceUnit' => '/ pertsona',
							'cta'       => 'Informazio gehiago',
						),
					),
				),
				'audience'   => array(
					'kicker' => 'Norentzat',
					'title'  => 'Talde bakoitzarentzat abentura bat',
					'items'  => array( 'Familiak', 'Lagun-taldeak', 'Eskolak', 'Enpresak eta despedidak' ),
				),
				'contact'    => array(
					'kicker'       => 'Erreserbak',
					'title'        => 'Prest abenturarako?',
					'body'         => 'Idatzi edo deitu eta Aralarreko zure eguna antolatzen lagunduko dizugu. 10 lagun edo gehiagoko taldeentzako erreserbak urteko edozein egunetan.',
					'ctaWhatsapp'  => 'Idatzi WhatsApp bidez',
					'ctaCall'      => 'Deitu orain',
					'season'       => '2026ko denboraldia',
					'seasonDetail' => 'Martxoaren 28tik azaroaren 1era · Goizez eta arratsaldez',
					'waMessage'    => 'Kaixo, Aralar Abenturako jarduera bat erreserbatu nahiko nuke.',
				),
				'footer'     => array(
					'tagline'      => 'Turismo aktiboa Aralarren, Nafarroan.',
					'contactTitle' => 'Kontaktua',
					'legalNote'    => 'Aralar Abentura ED+ Zerbitzuaken marka da · Aldatz – Larraun, Nafarroa.',
					'rights'       => 'Eskubide guztiak erreserbatuta.',
				),
			),
			'en' => array(
				'nav'        => array(
					'home'       => 'Home',
					'about'      => 'About us',
					'activities' => 'Adventures',
					'contact'    => 'Contact',
				),
				'hero'       => array(
					'kicker'         => 'Aralar mountains · Navarre',
					'titlePre'       => 'Adventure in the heart of ',
					'titleHighlight' => 'Aralar',
					'titlePost'      => '',
					'subtitle'       => 'Three ways to live the mountains: through the treetops, on two wheels and on the water.',
					'ctaPrimary'     => 'Book on WhatsApp',
					'ctaSecondary'   => 'Discover the adventures',
					'waMessage'      => 'Hi, I would like to book an Aralar Abentura activity.',
				),
				'intro'      => array(
					'kicker' => 'About us',
					'title'  => 'Living nature, halfway between Pamplona and San Sebastián',
					'body'   => 'In Lekunberri, in the heart of the Larraun valley, three adventures for all ages await you among beech forests, rivers and the tunnels of the old Plazaola train.',
					'points' => array(
						array(
							'title' => 'For the whole family',
							'text'  => 'Activities designed for kids, groups, schools and companies.',
						),
						array(
							'title' => 'Gear and insurance included',
							'text'  => 'Certified equipment and specialised staff on every activity.',
						),
						array(
							'title' => 'Deep in nature',
							'text'  => 'Beech forests, the river Larraun and the historic Plazaola Greenway.',
						),
					),
				),
				'activities' => array(
					'kicker'    => 'Three adventures',
					'title'     => 'Choose how to live Aralar',
					'intro'     => 'Come for one, or string them together in a single day.',
					'fromLabel' => 'From',
					'items'     => array(
						array(
							'kicker'    => 'Adventure park',
							'name'      => 'Beigorri Abentura Parkea',
							'tagline'   => 'Ziplines and games among century-old oaks',
							'desc'      => 'The first adventure park on the Iberian Peninsula, set in the Aritzalde oak forest. 4 courses at different heights with ziplines and games named after Basque mythology: Galtzagorri, Jentila, Sorgina and Ortzi.',
							'facts'     => array(
								array(
									'label' => 'Duration',
									'value' => '2 h',
								),
								array(
									'label' => 'Courses',
									'value' => '4 routes',
								),
								array(
									'label' => 'Age',
									'value' => 'From little ones',
								),
							),
							'priceFrom' => '€12',
							'priceUnit' => '/ person',
							'cta'       => 'More info',
						),
						array(
							'kicker'    => 'Bike rental · Greenway',
							'name'      => 'Plazaola Biziz Bizi',
							'tagline'   => "Spain's first greenway, on two wheels",
							'desc'      => 'Ride the Plazaola Greenway on a mountain or electric bike: 78 km of tunnels, bridges and forest along the route of the old "little train" that linked Pamplona and San Sebastián.',
							'facts'     => array(
								array(
									'label' => 'Bikes',
									'value' => 'MTB and E-MTB',
								),
								array(
									'label' => 'Greenway',
									'value' => '78 km · Pamplona–Andoain',
								),
								array(
									'label' => 'Includes',
									'value' => 'Insurance',
								),
							),
							'priceFrom' => '€23',
							'priceUnit' => '/ half day',
							'cta'       => 'More info',
						),
						array(
							'kicker'    => 'River kayaking',
							'name'      => 'Larraun Kayak',
							'tagline'   => 'A calm descent to the Ixkier waterfall',
							'desc'      => 'Paddle the calm waters of the river Larraun, from the Alli weir to the Mugiro dam. At the end, a short walk takes you to the spectacular Ixkier waterfall.',
							'facts'     => array(
								array(
									'label' => 'Duration',
									'value' => '3 h',
								),
								array(
									'label' => 'Route',
									'value' => 'Alli → Mugiro',
								),
								array(
									'label' => 'Suitable for',
									'value' => 'All ages*',
								),
							),
							'priceFrom' => '€20',
							'priceUnit' => '/ person',
							'cta'       => 'More info',
						),
					),
				),
				'audience'   => array(
					'kicker' => 'Who for',
					'title'  => 'An adventure for every group',
					'items'  => array( 'Families', 'Groups of friends', 'Schools', 'Companies & celebrations' ),
				),
				'contact'    => array(
					'kicker'       => 'Bookings',
					'title'        => 'Ready for the adventure?',
					'body'         => 'Message or call us and we will help you plan your day in Aralar. Bookings for groups of 10 or more any day of the year.',
					'ctaWhatsapp'  => 'Message us on WhatsApp',
					'ctaCall'      => 'Call now',
					'season'       => '2026 season',
					'seasonDetail' => 'From 28 March to 1 November · Mornings and afternoons',
					'waMessage'    => 'Hi, I would like to book an Aralar Abentura activity.',
				),
				'footer'     => array(
					'tagline'      => 'Active tourism in the Aralar mountains, Navarre.',
					'contactTitle' => 'Contact',
					'legalNote'    => 'Aralar Abentura is a brand of ED+ Zerbitzuak · Aldatz – Larraun, Navarre.',
					'rights'       => 'All rights reserved.',
				),
			),
		)
	);
}

/** Contenido de las páginas de detalle de cada actividad, por idioma. */
function ab_activity_detail() {
	return apply_filters(
		'ab_activity_detail',
		array(
			'beigorri' => array(
				'es' => array(
					'hero'     => array(
						'kicker'   => 'Parque de aventura · Lekunberri',
						'title'    => 'Beigorri Abentura Parkea',
						'subtitle' => 'Tirolinas, juegos y desafíos entre los robles de Aritzalde.',
					),
					'facts'    => array(
						array(
							'label' => 'Duración',
							'value' => '2 h',
						),
						array(
							'label' => 'Circuitos',
							'value' => '4',
						),
						array(
							'label' => 'Desde',
							'value' => '12 € / persona',
						),
						array(
							'label' => 'Temporada',
							'value' => '28 mar – 1 nov',
						),
					),
					'intro'    => 'El Parque de Aventura Beigorri, deidad mitológica, situado en la localidad de Lekunberri, a medio camino entre Pamplona y San Sebastián, fue el primer parque de aventura construido en la península ibérica en 2001. En la actualidad contamos con 4 circuitos completamente nuevos (2019) protegidos mediante un sistema de seguridad con línea de vida continua con polea entre hermosos y majestuosos robles. Los diferentes recorridos y desafíos pondrán a prueba nuestras habilidades físicas, técnicas y emocionales con diferentes juegos de equilibrio, coordinación, agilidad, precisión, trepa y tirolinas.',
					'sections' => array(
						array(
							'title' => 'Los 4 circuitos',
							'text'  => 'Cada recorrido lleva el nombre de un ser de la mitología vasca.',
							'rows'  => array(
								array(
									'label' => 'Galtzagorri',
									'value' => '~60 m · 1–1,20 m de altura · varios juegos y 1 tirolina. Apto para todas las edades.',
								),
								array(
									'label' => 'Jentila',
									'value' => '~100 m · 5–6 m de altura · varios juegos y 3 tirolinas. Altura mínima 1,40 m.',
								),
								array(
									'label' => 'Sorgina',
									'value' => '~140 m · 5–6 m · rocódromo, juegos y 3 tirolinas. Altura mínima 1,40 m.',
								),
								array(
									'label' => 'Ortzi',
									'value' => '~160 m · 5–6 m · rocódromo y 7 tirolinas. Altura mínima 1,40 m.',
								),
							),
							'note'  => 'En los circuitos de altura, quienes no alcanzan 1,40 m pueden acceder acompañados de una persona más alta y responsable (1 responsable – 2 personas).',
						),
						array(
							'title'      => 'Tarifas',
							'priceTable' => array(
								'headConcept' => 'Concepto',
								'headGeneral' => 'General',
								'headReduced' => 'Reducida*',
								'rows'        => array(
									array(
										'concept' => 'Todos los circuitos (2 h)',
										'general' => '22,00 €',
										'reduced' => '20,00 €',
									),
									array(
										'concept' => 'Un único circuito (~20 min)',
										'general' => '14,00 €',
										'reduced' => '12,00 €',
									),
								),
							),
							'note'       => 'Precios por persona · IVA (21 %) incluido. *Tarifa reducida (–2 € por persona) para personas empadronadas en Lekunberri y para grupos de 20 personas o más.',
						),
						array(
							'title'   => 'Temporada y horario 2026',
							'bullets' => array(
								'Temporada: del 28 de marzo al 1 de noviembre de 2026.',
								'Abril, mayo, junio, septiembre y octubre: fines de semana y festivos.',
								'Julio y agosto: abrimos miércoles, jueves, viernes, sábado y domingo (lunes y martes cerrados).',
								'Grupos de más de 10 personas: cualquier día del año con reserva previa.',
								'Horario: mañanas de 10:00 a 13:00 · tardes de 16:00 a 19:00.',
							),
						),
						array(
							'title'   => 'Información y reservas',
							'bullets' => array(
								'Teléfono: 689 222 475 / 621 283 429',
								'Email: info@aralarabentura.eus / beigorrilekunberri@gmail.com / info@edplusservicios.com',
							),
						),
					),
				),
				'eu' => array(
					'hero'     => array(
						'kicker'   => 'Abentura parkea · Lekunberri',
						'title'    => 'Beigorri Abentura Parkea',
						'subtitle' => 'Tirolinak, jolasak eta desafioak Aritzaldeko haritzen artean.',
					),
					'facts'    => array(
						array(
							'label' => 'Iraupena',
							'value' => '2 ordu',
						),
						array(
							'label' => 'Ibilbideak',
							'value' => '4',
						),
						array(
							'label' => 'Hemendik',
							'value' => '12 € / pertsona',
						),
						array(
							'label' => 'Denboraldia',
							'value' => 'Mar. 28 – Aza. 1',
						),
					),
					'intro'    => 'Beigorri Abentura Parkea —mitologiako jainko bat— Lekunberrin dago, Iruñea eta Donostia erdibidean, eta iberiar penintsulan eraikitako lehen abentura parkea izan zen, 2001ean. Gaur egun 4 ibilbide erabat berri ditugu (2019), bizi-lerro jarraitu eta poleadun segurtasun-sistema batez babestuta, haritz eder eta handien artean. Ibilbide eta desafio desberdinek gure gaitasun fisiko, tekniko eta emozionalak jarriko dituzte proban: oreka, koordinazio, arintasun, zehaztasun, igoera eta tirolina jolasekin.',
					'sections' => array(
						array(
							'title' => 'Lau ibilbideak',
							'text'  => 'Ibilbide bakoitzak euskal mitologiako izen bat darama.',
							'rows'  => array(
								array(
									'label' => 'Galtzagorri',
									'value' => '~60 m · 1–1,20 m · hainbat jolas eta tirolina 1. Adin guztietarako.',
								),
								array(
									'label' => 'Jentila',
									'value' => '~100 m · 5–6 m · hainbat jolas eta 3 tirolina. Gutxieneko altuera: 1,40 m.',
								),
								array(
									'label' => 'Sorgina',
									'value' => '~140 m · 5–6 m · rokodromoa eta 3 tirolina. Gutxieneko altuera: 1,40 m.',
								),
								array(
									'label' => 'Ortzi',
									'value' => '~160 m · 5–6 m · rokodromoa eta 7 tirolina. Gutxieneko altuera: 1,40 m.',
								),
							),
							'note'  => 'Altuerako ibilbideetan, 1,40 m-ra iristen ez direnak pertsona altuago eta arduratsu batekin lagunduta joan daitezke.',
						),
						array(
							'title'      => 'Tarifak',
							'priceTable' => array(
								'headConcept' => 'Kontzeptua',
								'headGeneral' => 'Orokorra',
								'headReduced' => 'Murriztua*',
								'rows'        => array(
									array(
										'concept' => 'Ibilbide guztiak (2 ordu)',
										'general' => '22,00 €',
										'reduced' => '20,00 €',
									),
									array(
										'concept' => 'Ibilbide bakarra (~20 min)',
										'general' => '14,00 €',
										'reduced' => '12,00 €',
									),
								),
							),
							'note'       => 'Prezioak pertsonako · BEZa (% 21) barne. *Tarifa murriztua (–2 € pertsonako) Lekunberrin erroldatutako pertsonentzat eta 20 lagun edo gehiagoko taldeentzat.',
						),
						array(
							'title'   => '2026ko denboraldia eta ordutegia',
							'bullets' => array(
								'Denboraldia: 2026ko martxoaren 28tik azaroaren 1era.',
								'Apirila, maiatza, ekaina, iraila eta urria: asteburuetan eta jaiegunetan.',
								'Uztaila eta abuztua: asteazkena, osteguna, ostirala, larunbata eta igandea irekitzen dugu (astelehena eta asteartea itxita).',
								'10 lagunetik gorako taldeak: urteko edozein egunetan, aldez aurreko erreserbarekin.',
								'Ordutegia: goizez 10:00–13:00 · arratsaldez 16:00–19:00.',
							),
						),
						array(
							'title'   => 'Informazioa eta erreserbak',
							'bullets' => array(
								'Telefonoa: 689 222 475 / 621 283 429',
								'Emaila: info@aralarabentura.eus / beigorrilekunberri@gmail.com / info@edplusservicios.com',
							),
						),
					),
				),
				'en' => array(
					'hero'     => array(
						'kicker'   => 'Adventure park · Lekunberri',
						'title'    => 'Beigorri Abentura Parkea',
						'subtitle' => 'Ziplines, games and challenges among the oaks of Aritzalde.',
					),
					'facts'    => array(
						array(
							'label' => 'Duration',
							'value' => '2 h',
						),
						array(
							'label' => 'Courses',
							'value' => '4',
						),
						array(
							'label' => 'From',
							'value' => '€12 / person',
						),
						array(
							'label' => 'Season',
							'value' => '28 Mar – 1 Nov',
						),
					),
					'intro'    => 'Beigorri Adventure Park —a mythological deity— sits in the village of Lekunberri, halfway between Pamplona and San Sebastián, and was the first adventure park built on the Iberian Peninsula, back in 2001. Today we have 4 completely new courses (2019), protected by a safety system with a continuous pulley lifeline, among beautiful, majestic oaks. The different routes and challenges will test your physical, technical and emotional skills with games of balance, coordination, agility, precision, climbing and ziplines.',
					'sections' => array(
						array(
							'title' => 'The four courses',
							'text'  => 'Each route is named after a being from Basque mythology.',
							'rows'  => array(
								array(
									'label' => 'Galtzagorri',
									'value' => '~60 m · 1–1.20 m high · several games and 1 zipline. For all ages.',
								),
								array(
									'label' => 'Jentila',
									'value' => '~100 m · 5–6 m high · several games and 3 ziplines. Minimum height 1.40 m.',
								),
								array(
									'label' => 'Sorgina',
									'value' => '~140 m · 5–6 m · climbing wall, games and 3 ziplines. Minimum height 1.40 m.',
								),
								array(
									'label' => 'Ortzi',
									'value' => '~160 m · 5–6 m · climbing wall and 7 ziplines. Minimum height 1.40 m.',
								),
							),
							'note'  => 'On the high courses, anyone under 1.40 m may take part accompanied by a taller, responsible person (1 adult – 2 people).',
						),
						array(
							'title'      => 'Prices',
							'priceTable' => array(
								'headConcept' => 'Item',
								'headGeneral' => 'Standard',
								'headReduced' => 'Reduced*',
								'rows'        => array(
									array(
										'concept' => 'All courses (2 h)',
										'general' => '€22.00',
										'reduced' => '€20.00',
									),
									array(
										'concept' => 'A single course (~20 min)',
										'general' => '€14.00',
										'reduced' => '€12.00',
									),
								),
							),
							'note'       => 'Prices per person · VAT (21%) included. *Reduced rate (–€2 per person) for Lekunberri residents and groups of 20 or more.',
						),
						array(
							'title'   => '2026 season & opening hours',
							'bullets' => array(
								'Season: from 28 March to 1 November 2026.',
								'April, May, June, September and October: weekends and public holidays.',
								'July and August: open Wednesday, Thursday, Friday, Saturday and Sunday (Monday and Tuesday closed).',
								'Groups of 10+ people: any day of the year by prior reservation.',
								'Hours: mornings 10:00–13:00 · afternoons 16:00–19:00.',
							),
						),
						array(
							'title'   => 'Information & bookings',
							'bullets' => array(
								'Phone: +34 689 222 475 / +34 621 283 429',
								'Email: info@aralarabentura.eus / beigorrilekunberri@gmail.com / info@edplusservicios.com',
							),
						),
					),
				),
			),
			'plazaola' => array(
				'es' => array(
					'hero'     => array(
						'kicker'   => 'Alquiler de bicis · Vía Verde',
						'title'    => 'Plazaola Biziz Bizi',
						'subtitle' => 'Recorre en bici la primera vía verde de la península: 78 km de túneles, puentes y bosques exuberantes.',
					),
					'facts'    => array(
						array(
							'label' => 'Bicis',
							'value' => 'MTB y E-MTB',
						),
						array(
							'label' => 'Vía Verde',
							'value' => '78 km',
						),
						array(
							'label' => 'Desde',
							'value' => '23 € / media jornada',
						),
						array(
							'label' => 'Incluye',
							'value' => 'Seguro y kit',
						),
					),
					'intro'    => 'Plazaola Biziz Bizi es un Centro Cicloturista que quiere poner en valor la bicicleta como medio de transporte sostenible y una forma diferente de descubrir el territorio: el patrimonio, la cultura, las tradiciones, los paisajes, el medioambiente y las personas que lo habitan. Nos encontramos en el antiguo matadero de Lekunberri, junto al robledal de Aritzalde y al Parque de Aventura Beigorri.',
					'sections' => array(
						array(
							'title'   => 'Nuestros servicios',
							'bullets' => array(
								'Alquiler de bicicletas: convencionales, eléctricas y adaptadas (triciclo adaptado para viajerxs y handbikes para sillas de ruedas).',
								'Alquiler de complementos: cascos, luces, sillitas, parrillas, alforjas, etc.',
								'Transporte de personas y bicicletas.',
								'Rutas guiadas, tracks y viajes en bicicleta.',
								'Taller para pequeñas averías y reposición de material.',
								'Espacio seguro de guarderío de bicicletas y punto de limpieza.',
								'Servicios de duchas y baño.',
								'Asesoramiento, formación, talleres y eventos.',
							),
						),
						array(
							'title' => 'Tarifas de alquiler · verano 2026',
							'rows'  => array(
								array(
									'label' => 'Convencional (MTB) · media jornada (máx. 3 h)',
									'value' => '23,00 €',
								),
								array(
									'label' => 'Convencional (MTB) · jornada completa (máx. 7 h)',
									'value' => '33,00 €',
								),
								array(
									'label' => 'Eléctrica (E-MTB) · media jornada (máx. 3 h)',
									'value' => '33,00 €',
								),
								array(
									'label' => 'Eléctrica (E-MTB) · jornada completa (máx. 7 h)',
									'value' => '53,00 €',
								),
							),
							'note'  => 'Incluye: bicicleta revisada y limpia, kit para pinchazos y seguro de accidentes. Casco obligatorio. Horario: 10:00–13:00 y 16:00–19:00.',
						),
						array(
							'title' => 'Complementos',
							'rows'  => array(
								array(
									'label' => 'Casco (obligatorio)',
									'value' => '2,00 €',
								),
								array(
									'label' => 'Luces para los túneles',
									'value' => '3,00 €',
								),
								array(
									'label' => 'Bidón de agua',
									'value' => '1,00 €',
								),
								array(
									'label' => 'Silla porta-niños/as',
									'value' => '8,00 €',
								),
								array(
									'label' => 'Parrilla porta-equipajes',
									'value' => '8,00 €',
								),
							),
						),
						array(
							'title' => 'Transporte de personas y bicis',
							'text'  => 'Te llevamos al punto de inicio para que disfrutes del recorrido y vuelvas sin complicaciones (hasta 4 personas y 14 bicicletas):',
							'rows'  => array(
								array(
									'label' => 'Donostia – Lekunberri',
									'value' => '80 € + 5 €/bici',
								),
								array(
									'label' => 'Pamplona/Iruña – Lekunberri',
									'value' => '60 € + 5 €/bici',
								),
								array(
									'label' => 'Andoain – Lekunberri',
									'value' => '60 € + 5 €/bici',
								),
								array(
									'label' => 'Leitza / Irurtzun – Lekunberri',
									'value' => '30 € + 5 €/bici',
								),
							),
						),
						array(
							'title'   => 'La Vía Verde del Plazaola',
							'text'    => 'Primera vía verde de España (1989), conecta Iruñea-Pamplona con Andoain a lo largo de 77,2 km entre Navarra y Gipuzkoa aprovechando el antiguo trazado del «tren txiki». Y, en otros casi 20 kilómetros, llegamos hasta Donostia a través de una red de carriles bici o bidegorris.',
							'bullets' => array(
								'78 km balizados, zona libre de tráfico, con tramos aptos para movilidad reducida (+20 km hasta Donostia).',
								'53 túneles (algunos sin iluminar): se recomienda llevar luz.',
								'Lleva ropa de abrigo/agua para los túneles, sobre todo el de Uitzi (2,7 km).',
								'Hay zonas sin cobertura móvil.',
								'Atención a la meteorología de montaña.',
							),
							'note'    => 'Condiciones: consultar el pliego de condiciones para el alquiler y reserva de bicicletas y transporte. Otros itinerarios: vuelta por la sierra de Aralar.',
						),
						array(
							'title'   => 'Información y reservas',
							'bullets' => array(
								'Teléfono: 689 222 475',
								'Email: info@aralarabentura.eus / info@edplusservicios.com',
							),
						),
					),
				),
				'eu' => array(
					'hero'     => array(
						'kicker'   => 'Bizikleta-alokairua · Bide Berdea',
						'title'    => 'Plazaola Biziz Bizi',
						'subtitle' => 'Egin bizikletaz penintsulako lehen bide berdea: 78 km tunel, zubi eta baso oparo.',
					),
					'facts'    => array(
						array(
							'label' => 'Bizikletak',
							'value' => 'MTB eta E-MTB',
						),
						array(
							'label' => 'Bide Berdea',
							'value' => '78 km',
						),
						array(
							'label' => 'Hemendik',
							'value' => '23 € / lanaldi-erdia',
						),
						array(
							'label' => 'Barne',
							'value' => 'Asegurua eta kita',
						),
					),
					'intro'    => 'Plazaola Biziz Bizi Zikloturismo Zentro bat da, bizikleta garraiobide jasangarri gisa eta lurraldea modu ezberdinean ezagutzeko modu gisa balioan jarri nahi duena: ondarea, kultura, tradizioak, paisaiak, ingurumena eta bertan bizi diren pertsonak. Lekunberriko antzinako hiltegian gaude, Aritzaldeko hariztiaren eta Beigorri Abentura Parkearen ondoan.',
					'sections' => array(
						array(
							'title'   => 'Gure zerbitzuak',
							'bullets' => array(
								'Bizikleta-alokairua: arruntak, elektrikoak eta egokituak (bidaiarientzako triziklo egokitua eta gurpil-aulkietarako handbike-ak).',
								'Osagarrien alokairua: kaskoak, argiak, aulkitxoak, parrillak, alforjak, etab.',
								'Pertsonen eta bizikleten garraioa.',
								'Gidatutako ibilbideak, track-ak eta bizikleta-bidaiak.',
								'Tailerra matxura txikietarako eta materiala berritzeko.',
								'Bizikletak gordetzeko gune segurua eta garbiketa-puntua.',
								'Dutxa eta komun zerbitzuak.',
								'Aholkularitza, prestakuntza, tailerrak eta ekitaldiak.',
							),
						),
						array(
							'title' => 'Alokairu-tarifak · 2026ko uda',
							'rows'  => array(
								array(
									'label' => 'Arrunta (MTB) · lanaldi-erdia (geh. 3 ordu)',
									'value' => '23,00 €',
								),
								array(
									'label' => 'Arrunta (MTB) · lanaldi osoa (geh. 7 ordu)',
									'value' => '33,00 €',
								),
								array(
									'label' => 'Elektrikoa (E-MTB) · lanaldi-erdia (geh. 3 ordu)',
									'value' => '33,00 €',
								),
								array(
									'label' => 'Elektrikoa (E-MTB) · lanaldi osoa (geh. 7 ordu)',
									'value' => '53,00 €',
								),
							),
							'note'  => 'Barne: bizikleta berrikusia eta garbia, ziztaden kita eta istripu-asegurua. Kaskoa derrigorrezkoa. Ordutegia: 10:00–13:00 eta 16:00–19:00.',
						),
						array(
							'title' => 'Osagarriak',
							'rows'  => array(
								array(
									'label' => 'Kaskoa (derrigorrezkoa)',
									'value' => '2,00 €',
								),
								array(
									'label' => 'Argiak tuneletarako',
									'value' => '3,00 €',
								),
								array(
									'label' => 'Ur-bidoia',
									'value' => '1,00 €',
								),
								array(
									'label' => 'Haurrentzako eserlekua',
									'value' => '8,00 €',
								),
								array(
									'label' => 'Ekipaje-euskarria',
									'value' => '8,00 €',
								),
							),
						),
						array(
							'title' => 'Pertsonen eta bizikleten garraioa',
							'text'  => 'Abiapuntura eramaten zaitugu (gehienez 4 pertsona eta 14 bizikleta):',
							'rows'  => array(
								array(
									'label' => 'Donostia – Lekunberri',
									'value' => '80 € + 5 €/bizik.',
								),
								array(
									'label' => 'Iruñea – Lekunberri',
									'value' => '60 € + 5 €/bizik.',
								),
								array(
									'label' => 'Andoain – Lekunberri',
									'value' => '60 € + 5 €/bizik.',
								),
								array(
									'label' => 'Leitza / Irurtzun – Lekunberri',
									'value' => '30 € + 5 €/bizik.',
								),
							),
						),
						array(
							'title'   => 'Plazaolako Bide Berdea',
							'text'    => 'Espainiako lehen bide berdea (1989), Iruñea eta Andoain lotzen ditu 77,2 km-tan zehar, Nafarroa eta Gipuzkoa artean, «tren txikiaren» antzinako trazadura aprobetxatuz. Eta, ia beste 20 kilometrotan, Donostiaraino iristen gara bidegorri-sare baten bidez.',
							'bullets' => array(
								'78 km balizatuta, trafikorik gabe, mugikortasun urriko tarteekin (+20 km Donostiaraino).',
								'53 tunel (batzuk argirik gabe): argia eramatea gomendatzen da.',
								'Eraman arropa epela tuneletarako, batez ere Uitzikoa (2,7 km).',
								'Estaldurarik gabeko guneak daude.',
								'Kontuz mendiko eguraldiarekin.',
							),
							'note'    => 'Baldintzak: kontsultatu bizikleten eta garraioaren alokairu eta erreserbarako baldintza-agiria. Beste ibilbide batzuk: Aralar mendizerraren bira.',
						),
						array(
							'title'   => 'Informazioa eta erreserbak',
							'bullets' => array(
								'Telefonoa: 689 222 475',
								'Emaila: info@aralarabentura.eus / info@edplusservicios.com',
							),
						),
					),
				),
				'en' => array(
					'hero'     => array(
						'kicker'   => 'Bike rental · Greenway',
						'title'    => 'Plazaola Biziz Bizi',
						'subtitle' => "Ride the peninsula's first greenway by bike: 78 km of tunnels, bridges and lush forest.",
					),
					'facts'    => array(
						array(
							'label' => 'Bikes',
							'value' => 'MTB & E-MTB',
						),
						array(
							'label' => 'Greenway',
							'value' => '78 km',
						),
						array(
							'label' => 'From',
							'value' => '€23 / half day',
						),
						array(
							'label' => 'Includes',
							'value' => 'Insurance & kit',
						),
					),
					'intro'    => 'Plazaola Biziz Bizi is a Cycle-Tourism Centre that aims to champion the bicycle as a sustainable means of transport and a different way to discover the area: its heritage, culture, traditions, landscapes, environment and the people who live here. We are based in the old slaughterhouse of Lekunberri, next to the Aritzalde oak forest and the Beigorri Adventure Park.',
					'sections' => array(
						array(
							'title'   => 'Our services',
							'bullets' => array(
								'Bike rental: standard, electric and adapted (adapted tricycle for riders and handbikes for wheelchair users).',
								'Accessory rental: helmets, lights, child seats, racks, panniers, etc.',
								'Transport of people and bikes.',
								'Guided routes, GPS tracks and cycling trips.',
								'Workshop for small repairs and spare parts.',
								'Secure bike storage and a cleaning point.',
								'Shower and toilet facilities.',
								'Advice, training, workshops and events.',
							),
						),
						array(
							'title' => 'Rental prices · summer 2026',
							'rows'  => array(
								array(
									'label' => 'Standard (MTB) · half day (max. 3 h)',
									'value' => '€23.00',
								),
								array(
									'label' => 'Standard (MTB) · full day (max. 7 h)',
									'value' => '€33.00',
								),
								array(
									'label' => 'Electric (E-MTB) · half day (max. 3 h)',
									'value' => '€33.00',
								),
								array(
									'label' => 'Electric (E-MTB) · full day (max. 7 h)',
									'value' => '€53.00',
								),
							),
							'note'  => 'Includes: a serviced, clean bike, a puncture kit and accident insurance. Helmet mandatory. Hours: 10:00–13:00 and 16:00–19:00.',
						),
						array(
							'title' => 'Accessories',
							'rows'  => array(
								array(
									'label' => 'Helmet (mandatory)',
									'value' => '€2.00',
								),
								array(
									'label' => 'Lights for the tunnels',
									'value' => '€3.00',
								),
								array(
									'label' => 'Water bottle',
									'value' => '€1.00',
								),
								array(
									'label' => 'Child seat',
									'value' => '€8.00',
								),
								array(
									'label' => 'Luggage rack',
									'value' => '€8.00',
								),
							),
						),
						array(
							'title' => 'Transport for people & bikes',
							'text'  => 'We take you to the starting point so you can enjoy the route and return hassle-free (up to 4 people and 14 bikes):',
							'rows'  => array(
								array(
									'label' => 'San Sebastián – Lekunberri',
									'value' => '€80 + €5/bike',
								),
								array(
									'label' => 'Pamplona – Lekunberri',
									'value' => '€60 + €5/bike',
								),
								array(
									'label' => 'Andoain – Lekunberri',
									'value' => '€60 + €5/bike',
								),
								array(
									'label' => 'Leitza / Irurtzun – Lekunberri',
									'value' => '€30 + €5/bike',
								),
							),
						),
						array(
							'title'   => 'The Plazaola Greenway',
							'text'    => 'Spain\'s first greenway (1989), it links Pamplona with Andoain over 77.2 km between Navarre and Gipuzkoa, following the old route of the "little train". And, over almost another 20 km, we reach San Sebastián via a network of bike lanes (bidegorris).',
							'bullets' => array(
								'78 waymarked km, traffic-free, with sections suitable for reduced mobility (+20 km to San Sebastián).',
								'53 tunnels (some unlit): carrying a light is recommended.',
								'Bring warm clothing for the tunnels, especially Uitzi (2.7 km).',
								'There are spots with no mobile coverage.',
								'Mind the mountain weather.',
							),
							'note'    => 'Conditions: see the terms and conditions for bike rental, booking and transport. Other itineraries: a loop around the Aralar mountains.',
						),
						array(
							'title'   => 'Information & bookings',
							'bullets' => array(
								'Phone: +34 689 222 475',
								'Email: info@aralarabentura.eus / info@edplusservicios.com',
							),
						),
					),
				),
			),
			'larraun'  => array(
				'es' => array(
					'hero'     => array(
						'kicker'   => 'Kayak en el río · Larraun',
						'title'    => 'Larraun Kayak',
						'subtitle' => 'Una navegación agradable por las tranquilas aguas del río Larraun, ideal para familias e iniciación.',
					),
					'facts'    => array(
						array(
							'label' => 'Duración',
							'value' => '3 h (ida y vuelta)',
						),
						array(
							'label' => 'Dificultad',
							'value' => 'Iniciación',
						),
						array(
							'label' => 'Distancia',
							'value' => '4 km aprox.',
						),
						array(
							'label' => 'Desde',
							'value' => '20 € / persona',
						),
					),
					'intro'    => 'Una bonita travesía por el río Larraun que permite disfrutar de un paisaje de montaña desde el agua. La navegación se realiza por aguas tranquilas, entre bosques y campas, pasando junto a la Vía Verde del Plazaola. Comienza junto al molino de Alli y llega hasta el azud de Mugiro, muy cerca de la cascada de Ixkier, a la que podemos acercarnos en un corto paseo. Se realiza en kayaks dobles o triples, con guía o por cuenta propia.',
					'sections' => array(
						array(
							'title' => 'Información general',
							'rows'  => array(
								array(
									'label' => 'Duración',
									'value' => '3 horas (ida y vuelta)',
								),
								array(
									'label' => 'Dificultad',
									'value' => 'Iniciación',
								),
								array(
									'label' => 'Distancia',
									'value' => '4 km (+/-)',
								),
								array(
									'label' => 'Temporada',
									'value' => 'De mayo a octubre',
								),
								array(
									'label' => 'Recorrido',
									'value' => 'De la presa de Alli al azud de Mugiro',
								),
								array(
									'label' => 'Punto de encuentro',
									'value' => 'Parque de Aventura Beigorri (Lekunberri)',
								),
							),
						),
						array(
							'title' => 'Tarifas',
							'rows'  => array(
								array(
									'label' => 'De 1 a 6 personas',
									'value' => '25,00 € / persona',
								),
								array(
									'label' => 'De 6 a 12 personas',
									'value' => '22,00 € / persona',
								),
								array(
									'label' => 'De 12 a 20 personas',
									'value' => '20,00 € / persona',
								),
								array(
									'label' => 'Grupos más grandes',
									'value' => 'Consultar',
								),
							),
							'note'  => 'Las tarifas no incluyen guía acompañante (consultar). IVA y seguros incluidos.',
						),
						array(
							'title'   => 'A tener en cuenta',
							'bullets' => array(
								'El recorrido es de ida y vuelta.',
								'Es necesario saber nadar.',
								'Edad mínima recomendable: 6 años (consultar para menores).',
								'No se necesita experiencia previa.',
								'Aguas tranquilas.',
								'Consúltanos si alguna persona tiene necesidades especiales.',
							),
						),
						array(
							'title'   => 'Equipamiento y servicios',
							'text'    => 'La actividad incluye: kayak de 2 y 3 plazas, remo, chaleco salvavidas, neopreno y casco.',
							'bullets' => array(
								'Obligatorio traer: traje de baño, calzado cerrado o sandalias de río, toalla y ropa de cambio.',
								'Recomendable: crema solar, gorra, agua y comida, botiquín personal y móvil.',
								'No incluido: guía, transporte durante la actividad, comida/agua y alojamiento.',
								'Consulta la posibilidad de guía acompañante.',
							),
						),
						array(
							'title'   => 'Información y reservas',
							'bullets' => array(
								'Teléfono: 689 222 475',
								'Email: info@aralarabentura.eus',
							),
						),
					),
				),
				'eu' => array(
					'hero'     => array(
						'kicker'   => 'Kayak ibaian · Larraun',
						'title'    => 'Larraun Kayak',
						'subtitle' => 'Nabigazio atsegina Larraun ibaiaren ur lasaietan, familientzat eta hasiberrientzat aproposa.',
					),
					'facts'    => array(
						array(
							'label' => 'Iraupena',
							'value' => '3 ordu (joan-etorria)',
						),
						array(
							'label' => 'Zailtasuna',
							'value' => 'Hasiera',
						),
						array(
							'label' => 'Distantzia',
							'value' => '4 km gutxi gorabehera',
						),
						array(
							'label' => 'Hemendik',
							'value' => '20 € / pertsona',
						),
					),
					'intro'    => 'Ibilbide eder bat Larraun ibaian, mendiko paisaiaz uretatik gozatzeko. Nabigazioa ur lasaietan egiten da, baso eta larreen artean, Plazaolako Bide Berdearen ondotik. Alliko errotaren ondoan hasi eta Mugiroko zubiraino iristen da, Ixkierko ur-jauzitik oso gertu. Kayak bikoitz edo hirukoitzetan egiten da, gidariarekin edo nork bere kabuz.',
					'sections' => array(
						array(
							'title' => 'Informazio orokorra',
							'rows'  => array(
								array(
									'label' => 'Iraupena',
									'value' => '3 ordu (joan-etorria)',
								),
								array(
									'label' => 'Zailtasuna',
									'value' => 'Hasiera',
								),
								array(
									'label' => 'Distantzia',
									'value' => '4 km (+/-)',
								),
								array(
									'label' => 'Denboraldia',
									'value' => 'Maiatzetik urrira',
								),
								array(
									'label' => 'Ibilbidea',
									'value' => 'Alliko presatik Mugiroko zubiraino',
								),
								array(
									'label' => 'Topagunea',
									'value' => 'Beigorri Abentura Parkea (Lekunberri)',
								),
							),
						),
						array(
							'title' => 'Tarifak',
							'rows'  => array(
								array(
									'label' => '1–6 pertsona',
									'value' => '25,00 € / pertsona',
								),
								array(
									'label' => '6–12 pertsona',
									'value' => '22,00 € / pertsona',
								),
								array(
									'label' => '12–20 pertsona',
									'value' => '20,00 € / pertsona',
								),
								array(
									'label' => 'Talde handiagoak',
									'value' => 'Galdetu',
								),
							),
							'note'  => 'Tarifek ez dute gidari laguna barne hartzen (galdetu). BEZa eta aseguruak barne.',
						),
						array(
							'title'   => 'Kontuan hartzekoak',
							'bullets' => array(
								'Ibilbidea joan-etorrikoa da.',
								'Igeri egiten jakin behar da.',
								'Gomendatutako gutxieneko adina: 6 urte (txikiagoentzat, galdetu).',
								'Ez da aurretiazko esperientziarik behar.',
								'Ur lasaiak.',
								'Galdetu behar bereziak dituen norbait badago.',
							),
						),
						array(
							'title'   => 'Ekipamendua eta zerbitzuak',
							'text'    => 'Jarduerak hau barne hartzen du: 2 eta 3 plazako kayaka, arrauna, salbamendu-txalekoa, neoprenoa eta kaskoa.',
							'bullets' => array(
								'Derrigorrez ekarri: bainujantzia, oinetako itxiak edo ibai-sandaliak, eskuoihala eta aldatzeko arropa.',
								'Gomendagarria: eguzki-krema, txapela, ura eta janaria, botika-kutxa eta mugikorra.',
								'Ez dago barne: gidaria, jardueran zeharreko garraioa, janaria/ura eta ostatua.',
								'Galdetu gidari laguntzailea izateko aukera.',
							),
						),
						array(
							'title'   => 'Informazioa eta erreserbak',
							'bullets' => array(
								'Telefonoa: 689 222 475',
								'Emaila: info@aralarabentura.eus',
							),
						),
					),
				),
				'en' => array(
					'hero'     => array(
						'kicker'   => 'River kayaking · Larraun',
						'title'    => 'Larraun Kayak',
						'subtitle' => 'A pleasant paddle on the calm waters of the river Larraun, ideal for families and beginners.',
					),
					'facts'    => array(
						array(
							'label' => 'Duration',
							'value' => '3 h (return)',
						),
						array(
							'label' => 'Difficulty',
							'value' => 'Beginner',
						),
						array(
							'label' => 'Distance',
							'value' => '4 km approx.',
						),
						array(
							'label' => 'From',
							'value' => '€20 / person',
						),
					),
					'intro'    => 'A beautiful trip on the river Larraun that lets you enjoy a mountain landscape from the water. You paddle on calm waters between forests and meadows, passing right by the Plazaola Greenway. The route starts beside the Alli mill and reaches the Mugiro dam, very close to the Ixkier waterfall, which you can reach on a short walk. It runs in double or triple kayaks, with a guide or on your own.',
					'sections' => array(
						array(
							'title' => 'General information',
							'rows'  => array(
								array(
									'label' => 'Duration',
									'value' => '3 hours (return)',
								),
								array(
									'label' => 'Difficulty',
									'value' => 'Beginner',
								),
								array(
									'label' => 'Distance',
									'value' => '4 km (+/-)',
								),
								array(
									'label' => 'Season',
									'value' => 'May to October',
								),
								array(
									'label' => 'Route',
									'value' => 'From the Alli weir to the Mugiro dam',
								),
								array(
									'label' => 'Meeting point',
									'value' => 'Beigorri Adventure Park (Lekunberri)',
								),
							),
						),
						array(
							'title' => 'Prices',
							'rows'  => array(
								array(
									'label' => '1 to 6 people',
									'value' => '€25.00 / person',
								),
								array(
									'label' => '6 to 12 people',
									'value' => '€22.00 / person',
								),
								array(
									'label' => '12 to 20 people',
									'value' => '€20.00 / person',
								),
								array(
									'label' => 'Larger groups',
									'value' => 'Ask us',
								),
							),
							'note'  => 'Prices do not include an accompanying guide (ask us). VAT and insurance included.',
						),
						array(
							'title'   => 'Good to know',
							'bullets' => array(
								'The route is there and back.',
								'You need to know how to swim.',
								'Recommended minimum age: 6 years (ask us about younger children).',
								'No previous experience required.',
								'Calm waters.',
								'Ask us if anyone has special needs.',
							),
						),
						array(
							'title'   => 'Equipment & services',
							'text'    => 'The activity includes: a 2- and 3-seat kayak, paddle, life jacket, wetsuit and helmet.',
							'bullets' => array(
								'Must bring: swimsuit, closed shoes or river sandals, towel and a change of clothes.',
								'Recommended: sunscreen, cap, water and food, personal first-aid kit and phone.',
								'Not included: guide, transport during the activity, food/water and accommodation.',
								'Ask us about the option of an accompanying guide.',
							),
						),
						array(
							'title'   => 'Information & bookings',
							'bullets' => array(
								'Phone: +34 689 222 475',
								'Email: info@aralarabentura.eus',
							),
						),
					),
				),
			),
		)
	);
}
