<?php
/**
 * Studio Avelin — Arbeiten.
 *
 * Zwei Gruppen: Web-Projekte und Apps. Die Daten kommen aus
 * sa_child_projects() in functions.php; jedes Projekt bekommt einen großen,
 * halbseitigen Block.
 *
 * @package studio-avelin-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sa_projects = sa_child_projects();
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
				<?php echo wp_kses_post( 'Gestaltet und <span class="sa-lime-text">selbst gebaut</span>.' ); ?>
			</h1>
			<p class="sa-workpage-hero__p">
				Eine kleine Auswahl: Web-Projekte und Apps, bei denen Gestaltung und Umsetzung von mir
				kommen. Die Liste wächst mit dem, woran ich arbeite.
			</p>
		</section>

		<?php if ( ! empty( $sa_projects['web'] ) ) : ?>
			<section class="sa-section" aria-labelledby="sa-work-web-title">
				<span class="sa-sec-kicker sa-reveal">Web</span>
				<h2 class="sa-sec-title sa-reveal" id="sa-work-web-title">Web-Projekte</h2>
				<div class="sa-feat">
					<?php foreach ( $sa_projects['web'] as $project ) : ?>
						<?php sa_child_project_block( $project, 'Ansehen' ); ?>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( ! empty( $sa_projects['apps'] ) ) : ?>
			<section class="sa-section" aria-labelledby="sa-work-apps-title">
				<span class="sa-sec-kicker sa-reveal">Apps</span>
				<h2 class="sa-sec-title sa-reveal" id="sa-work-apps-title">Apps, die ich für mich baue.</h2>
				<p class="sa-sec-intro sa-reveal">
					Werkzeuge für meinen Alltag, so wie ich sie haben will. Noch nicht fertig –
					aber jede hat eine Demo zum Ausprobieren.
				</p>
				<div class="sa-feat">
					<?php foreach ( $sa_projects['apps'] as $project ) : ?>
						<?php sa_child_project_block( $project, 'Ansehen' ); ?>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( ! empty( $sa_projects['wip'] ) ) : ?>
			<section class="sa-section sa-section--wip" aria-labelledby="sa-work-wip-title">
				<span class="sa-sec-kicker sa-reveal">In Arbeit</span>
				<h2 class="sa-sec-title sa-reveal" id="sa-work-wip-title">Was gerade entsteht.</h2>
				<p class="sa-sec-intro sa-reveal">
					Noch ohne eigene Seite. Hier sieht man trotzdem schon, woran ich baue.
				</p>
				<div class="sa-feat sa-feat--wip">
					<?php foreach ( $sa_projects['wip'] as $project ) : ?>
						<?php sa_child_project_block( $project, '' ); ?>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>

	</div>

	<?php get_template_part( 'parts/sa-ctaband', null, array( 'title' => 'Wer steckt dahinter?', 'text' => 'Ein paar Sätze dazu, wie ich arbeite und was mich abseits des Bildschirms beschäftigt.' ) ); ?>
</main>

<?php get_template_part( 'parts/sa-footer' ); ?>

<?php wp_footer(); ?>
</body>
</html>
