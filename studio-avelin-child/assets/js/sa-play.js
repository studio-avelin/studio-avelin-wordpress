/* ===========================================================================
 * Studio Avelin — the playful layer.
 *
 *   1. ⌘K palette        Cmd/Ctrl+K or "/" opens a quick search over pages,
 *                        projects, experiments and the Journal.
 *   2. Easter egg        ↑ ↑ ↓ ↓ ← → ← → B A, or typing "matrix".
 *   3. Flipbook cards    project screenshots cycle while hovered.
 *   4. Hero poster       when home.js picks "poster" for the homepage hero,
 *                        drifting outline type DESIGN. CODE. CREATE.
 *
 * Page transitions (View Transitions API) are CSS only, see sa-play.css.
 * Everything is optional: without JS the site works as before, and with
 * "reduce motion" nothing moves. No external requests.
 * ======================================================================== */
(function () {
  "use strict";

  var DATA = window.SA_PLAY || { items: [], experiments: {} };
  var reduceMotion = !!(window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches);
  var LIME = "199, 240, 0";
  var INK = "237, 237, 237";

  function isTyping(el) {
    if (!el) return false;
    var tag = (el.tagName || "").toLowerCase();
    return tag === "input" || tag === "textarea" || tag === "select" || el.isContentEditable;
  }

  function norm(s) {
    return String(s || "")
      .toLowerCase()
      .normalize("NFD")
      .replace(/[̀-ͯ]/g, "");
  }

  function el(tag, cls, text) {
    var n = document.createElement(tag);
    if (cls) n.className = cls;
    if (text != null) n.textContent = text;
    return n;
  }

  /* ------------------------------------------------------------ 1. ⌘K --- */
  var palette = (function () {
    var root, input, list, items = [], shown = [], active = 0, lastFocus = null;
    var isMac = /Mac|iPhone|iPad/.test(navigator.platform || navigator.userAgent);

    function build() {
      root = el("div", "sa-cmdk");
      root.hidden = true;
      root.setAttribute("role", "dialog");
      root.setAttribute("aria-modal", "true");
      root.setAttribute("aria-label", "Schnellsuche");

      var backdrop = el("div", "sa-cmdk__backdrop");
      backdrop.addEventListener("click", close);

      var panel = el("div", "sa-cmdk__panel");
      var head = el("div", "sa-cmdk__head");
      var mark = el("span", "sa-cmdk__mark", "A/");
      mark.setAttribute("aria-hidden", "true");
      input = el("input", "sa-cmdk__input");
      input.type = "text";
      input.setAttribute("placeholder", "Wohin? Seite, Projekt, Experiment …");
      input.setAttribute("aria-label", "Suchbegriff");
      input.setAttribute("role", "combobox");
      input.setAttribute("aria-expanded", "true");
      input.setAttribute("aria-controls", "sa-cmdk-list");
      input.setAttribute("autocomplete", "off");
      input.setAttribute("spellcheck", "false");
      var esc = el("kbd", "sa-cmdk__esc", "Esc");
      head.appendChild(mark);
      head.appendChild(input);
      head.appendChild(esc);

      list = el("ul", "sa-cmdk__list");
      list.id = "sa-cmdk-list";
      list.setAttribute("role", "listbox");

      var foot = el("div", "sa-cmdk__foot");
      foot.appendChild(el("span", null, "↑↓ auswählen"));
      foot.appendChild(el("span", null, "↵ öffnen"));
      foot.appendChild(el("span", null, (isMac ? "⌘" : "Strg") + " K schließen"));

      panel.appendChild(head);
      panel.appendChild(list);
      panel.appendChild(foot);
      root.appendChild(backdrop);
      root.appendChild(panel);
      document.body.appendChild(root);

      items = (DATA.items || []).map(function (it) {
        return { t: it.t, s: it.s, u: it.u, x: !!it.x, hay: norm(it.t + " " + it.s + " " + (it.k || "")) };
      });

      input.addEventListener("input", render);
      input.addEventListener("keydown", onKey);
    }

    function render() {
      var q = norm(input.value).trim();
      var words = q ? q.split(/\s+/) : [];
      shown = items.filter(function (it) {
        return words.every(function (w) { return it.hay.indexOf(w) !== -1; });
      });
      if (q) {
        shown.sort(function (a, b) {
          var ap = norm(a.t).indexOf(q) === 0 ? 0 : 1;
          var bp = norm(b.t).indexOf(q) === 0 ? 0 : 1;
          return ap - bp;
        });
      }
      active = 0;
      list.textContent = "";
      if (!shown.length) {
        var none = el("li", "sa-cmdk__empty", "Nichts gefunden. Vielleicht im Journal?");
        list.appendChild(none);
        input.removeAttribute("aria-activedescendant");
        return;
      }
      shown.forEach(function (it, i) {
        var li = el("li", "sa-cmdk__item");
        li.id = "sa-cmdk-opt-" + i;
        li.setAttribute("role", "option");
        li.appendChild(el("span", "sa-cmdk__t", it.t));
        li.appendChild(el("span", "sa-cmdk__s", it.s + (it.x ? " ↗" : "")));
        li.addEventListener("mousemove", function () { if (active !== i) { active = i; mark(); } });
        li.addEventListener("click", function () { go(it); });
        list.appendChild(li);
      });
      mark();
    }

    function mark() {
      var nodes = list.querySelectorAll(".sa-cmdk__item");
      for (var i = 0; i < nodes.length; i++) {
        var on = i === active;
        nodes[i].classList.toggle("is-active", on);
        nodes[i].setAttribute("aria-selected", on ? "true" : "false");
        if (on) {
          input.setAttribute("aria-activedescendant", nodes[i].id);
          nodes[i].scrollIntoView({ block: "nearest" });
        }
      }
    }

    function go(it) {
      close();
      if (it.x) window.open(it.u, "_blank", "noopener");
      else window.location.href = it.u;
    }

    function onKey(e) {
      if (e.key === "ArrowDown") { e.preventDefault(); if (shown.length) { active = (active + 1) % shown.length; mark(); } }
      else if (e.key === "ArrowUp") { e.preventDefault(); if (shown.length) { active = (active - 1 + shown.length) % shown.length; mark(); } }
      else if (e.key === "Enter") { e.preventDefault(); if (shown[active]) go(shown[active]); }
      else if (e.key === "Escape") { e.preventDefault(); close(); }
      else if (e.key === "Tab") { e.preventDefault(); } /* keep focus in the dialog */
    }

    function open() {
      if (!root) build();
      if (!root.hidden) return;
      lastFocus = document.activeElement;
      root.hidden = false;
      document.documentElement.classList.add("sa-cmdk-open");
      input.value = "";
      render();
      window.requestAnimationFrame(function () { input.focus(); });
    }

    function close() {
      if (!root || root.hidden) return;
      root.hidden = true;
      document.documentElement.classList.remove("sa-cmdk-open");
      if (lastFocus && lastFocus.focus) lastFocus.focus();
    }

    function toggle() { if (root && !root.hidden) close(); else open(); }

    document.addEventListener("keydown", function (e) {
      if ((e.metaKey || e.ctrlKey) && !e.altKey && (e.key === "k" || e.key === "K")) {
        e.preventDefault();
        toggle();
      } else if (e.key === "/" && !isTyping(e.target) && !e.metaKey && !e.ctrlKey) {
        e.preventDefault();
        open();
      }
    });
    document.addEventListener("click", function (e) {
      var t = e.target.closest && e.target.closest("[data-sa-cmdk-open]");
      if (t) { e.preventDefault(); open(); }
    });

    return { open: open, close: close };
  })();

  /* ------------------------------------------------------- 2. Easter egg --- */
  (function () {
    var KONAMI = ["arrowup", "arrowup", "arrowdown", "arrowdown", "arrowleft", "arrowright", "arrowleft", "arrowright", "b", "a"];
    var WORD = "matrix";
    var keys = [], typed = "";
    var overlay = null, raf = null, closeTimer = null;

    function trigger() {
      if (overlay) return;
      overlay = el("div", "sa-egg");
      overlay.setAttribute("role", "dialog");
      overlay.setAttribute("aria-label", "Matrix");
      var canvas = el("canvas", "sa-egg__canvas");
      var card = el("div", "sa-egg__card");
      card.appendChild(el("span", "sa-egg__k", "Gefunden."));
      card.appendChild(el("p", "sa-egg__p", "Du hast das Matrix-Experiment geweckt."));
      var link = el("a", "sa-egg__link", "Zum Experiment →");
      link.href = (DATA.experiments.matrix && DATA.experiments.matrix.url) || "/experiments/matrix/";
      var btn = el("button", "sa-egg__close", "Schließen");
      btn.type = "button";
      btn.addEventListener("click", stop);
      card.appendChild(link);
      card.appendChild(btn);
      overlay.appendChild(canvas);
      overlay.appendChild(card);
      overlay.addEventListener("click", function (e) { if (e.target === overlay || e.target === canvas) stop(); });
      document.body.appendChild(overlay);
      btn.focus();
      rain(canvas);
      closeTimer = window.setTimeout(stop, 12000);
    }

    function rain(canvas) {
      var ctx = canvas.getContext("2d");
      var dpr = Math.min(window.devicePixelRatio || 1, 2);
      var w = window.innerWidth, h = window.innerHeight, size = 18;
      canvas.width = w * dpr; canvas.height = h * dpr;
      canvas.style.width = w + "px"; canvas.style.height = h + "px";
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      var cols = Math.ceil(w / size), drops = [], chars = "AVELIN/01DESIGNCODECREATE{}<>=+*";
      for (var i = 0; i < cols; i++) drops[i] = Math.random() * -h / size;
      ctx.fillStyle = "#2B2B2B";
      ctx.fillRect(0, 0, w, h);
      ctx.font = "500 15px ui-monospace, Menlo, monospace";
      function step() {
        ctx.fillStyle = "rgba(43, 43, 43, 0.12)";
        ctx.fillRect(0, 0, w, h);
        for (var c = 0; c < cols; c++) {
          var y = drops[c] * size;
          var ch = chars.charAt(Math.floor(Math.random() * chars.length));
          ctx.fillStyle = Math.random() < 0.08 ? "rgb(" + LIME + ")" : "rgba(" + INK + ", 0.55)";
          ctx.fillText(ch, c * size, y);
          if (y > h && Math.random() > 0.975) drops[c] = 0;
          drops[c] += 0.55;
        }
      }
      if (reduceMotion) {
        for (var n = 0; n < 160; n++) step();
        return;
      }
      var last = 0;
      (function loop(now) {
        if (!overlay) return;
        if (now - last > 33) { step(); last = now; }
        raf = window.requestAnimationFrame(loop);
      })(0);
    }

    function stop() {
      if (!overlay) return;
      if (raf) window.cancelAnimationFrame(raf);
      if (closeTimer) window.clearTimeout(closeTimer);
      overlay.remove();
      overlay = null;
    }

    document.addEventListener("keydown", function (e) {
      if (overlay && e.key === "Escape") { stop(); return; }
      if (isTyping(e.target) || e.metaKey || e.ctrlKey || e.altKey) return;
      var k = (e.key || "").toLowerCase();
      keys.push(k);
      if (keys.length > KONAMI.length) keys.shift();
      if (keys.join(",") === KONAMI.join(",")) { keys = []; trigger(); return; }
      if (k.length === 1) {
        typed = (typed + k).slice(-WORD.length);
        if (typed === WORD) { typed = ""; trigger(); }
      }
    });
  })();

  /* ---------------------------------------------------- 3. Flipbook --- */
  function initFlipbooks() {
    if (reduceMotion) return;
    var cards = document.querySelectorAll("[data-sa-frames]");
    Array.prototype.forEach.call(cards, function (visual) {
      var frames;
      try { frames = JSON.parse(visual.getAttribute("data-sa-frames")); } catch (e) { return; }
      var img = visual.querySelector("img");
      if (!img || !frames || frames.length < 2) return;
      var original = img.getAttribute("src");
      var item = visual.closest(".sa-feat__item, .sa-idx__row") || visual;
      var timer = null, i = 0, loaded = false;
      function preload() {
        if (loaded) return;
        loaded = true;
        frames.forEach(function (src) { var p = new Image(); p.src = src; });
      }
      function on() {
        preload();
        if (timer) return;
        i = 0;
        timer = window.setInterval(function () {
          i = (i + 1) % frames.length;
          img.src = frames[i];
        }, 750);
        visual.classList.add("is-flipping");
      }
      function off() {
        if (timer) window.clearInterval(timer);
        timer = null;
        img.src = original;
        visual.classList.remove("is-flipping");
      }
      item.addEventListener("pointerenter", function (e) { if (e.pointerType !== "touch") on(); });
      item.addEventListener("pointerleave", off);
      item.addEventListener("focusin", on);
      item.addEventListener("focusout", off);
    });
  }

  /* ----------------------------------------------------- 4. Hero poster --- */
  function initHeroPoster() {
    if (document.documentElement.getAttribute("data-sa-hero") !== "poster") return;
    var canvas = document.getElementById("sa-hero-canvas");
    if (!canvas || !canvas.getContext) return;
    var ctx = canvas.getContext("2d");
    var wrap = canvas.parentNode;
    var hero = canvas.closest(".sa-hero") || wrap;
    var words = ["DESIGN.", "CODE.", "CREATE."];
    var w = 0, h = 0, t = Math.random() * 100, last = 0, raf = null, running = false, visible = true;

    function resize() {
      var r = wrap.getBoundingClientRect();
      var dpr = Math.min(window.devicePixelRatio || 1, 2);
      w = Math.max(1, r.width); h = Math.max(1, r.height);
      canvas.width = Math.round(w * dpr); canvas.height = Math.round(h * dpr);
      canvas.style.width = w + "px"; canvas.style.height = h + "px";
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    }

    function draw() {
      ctx.clearRect(0, 0, w, h);
      /* Fit the longest word into the right half, so nothing is cut off. */
      var left = w * (w < 900 ? 0.08 : 0.5);
      var room = w - left - w * 0.04;
      ctx.font = "300 100px Poppins, sans-serif";
      var widest = Math.max.apply(null, words.map(function (wd) { return ctx.measureText(wd).width; }));
      var size = Math.min(h * 0.24, (room / widest) * 100 * 0.94);
      ctx.font = "300 " + size + "px Poppins, sans-serif";
      ctx.textAlign = "left";
      ctx.lineWidth = 1.5;
      var tt = t * 0.08;
      var drift = room * 0.04;
      words.forEach(function (word, i) {
        var y = h * 0.26 + (i + 0.8) * size * 1.02;
        var x = left + drift + Math.sin(tt + i * 1.7) * drift;
        ctx.strokeStyle = "rgba(" + INK + ", 0.24)";
        ctx.strokeText(word, x, y);
      });
      /* The lime bar stays inside the poster area, under one of the words. */
      var row = (Math.sin(tt * 0.7) + 1) / 2 * 2;
      var bx = left + drift + (Math.sin(tt * 1.3) + 1) / 2 * (room * 0.35);
      var by = h * 0.26 + (row + 0.8) * size * 1.02 + size * 0.14;
      ctx.fillStyle = "rgba(" + LIME + ", 0.85)";
      ctx.fillRect(bx, by, size * 0.9, Math.max(3, size * 0.05));
    }

    function frame(now) {
      if (!running) return;
      if (!last || now - last >= 30) {
        t += last ? Math.min(0.05, (now - last) / 1000) : 0.016;
        last = now;
        draw();
      }
      raf = window.requestAnimationFrame(frame);
    }
    function start() { if (running || reduceMotion || !visible || document.hidden) return; running = true; last = 0; raf = window.requestAnimationFrame(frame); }
    function stop() { running = false; if (raf) window.cancelAnimationFrame(raf); raf = null; }

    resize();
    draw(); /* still frame first, and the only one with reduced motion */
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(draw);
    start();

    var timer = null;
    window.addEventListener("resize", function () {
      if (timer) window.clearTimeout(timer);
      timer = window.setTimeout(function () { resize(); draw(); }, 160);
    }, { passive: true });
    document.addEventListener("visibilitychange", function () { if (document.hidden) stop(); else start(); });
    if ("IntersectionObserver" in window) {
      new IntersectionObserver(function (entries) {
        visible = entries[0].isIntersecting;
        if (visible) start(); else stop();
      }).observe(hero);
    }
  }

  function boot() {
    initFlipbooks();
    initHeroPoster();
  }

  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", boot);
  else boot();

  window.saPalette = palette;
})();
