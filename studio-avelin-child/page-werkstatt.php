<?php
/**
 * Studio Avelin — Werkstatt.
 *
 * Was auf dem eigenen Server bei IONOS läuft: Live-Status der Apps (serverseitig
 * geprüft, 5 Minuten zwischengespeichert), der Aufbau als Grafik und was noch
 * auf dem Schreibtisch liegt. Die Daten stehen in sa_child_werkstatt_apps()
 * in functions.php; „changed“ dort von Hand nachziehen (Datum des letzten
 * Commits im jeweiligen Repo).
 *
 * @package studio-avelin-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sa_apps = sa_child_werkstatt_apps();

/** Format an ISO date as "22. Oktober 2026". */
$sa_date = function ( $iso ) {
	return $iso ? date_i18n( 'j. F Y', strtotime( $iso . ' 12:00:00' ) ) : '';
};
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<?php wp_head(); ?>
</head>

<body <?php body_class( array( 'home', 'sa-front', 'sa-page', 'sa-page--work', 'sa-page--werkstatt' ) ); ?>>
<?php wp_body_open(); ?>

<a class="sa-skip" href="#sa-main">Zum Inhalt springen</a>

<?php get_template_part( 'parts/sa-header' ); ?>

<main class="sa-main" id="sa-main">
	<div class="sa-shell">

		<section class="sa-workpage-hero sa-reveal">
			<span class="sa-sec-kicker">Werkstatt</span>
			<h1 class="sa-workpage-hero__h">
				<?php echo wp_kses_post( 'Was auf meinem <span class="sa-lime-text">Server</span> läuft.' ); ?>
			</h1>
			<p class="sa-workpage-hero__p">
				Meine Apps laufen nicht bei fremden Cloud-Diensten, sondern auf meinem eigenen Server bei IONOS.
				Hier sieht man, was gerade online ist, wie es zusammenhängt und was noch auf dem Schreibtisch liegt.
			</p>
		</section>

		<section class="sa-section" aria-labelledby="sa-ws-live-title">
			<span class="sa-sec-kicker sa-reveal">Live</span>
			<h2 class="sa-sec-title sa-reveal" id="sa-ws-live-title">Auf dem Server.</h2>
			<div class="sa-ws-grid">
				<?php foreach ( $sa_apps['server'] as $sa_app ) : ?>
					<?php $sa_status = sa_child_app_status( $sa_app['url'] ); ?>
					<article class="sa-ws-card sa-reveal">
						<div class="sa-ws-card__top">
							<span class="sa-ws-status<?php echo $sa_status['up'] ? ' is-up' : ''; ?>">
								<span class="sa-ws-status__dot" aria-hidden="true"></span>
								<?php echo $sa_status['up'] ? 'Online' : 'Gerade nicht erreichbar'; ?>
							</span>
							<?php if ( $sa_status['up'] ) : ?>
								<span class="sa-ws-ms" title="Antwortzeit beim letzten Check"><?php echo esc_html( $sa_status['ms'] ); ?> ms</span>
							<?php endif; ?>
						</div>
						<h3 class="sa-ws-card__name"><?php echo esc_html( $sa_app['name'] ); ?></h3>
						<p class="sa-ws-card__what"><?php echo esc_html( $sa_app['what'] ); ?></p>
						<ul class="sa-ws-chips" aria-label="Stack">
							<?php foreach ( $sa_app['stack'] as $sa_chip ) : ?>
								<li><?php echo esc_html( $sa_chip ); ?></li>
							<?php endforeach; ?>
						</ul>
						<dl class="sa-ws-meta">
							<?php if ( $sa_app['changed'] ) : ?>
								<div><dt>Letzte Änderung</dt><dd><?php echo esc_html( $sa_date( $sa_app['changed'] ) ); ?></dd></div>
							<?php endif; ?>
							<div><dt>Geprüft</dt><dd><?php echo esc_html( wp_date( 'H:i', $sa_status['checked'] ) ); ?> Uhr</dd></div>
						</dl>
						<div class="sa-ws-card__links">
							<a class="sa-textlink" href="<?php echo esc_url( $sa_app['url'] ); ?>" target="_blank" rel="noopener noreferrer">Demo ansehen <span aria-hidden="true">&nearr;</span></a>
							<a class="sa-textlink" href="<?php echo esc_url( $sa_app['page'] ); ?>">Projektseite <span aria-hidden="true">&rarr;</span></a>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</section>

		<section class="sa-section" aria-labelledby="sa-ws-arch-title">
			<span class="sa-sec-kicker sa-reveal">Aufbau</span>
			<h2 class="sa-sec-title sa-reveal" id="sa-ws-arch-title">Ein Server, mehrere Apps.</h2>
			<p class="sa-sec-intro sa-reveal">
				Caddy nimmt alle Anfragen entgegen und verteilt sie. Jede App läuft für sich, die Dienste
				hängen in Docker an einem gemeinsamen Netz.
			</p>
			<figure class="sa-ws-diagram sa-reveal">
				<svg viewBox="0 0 960 420" role="img" aria-labelledby="sa-ws-svg-t sa-ws-svg-d">
					<title id="sa-ws-svg-t">Aufbau des Servers</title>
					<desc id="sa-ws-svg-d">Der Browser spricht über HTTPS mit Caddy auf dem eigenen Server bei IONOS. Caddy leitet zu STAN (Web-Oberfläche und API mit PostgreSQL) und zum Travel Planner (Web-Oberfläche und API) weiter. Die Dienste laufen in Docker im Netz avelin-backend.</desc>
					<defs>
						<marker id="sa-ws-arrow" viewBox="0 0 10 10" refX="9" refY="5" markerWidth="7" markerHeight="7" orient="auto-start-reverse">
							<path d="M0 0 L10 5 L0 10 z" fill="#C7F000" />
						</marker>
					</defs>
					<g font-family="Poppins, sans-serif" font-size="15" fill="#EDEDED">
						<!-- Browser -->
						<rect x="20" y="175" width="150" height="70" rx="14" fill="none" stroke="rgba(237,237,237,0.35)" />
						<text x="95" y="207" text-anchor="middle">Browser</text>
						<text x="95" y="228" text-anchor="middle" font-size="12" fill="#A3A6AB">du</text>

						<!-- Server frame -->
						<rect x="230" y="20" width="710" height="380" rx="22" fill="rgba(237,237,237,0.03)" stroke="rgba(237,237,237,0.18)" stroke-dasharray="5 6" />
						<text x="254" y="52" font-size="12" letter-spacing="1.5" fill="#C9CBCF">EIGENER SERVER BEI IONOS</text>
						<text x="916" y="52" font-size="12" text-anchor="end" fill="#A3A6AB">Docker-Netz avelin-backend</text>

						<!-- Caddy -->
						<rect x="260" y="175" width="150" height="70" rx="14" fill="#333333" stroke="#C7F000" />
						<text x="335" y="207" text-anchor="middle">Caddy</text>
						<text x="335" y="228" text-anchor="middle" font-size="12" fill="#A3A6AB">HTTPS, Routing</text>

						<!-- STAN -->
						<rect x="480" y="80" width="190" height="64" rx="14" fill="#333333" stroke="rgba(237,237,237,0.25)" />
						<text x="575" y="108" text-anchor="middle">STAN Web</text>
						<text x="575" y="128" text-anchor="middle" font-size="12" fill="#A3A6AB">React</text>
						<rect x="480" y="160" width="190" height="64" rx="14" fill="#333333" stroke="rgba(237,237,237,0.25)" />
						<text x="575" y="188" text-anchor="middle">STAN API</text>
						<text x="575" y="208" text-anchor="middle" font-size="12" fill="#A3A6AB">Fastify, Better Auth</text>
						<rect x="730" y="160" width="180" height="64" rx="14" fill="#333333" stroke="rgba(237,237,237,0.25)" />
						<text x="820" y="188" text-anchor="middle">PostgreSQL</text>
						<text x="820" y="208" text-anchor="middle" font-size="12" fill="#A3A6AB">Daten von STAN</text>

						<!-- Travel Planner -->
						<rect x="480" y="280" width="190" height="64" rx="14" fill="#333333" stroke="rgba(237,237,237,0.25)" />
						<text x="575" y="308" text-anchor="middle">Travel Planner</text>
						<text x="575" y="328" text-anchor="middle" font-size="12" fill="#A3A6AB">Web und API</text>

						<!-- Connections -->
						<g stroke="#C7F000" stroke-width="1.6" fill="none" marker-end="url(#sa-ws-arrow)">
							<path d="M170 210 H254" />
							<path d="M410 200 C445 200 445 112 474 112" />
							<path d="M410 210 C445 210 445 192 474 192" />
							<path d="M410 220 C445 220 445 312 474 312" />
							<path d="M670 192 H724" />
						</g>
					</g>
				</svg>
				<figcaption>Vereinfacht. Die Web-Oberflächen sind statische Dateien, die APIs laufen als Container.</figcaption>
			</figure>
		</section>

		<section class="sa-section" aria-labelledby="sa-ws-desk-title">
			<span class="sa-sec-kicker sa-reveal">Auf dem Schreibtisch</span>
			<h2 class="sa-sec-title sa-reveal" id="sa-ws-desk-title">Was sonst noch dazugehört.</h2>
			<ul class="sa-ws-desk sa-reveal">
				<?php foreach ( $sa_apps['desk'] as $sa_app ) : ?>
					<li>
						<span class="sa-ws-desk__name"><?php echo esc_html( $sa_app['name'] ); ?></span>
						<span class="sa-ws-desk__what"><?php echo esc_html( $sa_app['what'] ); ?></span>
						<span class="sa-ws-desk__where"><?php echo esc_html( $sa_app['where'] ); ?></span>
						<span class="sa-ws-desk__date"><?php echo esc_html( $sa_date( $sa_app['changed'] ) ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>

	</div>

	<?php get_template_part( 'parts/sa-ctaband', null, array( 'title' => 'Mehr sehen?', 'text' => 'Die Apps im Detail, mit Screenshots und dem, was ich dabei entschieden habe.' ) ); ?>
</main>

<?php get_template_part( 'parts/sa-footer' ); ?>

<?php wp_footer(); ?>
</body>
</html>
