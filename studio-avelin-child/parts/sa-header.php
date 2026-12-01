<?php
/**
 * Studio Avelin global header component.
 *
 * Full-width minimal header with the A/ monogram, the "Studio Avelin" wordmark
 * with a lime accent dot, a baseline navigation with a sliding lime indicator,
 * a "Journal" link to michaelfiebus.de in the pill slot and a mobile menu toggle.
 *
 * @package studio-avelin-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sa_home_url = trailingslashit( home_url( '/' ) );
$request_uri = trim( parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH ), '/' );

// Determine the active page dynamically.
$is_work  = ( 'work' === $request_uri || 0 === strpos( $request_uri, 'work/' ) );
$is_about = ( 'about-me' === $request_uri || 'about' === $request_uri );
$is_exp   = ( 'experiments' === $request_uri || 0 === strpos( $request_uri, 'experiments/' ) );
?>

<header class="sa-front-header" id="sa-header">
	<div class="sa-front-header__inner">

		<!-- BRAND: A/ monogram + wordmark; the wordmark collapses on scroll,
		     the slash tilts, leaving the A/ mark. -->
		<a class="sa-brand" href="<?php echo esc_url( $sa_home_url ); ?>" aria-label="Startseite von Studio Avelin">
			<span class="sa-brand__mono" aria-hidden="true"><span class="sa-brand__a">A</span><span class="sa-brand__slash">/</span></span>
			<span class="sa-brand__word">Studio Avelin</span>
		</a>

		<!-- DESKTOP NAVIGATION WITH BASELINE & SLIDING INDICATOR -->
		<nav class="sa-front-nav" aria-label="Hauptnavigation" data-sa-nav>
			<ul class="sa-front-nav__list">
				<li class="sa-front-nav__item">
					<a class="sa-front-nav__link<?php echo $is_work ? ' is-active' : ''; ?>" href="<?php echo esc_url( $sa_home_url . 'work/' ); ?>">Arbeiten</a>
				</li>
				<li class="sa-front-nav__item">
					<a class="sa-front-nav__link<?php echo $is_exp ? ' is-active' : ''; ?>" href="<?php echo esc_url( $sa_home_url . 'experiments/' ); ?>">Experimente</a>
				</li>
				<li class="sa-front-nav__item">
					<a class="sa-front-nav__link<?php echo $is_about ? ' is-active' : ''; ?>" href="<?php echo esc_url( $sa_home_url . 'about-me/' ); ?>">Über mich</a>
				</li>
			</ul>

			<!-- BASELINE & SLIDING LIME SEGMENT -->
			<div class="sa-nav-baseline" aria-hidden="true">
				<span class="sa-nav-baseline__indicator"></span>
			</div>
		</nav>

		<a class="sa-nav-cta" href="<?php echo esc_url( sa_child_journal_url() ); ?>" target="_blank" rel="noopener">
			Journal <span class="sa-btn__arrow" aria-hidden="true">&nearr;</span>
		</a>

		<!-- MOBILE MENU TOGGLE BUTTON -->
		<button class="sa-nav-toggle" type="button" aria-expanded="false" aria-controls="sa-mobile-menu" aria-label="Menü umschalten" data-sa-nav-toggle>
			<span class="sa-nav-toggle__label">Menü</span>
		</button>

	</div>

	<!-- MOBILE DROPDOWN MENU -->
	<div class="sa-mobile-menu" id="sa-mobile-menu" aria-label="Mobile Navigation" data-sa-mobile-menu>
		<ul class="sa-mobile-menu__list">
			<li>
				<a class="sa-mobile-menu__link<?php echo $is_work ? ' is-active' : ''; ?>" href="<?php echo esc_url( $sa_home_url . 'work/' ); ?>">Arbeiten</a>
			</li>
			<li>
				<a class="sa-mobile-menu__link<?php echo $is_exp ? ' is-active' : ''; ?>" href="<?php echo esc_url( $sa_home_url . 'experiments/' ); ?>">Experimente</a>
			</li>
			<li>
				<a class="sa-mobile-menu__link<?php echo $is_about ? ' is-active' : ''; ?>" href="<?php echo esc_url( $sa_home_url . 'about-me/' ); ?>">Über mich</a>
			</li>
			<li>
				<a class="sa-mobile-menu__link" href="<?php echo esc_url( sa_child_journal_url() ); ?>" target="_blank" rel="noopener">Journal</a>
			</li>
		</ul>
	</div>
</header>
