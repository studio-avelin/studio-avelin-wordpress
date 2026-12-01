# OG-Bilder

Erzeugt die Vorschaubilder (1200×630) für Links in `studio-avelin-child/assets/img/og/`.
Welche Seite welches Bild bekommt, regelt `sa_child_social_image_url()` in `functions.php`.

```bash
npm i -D playwright && npx playwright install chromium
node tools/og/render.mjs
```

Standardmäßig werden Werkstatt-Diagramm und Experiment-Canvas von https://studio-avelin.com
abfotografiert. Für eine lokale Installation: `OG_BASE=http://localhost:8099 node tools/og/render.mjs`.
Neue Seite: Eintrag in `pages` ergänzen, Schlüssel wie in `sa_child_social_image_url()`.
