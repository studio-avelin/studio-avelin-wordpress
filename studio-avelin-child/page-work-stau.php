<?php
/**
 * Template Name: Studio Avelin – Projekt: Travel Planner
 * Projektnotiz: /work/stau/
 *
 * Belege an der Live-App (stau.studio-avelin.com): React mit Leaflet/OpenStreetMap,
 * Wetter über Open-Meteo, eigene /api/-Endpunkte, Server „Caddy“, Demo-Modus,
 * „Einladen“ für Familienreisen. Screenshots aus der Live-Demo, nur Beispieldaten.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sa_img = get_stylesheet_directory_uri() . '/assets/img/work/stau/';

$sa_project = array(
	'title'        => 'Travel Planner',
	'subtitle'     => '',
	'summary'      => 'Mein Travel Planner: Reisen individuell planen und mit der Familie teilen – von der Idee bis zur Erinnerung.',
	'status'       => 'Demo',
	'role'         => 'Konzept, Design, Frontend',
	'stack'        => 'React, Leaflet mit OpenStreetMap, Open-Meteo, eigene API, selbst gehostet',
	'state'        => 'In Arbeit, noch nicht fertig. Demo mit Beispielreisen online.',
	'link'         => 'https://stau.studio-avelin.com/',
	'link_display' => 'stau.studio-avelin.com',
	'link_label'   => 'Demo ansehen',
	'link_term'    => 'Demo',
	'sections'     => array(
		array(
			'heading' => 'Worum es geht',
			'text'    => array(
				'Ein Reiseplaner nach meinen Vorstellungen: individuell und mit der Familie teilbar. Alles zu einer Reise liegt an einem Ort – Tagesplan, Aufgaben, Packliste, Budget, Links, Journal und Galerie. Nach der Reise bleibt die Erinnerung.',
				'Der Travel Planner ist noch nicht fertig. Die Demo zeigt den aktuellen Stand mit Beispielreisen.',
			),
		),
		array(
			'heading' => 'Was ich gestaltet habe',
			'text'    => array( 'Eine helle, ruhige Oberfläche mit Serifen-Überschriften und einer kleinen Illustration für jede Reise. Das Dashboard beantwortet zuerst die wichtigste Frage: Wann geht es los, und was ist noch offen?' ),
		),
		array(
			'heading' => 'Was ich gebaut habe',
			'text'    => array( 'Ein React-Frontend mit eigener API, selbst gehostet unter stau.studio-avelin.com. Karten zeichnet Leaflet mit OpenStreetMap, das Wetter kommt von Open-Meteo. Über „Einladen“ kommt die Familie mit in die Reise.' ),
		),
		array(
			'heading' => 'Eine Entscheidung und warum',
			'text'    => array(), // Offen: kommt nach Michaels Antwort.
		),
	),
	'hero'     => $sa_img . 'dashboard.jpg',
	'hero_alt' => 'Travel Planner: Dashboard mit der nächsten Reise nach Kyoto (Demo-Daten)',
	'gallery'  => array(
		array( 'src' => $sa_img . 'trips.jpg', 'alt' => 'Travel Planner: Übersicht aller Reisen', 'caption' => 'Alle Reisen: was kommt und was schon war.' ),
		array( 'src' => $sa_img . 'trip.jpg', 'alt' => 'Travel Planner: eine Reise mit Unterkunft, Transport und Wetter', 'caption' => 'Eine Reise mit Unterkunft, Transport und Wetter.' ),
		array( 'src' => $sa_img . 'memories.jpg', 'alt' => 'Travel Planner: Erinnerungsalbum vergangener Reisen', 'caption' => 'Erinnerungen: vergangene Reisen als Album.' ),
	),
);

set_query_var( 'sa_project', $sa_project );
get_template_part( 'parts/sa-project-note' );
