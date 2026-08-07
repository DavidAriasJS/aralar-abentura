<?php
/**
 * Portada.
 *
 * @package AralarAbentura
 */

defined( 'ABSPATH' ) || exit;

$t          = ab_home();
$contact    = ab_contact();
$wa_hero    = ab_wa_link( $t['hero']['waMessage'] );
$wa_contact = ab_wa_link( $t['contact']['waMessage'] );

$accents  = array( '#2c6c4a', '#cf762b', '#1d5470' );
$images   = array( 'img/beigorri/portada.jpg', 'img/plazaola-01.jpg', 'img/larraun/portada.jpg' );
$slugs    = ab_activity_order();
$hero_set = array( 'Beigorri Abentura Parkea', 'Plazaola Biziz Bizi', 'Larraun Kayak' );

$GLOBALS['ab_header']    = array(
	'wa'   => $wa_hero,
	'book' => $t['hero']['ctaPrimary'],
	'nav'  => ab_nav_links(
		array(
			'activities' => $t['nav']['activities'],
			'about'      => $t['nav']['about'],
			'contact'    => $t['nav']['contact'],
		)
	),
);
$GLOBALS['ab_fab_href'] = $wa_contact;

get_header();
?>

<main class="ab-page">

	<section id="top" class="ab-hero">
		<?php
		// La imagen del hero es el LCP de la portada: prioritaria y nunca diferida.
		echo ab_picture(
			'img/beigorri-01.jpg',
			'Hayedo de la Sierra de Aralar',
			array(
				'class'         => 'ab-hero__img',
				'sizes'         => '100vw',
				'fetchpriority' => 'high',
				'decoding'      => '',
			)
		);
		?>
		<div class="ab-hero__overlay"></div>

		<div class="ab-hero__inner">
			<p class="hero-text ab-hero__kicker"><?php echo esc_html( $t['hero']['kicker'] ); ?></p>
			<h1 class="hero-text ab-hero__title"><?php
				echo esc_html( $t['hero']['titlePre'] );
				?><em><?php echo esc_html( $t['hero']['titleHighlight'] ); ?></em><?php
				echo esc_html( $t['hero']['titlePost'] );
			?></h1>
			<p class="hero-text ab-hero__subtitle"><?php echo esc_html( $t['hero']['subtitle'] ); ?></p>

			<div class="hero-text ab-hero__ctas">
				<a class="ab-btn ab-btn--primary ab-btn--lg" href="<?php echo esc_url( $wa_hero ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $t['hero']['ctaPrimary'] ); ?></a>
				<a class="ab-btn ab-btn--ghost ab-btn--lg" href="<?php echo esc_url( ab_link( '/', 'aventuras' ) ); ?>"><?php echo esc_html( $t['hero']['ctaSecondary'] ); ?> &rarr;</a>
			</div>

			<div class="hero-text ab-hero__list">
				<?php foreach ( $hero_set as $i => $name ) : ?>
					<div class="ab-hero__list-item">
						<span class="ab-hero__list-num"><?php echo esc_html( ab_num( $i ) ); ?></span>
						<span class="ab-hero__list-name"><?php echo esc_html( $name ); ?></span>
					</div>
				<?php endforeach; ?>
			</div>
		</div>

		<a class="ab-scrolldot" href="<?php echo esc_url( ab_link( '/', 'nosotros' ) ); ?>" aria-hidden="true" tabindex="-1"><span></span></a>
	</section>

	<section id="nosotros" class="ab-intro">
		<div class="ab-container ab-intro__grid">
			<div data-reveal>
				<p class="ab-kicker"><?php echo esc_html( $t['intro']['kicker'] ); ?></p>
				<h2 class="ab-intro__title"><?php echo esc_html( $t['intro']['title'] ); ?></h2>
				<p class="ab-intro__body"><?php echo esc_html( $t['intro']['body'] ); ?></p>
			</div>
			<div class="ab-points">
				<?php foreach ( $t['intro']['points'] as $i => $point ) : ?>
					<div class="ab-point" data-reveal>
						<span class="ab-point__num"><?php echo esc_html( ab_num( $i ) ); ?></span>
						<div>
							<h3 class="ab-point__title"><?php echo esc_html( $point['title'] ); ?></h3>
							<p class="ab-point__text"><?php echo esc_html( $point['text'] ); ?></p>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section id="aventuras" class="ab-activities">
		<div class="ab-container">
			<header class="ab-activities__head" data-reveal>
				<p class="ab-kicker"><?php echo esc_html( $t['activities']['kicker'] ); ?></p>
				<h2 class="ab-activities__title"><?php echo esc_html( $t['activities']['title'] ); ?></h2>
				<p class="ab-activities__intro"><?php echo esc_html( $t['activities']['intro'] ); ?></p>
			</header>

			<div class="ab-activities__list">
				<?php foreach ( $t['activities']['items'] as $i => $item ) : ?>
					<?php
					$reversed   = ( 1 === $i );
					$slide      = $reversed ? 'anim-slide-right' : 'anim-slide-left';
					$classes    = 'ab-activity ' . $slide . ( $reversed ? ' ab-activity--reversed' : '' );
					$detail_url = ab_activity_link( $slugs[ $i ] );
					?>
					<article
						id="<?php echo esc_attr( $slugs[ $i ] ); ?>"
						class="<?php echo esc_attr( $classes ); ?>"
						style="--accent: <?php echo esc_attr( $accents[ $i ] ); ?>"
					>
						<div class="act-img">
							<?php
								// Dos columnas a partir de 900px dentro del contenedor de 1280.
								echo ab_picture(
									$images[ $i ],
									$item['name'],
									array( 'sizes' => '(min-width: 900px) 600px, 100vw' )
								);
								?>
							<span class="act-img__num"><?php echo esc_html( ab_num( $i ) ); ?></span>
						</div>

						<div class="act-text">
							<p class="ab-activity__kicker"><?php echo esc_html( $item['kicker'] ); ?></p>
							<h3 class="ab-activity__name"><?php echo esc_html( $item['name'] ); ?></h3>
							<p class="ab-activity__tagline"><?php echo esc_html( $item['tagline'] ); ?></p>
							<p class="ab-activity__desc"><?php echo esc_html( $item['desc'] ); ?></p>

							<dl class="ab-facts">
								<?php foreach ( $item['facts'] as $fact ) : ?>
									<div class="ab-facts__row">
										<dt><?php echo esc_html( $fact['label'] ); ?></dt>
										<dd><?php echo esc_html( $fact['value'] ); ?></dd>
									</div>
								<?php endforeach; ?>
							</dl>

							<div class="ab-activity__footer">
								<p class="ab-price">
									<span class="ab-price__label"><?php echo esc_html( $t['activities']['fromLabel'] ); ?></span>
									<span class="ab-price__value"><?php echo esc_html( $item['priceFrom'] ); ?></span>
									<span class="ab-price__unit"><?php echo esc_html( $item['priceUnit'] ); ?></span>
								</p>
								<a class="ab-activity__cta" href="<?php echo esc_url( $detail_url ); ?>"><?php echo esc_html( $item['cta'] ); ?> &rarr;</a>
							</div>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="ab-audience">
		<div class="ab-container ab-audience__grid" data-reveal>
			<div>
				<p class="ab-kicker ab-kicker--light"><?php echo esc_html( $t['audience']['kicker'] ); ?></p>
				<h2 class="ab-audience__title"><?php echo esc_html( $t['audience']['title'] ); ?></h2>
			</div>
			<ul class="anim-chips">
				<?php foreach ( $t['audience']['items'] as $chip ) : ?>
					<li class="anim-chip"><?php echo esc_html( $chip ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>

	<section id="contacto" class="ab-contact">
		<?php
		echo ab_picture(
			'img/plazaola-03.jpg',
			'',
			array(
				'class'       => 'ab-contact__img',
				'sizes'       => '100vw',
				'aria_hidden' => true,
			)
		);
		?>
		<div class="ab-contact__overlay"></div>
		<div class="ab-contact__inner" data-reveal>
			<p class="ab-kicker ab-kicker--light"><?php echo esc_html( $t['contact']['kicker'] ); ?></p>
			<h2 class="ab-contact__title"><?php echo esc_html( $t['contact']['title'] ); ?></h2>
			<p class="ab-contact__body"><?php echo esc_html( $t['contact']['body'] ); ?></p>
			<div class="ab-contact__ctas">
				<a class="ab-btn ab-btn--primary ab-btn--lg" href="<?php echo esc_url( $wa_contact ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $t['contact']['ctaWhatsapp'] ); ?></a>
				<a class="ab-btn ab-btn--ghost-soft ab-btn--lg" href="<?php echo esc_url( $contact['tel1'] ); ?>"><?php echo esc_html( $t['contact']['ctaCall'] ); ?> &middot; <?php echo esc_html( $contact['phone1'] ); ?></a>
			</div>
			<p class="ab-contact__season">
				<strong><?php echo esc_html( $t['contact']['season'] ); ?>.</strong> <?php echo esc_html( $t['contact']['seasonDetail'] ); ?>
			</p>
		</div>
	</section>

</main>

<?php get_footer(); ?>
