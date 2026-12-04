# Studio Avelin Child Theme

Child theme for **Twenty Twenty-Four**. German-only Ich-Marke site for
studio-avelin.com (rebuilt 2026-09).

## Upload

Upload the folder `studio-avelin-child/` to:

    /wp-content/themes/studio-avelin-child/

Requirements: the parent theme **Twenty Twenty-Four** must be installed (it does
not need to be activated). Then activate "Studio Avelin Child" under
Appearance > Themes.

Use `../deploy.sh` (production) or `../deploy-staging.sh` (staging) to push the
maintained files over SFTP.

## Routing

`functions.php` renders most routes itself via a `template_redirect` hook:

    /                         front-page.php (personal showcase homepage)
    /work/                    page-work.php ("Arbeiten": Web-Projekte + Apps)
    /work/<slug>/             page-work-<slug>.php  (project notes; unknown slug → 301 /work/)
    /about-me/                page-about-me.php
    /experiments/             page-experiments.php
    /impressum/, /datenschutzerklaerung/

Since 2026-11-30 the site is a non-commercial showcase (no services, no
enquiries). Retired routes answer with 301: /services/ → /work/,
/contact/ and /kontakt/ → /, /work/baeckerei-curfs/ → /work/.
/journal/* → 301 to https://michaelfiebus.de/.

The homepage template is standalone: it prints its own `<head>`, calls
`wp_head()` / `wp_body_open()` / `wp_footer()` and deliberately does **not** call
`get_header()` / `get_footer()`, so the Twenty Twenty-Four block header/footer
never appears.

## Files

    style.css                 Theme header + global brand tokens
    functions.php             Routing, redirects, meta, project data (sa_child_projects), SMTP
    front-page.php            Homepage (hero, featured work, about teaser, closing band)
    theme.json                Brand palette / typography for the block editor
    parts/sa-header.php       Flat header: A/ wordmark, nav (Arbeiten, Über mich)
    parts/sa-footer.php       Editorial footer
    assets/css/sa-index.css   Werkstatt-Index: catalogue list, "Gerade" cells
    assets/js/sa-index.js     Filters for the index on /work/
    parts/sa-project-note.php Shared project-note renderer for /work/<slug>/
    assets/css/               sa-base.css (chrome), home.css (homepage), pages.css (inner pages)
    assets/js/home.js         Reveals, sticky header, sliding nav indicator, mobile nav, hero drift
    assets/img/favicons/      Favicon set (lime variant) + site.webmanifest
    assets/img/portrait.jpg   Portrait used on the homepage and About page

## Editing content

All shown work lives in `sa_child_projects()` in functions.php (groups `web`
and `apps`; `home => true` features an entry on the homepage). Header/footer navigation is
hardcoded in `parts/sa-header.php` and `parts/sa-footer.php`.

## Brand

- Colours: Off White `#F2F2F2`, Charcoal `#3D3D3D`, Lime `#C7F000`
- Type: Poppins (display), Raleway (body)
- Animations are deliberately restrained: scroll reveals, hover transitions and a
  single hero-portrait drift, all disabled under `prefers-reduced-motion`.
