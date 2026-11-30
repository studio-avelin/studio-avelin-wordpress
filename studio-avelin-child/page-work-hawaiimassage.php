<?php
/**
 * Template Name: Studio Avelin – Projekt: Hawaiimassage zu Hause
 * Projektnotiz: /work/hawaiimassage/
 *
 * Die Website selbst ist seit Oktober 2026 live unter https://hawaiimassage-zu-hause.de/.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sa_project = array(
	'title'        => 'Hawaiimassage zu Hause',
	'subtitle'     => 'Mobile Wellnessmassage · Kelkheim',
	'summary'      => 'Eine ruhige, warme Website für mobile Wellnessmassagen zu Hause – Lomi Lomi, Schwangerschafts-, Hot-Stone-, Aromaöl- und Babymassage.',
	'status'       => 'Live',
	'role'         => 'Design, Entwicklung, Textunterstützung',
	'stack'        => 'Statische Seite, Cormorant Garamond & DM Sans',
	'state'        => 'Live seit Oktober 2026 unter eigener Domain',
	'link'         => 'https://hawaiimassage-zu-hause.de/',
	'link_display' => 'hawaiimassage-zu-hause.de',
	'link_label'   => 'Website öffnen',
	'description'  => array(
		'Worum es geht: Wellnessmassagen, für die die Masseurin zu den Menschen nach Hause kommt. Die Website sollte genauso entspannt wirken wie die Behandlung selbst.',
		'Was ich gestaltet habe: eine klare Übersicht der Massagen, viel Raum für Bild und Text, warme Typografie mit Cormorant Garamond und DM Sans und eine ruhige Farbwelt. Die Seite führt von der ersten Neugier bis zum Termin, ohne zu drängen.',
		'Was ich gebaut habe: eine statische Website ohne WordPress, mit eigener visueller Identität und unabhängig vom Design dieser Seite. Seit Oktober 2026 ist sie unter hawaiimassage-zu-hause.de live.',
	),
	'hero'    => get_stylesheet_directory_uri() . '/assets/img/work/hawaiimassage/screen.jpg',
	'gallery' => array(),
);

set_query_var( 'sa_project', $sa_project );
get_template_part( 'parts/sa-project-note' );
