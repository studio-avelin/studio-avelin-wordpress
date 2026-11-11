<?php
/**
 * Template Name: Studio Avelin – Projekt: Bäckerei Curfs
 * Projektnotiz: /work/baeckerei-curfs/
 *
 * In Arbeit. Vorschau: /currfs/ (Build mit basepath /currfs). Live-Link + Bilder ergänzen, sobald die Seite live ist.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sa_project = array(
	'title'        => 'Bäckerei Curfs',
	'subtitle'     => 'Handwerksbäckerei',
	'summary'      => 'Ein stilvoller digitaler Auftritt für eine kleine, handwerkliche Bäckerei.',
	'status'       => 'In Arbeit',
	'role'         => 'Design, Entwicklung',
	'stack'        => 'Statische Seite',
	'state'        => 'In Arbeit, noch nicht veröffentlicht',
	'link'         => 'https://studio-avelin.com/currfs/',
	'link_display' => 'studio-avelin.com/currfs',
	'link_label'   => 'Vorschau ansehen',
	'link_term'    => 'Vorschau',
	'description'  => array(
		'Ausgangslage: Eine kleine Bäckerei mit klarem handwerklichem Anspruch wollte einen Auftritt, der die Qualität der Produkte auch digital spürbar macht.',
		'Ansatz: Eine reduzierte, ästhetikgetriebene Gestaltung, die Bild und Text Raum gibt und die wichtigsten Informationen – Angebot, Öffnungszeiten, Standort – ohne Umwege zeigt.',
		'Ziel: Eine Website, die zur Marke passt und einfach zu pflegen bleibt.',
	),
	'hero'    => get_stylesheet_directory_uri() . '/assets/img/work/baeckerei-curfs/screen.jpg',
	'gallery' => array(),
);

set_query_var( 'sa_project', $sa_project );
get_template_part( 'parts/sa-project-note' );
