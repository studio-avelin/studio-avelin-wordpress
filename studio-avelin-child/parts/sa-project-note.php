<?php
/**
 * Studio Avelin – shared project note renderer.
 *
 * Expects $sa_project (array) before including this part:
 *   title, summary, status, role, stack, state
 *   sections: array of array( 'heading' => string, 'text' => array of paragraphs ).
 *     Fixed order for every project: Worum es geht / Was ich gestaltet habe /
 *     Was ich gebaut habe / Eine Entscheidung und warum. Empty sections are skipped.
 *   description (array of paragraphs, legacy fallback when there are no sections)
 *   link (url|''), link_display, link_label, link_term (optional, Standard: 'Live')
 *   hero (image url|''), hero_alt (optional)
 *   gallery: array of image urls, or of array( 'src', 'alt', 'caption' ) –
 *     3–4 screenshots per project. Empty: no gallery.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( empty( $sa_project ) || ! is_array( $sa_project ) ) {
	return;
}

$sa_hero_img  = ! empty( $sa_project['hero'] ) ? $sa_project['hero'] : '';
$sa_gallery   = ! empty( $sa_project['gallery'] ) && is_array( $sa_project['gallery'] ) ? $sa_project['gallery'] : array();
$sa_home_base = trailingslashit( home_url( '/' ) );
$sa_link_ext  = ! empty( $sa_project['link'] ) && 0 === strpos( $sa_project['link'], 'http' );
// Shared names with the project card, so the card morphs into this page.
$sa_vt        = sanitize_title( basename( sa_child_request_path() ) );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class( array( 'sa-subpage', 'sa-front', 'sa-projectnote' ) ); ?>>
<?php wp_body_open(); ?>

<a class="sa-skip" href="#sa-pn-main">Zum Inhalt springen</a>

<?php get_template_part('parts/sa-header'); ?>

<main id="sa-pn-main" class="sa-pn">
  <div class="sa-shell">

    <header class="sa-pn__head sa-reveal">
      <span class="sa-sec-kicker">Projektnotiz</span>
      <h1 class="sa-pn__title" style="view-transition-name: sa-title-<?php echo esc_attr( $sa_vt ); ?>"><?php echo esc_html( $sa_project['title'] ); ?></h1>
      <?php if ( ! empty( $sa_project['subtitle'] ) ) : ?>
        <p class="sa-pn__subtitle"><?php echo esc_html( $sa_project['subtitle'] ); ?></p>
      <?php endif; ?>
      <p class="sa-pn__lead"><?php echo esc_html( $sa_project['summary'] ); ?></p>
      <div class="sa-pn__meta">
        <span class="sa-pn__pill"><span class="sa-pn__pill-dot" aria-hidden="true"></span><?php echo esc_html( $sa_project['status'] ); ?></span>
        <?php if ( ! empty( $sa_project['link'] ) ) : ?>
          <a class="sa-textlink" href="<?php echo esc_url( $sa_project['link'] ); ?>"<?php echo $sa_link_ext ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
            <?php echo esc_html( $sa_project['link_label'] ); ?> <span aria-hidden="true">&rarr;</span>
          </a>
        <?php endif; ?>
      </div>
    </header>

    <?php if ( $sa_hero_img ) : ?>
      <figure class="sa-pn__hero sa-reveal" style="view-transition-name: sa-shot-<?php echo esc_attr( $sa_vt ); ?>">
        <img src="<?php echo esc_url( $sa_hero_img ); ?>" alt="<?php echo esc_attr( ! empty( $sa_project['hero_alt'] ) ? $sa_project['hero_alt'] : trim( $sa_project['title'] . ( ! empty( $sa_project['subtitle'] ) ? ' – ' . $sa_project['subtitle'] : '' ) ) ); ?>" loading="eager" />
      </figure>
    <?php else : ?>
      <div class="sa-pn__hero sa-pn__hero--placeholder sa-reveal" aria-hidden="true" style="view-transition-name: sa-shot-<?php echo esc_attr( $sa_vt ); ?>">
        <span class="sa-pn__chrome"><span></span><span></span><span></span></span>
        <span class="sa-pn__ph"><?php echo esc_html( $sa_project['title'] ); ?></span>
      </div>
    <?php endif; ?>

    <div class="sa-pn__body">
      <div class="sa-pn__text sa-reveal">
        <?php if ( ! empty( $sa_project['sections'] ) ) : ?>
          <?php foreach ( $sa_project['sections'] as $sa_section ) : ?>
            <?php if ( empty( $sa_section['text'] ) ) { continue; } ?>
            <h2 class="sa-sec-kicker sa-pn__h"><?php echo esc_html( $sa_section['heading'] ); ?></h2>
            <?php foreach ( (array) $sa_section['text'] as $sa_paragraph ) : ?>
              <p><?php echo esc_html( $sa_paragraph ); ?></p>
            <?php endforeach; ?>
          <?php endforeach; ?>
        <?php else : ?>
          <?php foreach ( (array) ( $sa_project['description'] ?? array() ) as $sa_paragraph ) : ?>
            <p><?php echo esc_html( $sa_paragraph ); ?></p>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <aside class="sa-pn__facts sa-reveal">
        <dl>
          <div><dt>Status</dt><dd><?php echo esc_html( $sa_project['status'] ); ?></dd></div>
          <div><dt>Rolle</dt><dd><?php echo esc_html( $sa_project['role'] ); ?></dd></div>
          <div><dt>Stack</dt><dd><?php echo esc_html( $sa_project['stack'] ); ?></dd></div>
          <div><dt>Stand</dt><dd><?php echo esc_html( $sa_project['state'] ); ?></dd></div>
          <?php if ( ! empty( $sa_project['link'] ) ) : ?>
            <div><dt><?php echo esc_html( ! empty( $sa_project['link_term'] ) ? $sa_project['link_term'] : 'Live' ); ?></dt><dd><a class="sa-textlink" href="<?php echo esc_url( $sa_project['link'] ); ?>"<?php echo $sa_link_ext ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo esc_html( $sa_project['link_display'] ); ?> <span aria-hidden="true">&rarr;</span></a></dd></div>
          <?php endif; ?>
        </dl>
      </aside>
    </div>

    <?php if ( $sa_gallery ) : ?>
      <div class="sa-pn__gallery sa-reveal">
        <?php foreach ( $sa_gallery as $sa_img ) : ?>
          <?php
          $sa_img = is_array( $sa_img ) ? $sa_img : array( 'src' => $sa_img );
          $sa_cap = isset( $sa_img['caption'] ) ? $sa_img['caption'] : '';
          ?>
          <figure<?php echo $sa_cap ? ' class="has-caption"' : ''; ?>>
            <img src="<?php echo esc_url( $sa_img['src'] ); ?>" alt="<?php echo esc_attr( isset( $sa_img['alt'] ) ? $sa_img['alt'] : '' ); ?>" loading="lazy" />
            <?php if ( $sa_cap ) : ?><figcaption><?php echo esc_html( $sa_cap ); ?></figcaption><?php endif; ?>
          </figure>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <div class="sa-pn__foot sa-reveal">
      <a class="sa-textlink" href="<?php echo esc_url( $sa_home_base . 'work/' ); ?>"><span aria-hidden="true">&larr;</span> Zurück zu den Arbeiten</a>
      <a class="sa-textlink" href="<?php echo esc_url( $sa_home_base . 'about-me/' ); ?>">Über mich <span aria-hidden="true">&rarr;</span></a>
    </div>

  </div>
</main>

<?php get_template_part('parts/sa-footer'); ?>

<?php wp_footer(); ?>
</body>
</html>
