<?php
/**
 * Template Name: Studio Avelin – Projekt: STAN
 * Projektnotiz: /work/stan/
 *
 * Belege: Repos studio-avelin/stan (React, TypeScript, Tailwind, Vite) und
 * studio-avelin/stan-api (Fastify, Better Auth, PostgreSQL, Docker, Demo-Modus mit
 * Gastkonten, 90 Minuten). Screenshots aus der Live-Demo, nur Beispieldaten.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sa_img = get_stylesheet_directory_uri() . '/assets/img/work/stan/';

$sa_project = array(
	'title'        => 'STAN',
	'subtitle'     => 'Studio Avelin Notes',
	'summary'      => 'Meine eigene Notiz-App, so wie ich sie haben will: Notizen, Bereiche, Tags und Suche an einem Ort.',
	'status'       => 'Demo',
	'role'         => 'Konzept, Design, Frontend und API',
	'stack'        => 'React, TypeScript, Tailwind · Fastify, Better Auth, PostgreSQL · Docker auf eigenem Server bei IONOS',
	'state'        => 'In Arbeit, noch nicht fertig. Demo mit Beispieldaten online.',
	'link'         => 'https://stan.studio-avelin.com/',
	'link_display' => 'stan.studio-avelin.com',
	'link_label'   => 'Demo ansehen',
	'link_term'    => 'Demo',
	'sections'     => array(
		array(
			'heading' => 'Worum es geht',
			'text'    => array(
				'Ich wollte eine Notiz-App, die so funktioniert, wie ich denke – nicht so, wie andere Apps es mir vorgeben. Also habe ich sie mir gebaut.',
				'STAN ist noch nicht fertig und ich nutze es noch nicht jeden Tag. Die Demo zeigt aber schon, wohin es geht.',
			),
		),
		array(
			'heading' => 'Was ich gestaltet habe',
			'text'    => array( 'Drei Spalten, ein Ablauf: links Bereiche und Tags, in der Mitte die Liste, rechts der Text. Dunkel als Standard, hell auf Knopfdruck, Lime als einziger Akzent. Favoriten, Archiv und Suche sind immer einen Klick entfernt.' ),
		),
		array(
			'heading' => 'Was ich gebaut habe',
			'text'    => array(
				'Ein React-Frontend mit TypeScript und Tailwind, dahinter eine eigene API mit Fastify, Better Auth und PostgreSQL – in Docker auf meinem eigenen Server bei IONOS.',
				'Für die Demo bekommt jeder Besuch ein eigenes Gastkonto mit Beispielnotizen. Nach 90 Minuten verschwindet es wieder von selbst.',
			),
		),
		array(
			'heading' => 'Eine Entscheidung und warum',
			'text'    => array(
				'Weg von Supabase und Vercel, hin zu meinem eigenen Server bei IONOS.',
				'Angefangen hat STAN auf fertigen Cloud-Diensten. Aber ich will mehrere Apps betreiben, nicht nur eine. Statt für jede App eigene Dienste zusammenzustecken, läuft jetzt alles an einem Ort: Frontend, API, Anmeldung und Datenbank auf meinem eigenen Server.',
			),
		),
	),
	'hero'     => $sa_img . 'overview.jpg',
	'hero_alt' => 'STAN: Notizliste im Bereich „Persönlich“ mit geöffneter Buchnotiz (Demo-Daten)',
	'gallery'  => array(
		array( 'src' => $sa_img . 'login.jpg', 'alt' => 'STAN: Anmeldeseite mit Demo-Zugang', 'caption' => 'Anmeldung – mit Demo-Zugang ohne Konto.' ),
		array( 'src' => $sa_img . 'note.jpg', 'alt' => 'STAN: geöffnete Notiz im dunklen Modus', 'caption' => 'Eine Notiz mit Tags, dunkler Modus.' ),
		array( 'src' => $sa_img . 'light.jpg', 'alt' => 'STAN: dieselbe Ansicht im hellen Modus', 'caption' => 'Dieselbe Ansicht im hellen Modus.' ),
	),
);

set_query_var( 'sa_project', $sa_project );
get_template_part( 'parts/sa-project-note' );
