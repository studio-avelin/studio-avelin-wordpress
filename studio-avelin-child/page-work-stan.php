<?php
/**
 * Template Name: Studio Avelin – Projekt: STAN
 * Projektnotiz: /work/stan/
 *
 * Stack belegt an der Live-App (stan.studio-avelin.com, Stand 2026-12-01):
 * React-Bundle, eigene /api/-Endpunkte, Server „Caddy“ – kein Supabase, kein Vercel.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sa_project = array(
	'title'        => 'STAN',
	'subtitle'     => 'Studio Avelin Notes',
	'summary'      => 'Eine ruhige Notiz- und Denk-App, die Ideen, Notizen und Tags an einem Ort zusammenhält.',
	'status'       => 'Live-MVP',
	'role'         => 'Konzept, Design, Frontend',
	'stack'        => 'React, eigene API, selbst gehostet',
	'state'        => 'Live-MVP unter eigener Subdomain',
	'link'         => 'https://stan.studio-avelin.com/',
	'link_display' => 'stan.studio-avelin.com',
	'link_label'   => 'STAN öffnen',
	'sections'     => array(
		array(
			'heading' => 'Worum es geht',
			'text'    => array( 'STAN ist ein kleines Werkzeug für Notizen und Ideen. Es hält Texte und Tags an einem Ort zusammen, statt sie auf mehrere Apps zu verteilen.' ),
		),
		array(
			'heading' => 'Was ich gestaltet habe',
			'text'    => array( 'Die Oberfläche ist auf einen einfachen Ablauf ausgelegt: Gedanken schnell festhalten und später ordnen.' ),
		),
		array(
			'heading' => 'Was ich gebaut habe',
			'text'    => array( 'Ein React-Frontend mit eigener API, selbst gehostet unter stan.studio-avelin.com.' ),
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
