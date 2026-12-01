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

$sa_img = get_stylesheet_directory_uri() . '/assets/img/work/hawaiimassage/';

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
	'sections'     => array(
		array(
			'heading' => 'Worum es geht',
			'text'    => array( 'Eine Website für eine Bekannte, die mit ihren Wellnessmassagen zu den Menschen nach Hause kommt. Die Seite sollte genauso entspannt wirken wie die Behandlung selbst.' ),
		),
		array(
			'heading' => 'Was ich gestaltet habe',
			'text'    => array( 'Eine klare Übersicht der Massagen, viel Raum für Bild und Text, warme Typografie mit Cormorant Garamond und DM Sans und eine ruhige Farbwelt. Die Seite lässt sich in Ruhe lesen und drängt zu nichts.' ),
		),
		array(
			'heading' => 'Was ich gebaut habe',
			'text'    => array( 'Eine statische Website ohne WordPress, mit eigener visueller Identität und unabhängig vom Design dieser Seite. Seit Oktober 2026 ist sie unter hawaiimassage-zu-hause.de live.' ),
		),
		array(
			'heading' => 'Eine Entscheidung und warum',
			'text'    => array(), // Offen: kommt nach Michaels Antwort.
		),
	),
	'hero'     => $sa_img . 'screen.jpg',
	'hero_alt' => 'Startseite von hawaiimassage-zu-hause.de',
	'gallery'  => array(
		array( 'src' => $sa_img . 'lomi.jpg', 'alt' => 'Hände mit Massageöl auf hellem Leinen', 'caption' => 'Aus der Bildwelt der Website: Lomi Lomi.' ),
		array( 'src' => $sa_img . 'aromaoel.jpg', 'alt' => 'Ölfläschchen, Lavendel und eine Schale Öl', 'caption' => 'Warme Töne, natürliche Materialien: Aromaöl.' ),
		array( 'src' => $sa_img . 'hotstone.jpg', 'alt' => 'Gestapelte Hot Stones mit Kerzen', 'caption' => 'Ruhig und nah: Hot Stone.' ),
	),
);

set_query_var( 'sa_project', $sa_project );
get_template_part( 'parts/sa-project-note' );
