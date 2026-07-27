<?php
/**
 * Aralar Abentura — arranque del tema.
 *
 * @package AralarAbentura
 */

defined( 'ABSPATH' ) || exit;

define( 'AB_VERSION', '1.0.3' );
define( 'AB_GSAP_VERSION', '3.15.0' );
define( 'AB_LENIS_VERSION', '1.3.25' );

require_once get_theme_file_path( 'inc/content.php' );
require_once get_theme_file_path( 'inc/helpers.php' );
require_once get_theme_file_path( 'inc/seo.php' );

/** Soporte de características del núcleo. */
function ab_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'gallery', 'caption', 'style', 'script' )
	);
}
add_action( 'after_setup_theme', 'ab_setup' );

/** Estilos y scripts. */
function ab_enqueue_assets() {
	wp_enqueue_style(
		'ab-fonts',
		'https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,400;0,500;0,600;1,400;1,500;1,600&family=Outfit:wght@400;500;600;700&display=swap',
		array(),
		null // Versionado por Google; añadir ?ver rompería la caché de la CDN.
	);

	wp_enqueue_style( 'ab-theme', get_stylesheet_uri(), array( 'ab-fonts' ), AB_VERSION );

	wp_enqueue_script( 'ab-gsap', ab_asset( 'js/vendor/gsap.min.js' ), array(), AB_GSAP_VERSION, true );
	wp_enqueue_script( 'ab-scrolltrigger', ab_asset( 'js/vendor/ScrollTrigger.min.js' ), array( 'ab-gsap' ), AB_GSAP_VERSION, true );
	wp_enqueue_script( 'ab-lenis', ab_asset( 'js/vendor/lenis.min.js' ), array(), AB_LENIS_VERSION, true );
	wp_enqueue_script(
		'ab-app',
		ab_asset( 'js/app.js' ),
		array( 'ab-gsap', 'ab-scrolltrigger', 'ab-lenis' ),
		AB_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'ab_enqueue_assets' );

/**
 * El diseño es totalmente propio y no renderiza contenido de bloques, así que
 * las hojas del editor solo añaden peso y reglas que pueden interferir.
 * Se retiran únicamente en las vistas del tema (portada y actividades), para no
 * romper una página con bloques que se añada más adelante.
 */
function ab_dequeue_block_styles() {
	if ( ! is_front_page() && ! ab_current_activity() ) {
		return;
	}

	foreach ( array( 'wp-block-library', 'wp-block-library-theme', 'classic-theme-styles', 'global-styles' ) as $handle ) {
		wp_dequeue_style( $handle );
	}
}
add_action( 'wp_enqueue_scripts', 'ab_dequeue_block_styles', 100 );

/** Preconexión al host de las fuentes. */
function ab_resource_hints( $urls, $relation ) {
	if ( 'preconnect' === $relation ) {
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => '',
		);
	}

	return $urls;
}
add_filter( 'wp_resource_hints', 'ab_resource_hints', 10, 2 );

/* -------------------------------------------------------------------------
 * Rutas de actividad: /aventura/{beigorri|plazaola|larraun}
 *
 * Se sirven por rewrite en lugar de como páginas, para reproducir exactamente
 * las URLs del proyecto Next.js sin depender de que existan tres entradas en el
 * gestor (y sin que un cambio de slug rompa los enlaces).
 * ---------------------------------------------------------------------- */

/** Regla de reescritura de las páginas de actividad. */
function ab_add_rewrite_rules() {
	add_rewrite_rule( '^aventura/([^/]+)/?$', 'index.php?ab_activity=$matches[1]', 'top' );
}
add_action( 'init', 'ab_add_rewrite_rules' );

/** Registra la query var de la actividad. */
function ab_register_query_vars( $vars ) {
	$vars[] = 'ab_activity';

	return $vars;
}
add_filter( 'query_vars', 'ab_register_query_vars' );

/** Refresca las reglas al activar el tema (evita 404 en el primer arranque). */
function ab_flush_rewrites() {
	ab_add_rewrite_rules();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'ab_flush_rewrites' );

/**
 * Ajusta la respuesta de las rutas de actividad.
 *
 * Con solo una query var propia, WordPress resolvería la petición como portada
 * (200 con el listado) o como 404 según el caso; aquí se fija explícitamente:
 * slug válido → 200, slug inventado → 404.
 */
function ab_prepare_activity_request() {
	$requested = get_query_var( 'ab_activity' );

	if ( ! $requested ) {
		return;
	}

	global $wp_query;

	if ( ! in_array( $requested, ab_activity_order(), true ) ) {
		$wp_query->set_404();
		status_header( 404 );
		nocache_headers();

		return;
	}

	// La canonicalización de WordPress reinterpreta estas URLs y pierde el
	// parámetro de idioma, así que se retira y la barra final se fuerza aquí.
	remove_action( 'template_redirect', 'redirect_canonical' );

	// Una sola URL válida por página: la que lleva barra final, que es la forma
	// ya indexada del sitio. Sin esto ambas responderían 200.
	$path = wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? $_SERVER['REQUEST_URI'] : '', PHP_URL_PATH );

	if ( is_string( $path ) && '' !== $path && '/' !== substr( $path, -1 ) ) {
		wp_safe_redirect( ab_activity_link( $requested ), 301 );
		exit;
	}

	$wp_query->is_404  = false;
	$wp_query->is_home = false;
	status_header( 200 );
}
add_action( 'template_redirect', 'ab_prepare_activity_request', 1 );

/** Carga la plantilla de actividad cuando la ruta es válida. */
function ab_activity_template( $template ) {
	if ( ab_current_activity() ) {
		return get_theme_file_path( 'template-parts/activity.php' );
	}

	return $template;
}
add_filter( 'template_include', 'ab_activity_template' );
