<?php
/**
 * Shared closing band for every page.
 * Args: title, text, id (optional anchor), journal (bool, default true: adds
 * the "Zum Journal" link). The lime button and the arrow links
 * point to the main pages the visitor is not on. No contact or enquiry step:
 * the site is a non-commercial showcase.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$sa_home  = trailingslashit( home_url( '/' ) );
$sa_title = isset( $args['title'] ) ? $args['title'] : 'Mehr sehen?';
$sa_text  = isset( $args['text'] ) ? $args['text'] : 'Alle Arbeiten an einem Ort – oder ein paar Sätze dazu, wer dahintersteht.';
$sa_id    = isset( $args['id'] ) ? $args['id'] : '';
$sa_path  = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
$sa_path  = 'about' === $sa_path ? 'about-me' : $sa_path;
$sa_links = array(
	'work'     => 'Arbeiten ansehen',
	'about-me' => 'Mehr über mich',
);
$sa_links = array_filter(
	$sa_links,
	function ( $slug ) use ( $sa_path ) {
		return $slug !== $sa_path;
	},
	ARRAY_FILTER_USE_KEY
);
$sa_button_slug  = (string) array_key_first( $sa_links );
$sa_button_label = $sa_links[ $sa_button_slug ];
unset( $sa_links[ $sa_button_slug ] );
$sa_urls = array();
foreach ( $sa_links as $slug => $label ) {
	$sa_urls[ $sa_home . $slug . '/' ] = $label;
}
if ( ! isset( $args['journal'] ) || $args['journal'] ) {
	$sa_urls[ sa_child_journal_url() ] = 'Zum Journal';
}
?>
<section class="sa-section sa-section--dark sa-ctaband sa-reveal"<?php echo $sa_id ? ' id="' . esc_attr( $sa_id ) . '"' : ''; ?>>
	<div class="sa-shell">
		<span class="sa-sec-kicker">Weiter</span>
		<h2 class="sa-ctaband__h"><?php echo esc_html( $sa_title ); ?></h2>
		<p class="sa-ctaband__p"><?php echo esc_html( $sa_text ); ?></p>
		<a class="sa-btn sa-btn--lime" href="<?php echo esc_url( $sa_home . $sa_button_slug . '/' ); ?>">
			<?php echo esc_html( $sa_button_label ); ?> <span class="sa-btn__arrow" aria-hidden="true">&rarr;</span>
		</a>
		<div class="sa-ctaband__links">
			<?php foreach ( $sa_urls as $url => $label ) : ?>
				<a class="sa-textlink" href="<?php echo esc_url( $url ); ?>"<?php echo 0 === strpos( $url, sa_child_journal_url() ) ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo esc_html( $label ); ?> <span aria-hidden="true">&rarr;</span></a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
