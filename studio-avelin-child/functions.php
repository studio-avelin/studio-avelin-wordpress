<?php
/**
 * Studio Avelin Child — theme setup and asset loading.
 *
 * German-only. The site was bilingual until 2026-09; the Polylang / language
 * switcher scaffolding was removed with the Ich-Marke rebuild.
 *
 * @package studio-avelin-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'SA_CHILD_VERSION' ) ) {
	define( 'SA_CHILD_VERSION', '2.1.3' );
}

/** Output the Studio Avelin browser icon set. */
function sa_child_favicon() {
	$base = get_stylesheet_directory_uri() . '/assets/img/favicons';
	echo '<link rel="icon" href="' . esc_url( $base . '/favicon.svg' ) . '" type="image/svg+xml">' . "\n";
	echo '<link rel="icon" type="image/png" sizes="32x32" href="' . esc_url( $base . '/favicon-32x32.png' ) . '">' . "\n";
	echo '<link rel="icon" type="image/png" sizes="16x16" href="' . esc_url( $base . '/favicon-16x16.png' ) . '">' . "\n";
	echo '<link rel="apple-touch-icon" sizes="180x180" href="' . esc_url( $base . '/apple-touch-icon.png' ) . '">' . "\n";
	echo '<link rel="shortcut icon" href="' . esc_url( $base . '/favicon.ico' ) . '">' . "\n";
	echo '<link rel="manifest" href="' . esc_url( $base . '/site.webmanifest' ) . '">' . "\n";
}
add_action( 'wp_head', 'sa_child_favicon', 100 );

/** Current request path without leading/trailing slashes. */
function sa_child_request_path() {
	return trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
}

/** Return the intentional browser and search-result title for Studio pages. */
function sa_child_document_title( $title ) {
	$request_path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );

	$studio_titles = array(
		'work'                             => 'Arbeiten – Studio Avelin',
		'experiments'                      => 'Experimente – Studio Avelin',
		'werkstatt'                        => 'Werkstatt – Studio Avelin',
		'about-me'                         => 'Über mich – Studio Avelin',
		'about'                            => 'Über mich – Studio Avelin',
		'datenschutzerklaerung'            => 'Datenschutzerklärung – Studio Avelin',
		'datenschutz'                      => 'Datenschutzerklärung – Studio Avelin',
		'impressum'                        => 'Impressum – Studio Avelin',
		'work/stan'                        => 'STAN – Studio Avelin',
		'work/stat'                        => 'StAT – Studio Avelin',
		'work/stau'                        => 'Travel Planner – Studio Avelin',
		'work/hawaiimassage'               => 'Hawaiimassage zu Hause – Studio Avelin',
	);

	if ( is_front_page() ) {
		return 'Studio Avelin – Design. Code. Create.';
	}

	if ( isset( $studio_titles[ $request_path ] ) ) {
		return $studio_titles[ $request_path ];
	}

	if ( 0 === strpos( $request_path, 'experiments/' ) ) {
		return ucwords( str_replace( '-', ' ', basename( $request_path ) ) ) . ' – Studio Avelin';
	}

	if ( is_home() ) {
		return 'Journal – Studio Avelin';
	}

	if ( is_singular( 'post' ) ) {
		return get_the_title() . ' – Studio Avelin';
	}

	return $title;
}
add_filter( 'pre_get_document_title', 'sa_child_document_title', 100 );
add_filter( 'wpseo_title', 'sa_child_document_title', 100 );

/** Routes rendered directly by the child theme (see the template_redirect router). */
function sa_child_direct_routes() {
	return array(
		'about-me',
		'work',
		'work/stan',
		'work/stau',
		'work/hawaiimassage',
		'werkstatt',
		'datenschutzerklaerung',
		'impressum',
	);
}

/**
 * Add a canonical URL for routes rendered directly by the child theme, where
 * WordPress does not have a normal queried object to generate one from.
 */
function sa_child_route_canonical_link() {
	$request_path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );

	$aliases = array(
		'about'       => 'about-me',
		'datenschutz' => 'datenschutzerklaerung',
	);
	if ( isset( $aliases[ $request_path ] ) ) {
		$request_path = $aliases[ $request_path ];
	}

	if ( ! in_array( $request_path, sa_child_direct_routes(), true ) ) {
		return;
	}

	$url = trailingslashit( home_url( '/' ) ) . trailingslashit( $request_path );
	echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";
}
add_action( 'wp_head', 'sa_child_route_canonical_link', 2 );

/** Avoid a duplicate Yoast canonical on the routes covered above. */
function sa_child_route_wpseo_canonical( $canonical ) {
	$request_path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
	$request_path = 'about' === $request_path ? 'about-me' : $request_path;
	$request_path = 'datenschutz' === $request_path ? 'datenschutzerklaerung' : $request_path;

	return in_array( $request_path, sa_child_direct_routes(), true ) ? false : $canonical;
}
add_filter( 'wpseo_canonical', 'sa_child_route_wpseo_canonical', 100 );

/**
 * Site-wide noindex switch. Was on from 2026-11-11 until the showcase relaunch
 * (2026-11-30); the site is indexable again. Set to true to hide everything.
 * Static side folders carry their own X-Robots-Tag via .htaccess; removed
 * project slugs under /work/ answer with 404.
 */
if ( ! defined( 'SA_SITE_NOINDEX' ) ) {
	define( 'SA_SITE_NOINDEX', false );
}

/** Whether the current request must not be indexed. */
function sa_child_is_noindex_route() {
	return (bool) SA_SITE_NOINDEX;
}

function sa_child_noindex_header() {
	if ( sa_child_is_noindex_route() ) {
		header( 'X-Robots-Tag: noindex, nofollow', true );
	}
}
add_action( 'send_headers', 'sa_child_noindex_header' );

function sa_child_noindex_wpseo_robots( $robots ) {
	return sa_child_is_noindex_route() ? 'noindex, nofollow' : $robots;
}
add_filter( 'wpseo_robots', 'sa_child_noindex_wpseo_robots', 100 );

function sa_child_noindex_wp_robots( $robots ) {
	if ( sa_child_is_noindex_route() ) {
		unset( $robots['index'], $robots['follow'], $robots['max-image-preview'] );
		$robots['noindex']  = true;
		$robots['nofollow'] = true;
	}
	return $robots;
}
add_filter( 'wp_robots', 'sa_child_noindex_wp_robots', 100 );

