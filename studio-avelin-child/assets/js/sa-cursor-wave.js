/* ===========================================================================
   Studio Avelin – cursor wave (all pages)
   A calm lime line follows the mouse across the whole site. The line lives in
   page coordinates, so it stays with the content while scrolling. Over the dark
   homepage hero the hero canvas draws its own line, so this layer pauses there.
   Off for touch-only devices and for prefers-reduced-motion.
   =========================================================================== */
(function () {
  "use strict";

  if (!window.matchMedia) return;
  if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;
  if (!window.matchMedia("(hover: hover) and (pointer: fine)").matches) return;

  var LIME = "182, 255, 0";
  var INK = "17, 17, 17";
  var LIFE = 2.2;               /* seconds a point of the line lives */

  var canvas, ctx, dpr = 1, vw = 0, vh = 0;
  var trail = [];               /* {x, y, age, s} in page coordinates */
  var head = { x: 0, y: 0, vx: 0, vy: 0, init: false };
  var target = { x: 0, y: 0 };
  var active = false;           /* pointer currently feeding the line */
  var running = false, last = 0, t = 0;
  /* Autopilot: after a few idle seconds the line sets off on its own, like in
     the hero. Any mouse movement takes over again. */
  var IDLE_MS = 4000;
  var lastInput = (window.performance || Date).now();
  var auto = false, autoT = 0;

  function setup() {
    canvas = document.createElement("canvas");
    canvas.className = "sa-cursor-wave";
    canvas.setAttribute("aria-hidden", "true");
    canvas.style.cssText =
      "position:fixed;inset:0;width:100vw;height:100vh;pointer-events:none;z-index:2147483000;";
    document.body.appendChild(canvas);
    ctx = canvas.getContext("2d");
    resize();
    window.addEventListener("resize", resize, { passive: true });
    document.addEventListener("pointermove", onMove, { passive: true });
    document.addEventListener("pointerleave", function () { active = false; }, { passive: true });
    window.addEventListener("blur", function () { active = false; });
    window.setInterval(function () { if (!running && wantsAuto()) start(); }, 1000);
    document.addEventListener("visibilitychange", function () { if (!document.hidden && wantsAuto()) start(); });
  }

  function heroInView() {
    var h = document.querySelector(".sa-hero--dark");
    if (!h) return false;
    var r = h.getBoundingClientRect();
    return r.bottom > vh * 0.35 && r.top < vh * 0.65;   /* hero has its own autopilot */
  }

  function wantsAuto() {
    /* idle = no pointer movement for IDLE_MS, even if the mouse rests on the page */
    return !document.hidden &&
      (window.performance || Date).now() - lastInput > IDLE_MS && !heroInView();
  }

  function resize() {
    vw = window.innerWidth; vh = window.innerHeight;
    dpr = Math.min(window.devicePixelRatio || 1, 2);
    canvas.width = Math.round(vw * dpr);
    canvas.height = Math.round(vh * dpr);
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
  }

  function overHero(e) {
    var el = e.target;
    return !!(el && el.closest && el.closest(".sa-hero--dark"));
  }

  function onMove(e) {
    if (e.pointerType && e.pointerType !== "mouse" && e.pointerType !== "pen") return;
    if (overHero(e)) { active = false; return; }
    var px = e.clientX + window.scrollX, py = e.clientY + window.scrollY;
    lastInput = (window.performance || Date).now();
    /* (re)entering or taking over from the autopilot: start where the pointer is */
    if (!head.init || !active || auto) { head.x = px; head.y = py; head.vx = head.vy = 0; head.init = true; }
    auto = false;
    target.x = px; target.y = py;
    active = true;
    start();
  }

  function start() {
    if (running) return;
    running = true; last = 0;
    window.requestAnimationFrame(frame);
  }

  function frame(now) {
    var dt = last ? Math.min(0.05, (now - last) / 1000) : 0.016;
    last = now; t += dt;
    update(dt);
    draw();
    /* sleep when there is nothing left to draw */
    if (!active && !auto && !trail.length) { running = false; ctx.clearRect(0, 0, vw, vh); return; }
    window.requestAnimationFrame(frame);
  }

  function update(dt) {
    var wasAuto = auto;
    auto = wantsAuto();
    if (auto) active = false;
    if (auto) {
      if (!wasAuto && !head.init) {
        head.x = window.scrollX + vw * 0.5; head.y = window.scrollY + vh * 0.5; head.init = true;
      }
      /* slow lissajous drift through the current viewport */
      autoT += dt * 0.32;
      target.x = window.scrollX + vw * (0.5 + Math.sin(autoT) * 0.38);
      target.y = window.scrollY + vh * (0.5 + Math.sin(autoT * 1.7 + 1.1) * 0.32);
    }
    var stiff = auto ? 3.2 : 13;
    var px = head.x, py = head.y;
    head.vx += (target.x - head.x) * stiff * stiff * dt;
    head.vy += (target.y - head.y) * stiff * stiff * dt;
    var damp = Math.exp(-dt * stiff * 1.55);
    head.vx *= damp; head.vy *= damp;
    head.x += head.vx * dt; head.y += head.vy * dt;
    var speed = Math.sqrt(head.vx * head.vx + head.vy * head.vy);
    if ((active || auto) && Math.abs(head.x - px) + Math.abs(head.y - py) > 0.6) {
      trail.push({ x: head.x, y: head.y, age: 0, s: Math.min(1, speed / 900), e: auto ? 0.75 : 1 });
    }
    for (var i = trail.length - 1; i >= 0; i--) {
      trail[i].age += dt;
      if (trail[i].age > LIFE) trail.splice(i, 1);
    }
    if (trail.length > 200) trail.splice(0, trail.length - 200);
  }

  function smoothPath(pts) {
    ctx.moveTo(pts[0].x, pts[0].y);
    for (var i = 1; i < pts.length - 1; i++) {
      ctx.quadraticCurveTo(pts[i].x, pts[i].y, (pts[i].x + pts[i + 1].x) / 2, (pts[i].y + pts[i + 1].y) / 2);
    }
    ctx.lineTo(pts[pts.length - 1].x, pts[pts.length - 1].y);
  }

  function draw() {
    ctx.clearRect(0, 0, vw, vh);
    var n = trail.length;
    if (n < 4) return;
    var sx = window.scrollX, sy = window.scrollY, pts = [], i;
    for (i = 0; i < n; i++) {
      var p = trail[i], a = trail[Math.max(0, i - 2)], b = trail[Math.min(n - 1, i + 2)];
      var nx = -(b.y - a.y), ny = b.x - a.x, len = Math.sqrt(nx * nx + ny * ny) || 1;
      var life = 1 - p.age / LIFE;
      var amp = (1.5 + p.s * 5) * Math.min(1, life * 1.4);
      var o = Math.sin(i * 0.09 - t * 1.6) * amp;
      pts.push({ x: p.x - sx + (nx / len) * o, y: p.y - sy + (ny / len) * o, life: life, e: p.e || 1 });
    }
    ctx.save();
    ctx.lineCap = "round";
    ctx.lineJoin = "round";
    var chunk = 6;
    for (i = 0; i < n - 1; i += chunk) {
      var seg = pts.slice(i, Math.min(n, i + chunk + 1));
      if (seg.length < 2) continue;
      var lf = Math.min(1, seg[seg.length - 1].life * 1.6) * seg[seg.length - 1].e;
      var fadeIn = 0.35 + 0.65 * Math.min(1, (n - 1 - i) / 10);
      /* a faint dark edge keeps the lime readable on the light pages */
      ctx.beginPath(); smoothPath(seg);
      ctx.strokeStyle = "rgba(" + INK + ", " + (0.14 * lf * fadeIn).toFixed(3) + ")";
      ctx.lineWidth = 3.4;
      ctx.stroke();
      ctx.beginPath(); smoothPath(seg);
      ctx.strokeStyle = "rgba(" + LIME + ", " + (0.95 * lf * fadeIn).toFixed(3) + ")";
      ctx.lineWidth = 1.8;
      ctx.stroke();
    }
    ctx.restore();
  }

  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", setup);
  else setup();
})();
