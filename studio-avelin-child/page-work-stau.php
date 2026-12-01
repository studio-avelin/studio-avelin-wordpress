<?php
/**
 * Template Name: Studio Avelin – Projekt: StAU
 * Projektnotiz: /work/stau/
 *
 * Stack belegt an der Live-App (stau.studio-avelin.com, Stand 2026-12-01):
 * React-Bundle mit Leaflet, Wetter über Open-Meteo, eigene /api/-Endpunkte,
 * Server „Caddy“ – kein Supabase, kein Vercel. App-Titel: „StAU – Studio Avelin Urlaubsplaner“.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sa_project = array(
	'title'        => 'StAU',
	'subtitle'     => 'Studio Avelin Urlaubsplaner',
	'summary'      => 'Eine ruhige App für Reiseplanung und Reisetagebuch – Ideen, Routen und Erinnerungen an einem Ort.',
	'status'       => 'Live',
	'role'         => 'Konzept, Design, Frontend',
	'stack'        => 'React, Leaflet, eigene API, selbst gehostet',
	'state'        => 'Live unter eigener Subdomain',
	'link'         => 'https://stau.studio-avelin.com/',
	'link_display' => 'stau.studio-avelin.com',
	'link_label'   => 'StAU öffnen',
	'sections'     => array(
		array(
			'heading' => 'Worum es geht',
			'text'    => array( 'StAU sammelt Ideen vor der Reise, plant Routen und hält danach fest, was gut war: Ziele, Strecken und Notizen an einem Ort.' ),
		),
		array(
			'heading' => 'Was ich gestaltet habe',
			'text'    => array(), // Offen: kommt nach Michaels Antwort.
		),
		array(
			'heading' => 'Was ich gebaut habe',
			'text'    => array( 'Ein React-Frontend mit eigener API, selbst gehostet unter stau.studio-avelin.com. Die Karten zeichnet Leaflet, die Wetterdaten kommen von Open-Meteo.' ),
		),
		array(
			'heading' => 'Eine Entscheidung und warum',
			'text'    => array(), // Offen: kommt nach Michaels Antwort.
		),
	),
	'hero'    => '',
	'gallery' => array(), // 3–4 Screenshots mit Demo-Daten, je array( 'src', 'alt', 'caption' ).
);

set_query_var( 'sa_project', $sa_project );
get_template_part( 'parts/sa-project-note' );