/** Intentional descriptions for the main routes. */
function sa_child_meta_description( $description = '' ) {
	$request_path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );

	$descriptions = array(
		'work'               => 'Web-Projekte und Apps, die ich gestaltet und selbst gebaut habe.',
		'about-me'           => 'Michael, Digital Artist: wie ich arbeite und was mich abseits des Bildschirms beschäftigt.',
		'about'              => 'Michael, Digital Artist: wie ich arbeite und was mich abseits des Bildschirms beschäftigt.',
		'work/hawaiimassage' => 'Eine ruhige, warme Website für mobile Wellnessmassagen, die ich für eine Bekannte gestaltet und gebaut habe. Live seit Oktober 2026.',
		'work/stan'          => 'STAN, meine eigene Notiz-App: Notizen, Bereiche, Tags und Suche, so wie ich sie haben will. Mit Demo zum Ausprobieren.',
		'work/stau'          => 'Travel Planner, meine App für Reisen: Reisen individuell planen und mit der Familie teilen – von der Idee bis zur Erinnerung. Mit Demo zum Ausprobieren.',
		'werkstatt'          => 'Was auf meinem Server läuft: STAN und Travel Planner live, dazu Training und Books auf dem Schreibtisch – mit Stack und Aufbau.',
		'experiments'        => 'Kleine Experimente mit Code und Gestaltung im Browser – Ideen, die ich ausprobiere, bevor sie Projekte werden.',
		'impressum'          => 'Impressum von studio-avelin.com, der privaten, nicht gewerblichen Portfolio-Seite von Michael Fiebus.',
		'datenschutzerklaerung' => 'Welche Daten beim Besuch von studio-avelin.com verarbeitet werden und welche Rechte Sie haben.',
		'datenschutz'        => 'Welche Daten beim Besuch von studio-avelin.com verarbeitet werden und welche Rechte Sie haben.',
	);

	if ( is_front_page() ) {
		return 'Ich gestalte und baue Apps und Websites. Hier zeige ich eine Auswahl meiner Arbeiten – Entwurf und Code aus einer Hand.';
	}

	if ( isset( $descriptions[ $request_path ] ) ) {
		return $descriptions[ $request_path ];
	}

	return $description;
}
add_filter( 'wpseo_metadesc', 'sa_child_meta_description', 100 );

/** Output a description when no SEO plugin is managing it. */
function sa_child_meta_description_tag() {
	if ( defined( 'WPSEO_VERSION' ) ) {
		return;
	}

	$description = sa_child_meta_description();
	if ( $description ) {
		echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'sa_child_meta_description_tag', 2 );

/**
 * Open Graph / Twitter Card polish.
 *
 * Yoast emits Open Graph tags but, on this install, with a generic title
 * ("Startseite - Studio-Avelin"), no description and no image, so shared links
 * render bare. We feed it the intentional title/description and a default
 * sharing image.
 *
 * Note: the leftover "og:locale:alternate" / hreflang "en" come from Polylang
 * still having an English language configured — that needs the Polylang
 * setting, not theme code.
 */
function sa_child_social_image_url() {
	// Sharing images (1200×630) live in assets/img/og/, one per page:
	// home, work, about-me, experiments, werkstatt, the project slugs
	// (stan, stau, hawaiimassage) and exp-{slug} for single experiments.
	// Regenerate with tools/og/render.mjs. Falls back to og-default.png.
	$path = sa_child_request_path();
	$path = 'about' === $path ? 'about-me' : $path;
	if ( '' === $path ) {
		$key = 'home';
	} elseif ( 0 === strpos( $path, 'work/' ) ) {
		$key = substr( $path, 5 );
	} elseif ( 0 === strpos( $path, 'experiments/' ) ) {
		$key = 'exp-' . substr( $path, 12 );
	} else {
		$key = $path;
	}
	$key = sanitize_file_name( $key );
	foreach ( array( 'jpg', 'png' ) as $ext ) {
		$file = '/assets/img/og/' . $key . '.' . $ext;
		if ( $key && file_exists( get_stylesheet_directory() . $file ) ) {
			return get_stylesheet_directory_uri() . $file;
		}
	}
	return get_stylesheet_directory_uri() . '/assets/img/og-default.png';
}

/** og:url for the routes the theme renders itself (Yoast leaves it empty there). */
function sa_child_og_url( $url ) {
	$path = sa_child_request_path();
	if ( in_array( $path, sa_child_direct_routes(), true ) ) {
		return trailingslashit( home_url( '/' ) ) . trailingslashit( $path );
	}
	return $url;
}
add_filter( 'wpseo_opengraph_url', 'sa_child_og_url', 20 );

function sa_child_og_title( $title ) {
	$intentional = sa_child_document_title( '' );
	return $intentional ? $intentional : $title;
}
add_filter( 'wpseo_opengraph_title', 'sa_child_og_title', 20 );
add_filter( 'wpseo_twitter_title', 'sa_child_og_title', 20 );

function sa_child_og_desc( $desc ) {
	$intentional = sa_child_meta_description( '' );
	return $intentional ? $intentional : $desc;
}
add_filter( 'wpseo_opengraph_desc', 'sa_child_og_desc', 20 );
add_filter( 'wpseo_twitter_description', 'sa_child_og_desc', 20 );

/**
 * Emit a default sharing image. Yoast currently ships no og:image on this
 * install, so we add one everywhere except on singular content that has its
 * own featured image (there Yoast emits the thumbnail and we must not double up).
 */
function sa_child_fallback_social_image() {
	if ( is_admin() ) {
		return;
	}
	if ( is_singular() && has_post_thumbnail() ) {
		return;
	}
	$img = esc_url( sa_child_social_image_url() );
	echo '<meta property="og:image" content="' . $img . '">' . "\n";
	echo '<meta property="og:image:width" content="1200">' . "\n";
	echo '<meta property="og:image:height" content="630">' . "\n";
	echo '<meta name="twitter:image" content="' . $img . '">' . "\n";
}
add_action( 'wp_head', 'sa_child_fallback_social_image', 6 );

/**
 * Basic theme supports. Twenty Twenty-Four already declares most of these,
 * but the child theme keeps them explicit so nothing depends on parent order.
 */
function sa_child_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
}
add_action( 'after_setup_theme', 'sa_child_setup' );

/**
 * Preconnect to the Google Fonts hosts so the webfonts arrive early.
 *
 * @param array  $urls          URLs to print.
 * @param string $relation_type Relation type.
 * @return array
 */
function sa_child_resource_hints( $urls, $relation_type ) {
	if ( 'preload' === $relation_type ) {
		foreach ( array( 'poppins-300-latin.woff2', 'raleway-latin.woff2' ) as $font ) {
			$urls[] = array(
				'href'        => get_stylesheet_directory_uri() . '/assets/fonts/' . $font,
				'as'          => 'font',
				'type'        => 'font/woff2',
				'crossorigin' => 'anonymous',
			);
		}
	}

	return $urls;
}
add_filter( 'wp_resource_hints', 'sa_child_resource_hints', 10, 2 );

/**
 * Enqueue styles and scripts.
 *
 * Order matters: parent style, Google Fonts, child style, then the
 * homepage-only stylesheet and script.
 */
