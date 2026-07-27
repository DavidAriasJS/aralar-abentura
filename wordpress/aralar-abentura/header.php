<?php
/**
 * Cabecera del documento y header fijo.
 *
 * Espera `$GLOBALS['ab_header']` con las claves `wa`, `book` y `nav`, que cada
 * plantilla define antes de llamar a get_header() (el CTA y el mensaje de
 * WhatsApp cambian entre portada y páginas de actividad).
 *
 * @package AralarAbentura
 */

defined( 'ABSPATH' ) || exit;

$ab_lang = ab_current_lang();
$ab_ui   = ab_ui();

$ab_h = isset( $GLOBALS['ab_header'] ) ? $GLOBALS['ab_header'] : array();
$ab_h = wp_parse_args(
	$ab_h,
	array(
		'wa'   => ab_wa_link( $ab_ui['ctaWhatsapp'] ),
		'book' => $ab_ui['book'],
		'nav'  => ab_nav_links(
			array(
				'activities' => $ab_ui['navActivities'],
				'about'      => $ab_ui['navAbout'],
				'contact'    => $ab_ui['navContact'],
			)
		),
	)
);
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<link rel="icon" href="<?php echo esc_url( ab_asset( 'icon.svg' ) ); ?>" type="image/svg+xml" />
	<link rel="apple-touch-icon" href="<?php echo esc_url( ab_asset( 'icon.svg' ) ); ?>" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="ab-header">
	<div class="ab-header__inner">
		<a class="ab-brand" href="<?php echo esc_url( ab_link( '/' ) ); ?>">
			<span class="ab-brand__name">Aralar</span>
			<span class="ab-brand__sub">Abentura</span>
		</a>

		<nav class="ab-nav">
			<?php foreach ( $ab_h['nav'] as $ab_link_item ) : ?>
				<a class="nav-text-link" href="<?php echo esc_url( $ab_link_item['href'] ); ?>"><?php echo esc_html( $ab_link_item['label'] ); ?></a>
			<?php endforeach; ?>

			<div class="ab-lang" role="group" aria-label="<?php echo esc_attr( $ab_ui['langLabel'] ); ?>">
				<?php foreach ( ab_langs() as $ab_code ) : ?>
					<a
						class="ab-lang__btn<?php echo $ab_code === $ab_lang ? ' is-active' : ''; ?>"
						href="<?php echo esc_url( ab_lang_switch_link( $ab_code ) ); ?>"
						lang="<?php echo esc_attr( ab_lang_attr( $ab_code ) ); ?>"
						hreflang="<?php echo esc_attr( ab_lang_attr( $ab_code ) ); ?>"
						<?php echo $ab_code === $ab_lang ? ' aria-current="true"' : ''; ?>
					><?php echo esc_html( strtoupper( $ab_code ) ); ?></a>
				<?php endforeach; ?>
			</div>

			<a class="nav-cta" href="<?php echo esc_url( $ab_h['wa'] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $ab_h['book'] ); ?></a>
		</nav>
	</div>
</header>
