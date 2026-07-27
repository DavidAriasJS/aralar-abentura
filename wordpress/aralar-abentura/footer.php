<?php
/**
 * Pie de página y botón flotante de WhatsApp.
 *
 * Espera `$GLOBALS['ab_fab_href']` con el enlace del FAB (varía según la página).
 *
 * @package AralarAbentura
 */

defined( 'ABSPATH' ) || exit;

$ab_home    = ab_home();
$ab_footer  = $ab_home['footer'];
$ab_nav     = $ab_home['nav'];
$ab_contact = ab_contact();

$ab_fab = isset( $GLOBALS['ab_fab_href'] )
	? $GLOBALS['ab_fab_href']
	: ab_wa_link( $ab_home['contact']['waMessage'] );
?>

<footer class="ab-footer">
	<div class="ab-footer__grid">
		<div>
			<a class="ab-footer__brand" href="<?php echo esc_url( ab_link( '/' ) ); ?>">
				<span class="ab-footer__brand-name">Aralar</span>
				<span class="ab-footer__brand-sub">Abentura</span>
			</a>
			<p class="ab-footer__tagline"><?php echo esc_html( $ab_footer['tagline'] ); ?></p>
		</div>

		<div>
			<p class="ab-footer__title"><?php echo esc_html( $ab_footer['contactTitle'] ); ?></p>
			<p class="ab-footer__line">
				<a href="<?php echo esc_url( $ab_contact['tel1'] ); ?>"><?php echo esc_html( $ab_contact['phone1'] ); ?></a>
				&middot;
				<a href="<?php echo esc_url( $ab_contact['tel2'] ); ?>"><?php echo esc_html( $ab_contact['phone2'] ); ?></a>
			</p>
			<p class="ab-footer__line">
				<a href="<?php echo esc_url( 'mailto:' . $ab_contact['email'] ); ?>"><?php echo esc_html( $ab_contact['email'] ); ?></a>
			</p>
			<p class="ab-footer__line ab-footer__line--last"><?php echo esc_html( $ab_contact['area'] ); ?></p>
		</div>

		<div>
			<p class="ab-footer__title"><?php echo esc_html( $ab_nav['activities'] ); ?></p>
			<p class="ab-footer__line"><a href="<?php echo esc_url( ab_activity_link( 'beigorri' ) ); ?>">Beigorri Abentura Parkea</a></p>
			<p class="ab-footer__line"><a href="<?php echo esc_url( ab_activity_link( 'plazaola' ) ); ?>">Plazaola Biziz Bizi</a></p>
			<p class="ab-footer__line ab-footer__line--last"><a href="<?php echo esc_url( ab_activity_link( 'larraun' ) ); ?>">Larraun Kayak</a></p>
		</div>
	</div>

	<div class="ab-footer__bottom">
		<span><?php echo esc_html( $ab_footer['legalNote'] ); ?></span>
		<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> ED+ Zerbitzuak &middot; <?php echo esc_html( $ab_footer['rights'] ); ?></span>
	</div>
</footer>

<a class="ab-fab" href="<?php echo esc_url( $ab_fab ); ?>" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
	<svg width="28" height="28" viewBox="0 0 24 24" fill="#fff" aria-hidden="true">
		<path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38a9.9 9.9 0 0 0 4.79 1.22h.01c5.46 0 9.91-4.45 9.91-9.91C21.96 6.45 17.5 2 12.04 2zm5.8 14.04c-.25.69-1.45 1.32-1.99 1.4-.53.08-1.18.11-1.9-.12-.44-.14-1-.32-1.72-.64-3.03-1.31-5-4.37-5.16-4.57-.15-.2-1.23-1.64-1.23-3.13 0-1.49.78-2.22 1.06-2.53.28-.3.61-.38.81-.38l.58.01c.19.01.44-.07.69.53.25.61.85 2.1.93 2.25.07.15.12.33.02.53-.1.2-.15.33-.3.5-.15.18-.31.39-.45.53-.15.15-.3.31-.13.6.18.3.79 1.3 1.69 2.11 1.17 1.04 2.15 1.36 2.46 1.51.3.15.48.13.66-.08.18-.2.76-.89.96-1.19.2-.3.4-.25.67-.15.27.1 1.71.81 2 .96.3.15.49.22.56.35.07.12.07.72-.18 1.41z" />
	</svg>
</a>

<?php wp_footer(); ?>
</body>
</html>
