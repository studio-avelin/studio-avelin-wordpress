<?php
/**
 * Studio Avelin — Arbeiten.
 *
 * Der vollständige Index (Apps, Web, Experimente) mit Filtern. Die Daten
 * kommen aus sa_child_index_items() in functions.php.
 *
 * @package studio-avelin-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<?php wp_head(); ?>
</head>

<body <?php body_class( array( 'home', 'sa-front', 'sa-page', 'sa-page--work' ) ); ?>>
<?php wp_body_open(); ?>

<a class="sa-skip" href="#sa-main">Zum Inhalt springen</a>

<?php get_template_part( 'parts/sa-header' ); ?>

<main class="sa-main" id="sa-main">
	<div class="sa-shell">

		<section class="sa-workpage-hero sa-reveal">
			<span class="sa-sec-kicker">Arbeiten</span>
			<h1 class="sa-workpage-hero__h">
				<?php echo wp_kses_post( 'Alles, woran ich <span class="sa-lime-text">baue</span>.' ); ?>
			</h1>
			<p class="sa-workpage-hero__p">
				Apps, Websites und Experimente – fertig, halb fertig und gerade erst angefangen.
				Die Liste wächst mit dem, woran ich arbeite.
			</p>
		</section>

		<section class="sa-section sa-section--index" aria-label="Index aller Arbeiten">
			<?php sa_child_index( sa_child_index_items(), true ); ?>
		</section>

	</div>
</main>

<?php get_template_part( 'parts/sa-footer' ); ?>

<?php wp_footer(); ?>
</body>
</html>
