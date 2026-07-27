<?php
/**
 * Plantilla de reserva.
 *
 * El sitio se compone de la portada (front-page.php) y las tres páginas de
 * actividad (template-parts/activity.php). Esta plantilla solo entra en juego
 * para contenido añadido después desde el escritorio, o para un 404, de modo
 * que WordPress siga siendo funcional sin romper el diseño.
 *
 * @package AralarAbentura
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main class="ab-fallback">
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : ?>
			<?php the_post(); ?>
			<article>
				<h1><?php the_title(); ?></h1>
				<?php the_content(); ?>
			</article>
		<?php endwhile; ?>

		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<?php $ab_ui = ab_ui(); ?>
		<h1>404</h1>
		<p><?php echo esc_html( $ab_ui['notFound'] ); ?></p>
		<p><a href="<?php echo esc_url( ab_link( '/' ) ); ?>"><?php echo esc_html( $ab_ui['backHome'] ); ?></a></p>
	<?php endif; ?>
</main>

<?php get_footer(); ?>
