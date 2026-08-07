<?php
/**
 * Página de actividad — /aventura/{beigorri|plazaola|larraun}
 *
 * Se carga desde el filtro `template_include` (ver functions.php); no es una
 * plantilla de página seleccionable en el escritorio.
 *
 * @package AralarAbentura
 */

defined( 'ABSPATH' ) || exit;

$id      = ab_current_activity();
$lang    = ab_current_lang();
$metas   = ab_activity_meta();
$details = ab_activity_detail();
$wa_msgs = ab_wa_messages();

$meta    = $metas[ $id ];
$page    = $details[ $id ][ $lang ];
$ui      = ab_ui();
$contact = ab_contact();
$accent  = $meta['accent'];
$wa_href = ab_wa_link( $wa_msgs[ $id ][ $lang ] );

$next_id   = ab_next_activity( $id );
$next_name = $details[ $next_id ][ $lang ]['hero']['title'];
$next_href = ab_activity_link( $next_id );

$has_intro_image = ! empty( $meta['introImage'] );
$section_images  = isset( $meta['sectionImages'] ) ? $meta['sectionImages'] : array();

$GLOBALS['ab_header']    = array(
	'wa'   => $wa_href,
	'book' => $ui['book'],
	'nav'  => ab_nav_links(
		array(
			'activities' => $ui['navActivities'],
			'about'      => $ui['navAbout'],
			'contact'    => $ui['navContact'],
		)
	),
);
$GLOBALS['ab_fab_href'] = $wa_href;

get_header();
?>