function sa_child_enqueue_assets() {
	$theme_dir = get_stylesheet_directory();
	$theme_uri = get_stylesheet_directory_uri();

	// Self-hosted webfonts — Poppins (display) + Raleway (body).
	// No third-party request; @font-face rules live in assets/css/sa-fonts.css.
	wp_enqueue_style(
		'sa-fonts',
		$theme_uri . '/assets/css/sa-fonts.css',
		array(),
		(string) filemtime( $theme_dir . '/assets/css/sa-fonts.css' )
	);

	// Parent theme stylesheet (Twenty Twenty-Four is a block theme; this is a no-op
	// when the file is absent, so it is guarded).
	if ( file_exists( get_template_directory() . '/style.css' ) ) {
		wp_enqueue_style(
			'sa-parent-style',
			get_template_directory_uri() . '/style.css',
			array(),
			SA_CHILD_VERSION
		);
	}

	// Child theme stylesheet — global brand tokens.
	wp_enqueue_style(
		'sa-child-style',
		$theme_uri . '/style.css',
		array( 'sa-fonts' ),
		SA_CHILD_VERSION
	);

	// Shared Studio Avelin CSS files (base tokens, header/footer chrome, page layouts).
	$base_css = $theme_dir . '/assets/css/sa-base.css';
	if ( file_exists( $base_css ) ) {
		wp_enqueue_style(
			'sa-base',
			$theme_uri . '/assets/css/sa-base.css',
			array( 'sa-child-style' ),
			(string) filemtime( $base_css )
		);
	}

	$home_css = $theme_dir . '/assets/css/home.css';
	if ( file_exists( $home_css ) ) {
		wp_enqueue_style(
			'sa-home',
			$theme_uri . '/assets/css/home.css',
			array( 'sa-child-style' ),
			(string) filemtime( $home_css )
		);
	}

	$home_js = $theme_dir . '/assets/js/home.js';
	if ( file_exists( $home_js ) ) {
		wp_enqueue_script(
			'sa-home',
			$theme_uri . '/assets/js/home.js',
			array(),
			(string) filemtime( $home_js ),
			true
		);
	}

	$pages_css = $theme_dir . '/assets/css/pages.css';
	if ( file_exists( $pages_css ) ) {
		wp_enqueue_style(
			'sa-pages',
			$theme_uri . '/assets/css/pages.css',
			array( 'sa-home' ),
			(string) filemtime( $pages_css )
		);
	}
}
add_action( 'wp_enqueue_scripts', 'sa_child_enqueue_assets' );

/**
 * Playful layer: view transitions, ⌘K palette, easter egg,
 * flipbook cards. Everything degrades to the plain page without JS and
 * respects prefers-reduced-motion. No external requests.
 */
function sa_child_enqueue_play() {
	$dir = get_stylesheet_directory();
	$uri = get_stylesheet_directory_uri();
	wp_enqueue_style( 'sa-play', $uri . '/assets/css/sa-play.css', array( 'sa-pages' ), (string) filemtime( $dir . '/assets/css/sa-play.css' ) );
	wp_enqueue_script( 'sa-play', $uri . '/assets/js/sa-play.js', array(), (string) filemtime( $dir . '/assets/js/sa-play.js' ), true );
	wp_add_inline_script( 'sa-play', 'window.SA_PLAY = ' . wp_json_encode( sa_child_play_data() ) . ';', 'before' );
	// Werkstatt-Index: catalogue list, "Gerade" cells, filters on /work/.
	wp_enqueue_style( 'sa-index', $uri . '/assets/css/sa-index.css', array( 'sa-play' ), (string) filemtime( $dir . '/assets/css/sa-index.css' ) );
	wp_enqueue_script( 'sa-index', $uri . '/assets/js/sa-index.js', array(), (string) filemtime( $dir . '/assets/js/sa-index.js' ), true );
}
add_action( 'wp_enqueue_scripts', 'sa_child_enqueue_play', 20 );

/** Data for the ⌘K palette and the easter egg. */
function sa_child_play_data() {
	$home  = trailingslashit( home_url( '/' ) );
	$items = array(
		array( 't' => 'Startseite', 's' => 'Seite', 'u' => $home, 'k' => 'home start' ),
		array( 't' => 'Arbeiten', 's' => 'Seite', 'u' => $home . 'work/', 'k' => 'projekte work' ),
		array( 't' => 'Experimente', 's' => 'Seite', 'u' => $home . 'experiments/', 'k' => 'lab code' ),
		array( 't' => 'Werkstatt', 's' => 'Seite', 'u' => $home . 'werkstatt/', 'k' => 'server stack status' ),
		array( 't' => 'Über mich', 's' => 'Seite', 'u' => $home . 'about-me/', 'k' => 'about michael' ),
	);
	foreach ( sa_child_projects() as $group ) {
		foreach ( $group as $p ) {
			if ( ! empty( $p['url'] ) ) {
				$items[] = array( 't' => $p['name'], 's' => 'Projekt', 'u' => $p['url'], 'k' => trim( $p['full'] . ' ' . $p['meta'] ) );
			}
			if ( ! empty( $p['live'] ) && false === strpos( $p['live'], 'hawaiimassage' ) ) {
				$items[] = array( 't' => $p['name'] . ' – Demo', 's' => 'App', 'u' => $p['live'], 'k' => 'demo app öffnen', 'x' => 1 );
			}
		}
	}
	foreach ( sa_child_experiments() as $slug => $e ) {
		$items[] = array( 't' => $e['title'], 's' => 'Experiment', 'u' => $home . 'experiments/' . $slug . '/', 'k' => $e['meta'] );
	}
	$items[] = array( 't' => 'Journal', 's' => 'Extern', 'u' => sa_child_journal_url(), 'k' => 'michaelfiebus blog', 'x' => 1 );
	$items[] = array( 't' => 'Impressum', 's' => 'Rechtliches', 'u' => $home . 'impressum/', 'k' => '' );
	$items[] = array( 't' => 'Datenschutzerklärung', 's' => 'Rechtliches', 'u' => $home . 'datenschutzerklaerung/', 'k' => 'privacy' );

	return array(
		'items'       => $items,
		'experiments' => array(
			'matrix' => array( 'title' => 'Matrix', 'url' => $home . 'experiments/matrix/' ),
			'signal' => array( 'title' => 'Avelin Signal Grid', 'url' => $home . 'experiments/avelin-signal-grid/' ),
			'poster' => array( 'title' => 'Poster-Generator', 'url' => $home . 'experiments/poster-generator/' ),
		),
	);
}

/** The browser experiments (shared by the experiments pages and the palette). */
function sa_child_experiments() {
	return array(
		'matrix'             => array( 'title' => 'Matrix', 'meta' => 'Code Typografie Bewegung' ),
		'avelin-signal-grid' => array( 'title' => 'Avelin Signal Grid', 'meta' => 'Code Canvas Interaktion' ),
		'poster-generator'   => array( 'title' => 'Poster-Generator', 'meta' => 'Design Typografie Werkzeug' ),
	);
}

/**
 * Drop the parent theme's global block styles on the homepage. The custom
 * template supplies its own layout and does not need block-theme chrome.
 */
function sa_child_dequeue_block_noise() {
	if ( ! is_front_page() ) {
		return;
	}

	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'classic-theme-styles' );
	wp_dequeue_style( 'global-styles' );
}
add_action( 'wp_enqueue_scripts', 'sa_child_dequeue_block_noise', 100 );

/**
 * Remove the WordPress admin bar margin hack on the homepage so the hero can
 * really occupy the full viewport height for logged-in editors.
 */
function sa_child_front_page_body_class( $classes ) {
	if ( is_front_page() ) {
		$classes[] = 'sa-front-body';
		$classes[] = 'sa-home';
	}

	return $classes;
}
add_filter( 'body_class', 'sa_child_front_page_body_class' );

/**
 * Site-wide cleanup: emoji scripts and the WP generator tag add nothing here.
 */
