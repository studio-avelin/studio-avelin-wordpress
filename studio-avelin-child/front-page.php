<?php
/**
 * Studio Avelin — standalone homepage template.
 *
 * Deliberately does NOT call get_header() / get_footer(): the flat Studio Avelin
 * header and footer live directly below and the Twenty Twenty-Four block chrome
 * must not appear on the homepage.
 *
 * @package studio-avelin-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sa_home = trailingslashit( home_url( '/' ) );

/** Everything I make, as one list. /work/ shows the same list with filters. */
$sa_index = sa_child_index_items();

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<link rel="profile" href="https://gmpg.org/xfn/11" />
	<?php wp_head(); ?>
</head>

<body <?php body_class( 'sa-front' ); ?>>
<?php wp_body_open(); ?>

<a class="sa-skip" href="#work">Zum Inhalt springen</a>

<?php get_template_part( 'parts/sa-header' ); ?>

<main class="sa-main" id="sa-main">

	<!-- ============================ HERO ============================ -->
	<section class="sa-hero sa-hero--dark" id="top" aria-label="Einführung">
		<div class="sa-hero__canvas-wrap" aria-hidden="true">
			<canvas class="sa-hero__canvas" id="sa-hero-canvas"></canvas>
		</div>
		<span class="sa-hero__glow sa-hero__glow--a" aria-hidden="true"></span>
		<span class="sa-hero__glow sa-hero__glow--b" aria-hidden="true"></span>

		<div class="sa-hero__inner sa-shell">
			<div class="sa-hero__content">
				<div class="sa-hero__eyebrow-row">
					<span class="sa-hero__rule" aria-hidden="true"></span>
					<span class="sa-hero__eyebrow">Digital Artist &middot; Apps &amp; Web</span>
				</div>

				<p class="sa-hero__claim">DESIGN. <span>CODE.</span> CREATE.</p>

				<h1 class="sa-hero__title">
					<span class="sa-rw"><span>Ich bin Michael.</span></span><br />
					<span class="sa-rw"><span>Ich gestalte und baue</span></span><br />
					<span class="sa-rw"><span>Apps, Websites, Experimente.</span></span>
				</h1>

				<div class="sa-hero__foot">
					<p class="sa-hero__lead">
						Das hier ist meine Werkstatt: alles, woran ich arbeite, auf einer Seite –
						fertig, halb fertig und gerade erst angefangen.
					</p>
				</div>
			</div>
		</div>
	</section>

	<!-- ============================ INDEX ============================ -->
	<section class="sa-section sa-section--tint" id="work" aria-labelledby="sa-work-title">
		<div class="sa-shell">
			<h2 class="sa-idx-title sa-reveal" id="sa-work-title">Index</h2>
			<?php sa_child_index( $sa_index ); ?>
		</div>
	</section>

	<!-- ============================ GERADE ============================ -->
	<section class="sa-section" id="now" aria-labelledby="sa-now-title">
		<div class="sa-shell">
			<h2 class="sa-idx-title sa-reveal" id="sa-now-title">Gerade</h2>
			<?php sa_child_now(); ?>
		</div>
	</section>

	<!-- ============================ ÜBER MICH ============================ -->
	<section class="sa-section sa-section--tint" id="about" aria-labelledby="sa-about-title">
		<div class="sa-shell">
			<div class="sa-about2">
				<div class="sa-about2__mark sa-reveal" aria-hidden="true">
					<span class="sa-about2__logo">A<span>/</span></span>
					<span class="sa-about2__name">Studio Avelin</span>
				</div>
				<div class="sa-about2__body sa-reveal d1">
					<span class="sa-sec-kicker">Über mich</span>
					<h2 class="sa-about2__h" id="sa-about-title">
						Ich baue mir die Werkzeuge, die mir fehlen –
						und gestalte sie gleich mit.
					</h2>
					<p class="sa-about2__p">
						Notizen, Reisen, Training, Bücher: Was ich baue, kommt aus meinem Alltag.
						Gestaltung und Code entstehen dabei gleichzeitig, nicht nacheinander.
					</p>
					<a class="sa-textlink" href="<?php echo esc_url( $sa_home . 'about-me/' ); ?>">Mehr über mich <span aria-hidden="true">&rarr;</span></a>
				</div>
			</div>
		</div>
	</section>

</main>

<?php get_template_part( 'parts/sa-footer' ); ?>

<?php wp_footer(); ?>
</body>
</html>
