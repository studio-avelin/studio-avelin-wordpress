<?php
/**
 * Shared closing band ("Projekt besprechen") for every page.
 * Args: title, text, id (optional anchor). The two arrow links point to the
 * main pages the visitor is not on.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$sa_home  = trailingslashit( home_url( '/' ) );
$sa_title = isset( $args['title'] ) ? $args['title'] : 'Klingt nach einer Zusammenarbeit?';
$sa_text  = isset( $args['text'] ) ? $args['text'] : 'Erzähl mir, woran du arbeitest und was die Website leisten soll. Eine grobe Skizze reicht.';
$sa_id    = isset( $args['id'] ) ? $args['id'] : '';
$sa_path  = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
$sa_links = array(
	'work'     => 'Projekte ansehen',
	'services' => 'Leistungen entdecken',
	'about-me' => 'Mehr über mich',
);
$sa_links = array_filter(
	$sa_links,
	function ( $slug ) use ( $sa_path ) {
		return $slug !== $sa_path;
	},
	ARRAY_FILTER_USE_KEY
);
$sa_links = array_slice( $sa_links, 0, 2, true );
?>
<section class="sa-section sa-section--dark sa-ctaband sa-reveal"<?php echo $sa_id ? ' id="' . esc_attr( $sa_id ) . '"' : ''; ?>>
	<div class="sa-shell">
		<span class="sa-sec-kicker">Projekt besprechen</span>
		<h2 class="sa-ctaband__h"><?php echo esc_html( $sa_title ); ?></h2>
		<p class="sa-ctaband__p"><?php echo esc_html( $sa_text ); ?></p>
		<a class="sa-btn sa-btn--lime" href="<?php echo esc_url( $sa_home . 'contact/' ); ?>">
			Projekt besprechen <span class="sa-btn__arrow" aria-hidden="true">&rarr;</span>
		</a>
		<div class="sa-ctaband__links">
			<?php foreach ( $sa_links as $slug => $label ) : ?>
				<a class="sa-textlink" href="<?php echo esc_url( $sa_home . $slug . '/' ); ?>"><?php echo esc_html( $label ); ?> <span aria-hidden="true">&rarr;</span></a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
