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

/** Featured work; the full list lives on /work/. */
$sa_featured = array();
foreach ( sa_child_projects() as $sa_group ) {
	foreach ( $sa_group as $sa_item ) {
		if ( ! empty( $sa_item['home'] ) ) {
			$sa_featured[] = $sa_item;
		}
	}
}

$sa_journal = sa_child_journal_entries( 3 );
$sa_show_journal = sa_child_show_journal_teaser( $sa_journal );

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
		<a class="sa-hero__exp" href="<?php echo esc_url( $sa_home . 'experiments/' ); ?>" data-sa-hero-exp hidden>
			<span class="sa-hero__exp-k">Im Hintergrund</span>
			<span class="sa-hero__exp-t" data-sa-hero-exp-title>Experiment</span>
			<span aria-hidden="true">&rarr;</span>
		</a>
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
					<span class="sa-rw"><span>Ich gestalte und baue.</span></span><br />
					<span class="sa-rw"><span>Apps und Web.</span></span><br />
					<span class="sa-rw"><span>Aus Neugier, mit Sorgfalt.</span></span>
				</h1>

				<div class="sa-hero__foot">
					<p class="sa-hero__lead">
						Ich bin Michael. Ich entwerfe Oberflächen und setze sie selbst in Code um – kleine
						Apps für meinen Alltag und Websites für Menschen, die mir nahestehen. Hier zeige ich eine Auswahl.
					</p>
					<div class="sa-hero__actions">
						<a class="sa-btn sa-btn--lime" href="#work">
							<span>Arbeiten ansehen</span>
							<span class="sa-btn__arrow" aria-hidden="true">&rarr;</span>
						</a>
						<a class="sa-btn sa-btn--outline" href="<?php echo esc_url( $sa_home . 'about-me/' ); ?>">
							<span>Über mich</span>
							<span class="sa-btn__arrow" aria-hidden="true">&rarr;</span>
						</a>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- ============================ ARBEITEN ============================ -->
	<section class="sa-section sa-section--tint" id="work" aria-labelledby="sa-work-title">
		<div class="sa-shell">
			<span class="sa-sec-kicker sa-reveal">Arbeiten</span>
			<h2 class="sa-sec-title sa-reveal" id="sa-work-title">Ausgewählte Arbeiten</h2>
			<p class="sa-sec-intro sa-reveal">
				Apps und Web-Projekte, bei denen Gestaltung und Umsetzung von mir kommen.
			</p>

			<div class="sa-feat">
				<?php foreach ( $sa_featured as $project ) : ?>
					<?php sa_child_project_block( $project, 'Ansehen' ); ?>
				<?php endforeach; ?>
			</div>

			<div class="sa-sec-foot sa-reveal">
				<a class="sa-textlink" href="<?php echo esc_url( $sa_home . 'work/' ); ?>">Alle Arbeiten <span aria-hidden="true">&rarr;</span></a>
			</div>
		</div>
	</section>

	<!-- ============================ ÜBER MICH ============================ -->
	<section class="sa-section" id="about" aria-labelledby="sa-about-title">
		<div class="sa-shell">
			<div class="sa-about2">
				<div class="sa-about2__mark sa-reveal" aria-hidden="true">
					<span class="sa-about2__logo">A<span>/</span></span>
					<span class="sa-about2__name">Studio Avelin</span>
				</div>
				<div class="sa-about2__body sa-reveal d1">
					<span class="sa-sec-kicker">Über mich</span>
					<h2 class="sa-about2__h" id="sa-about-title">
						Ich bin Michael, Digital Artist. Ich baue mir die Werkzeuge, die mir
						fehlen – und gestalte sie gleich mit.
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

	<!-- ============================ JOURNAL ============================ -->
	<?php if ( $sa_show_journal ) : ?>
	<section class="sa-section sa-section--tint" id="journal" aria-labelledby="sa-journal-title">
		<div class="sa-shell">
			<span class="sa-sec-kicker sa-reveal">Journal</span>
			<h2 class="sa-sec-title sa-reveal" id="sa-journal-title">Notizen und Texte</h2>
			<p class="sa-sec-intro sa-reveal">
				Was ich baue, lese und unterwegs erlebe – im Journal auf michaelfiebus.de.
			</p>

			<?php if ( $sa_journal ) : ?>
				<div class="sa-feat">
					<?php foreach ( $sa_journal as $sa_entry ) : ?>
						<?php
						sa_child_project_block(
							array(
								'name'   => $sa_entry['title'],
								'full'   => $sa_entry['date'],
								'meta'   => 'Journal',
								'status' => '',
								'text'   => $sa_entry['excerpt'],
								'url'    => $sa_entry['url'],
								'image'  => '',
								'tint'   => 'cool',
								'blank'  => true,
							),
							'Lesen'
						);
						?>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<div class="sa-sec-foot sa-reveal">
				<a class="sa-textlink" href="<?php echo esc_url( sa_child_journal_url() ); ?>" target="_blank" rel="noopener">Zum Journal <span aria-hidden="true">&rarr;</span></a>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<!-- ============================ WEITER ============================ -->
	<?php get_template_part( 'parts/sa-ctaband', null, array( 'title' => 'Mehr sehen?', 'text' => 'Alle Arbeiten an einem Ort – oder ein paar Sätze dazu, wer dahintersteht.', 'journal' => false ) ); ?>

</main>

<?php get_template_part( 'parts/sa-footer' ); ?>

<?php wp_footer(); ?>
</body>
</html>