function sa_child_head_cleanup() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'rsd_link' );
}
add_action( 'init', 'sa_child_head_cleanup' );

/**
 * Route legal and About pages to their custom Studio Avelin
 * PHP templates so they use the exact flat Studio Avelin header and footer.
 */
function sa_child_legal_template_include( $template ) {
	if ( is_page() ) {
		$slug = get_post_field( 'post_name', get_post() );
		if ( 'datenschutzerklaerung' === $slug || 'datenschutz' === $slug ) {
			$php_template = get_stylesheet_directory() . '/page-datenschutzerklaerung.php';
			if ( file_exists( $php_template ) ) {
				return $php_template;
			}
		}
		if ( 'about-me' === $slug || 'about' === $slug ) {
			$php_template = get_stylesheet_directory() . '/page-about-me.php';
			if ( file_exists( $php_template ) ) {
				return $php_template;
			}
		}
		if ( 'impressum' === $slug ) {
			$php_template = get_stylesheet_directory() . '/page-impressum.php';
			if ( file_exists( $php_template ) ) {
				return $php_template;
			}
		}
	}
	return $template;
}
add_filter( 'template_include', 'sa_child_legal_template_include', 99 );

add_action( 'template_redirect', function() {
	if ( is_admin() ) {
		return;
	}
	$request_uri = trim( parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH ), '/' );
	// Retired pages: Leistungen and Kontakt are gone since the site became a
	// non-commercial showcase (2026-11-30). Retired project slugs are caught by
	// the work/ fallback below.
	if ( 'services' === $request_uri ) {
		wp_safe_redirect( home_url( '/work/' ), 301 );
		exit;
	}
	if ( 'contact' === $request_uri || 'kontakt' === $request_uri ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
	// Leftover WordPress page "Home" and the old About slug.
	if ( 'home' === $request_uri ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
	if ( 'about' === $request_uri ) {
		wp_safe_redirect( home_url( '/about-me/' ), 301 );
		exit;
	}
	// No site search on a portfolio: it rendered parent-theme chrome.
	if ( is_search() ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
	// Retired showcase projects that may still be linked from elsewhere.
	if ( in_array( $request_uri, array( 'work/baeckerei-curfs', 'work/doula-anja' ), true ) ) {
		wp_safe_redirect( home_url( '/work/' ), 301 );
		exit;
	}
	if ( 'about-me' === $request_uri ) {
		status_header( 200 );
		$GLOBALS['wp_query']->is_404 = false;
		include get_stylesheet_directory() . '/page-about-me.php';
		exit;
	}
	if ( 'datenschutzerklaerung' === $request_uri || 'datenschutz' === $request_uri ) {
		status_header( 200 );
		$GLOBALS['wp_query']->is_404 = false;
		include get_stylesheet_directory() . '/page-datenschutzerklaerung.php';
		exit;
	}
	if ( 'impressum' === $request_uri ) {
		status_header( 200 );
		$GLOBALS['wp_query']->is_404 = false;
		include get_stylesheet_directory() . '/page-impressum.php';
		exit;
	}
	if ( 'werkstatt' === $request_uri ) {
		status_header( 200 );
		$GLOBALS['wp_query']->is_404 = false;
		include get_stylesheet_directory() . '/page-werkstatt.php';
		exit;
	}
	if ( 'experiments' === $request_uri ) {
		status_header( 200 );
		$GLOBALS['wp_query']->is_404 = false;
		include get_stylesheet_directory() . '/page-experiments.php';
		exit;
	}
	if ( 0 === strpos( $request_uri, 'experiments/' ) ) {
		status_header( 200 );
		$GLOBALS['wp_query']->is_404 = false;
		include get_stylesheet_directory() . '/single-experiment.php';
		exit;
	}
	if ( 'work' === $request_uri ) {
		status_header( 200 );
		$GLOBALS['wp_query']->is_404 = false;
		include get_stylesheet_directory() . '/page-work.php';
		exit;
	}
	if ( 0 === strpos( $request_uri, 'work/' ) ) {
		$sub  = trim( str_replace( 'work/', '', $request_uri ), '/' );
		$file = get_stylesheet_directory() . '/page-work-' . sanitize_file_name( $sub ) . '.php';
		// Only listed project notes are served. Retired templates may still sit
		// on the server (deploys never delete), so file_exists alone is not enough.
		if ( ! in_array( $request_uri, sa_child_direct_routes(), true ) || ! file_exists( $file ) ) {
			// Unknown or removed project slug: a real 404, no redirect.
			sa_child_render_404();
		}
		status_header( 200 );
		$GLOBALS['wp_query']->is_404 = false;
		include $file;
		exit;
	}
}, 0 );

/**
 * Answer the current request with the theme's 404 page and stop.
 * Used for removed project slugs, which must not redirect anywhere.
 */
function sa_child_render_404() {
	global $wp_query;
	$wp_query->set_404();
	status_header( 404 );
	nocache_headers();
	include get_stylesheet_directory() . '/404.php';
	exit;
}

/**
 * Journal teaser on the homepage.
 * null  = automatic: shown once michaelfiebus.de has at least 3 entries.
 * true  = always shown, false = never shown.
 */
if ( ! defined( 'SA_SHOW_JOURNAL_TEASER' ) ) {
	define( 'SA_SHOW_JOURNAL_TEASER', null );
}

/** Minimum number of Journal entries before the automatic teaser appears. */
if ( ! defined( 'SA_JOURNAL_TEASER_MIN' ) ) {
	define( 'SA_JOURNAL_TEASER_MIN', 3 );
}

/**
 * Whether the homepage shows the Journal teaser.
 *
 * @param array $entries Entries from sa_child_journal_entries().
 */
function sa_child_show_journal_teaser( $entries ) {
	if ( is_bool( SA_SHOW_JOURNAL_TEASER ) ) {
		return SA_SHOW_JOURNAL_TEASER;
	}
	return count( $entries ) >= (int) SA_JOURNAL_TEASER_MIN;
}

/** The Journal lives on its own domain since 2026-11-13. */
function sa_child_journal_url() {
	return 'https://michaelfiebus.de/';
}

/**
 * Latest Journal entries from michaelfiebus.de (WordPress REST API), cached
 * for an hour. Returns an empty array when the request fails, so the homepage
 * still renders (it then only shows the link to the Journal).
 *
 * @param int $count Number of entries.
 * @return array<int, array{title:string, url:string, date:string, excerpt:string}>
 */
function sa_child_journal_entries( $count = 3 ) {
	$cache_key = 'sa_journal_entries_' . (int) $count;
	$cached    = get_transient( $cache_key );
	if ( is_array( $cached ) ) {
		return $cached;
	}

	$entries  = array();
	$response = wp_remote_get(
		add_query_arg(
			array(
				'per_page' => (int) $count,
				'_fields'  => 'link,date,title,excerpt',
			),
			sa_child_journal_url() . 'wp-json/wp/v2/posts'
		),
		array( 'timeout' => 4 )
	);

	if ( ! is_wp_error( $response ) && 200 === wp_remote_retrieve_response_code( $response ) ) {
		$posts = json_decode( wp_remote_retrieve_body( $response ), true );
		if ( is_array( $posts ) ) {
			foreach ( $posts as $post ) {
				$url = isset( $post['link'] ) ? (string) $post['link'] : '';
				if ( 0 !== strpos( $url, sa_child_journal_url() ) ) {
					continue;
				}
				$entries[] = array(
					'title'   => wp_strip_all_tags( html_entity_decode( (string) ( $post['title']['rendered'] ?? '' ), ENT_QUOTES, 'UTF-8' ) ),
					'url'     => $url,
					'date'    => ! empty( $post['date'] ) ? date_i18n( 'j. F Y', strtotime( $post['date'] ) ) : '',
					'excerpt' => wp_trim_words( wp_strip_all_tags( html_entity_decode( (string) ( $post['excerpt']['rendered'] ?? '' ), ENT_QUOTES, 'UTF-8' ) ), 24, '…' ),
				);
			}
		}
		set_transient( $cache_key, $entries, HOUR_IN_SECONDS );
	} else {
		// Retry sooner after a failed request.
		set_transient( $cache_key, $entries, 5 * MINUTE_IN_SECONDS );
	}

	return $entries;
}

/**
 * Shown work, shared by the homepage and /work/.
 * Groups: 'web' (Web-Projekte), 'apps' and 'wip' (In Arbeit). 'home' marks the entries featured
 * on the homepage, 'hidden' keeps an entry out of every list. Add a new project here and give it a page-work-{slug}.php.
 *
 * @return array<string, array<int, array<string, string|bool>>>
 */
function sa_child_projects() {
	$groups = sa_child_projects_all();
	foreach ( $groups as $key => $items ) {
		$groups[ $key ] = array_values(
			array_filter(
				$items,
				function ( $item ) {
					return empty( $item['hidden'] );
				}
			)
		);
	}
	return $groups;
}

/** Every project entry, including hidden ones. Use sa_child_projects() for output. */
function sa_child_projects_all() {
	$home = trailingslashit( home_url( '/' ) );
	$uri  = get_stylesheet_directory_uri();

	return array(
		'web'  => array(
			array(
				'name'   => 'Hawaiimassage zu Hause',
				'full'   => 'Mobile Wellnessmassage · Kelkheim',
				'meta'   => 'Webdesign',
				'status' => 'Live',
				'text'   => 'Eine ruhige, warme Website für mobile Wellnessmassagen, gebaut für eine Bekannte – viel Raum für Bild und Text, warme Typografie und eine ruhige Farbwelt.',
				'url'    => $home . 'work/hawaiimassage/',
				'live'   => 'https://hawaiimassage-zu-hause.de/',
				'image'  => $uri . '/assets/img/work/hawaiimassage/screen.jpg',
				'tint'   => 'warm',
				'home'   => true,
			),
		),
		'apps' => array(
			array(
				'name'   => 'STAN',
				'full'   => 'Studio Avelin Notes',
				'meta'   => 'App · Eigenes Projekt',
				'status' => 'Demo',
				'text'   => 'Meine eigene Notiz-App, so wie ich sie haben will: Notizen, Bereiche, Tags und Suche an einem Ort. Noch nicht fertig, aber als Demo zum Ausprobieren.',
				'url'    => $home . 'work/stan/',
				'live'   => 'https://stan.studio-avelin.com/',
				'image'  => $uri . '/assets/img/work/stan/overview.jpg',
				'frames' => array( 'overview', 'note', 'light', 'login' ),
				'tint'   => 'cool',
				'home'   => true,
			),
			array(
				'name'   => 'Travel Planner',
				'full'   => '',
				'meta'   => 'App · Eigenes Projekt',
				'status' => 'Demo',
				'text'   => 'Mein Travel Planner: Reisen individuell planen und mit der Familie teilen – vom Tagesplan über die Packliste bis zur Erinnerung. Noch nicht fertig, aber als Demo zum Ausprobieren.',
				'url'    => $home . 'work/stau/',
				'live'   => 'https://stau.studio-avelin.com/',
				'image'  => $uri . '/assets/img/work/stau/dashboard.jpg',
				'frames' => array( 'dashboard', 'trips', 'trip', 'memories' ),
				'tint'   => 'rose',
				'home'   => true,
			),
		),
		// Unfinished things, shown small on /work/ under "In Arbeit". No own page.
		'wip'  => array(
			array(
				'name'   => 'Training',
				'full'   => '',
				'meta'   => 'App · Eigenes Projekt',
				'status' => 'In Arbeit',
				'text'   => 'Ein privates Trainingstagebuch für Laufen, Krafttraining und Fortschritte. Läuft bisher nur lokal.',
				'url'    => '',
				'image'  => '',
				'tint'   => 'warm',
				'home'   => false,
			),
			array(
				'name'   => 'Books',
				'full'   => '',
				'meta'   => 'App · Eigenes Projekt',
				'status' => 'Prototyp',
				'text'   => 'Meine Bibliothek: was ich lese, gelesen habe und noch lesen will – mit Bewertung, Notizen, Lieblingszitat und einer kleinen Lese-Statistik.',
				'url'    => '',
				'image'  => '',
				'tint'   => 'cool',
				'home'   => false,
			),
		),
	);
}

/**
 * Render one big project block (homepage and /work/).
 *
 * @param array  $p   Project data from sa_child_projects() ('blank' => true opens a new tab).
 * @param string $cta Link label.
 */
function sa_child_project_block( $p, $cta ) {
	?>
	<?php
	$sa_tag    = ! empty( $p['url'] ) ? 'a' : 'div';
	$sa_slug   = ! empty( $p['url'] ) ? sanitize_title( basename( untrailingslashit( (string) wp_parse_url( $p['url'], PHP_URL_PATH ) ) ) ) : '';
	$sa_frames = array();
	if ( $sa_slug && ! empty( $p['frames'] ) ) {
		foreach ( $p['frames'] as $sa_frame ) {
			$sa_frames[] = get_stylesheet_directory_uri() . '/assets/img/work/' . $sa_slug . '/' . $sa_frame . '.jpg';
		}
	}
	$sa_vt = ( $sa_slug && empty( $p['blank'] ) ) ? $sa_slug : '';
	?>
	<<?php echo $sa_tag; ?> class="sa-feat__item sa-reveal<?php echo 'div' === $sa_tag ? ' sa-feat__item--static' : ''; ?>"<?php if ( 'a' === $sa_tag ) : ?> href="<?php echo esc_url( $p['url'] ); ?>"<?php echo ! empty( $p['blank'] ) ? ' target="_blank" rel="noopener"' : ''; ?><?php endif; ?>>
		<div class="sa-feat__visual sa-feat__visual--<?php echo esc_attr( $p['tint'] ); ?>"<?php echo $sa_vt ? ' style="view-transition-name: sa-shot-' . esc_attr( $sa_vt ) . '"' : ''; ?><?php echo $sa_frames ? " data-sa-frames='" . esc_attr( wp_json_encode( $sa_frames ) ) . "'" : ''; ?>>
			<?php if ( ! empty( $p['image'] ) ) : ?>
				<img src="<?php echo esc_url( $p['image'] ); ?>" alt="<?php echo esc_attr( ! empty( $p['image_alt'] ) ? $p['image_alt'] : 'Screenshot: ' . $p['name'] ); ?>" loading="lazy" />
			<?php else : ?>
				<span class="sa-feat__chrome" aria-hidden="true"><span></span><span></span><span></span></span>
				<span class="sa-feat__ph" aria-hidden="true"><?php echo esc_html( $p['name'] ); ?></span>
			<?php endif; ?>
		</div>
		<div class="sa-feat__body">
			<span class="sa-feat__index sa-slash" aria-hidden="true">/</span>
			<span class="sa-feat__meta"><?php echo esc_html( $p['meta'] ); ?><?php if ( ! empty( $p['status'] ) ) : ?><span class="sa-feat__meta-status"><?php echo esc_html( $p['status'] ); ?></span><?php endif; ?></span>
			<h3 class="sa-feat__name"<?php echo $sa_vt ? ' style="view-transition-name: sa-title-' . esc_attr( $sa_vt ) . '"' : ''; ?>><?php echo esc_html( $p['name'] ); ?></h3>
			<?php if ( ! empty( $p['full'] ) ) : ?>
				<span class="sa-feat__full"><?php echo esc_html( $p['full'] ); ?></span>
			<?php endif; ?>
			<p class="sa-feat__desc"><?php echo esc_html( $p['text'] ); ?></p>
			<?php if ( 'a' === $sa_tag && $cta ) : ?>
				<span class="sa-feat__link"><?php echo esc_html( $cta ); ?> <span aria-hidden="true">&rarr;</span></span>
			<?php endif; ?>
		</div>
	</<?php echo $sa_tag; ?>>
	<?php
}

/* ---------------------------------------------------------------------------
 * Index: everything I make in one list (homepage and /work/).
 * ------------------------------------------------------------------------ */

/**
 * One row per piece of work: apps, web and experiments, built from
 * sa_child_projects() and sa_child_experiments(). Nothing here is new content;
 * "note" is the short description already used on the Werkstatt page.
 *
 * @return array<int, array<string, mixed>>
 */
function sa_child_index_items() {
	$home   = trailingslashit( home_url( '/' ) );
	$notes  = array(
		'STAN'                   => 'Notiz-App',
		'Travel Planner'         => 'Reisen planen, mit der Familie teilen',
		'Training'               => 'Trainingstagebuch',
		'Books'                  => 'Meine Bibliothek',
		'Hawaiimassage zu Hause' => 'Website für mobile Wellnessmassagen',
	);
	$kinds  = array(
		'apps' => array( 'App', 'apps' ),
		'wip'  => array( 'App', 'apps' ),
		'web'  => array( 'Web', 'web' ),
	);
	$items  = array();
	foreach ( array( 'apps', 'web', 'wip' ) as $group ) {
		foreach ( sa_child_projects()[ $group ] ?? array() as $p ) {
			$items[] = array(
				'name'   => $p['name'],
				'kind'   => $kinds[ $group ][0],
				'filter' => $kinds[ $group ][1],
				'status' => $p['status'],
				'note'   => $notes[ $p['name'] ] ?? $p['full'],
				'url'    => $p['url'],
				'image'  => $p['image'],
				'frames' => $p['frames'] ?? array(),
			);
		}
	}
	foreach ( sa_child_experiments() as $slug => $e ) {
		$items[] = array(
			'name'   => $e['title'],
			'kind'   => 'Experiment',
			'filter' => 'experiments',
			'status' => 'Im Browser',
			'note'   => str_replace( ' ', ' · ', $e['meta'] ),
			'url'    => $home . 'experiments/' . $slug . '/',
			'image'  => '',
			'frames' => array(),
		);
	}
	return $items;
}

/**
 * Render the index list.
 *
 * @param array $items   Rows from sa_child_index_items().
 * @param bool  $filters Show the filter bar (Alle · Apps · Web · Experimente).
 */
function sa_child_index( $items, $filters = false ) {
	$uri    = get_stylesheet_directory_uri();
	$counts = array_count_values( wp_list_pluck( $items, 'filter' ) );
	?>
	<div class="sa-idx" data-sa-index>
		<?php if ( $filters ) : ?>
			<div class="sa-idx__filters" role="group" aria-label="Arbeiten filtern" hidden>
				<button type="button" class="sa-idx__filter is-active" data-filter="all" aria-pressed="true">Alle <sup><?php echo count( $items ); ?></sup></button>
				<?php foreach ( array( 'apps' => 'Apps', 'web' => 'Web', 'experiments' => 'Experimente' ) as $key => $label ) : ?>
					<?php if ( ! empty( $counts[ $key ] ) ) : ?>
						<button type="button" class="sa-idx__filter" data-filter="<?php echo esc_attr( $key ); ?>" aria-pressed="false"><?php echo esc_html( $label ); ?> <sup><?php echo (int) $counts[ $key ]; ?></sup></button>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<div class="sa-idx__head" aria-hidden="true">
			<span>Nr.</span><span>Arbeit</span><span>Art</span><span>Status</span>
		</div>
		<ol class="sa-idx__list">
			<?php foreach ( $items as $i => $row ) : ?>
				<?php
				$tag    = $row['url'] ? 'a' : 'div';
				$slug   = $row['url'] ? sanitize_title( basename( untrailingslashit( (string) wp_parse_url( $row['url'], PHP_URL_PATH ) ) ) ) : '';
				$frames = array();
				foreach ( $row['frames'] as $f ) {
					$frames[] = $uri . '/assets/img/work/' . $slug . '/' . $f . '.jpg';
				}
				?>
				<li class="sa-idx__item" data-filter="<?php echo esc_attr( $row['filter'] ); ?>">
					<<?php echo $tag; ?> class="sa-idx__row<?php echo 'div' === $tag ? ' sa-idx__row--static' : ''; ?>"<?php echo 'a' === $tag ? ' href="' . esc_url( $row['url'] ) . '"' : ''; ?>>
						<span class="sa-idx__n"><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
						<span class="sa-idx__main">
							<span class="sa-idx__name"><?php echo esc_html( $row['name'] ); ?></span>
							<span class="sa-idx__note"><?php echo esc_html( $row['note'] ); ?></span>
						</span>
						<span class="sa-idx__kind"><?php echo esc_html( $row['kind'] ); ?></span>
						<span class="sa-idx__status sa-idx__status--<?php echo esc_attr( sanitize_title( $row['status'] ) ); ?>"><?php echo esc_html( $row['status'] ); ?></span>
						<span class="sa-idx__go" aria-hidden="true"><?php echo 'a' === $tag ? '&rarr;' : ''; ?></span>
						<?php if ( $row['image'] ) : ?>
							<span class="sa-idx__peek"<?php echo $frames ? " data-sa-frames='" . esc_attr( wp_json_encode( $frames ) ) . "'" : ''; ?> aria-hidden="true">
								<img src="<?php echo esc_url( $row['image'] ); ?>" alt="" loading="lazy" />
							</span>
						<?php endif; ?>
					</<?php echo $tag; ?>>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
	<?php
}

/**
 * "Gerade": what is happening right now – the server status from the
 * Werkstatt, what is on the desk, and the latest Journal entry.
 */
function sa_child_now() {
	$home    = trailingslashit( home_url( '/' ) );
	$apps    = sa_child_werkstatt_apps();
	$journal = sa_child_journal_entries( 3 );
	$latest  = ( $journal && sa_child_show_journal_teaser( $journal ) ) ? $journal[0] : null;
	?>
	<div class="sa-now">
		<a class="sa-now__cell sa-reveal" href="<?php echo esc_url( $home . 'werkstatt/' ); ?>">
			<span class="sa-now__label">Auf dem Server</span>
			<ul class="sa-now__list">
				<?php foreach ( $apps['server'] as $app ) : ?>
					<?php $st = sa_child_app_status( $app['url'] ); ?>
					<li>
						<span class="sa-now__dot<?php echo $st['up'] ? ' is-up' : ' is-down'; ?>" aria-hidden="true"></span>
						<span class="sa-now__name"><?php echo esc_html( $app['name'] ); ?></span>
						<span class="sa-now__meta"><?php echo $st['up'] ? esc_html( $st['ms'] . ' ms' ) : 'nicht erreichbar'; ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
			<span class="sa-now__more">Werkstatt <span aria-hidden="true">&rarr;</span></span>
		</a>
		<a class="sa-now__cell sa-reveal d1" href="<?php echo esc_url( $home . 'werkstatt/' ); ?>">
			<span class="sa-now__label">Auf dem Schreibtisch</span>
			<ul class="sa-now__list">
				<?php foreach ( $apps['desk'] as $item ) : ?>
					<?php if ( 'studio-avelin.com' === $item['name'] ) { continue; } ?>
					<li>
						<span class="sa-now__dot is-desk" aria-hidden="true"></span>
						<span class="sa-now__name"><?php echo esc_html( $item['name'] ); ?></span>
						<span class="sa-now__meta"><?php echo esc_html( $item['where'] ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
			<span class="sa-now__more">Werkstatt <span aria-hidden="true">&rarr;</span></span>
		</a>
		<a class="sa-now__cell sa-reveal d2" href="<?php echo esc_url( $latest ? $latest['url'] : sa_child_journal_url() ); ?>" target="_blank" rel="noopener">
			<span class="sa-now__label"><?php echo $latest ? 'Zuletzt im Journal' : 'Journal'; ?></span>
			<?php if ( $latest ) : ?>
				<span class="sa-now__title"><?php echo esc_html( $latest['title'] ); ?></span>
				<span class="sa-now__meta"><?php echo esc_html( $latest['date'] ); ?></span>
			<?php else : ?>
				<span class="sa-now__title">Notizen, Reisen, Bücher</span>
				<span class="sa-now__meta">michaelfiebus.de</span>
			<?php endif; ?>
			<span class="sa-now__more">Zum Journal <span aria-hidden="true">&nearr;</span></span>
		</a>
	</div>
	<?php
}

/**
 * Send WordPress mail through the authenticated IONOS mailbox when its
 * credentials are defined outside the theme in wp-config.php.
 *
 * @param PHPMailer\PHPMailer\PHPMailer $phpmailer WordPress mailer instance.
 */
function sa_child_configure_ionos_smtp( $phpmailer ) {
	if ( ! defined( 'SA_SMTP_USER' ) || ! defined( 'SA_SMTP_PASSWORD' ) || ! SA_SMTP_USER || ! SA_SMTP_PASSWORD ) {
		return;
	}

	$phpmailer->isSMTP();
	$phpmailer->Host       = 'smtp.ionos.de';
	$phpmailer->Port       = 465;
	$phpmailer->SMTPSecure = 'ssl';
	$phpmailer->SMTPAuth   = true;
	$phpmailer->Username   = SA_SMTP_USER;
	$phpmailer->Password   = SA_SMTP_PASSWORD;
	$phpmailer->setFrom( SA_SMTP_USER, 'Studio Avelin', false );
	$phpmailer->Sender = SA_SMTP_USER;
}
add_action( 'phpmailer_init', 'sa_child_configure_ionos_smtp' );


/**
 * The Journal moved to https://michaelfiebus.de (2026-11-13).
 * Every old Journal URL – archive, entries, categories, tags, feeds – answers
 * with a permanent redirect to the matching address there.
 */
function sa_child_journal_moved_redirect() {
	$target = 'https://michaelfiebus.de/';
	$path   = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
	$old_slugs = array( 'ein-now-playing-display-fur-den-wohnzimmer-musik-stack' => 'now-playing-display-on-debian-on-macbook-pro' );

	if ( is_singular( 'post' ) ) {
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		wp_redirect( $target . $slug . '/', 301 );
		exit;
	}
	if ( 'journal' === $path || 0 === strpos( $path, 'journal/' ) ) {
		$rest = trim( substr( $path, strlen( 'journal' ) ), '/' );
		if ( isset( $old_slugs[ $rest ] ) ) {
			$rest = $old_slugs[ $rest ];
		}
		wp_redirect( $target . ( '' !== $rest ? $rest . '/' : '' ), 301 );
		exit;
	}
	if ( ( is_home() && ! is_front_page() ) || is_category() || is_tag() ) {
		wp_redirect( $target, 301 );
		exit;
	}
}
add_action( 'template_redirect', 'sa_child_journal_moved_redirect', 1 );


/* ---------------------------------------------------------------------------
 * Structured data (Yoast schema graph): Person + WebSite + one CreativeWork per
 * project page. No Organization, LocalBusiness or Service: the site is a
 * private, non-commercial portfolio.
 * ------------------------------------------------------------------------ */

/** The person behind the site, as a schema.org node. */
function sa_child_schema_person() {
	$home = trailingslashit( home_url( '/' ) );
	return array(
		'@type'    => 'Person',
		'@id'      => $home . '#person',
		'name'     => 'Michael Fiebus',
		'jobTitle' => 'Digital Artist',
		'url'      => $home . 'about-me/',
		'image'    => get_stylesheet_directory_uri() . '/assets/img/about/michael.jpg',
		'sameAs'   => array(
			'https://www.instagram.com/studio_avelin',
			'https://github.com/studio-avelin',
		),
	);
}

/** The listed project whose page is being viewed, or null. */
function sa_child_current_project() {
	$path = sa_child_request_path();
	if ( 0 !== strpos( $path, 'work/' ) ) {
		return null;
	}
	$url = trailingslashit( home_url( '/' ) ) . $path . '/';
	foreach ( sa_child_projects() as $group ) {
		foreach ( $group as $project ) {
			if ( $project['url'] === $url ) {
				return $project;
			}
		}
	}
	return null;
}

/**
 * Reshape the Yoast graph.
 *
 * @param array $graph Schema nodes.
 * @return array
 */
function sa_child_schema_graph( $graph ) {
	if ( ! is_array( $graph ) ) {
		return $graph;
	}

	$home       = trailingslashit( home_url( '/' ) );
	$person     = sa_child_schema_person();
	$website_id = $home . '#website';
	$path       = sa_child_request_path();
	$page_url   = '' === $path ? $home : $home . $path . '/';
	$title      = sa_child_document_title( '' );
	$project    = sa_child_current_project();
	$has_page   = false;
	$out        = array();

	foreach ( $graph as $node ) {
		$types = (array) ( $node['@type'] ?? array() );
		if ( array_intersect( $types, array( 'Organization', 'LocalBusiness', 'Service', 'Person' ) ) ) {
			continue; // Replaced by our own Person node below.
		}
		if ( in_array( 'WebSite', $types, true ) ) {
			$node['name']      = 'Studio Avelin';
			$node['publisher'] = array( '@id' => $person['@id'] );
			unset( $node['potentialAction'] ); // No site search.
			$website_id = $node['@id'] ?? $website_id;
		}
		if ( in_array( 'WebPage', $types, true ) ) {
			$has_page = true;
			if ( $title ) {
				$node['name'] = $title;
			}
		}
		$out[] = $node;
	}

	if ( ! $has_page && in_array( $path, sa_child_direct_routes(), true ) ) {
		$out[] = array(
			'@type'      => 'WebPage',
			'@id'        => $page_url,
			'url'        => $page_url,
			'name'       => $title,
			'isPartOf'   => array( '@id' => $website_id ),
			'inLanguage' => 'de',
		);
	}

	$out[] = $person;

	if ( $project ) {
		$work = array(
			'@type'       => 'CreativeWork',
			'@id'         => $page_url . '#work',
			'name'        => $project['name'],
			'description' => $project['text'],
			'url'         => $page_url,
			'author'      => array( '@id' => $person['@id'] ),
			'creator'     => array( '@id' => $person['@id'] ),
			'inLanguage'  => 'de',
		);
		if ( ! empty( $project['full'] ) ) {
			$work['alternateName'] = $project['full'];
		}
		if ( ! empty( $project['live'] ) ) {
			$work['sameAs'] = $project['live'];
		}
		if ( ! empty( $project['image'] ) ) {
			$work['image'] = $project['image'];
		}
		$out[] = $work;
	}

	return $out;
}
add_filter( 'wpseo_schema_graph', 'sa_child_schema_graph', 20 );

/* ---------------------------------------------------------------------------
 * XML sitemap (Yoast): only the real portfolio pages.
 * ------------------------------------------------------------------------ */

/** Leftover WordPress pages that must not appear in the sitemap. */
function sa_child_sitemap_exclude_ids( $ids ) {
	foreach ( array( 'home', 'journal', 'about' ) as $slug ) {
		$page = get_page_by_path( $slug );
		if ( $page ) {
			$ids[] = (int) $page->ID;
		}
	}
	return array_unique( array_map( 'intval', (array) $ids ) );
}
add_filter( 'wpseo_exclude_from_sitemap_by_post_ids', 'sa_child_sitemap_exclude_ids' );

/** Posts moved to michaelfiebus.de; no post sitemap here. */
function sa_child_sitemap_exclude_post_type( $excluded, $post_type ) {
	return 'post' === $post_type ? true : $excluded;
}
add_filter( 'wpseo_sitemap_exclude_post_type', 'sa_child_sitemap_exclude_post_type', 10, 2 );

/** No author archives on a one-person portfolio. */
add_filter( 'wpseo_sitemap_exclude_author', '__return_empty_array' );

/** Add the routes the theme renders itself (About and the project pages). */
function sa_child_sitemap_extra_pages( $content ) {
	$home  = trailingslashit( home_url( '/' ) );
	$paths = array(
		'about-me'                       => 'page-about-me.php',
		'werkstatt'                      => 'page-werkstatt.php',
		'experiments/avelin-signal-grid' => 'single-experiment.php',
		'experiments/poster-generator'   => 'single-experiment.php',
	);
	foreach ( sa_child_projects() as $group ) {
		foreach ( $group as $project ) {
			if ( empty( $project['url'] ) ) {
				continue;
			}
			$slug = trim( str_replace( $home, '', $project['url'] ), '/' );
			$paths[ $slug ] = 'page-' . str_replace( '/', '-', $slug ) . '.php';
		}
	}
	foreach ( $paths as $path => $template ) {
		$file     = get_stylesheet_directory() . '/' . $template;
		$lastmod  = file_exists( $file ) ? gmdate( 'c', filemtime( $file ) ) : '';
		$content .= "\t<url>\n\t\t<loc>" . esc_url( $home . $path . '/' ) . "</loc>\n";
		if ( $lastmod ) {
			$content .= "\t\t<lastmod>" . esc_html( $lastmod ) . "</lastmod>\n";
		}
		$content .= "\t</url>\n";
	}
	return $content;
}
add_filter( 'wpseo_sitemap_page_content', 'sa_child_sitemap_extra_pages' );

/* ---------------------------------------------------------------------------
 * Werkstatt: what runs on the own server, with a live status check.
 * ------------------------------------------------------------------------ */

/**
 * Apps for the Werkstatt page. "changed" = date of the last commit in the
 * app's repository when this list was last updated (by hand, see the
 * comment in page-werkstatt.php).
 */
function sa_child_werkstatt_apps() {
	$home = trailingslashit( home_url( '/' ) );
	return array(
		'server' => array(
			array(
				'name'    => 'STAN',
				'what'    => 'Notiz-App',
				'url'     => 'https://stan.studio-avelin.com/',
				'page'    => $home . 'work/stan/',
				'stack'   => array( 'React', 'TypeScript', 'Tailwind', 'Fastify', 'Better Auth', 'PostgreSQL', 'Docker' ),
				'changed' => '2026-10-22',
			),
			array(
				'name'    => 'Travel Planner',
				'what'    => 'Reisen planen, mit der Familie teilen',
				'url'     => 'https://stau.studio-avelin.com/',
				'page'    => $home . 'work/stau/',
				'stack'   => array( 'React', 'Leaflet', 'OpenStreetMap', 'Open-Meteo', 'eigene API' ),
				'changed' => '',
			),
		),
		'desk'   => array(
			array(
				'name'    => 'Training',
				'what'    => 'Trainingstagebuch',
				'where'   => 'läuft lokal',
				'changed' => '2026-10-07',
			),
			array(
				'name'    => 'Books',
				'what'    => 'Meine Bibliothek',
				'where'   => 'Prototyp',
				'changed' => '2026-05-26',
			),
			array(
				'name'    => 'studio-avelin.com',
				'what'    => 'Diese Website',
				'where'   => 'WordPress auf IONOS Webhosting, Deploy über GitHub Actions',
				'changed' => '',
			),
		),
	);
}

/**
 * Is the app reachable? Server-to-server request (no visitor data leaves the
 * browser), cached for five minutes.
 *
 * @param string $url App URL.
 * @return array{up:bool, ms:int, checked:int}
 */
function sa_child_app_status( $url ) {
	$key    = 'sa_status_' . md5( $url );
	$cached = get_transient( $key );
	if ( is_array( $cached ) ) {
		return $cached;
	}
	$start    = microtime( true );
	$response = wp_remote_get(
		$url,
		array(
			'timeout'     => 4,
			'redirection' => 2,
			'user-agent'  => 'studio-avelin.com Werkstatt-Status',
		)
	);
	$ms     = (int) round( ( microtime( true ) - $start ) * 1000 );
	$code   = is_wp_error( $response ) ? 0 : (int) wp_remote_retrieve_response_code( $response );
	$status = array(
		'up'      => $code >= 200 && $code < 400,
		'ms'      => $ms,
		'checked' => time(),
	);
	set_transient( $key, $status, 5 * MINUTE_IN_SECONDS );
	return $status;
}
