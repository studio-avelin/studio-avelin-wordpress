<?php
/**
 * Studio Avelin — Über mich.
 *
 * @package studio-avelin-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sa_home = trailingslashit( home_url( '/' ) );

$sa_values = array(
	array( 'Gestalten und bauen', 'passiert bei mir gleichzeitig, nicht nacheinander' ),
	array( 'Erst für mich', 'ich baue, was ich selbst brauche – dann merke ich sofort, was nicht passt' ),
	array( 'Kleine Schritte', 'eine Version, die läuft, ist mir lieber als drei, die nur geplant sind' ),
	array( 'Ausprobieren', 'in den Experimenten spiele ich mit Code und Typografie, einfach so' ),
);
$sa_skills = array(
	'Gestaltung' => array( 'Interface-Design', 'Typografie', 'Visuelle Identität', 'Designsysteme' ),
	'Umsetzung'  => array( 'Apps', 'Websites', 'APIs und Server', 'WordPress' ),
	'Werkzeuge'  => array( 'React', 'TypeScript', 'Tailwind', 'PostgreSQL', 'Docker' ),
);
$sa_facts = array(
	'Mache ich'                => 'Apps, Websites, Experimente',
	'Baue ich gerade'          => 'STAN, Travel Planner, Training, Books',
	'Abseits vom Bildschirm'   => 'Laufen, Reisen, Lesen',
);
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<?php wp_head(); ?>
</head>

<body <?php body_class( array( 'sa-front', 'sa-page', 'sa-page--about' ) ); ?>>
<?php wp_body_open(); ?>

<a class="sa-skip" href="#sa-main">Zum Inhalt springen</a>

<?php get_template_part( 'parts/sa-header' ); ?>

<main class="sa-main" id="sa-main">
	<div class="sa-shell">

		<section class="sa-phero sa-reveal">
			<span class="sa-sec-kicker">Über mich</span>
			<h1 class="sa-phero__h">Ich bin <span class="sa-lime-text">Michael</span>. Ich baue mir die Werkzeuge, die mir fehlen.</h1>
			<p class="sa-phero__lede">
				Als Digital Artist gestalte ich Oberflächen und schreibe den Code dazu selbst. Meistens fängt es
				mit einer Kleinigkeit an, die mich stört – und endet mit einer App, die genau so funktioniert,
				wie ich sie haben will.
			</p>
			<p class="sa-phero__lede">
				Eine Notiz-App, ein Reiseplaner, ein Trainingstagebuch, eine Bibliothek: Was ich baue, kommt aus
				meinem Alltag. Für Menschen, die mir nahestehen, wird daraus auch mal eine Website. Persönliches
				schreibe ich in mein Journal auf
				<a class="sa-lime-text" href="https://michaelfiebus.de/" target="_blank" rel="noopener">michaelfiebus.de</a>.
			</p>
		</section>

		<section class="sa-section sa-afig sa-reveal" aria-labelledby="sa-about-figure-title">
			<div class="sa-afig__panel">
				<figure class="sa-afig__media">
					<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/about/michael.jpg' ); ?>" alt="Michael Fiebus" loading="lazy" width="1014" height="1200" />
				</figure>
				<div class="sa-afig__text">
					<span class="sa-sec-kicker">Kurz gesagt</span>
					<p class="sa-afig__quote" id="sa-about-figure-title">Gestalten. Bauen. Selbst benutzen. Und dann noch mal von vorn.</p>
					<dl class="sa-afig__facts">
						<?php foreach ( $sa_facts as $label => $value ) : ?>
							<div>
								<dt><?php echo esc_html( $label ); ?></dt>
								<dd><?php echo esc_html( $value ); ?></dd>
							</div>
						<?php endforeach; ?>
					</dl>
				</div>
			</div>
		</section>

		<section class="sa-section" aria-labelledby="sa-about-work-title">
			<span class="sa-sec-kicker sa-reveal">Wie ich arbeite</span>
			<h2 class="sa-sec-title sa-reveal" id="sa-about-work-title">Klein anfangen. Selbst benutzen. Besser machen.</h2>
			<div class="sa-arc">
				<?php foreach ( $sa_values as $index => $v ) : ?>
					<div class="sa-arc__item sa-reveal">
						<span class="sa-arc__n sa-slash" aria-hidden="true">/</span>
						<div>
							<h3 class="sa-arc__h"><?php echo esc_html( $v[0] ); ?></h3>
							<p class="sa-arc__p"><?php echo esc_html( $v[1] ); ?></p>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</section>

		<section class="sa-section" aria-labelledby="sa-about-skills-title">
			<span class="sa-sec-kicker sa-reveal">Was ich mache</span>
			<h2 class="sa-sec-title sa-reveal" id="sa-about-skills-title">Gestalten, bauen, ausprobieren.</h2>
			<div class="sa-skillgrid sa-reveal">
				<?php foreach ( $sa_skills as $group => $items ) : ?>
					<div class="sa-skillgrid__col">
						<h3><?php echo esc_html( $group ); ?></h3>
						<ul>
							<?php foreach ( $items as $item ) : ?>
								<li><?php echo esc_html( $item ); ?></li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endforeach; ?>
			</div>
		</section>

	</div>

	<?php get_template_part( 'parts/sa-ctaband', null, array( 'title' => 'Mehr sehen?', 'text' => 'Web-Projekte und Apps, die ich gestaltet und selbst gebaut habe.' ) ); ?>
</main>

<?php get_template_part( 'parts/sa-footer' ); ?>

<?php wp_footer(); ?>
</body>
</html>
