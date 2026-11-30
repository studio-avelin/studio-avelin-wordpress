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
	array( 'Design + Entwicklung', 'entstehen bei mir zusammen, nicht nacheinander' ),
	array( 'Schritt für Schritt', 'kleine Versionen, die ich selbst benutze und verbessere' ),
	array( 'Fokussierung', 'ein Gespür fürs Wesentliche, im Design wie im Alltag' ),
	array( 'Für den Alltag gemacht', 'durchdacht statt dekorativ, auf Dauer angelegt' ),
);

$sa_skills = array(
	'Design'     => array( 'Interface-Design', 'Typografie', 'Visuelle Identität', 'Designsysteme' ),
	'Umsetzung'  => array( 'Apps', 'Websites', 'Frontend-Entwicklung', 'WordPress' ),
	'Werkzeuge'  => array( 'React', 'Supabase', 'Vercel', 'HTML & CSS' ),
);

$sa_facts = array(
	'Schwerpunkt'              => 'Apps & Web',
	'Arbeitsweise'             => 'Entwurf und Code aus einer Hand',
	'Abseits vom Schreibtisch' => 'Laufen, Reisen, Lesen',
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
			<h1 class="sa-phero__h">Ich bin <span class="sa-lime-text">Michael</span>, Designer und Entwickler.</h1>
			<p class="sa-phero__lede">
				Ich gestalte Apps und Websites und setze sie selbst um. Entwurf und Code gehören für mich
				zusammen: Ein Interface ist erst fertig, wenn es sich im Alltag bewährt.
			</p>
			<p class="sa-phero__lede">
				Fokussierung und ein Gespür fürs Wesentliche ziehen sich durch alles, was ich mache – auch
				abseits des Bildschirms, ob beim Laufen, auf Reisen oder beim Lesen.
				Persönliches dazu schreibe ich in meinem Journal auf
				<a class="sa-lime-text" href="https://michaelfiebus.de/" target="_blank" rel="noopener">michaelfiebus.de</a>.
			</p>
		</section>

		<section class="sa-section sa-afig sa-reveal" aria-labelledby="sa-about-figure-title">
			<div class="sa-afig__panel">
				<figure class="sa-afig__media">
					<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/about/michael.jpg' ); ?>" alt="Michael Fiebus" loading="lazy" width="1014" height="1200" />
				</figure>
				<div class="sa-afig__text">
					<span class="sa-sec-kicker">Wer dahintersteht</span>
					<p class="sa-afig__quote" id="sa-about-figure-title">„Entwurf und Code aus einer Hand. Kein Umweg zwischen Idee und Ergebnis.“</p>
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
			<h2 class="sa-sec-title sa-reveal" id="sa-about-work-title">Fokussiert, reduziert, für den Alltag gemacht.</h2>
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
			<h2 class="sa-sec-title sa-reveal" id="sa-about-skills-title">Gestaltung und Umsetzung.</h2>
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
