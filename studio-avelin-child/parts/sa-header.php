<?php
/**
 * Studio Avelin global header component.
 *
 * Full-width minimal header with the A/ monogram, the "Studio Avelin" wordmark
 * with a lime accent dot, a baseline navigation with a sliding lime indicator,
 * and a mobile menu toggle. Journal (michaelfiebus.de) is a plain nav item.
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
$is_shop  = ( 'werkstatt' === $request_uri );
// Experimente stehen im Index und im Footer, nicht in der Navigation.
$sa_nav = array(
	array( 'Arbeiten', $sa_home_url . 'work/', $is_work, false ),
	array( 'Werkstatt', $sa_home_url . 'werkstatt/', $is_shop, false ),
	array( 'Über mich', $sa_home_url . 'about-me/', $is_about, false ),
	array( 'Journal', sa_child_journal_url(), false, true ),
);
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
				<?php foreach ( $sa_nav as $sa_item ) : ?>
					<li class="sa-front-nav__item">
						<a class="sa-front-nav__link<?php echo $sa_item[2] ? ' is-active' : ''; ?>" href="<?php echo esc_url( $sa_item[1] ); ?>"<?php echo $sa_item[3] ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo esc_html( $sa_item[0] ); ?><?php echo $sa_item[3] ? ' <span class="sa-front-nav__ext" aria-hidden="true">&nearr;</span>' : ''; ?></a>
					</li>
				<?php endforeach; ?>
			</ul>

			<!-- BASELINE & SLIDING LIME SEGMENT -->
			<div class="sa-nav-baseline" aria-hidden="true">
				<span class="sa-nav-baseline__indicator"></span>
			</div>
		</nav>

		<!-- MOBILE MENU TOGGLE BUTTON -->
		<button class="sa-nav-toggle" type="button" aria-expanded="false" aria-controls="sa-mobile-menu" aria-label="Menü umschalten" data-sa-nav-toggle>
			<span class="sa-nav-toggle__label">Menü</span>
		</button>

	</div>

	<!-- MOBILE DROPDOWN MENU -->
	<div class="sa-mobile-menu" id="sa-mobile-menu" aria-label="Mobile Navigation" data-sa-mobile-menu>
		<ul class="sa-mobile-menu__list">
			<?php foreach ( $sa_nav as $sa_item ) : ?>
				<li>
					<a class="sa-mobile-menu__link<?php echo $sa_item[2] ? ' is-active' : ''; ?>" href="<?php echo esc_url( $sa_item[1] ); ?>"<?php echo $sa_item[3] ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo esc_html( $sa_item[0] ); ?><?php echo $sa_item[3] ? ' <span aria-hidden="true">&nearr;</span>' : ''; ?></a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</header>