<main class="ab-page" style="--accent: <?php echo esc_attr( $accent ); ?>">

	<section class="ab-page-hero">
		<?php
		// LCP de la página: prioritaria y nunca diferida.
		echo ab_picture(
			$meta['hero'],
			$page['hero']['title'],
			array(
				'class'         => 'ab-hero__img',
				'sizes'         => '100vw',
				'fetchpriority' => 'high',
				'decoding'      => '',
			)
		);
		?>
		<div class="ab-page-hero__overlay"></div>

		<div class="ab-page-hero__inner">
			<nav class="hero-text ab-breadcrumb">
				<a href="<?php echo esc_url( ab_link( '/' ) ); ?>"><?php echo esc_html( $ui['navHome'] ); ?></a>
				<span aria-hidden="true">&rsaquo;</span>
				<span class="ab-breadcrumb__current"><?php echo esc_html( $page['hero']['title'] ); ?></span>
			</nav>
			<p class="hero-text ab-page-hero__kicker"><?php echo esc_html( $page['hero']['kicker'] ); ?></p>
			<h1 class="hero-text ab-page-hero__title"><?php echo esc_html( $page['hero']['title'] ); ?></h1>
			<p class="hero-text ab-page-hero__subtitle"><?php echo esc_html( $page['hero']['subtitle'] ); ?></p>
			<div class="hero-text ab-page-hero__ctas">
				<a class="ab-btn ab-btn--primary ab-btn--md" href="<?php echo esc_url( $wa_href ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $ui['ctaWhatsapp'] ); ?></a>
				<a class="ab-btn ab-btn--ghost ab-btn--md" href="<?php echo esc_url( $contact['tel1'] ); ?>"><?php echo esc_html( $ui['ctaCall'] ); ?> &middot; <?php echo esc_html( $contact['phone1'] ); ?></a>
			</div>
		</div>
	</section>

	<section class="ab-band">
		<div class="anim-facts">
			<?php foreach ( $page['facts'] as $fact ) : ?>
				<div class="anim-fact">
					<span class="anim-fact__value"><?php echo esc_html( $fact['value'] ); ?></span>
					<span class="anim-fact__label"><?php echo esc_html( $fact['label'] ); ?></span>
				</div>
			<?php endforeach; ?>
		</div>
	</section>

	<section class="ab-content">
		<div class="ab-content__inner">
			<p class="ab-content__intro<?php echo $has_intro_image ? ' ab-content__intro--with-image' : ''; ?>" data-reveal><?php echo esc_html( $page['intro'] ); ?></p>

			<?php if ( $has_intro_image ) : ?>
				<div class="ab-figure" data-reveal>
					<?php
					echo ab_picture(
						$meta['introImage'],
						$page['hero']['title'],
						array( 'sizes' => '(min-width: 880px) 816px, 100vw' )
					);
					?>
				</div>
			<?php endif; ?>

			<?php foreach ( $page['sections'] as $i => $section ) : ?>
				<div class="ab-section" data-reveal>
					<div class="ab-section__head">
						<span class="ab-section__num"><?php echo esc_html( ab_num( $i ) ); ?></span>
						<h2 class="ab-section__title"><?php echo esc_html( $section['title'] ); ?></h2>
					</div>

					<?php if ( ! empty( $section_images[ $i ] ) ) : ?>
						<div class="ab-section__figure">
							<?php
							echo ab_picture(
								$section_images[ $i ],
								$section['title'],
								array( 'sizes' => '(min-width: 880px) 816px, 100vw' )
							);
							?>
						</div>
					<?php endif; ?>

					<?php if ( ! empty( $section['text'] ) ) : ?>
						<p class="ab-section__text"><?php echo esc_html( $section['text'] ); ?></p>
					<?php endif; ?>

					<?php if ( ! empty( $section['bullets'] ) ) : ?>
						<ul class="ab-bullets">
							<?php foreach ( $section['bullets'] as $bullet ) : ?>
								<li><?php echo esc_html( $bullet ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>

					<?php if ( ! empty( $section['rows'] ) ) : ?>
						<dl class="ab-rows">
							<?php foreach ( $section['rows'] as $row ) : ?>
								<div class="ab-rows__row">
									<dt><?php echo esc_html( $row['label'] ); ?></dt>
									<dd><?php echo esc_html( $row['value'] ); ?></dd>
								</div>
							<?php endforeach; ?>
						</dl>
					<?php endif; ?>

					<?php if ( ! empty( $section['priceTable'] ) ) : ?>
						<?php $table = $section['priceTable']; ?>
						<div class="ab-pricetable-wrap">
							<table class="ab-pricetable">
								<thead>
									<tr>
										<th scope="col"><?php echo esc_html( $table['headConcept'] ); ?></th>
										<th scope="col"><?php echo esc_html( $table['headGeneral'] ); ?></th>
										<th scope="col"><?php echo esc_html( $table['headReduced'] ); ?></th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ( $table['rows'] as $row ) : ?>
										<tr>
											<td><?php echo esc_html( $row['concept'] ); ?></td>
											<td><?php echo esc_html( $row['general'] ); ?></td>
											<td><?php echo esc_html( $row['reduced'] ); ?></td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						</div>
					<?php endif; ?>

					<?php if ( ! empty( $section['note'] ) ) : ?>
						<p class="ab-note"><?php echo esc_html( $section['note'] ); ?></p>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</section>

	<?php if ( ! empty( $meta['gallery'] ) ) : ?>
		<section class="ab-gallery">
			<div class="ab-container">
				<p class="ab-gallery__label" data-reveal><?php echo esc_html( $ui['galleryLabel'] ); ?></p>
				<div class="anim-gallery gallery-grid">
					<?php foreach ( $meta['gallery'] as $src ) : ?>
						<div class="anim-gallery-item">
							<?php
							echo ab_picture(
								$src,
								$page['hero']['title'],
								array( 'sizes' => '(min-width: 900px) 300px, 50vw' )
							);
							?>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( ! empty( $meta['closingImage'] ) ) : ?>
		<section class="ab-closing" data-reveal>
			<div class="ab-container">
				<div class="ab-closing__frame">
					<?php
					echo ab_picture(
						$meta['closingImage'],
						$page['hero']['title'],
						array( 'sizes' => '(min-width: 1280px) 1232px, 100vw' )
					);
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<section class="ab-next">
		<div class="ab-container">
			<a class="anim-next" href="<?php echo esc_url( $next_href ); ?>">
				<div>
					<span class="ab-next__label"><?php echo esc_html( $ui['nextLabel'] ); ?></span>
					<p class="ab-next__name"><?php echo esc_html( $next_name ); ?></p>
				</div>
				<span class="ab-next__arrow" aria-hidden="true">&rarr;</span>
			</a>
		</div>
	</section>

	<section id="contacto" class="ab-contact ab-contact--activity">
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
			<p class="ab-kicker ab-kicker--light"><?php echo esc_html( $ui['contactKicker'] ); ?></p>
			<h2 class="ab-contact__title"><?php echo esc_html( $ui['contactTitle'] ); ?></h2>
			<p class="ab-contact__body"><?php echo esc_html( $ui['contactBody'] ); ?></p>
			<div class="ab-contact__ctas">
				<a class="ab-btn ab-btn--primary ab-btn--md" href="<?php echo esc_url( $wa_href ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $ui['ctaWhatsapp'] ); ?></a>
				<a class="ab-btn ab-btn--ghost-soft ab-btn--md" href="<?php echo esc_url( $contact['tel1'] ); ?>"><?php echo esc_html( $ui['ctaCall'] ); ?> &middot; <?php echo esc_html( $contact['phone1'] ); ?></a>
			</div>
			<p class="ab-contact__season">
				<strong><?php echo esc_html( $ui['season'] ); ?>.</strong> <?php echo esc_html( $ui['seasonDetail'] ); ?>
			</p>
		</div>
	</section>

</main>

<?php get_footer(); ?>
