// Renders the 1200×630 sharing images in studio-avelin-child/assets/img/og/.
//
//   node tools/og/render.mjs                       # uses https://studio-avelin.com
//   OG_BASE=http://localhost:8099 node tools/og/render.mjs
//
// Needs Playwright with Chromium (npm i -D playwright && npx playwright install chromium).
// Look: Charcoal background, Off-White type, Lime as the single accent, Poppins
// from the theme. The right side shows either a project screenshot, a live
// element of the page (Werkstatt diagram, experiment canvas) or the A/ mark.
import { chromium } from 'playwright';
import { writeFileSync, mkdirSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import path from 'node:path';

const here = path.dirname(fileURLToPath(import.meta.url));
const theme = path.resolve(here, '../../studio-avelin-child');
const out = path.join(theme, 'assets/img/og');
const tmp = path.join(here, '.tmp');
const BASE = (process.env.OG_BASE || 'https://studio-avelin.com').replace(/\/$/, '');

// visual: { img } = theme image, { grab: [path, selector] } = element of the live page, null = A/ mark
const pages = [
  { key: 'home', kicker: 'Digital Artist · Apps & Web', title: 'Design. Code. Create.', sub: 'Michael Fiebus' },
  { key: 'work', kicker: 'Arbeiten', title: 'Gestaltet und selbst gebaut.', sub: 'Web-Projekte und Apps' },
  { key: 'about-me', kicker: 'Über mich', title: 'Ich baue mir die Werkzeuge, die mir fehlen.', sub: 'Michael Fiebus' },
  { key: 'experiments', kicker: 'Experimente', title: 'Ideen im Entstehen.', sub: 'Code und Gestaltung im Browser', grab: ['/experiments/', '.sa-exp-card__link'] },
  { key: 'werkstatt', kicker: 'Werkstatt', title: 'Was auf meinem Server läuft.', sub: 'Ein Server, mehrere Apps', grab: ['/werkstatt/', '.sa-ws-diagram svg'], fit: 'contain' },
  { key: 'stan', kicker: 'App · Eigenes Projekt', title: 'STAN', sub: 'Studio Avelin Notes', img: 'work/stan/overview.jpg' },
  { key: 'stau', kicker: 'App · Eigenes Projekt', title: 'Travel Planner', sub: 'Reisen planen, mit der Familie teilen', img: 'work/stau/dashboard.jpg' },
  { key: 'hawaiimassage', kicker: 'Webdesign', title: 'Hawaiimassage zu Hause', sub: 'Website für eine Bekannte', img: 'work/hawaiimassage/screen.jpg' },
  { key: 'exp-avelin-signal-grid', kicker: 'Experiment', title: 'Avelin Signal Grid', sub: 'Canvas-Studie', grab: ['/experiments/avelin-signal-grid/', '.sa-exp-stage'] },
  { key: 'exp-poster-generator', kicker: 'Experiment', title: 'Poster-Generator', sub: 'Gestaltungswerkzeug', grab: ['/experiments/poster-generator/', '.sa-exp-stage'] },
];

const font = (w, f) => `@font-face{font-family:Poppins;font-weight:${w};src:url(file://${theme}/assets/fonts/${f}) format('woff2')}`;

function html(p, visualSrc) {
  const long = p.title.length > 22;
  const visual = visualSrc
    ? `<div class="shot${p.fit === 'contain' ? ' contain' : ''}"><img src="${visualSrc}"></div>`
    : `<div class="mark">A<span>/</span></div>`;
  return `<!doctype html><html><head><meta charset="utf-8"><style>
${font(300, 'poppins-300-latin.woff2')}${font(500, 'poppins-500-latin.woff2')}
*{margin:0;box-sizing:border-box}
body{width:1200px;height:630px;background:#2B2B2B;color:#F2F2F2;font-family:Poppins,sans-serif;position:relative;overflow:hidden}
.txt{position:absolute;left:72px;top:0;bottom:0;width:${visualSrc ? 440 : 640}px;display:flex;flex-direction:column;justify-content:center;gap:18px}
.brand{font-weight:500;font-size:22px;display:flex;gap:10px}.brand b{color:#C7F000;font-weight:500}
.kicker{font-size:15px;letter-spacing:.12em;text-transform:uppercase;color:#C9CBCF;display:flex;align-items:center;gap:10px;margin-top:40px}
.kicker:before{content:"";width:9px;height:9px;border-radius:50%;background:#C7F000}
h1{font-weight:300;font-size:${long ? 54 : p.title.length > 10 ? 64 : 92}px;line-height:1.05;letter-spacing:-.03em}
.sub{font-weight:300;font-size:24px;color:#A3A6AB}
.shot{position:absolute;left:560px;top:84px;width:760px;height:462px;border-radius:18px;overflow:hidden;box-shadow:0 30px 80px rgba(0,0,0,.45);border:1px solid rgba(237,237,237,.12);background:#333}
.shot img{display:block;width:100%;height:100%;object-fit:cover;object-position:top left}
.shot.contain{background:#2B2B2B;padding:24px;width:580px;right:auto}.shot.contain img{object-fit:contain;object-position:left center}
.mark{position:absolute;right:70px;top:50%;transform:translateY(-52%);font-weight:300;font-size:420px;letter-spacing:-.06em;color:rgba(237,237,237,.08);line-height:1}
.mark span{color:#C7F000;opacity:.9}
.line{position:absolute;left:72px;bottom:64px;width:56px;height:4px;background:#C7F000}
</style></head><body>
<div class="txt"><div class="brand"><b>A/</b> Studio Avelin</div><div class="kicker">${p.kicker}</div><h1>${p.title}</h1><div class="sub">${p.sub}</div></div>
${visual}<div class="line"></div></body></html>`;
}

mkdirSync(tmp, { recursive: true });
mkdirSync(out, { recursive: true });
const browser = await chromium.launch();
const page = await browser.newPage({ viewport: { width: 1200, height: 630 }, deviceScaleFactor: 1 });
const grabber = await browser.newPage({ viewport: { width: 1440, height: 900 }, deviceScaleFactor: 2 });

for (const p of pages) {
  let visual = p.img ? `file://${theme}/assets/img/${p.img}` : null;
  if (p.grab) {
    await grabber.goto(BASE + p.grab[0], { waitUntil: 'networkidle' });
    await grabber.addStyleTag({ content: '.sa-reveal{opacity:1!important;transform:none!important}.cmplz-cookiebanner{display:none!important}' });
    await grabber.waitForTimeout(1500);
    const file = path.join(tmp, p.key + '.png');
    await grabber.locator(p.grab[1]).first().screenshot({ path: file });
    visual = `file://${file}`;
  }
  const f = path.join(tmp, p.key + '.html');
  writeFileSync(f, html(p, visual));
  await page.goto('file://' + f, { waitUntil: 'load' });
  await page.evaluate(() => document.fonts.ready);
  await page.screenshot({ path: path.join(out, p.key + '.jpg'), type: 'jpeg', quality: 86 });
  console.log('og/' + p.key + '.jpg');
}
await browser.close();
