/* Aria Seif Group. Vanilla JS, no dependencies. */
(() => {
  'use strict';

  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
  const clamp = (v, a, b) => Math.min(b, Math.max(a, v));
  const lerp = (a, b, t) => a + (b - a) * t;
  const easeInOutCubic = (t) => (t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2);
  const mqReduce = matchMedia('(prefers-reduced-motion: reduce)');
  const mqFine = matchMedia('(hover: hover) and (pointer: fine)');
  const mqMobile = matchMedia('(max-width: 640px)');
  const mqStack = matchMedia('(min-width: 1001px) and (min-height: 761px)');
  // Phones held sideways (and very short windows): the hero and popovers switch to their compact forms.
  const mqShort = matchMedia('(max-height: 500px) and (orientation: landscape)');
  // Where a popover anchored to the bar would not fit, it opens as a bottom sheet instead.
  const mqSheet = matchMedia('(max-width: 640px), (max-height: 500px) and (orientation: landscape)');
  const reduce = () => mqReduce.matches;
  const saveData = !!(navigator.connection && navigator.connection.saveData);
  const DATA = JSON.parse(($('#site-data') || { textContent: '{}' }).textContent || '{}');
  const MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
  const navH = () => ($('[data-nav]') ? $('[data-nav]').offsetHeight : 74);

  /* Background footage: one rendition per screen class, WebM (VP9) where it plays and MP4 (H.264) elsewhere.
     Large desktops get 1440p, laptops and tablets 1080p, phones 720p (a portrait crop when held upright). */
  const canVideo = () => !reduce() && !saveData;
  const webm = (() => { const v = document.createElement('video'); return !!v.canPlayType && v.canPlayType('video/webm; codecs="vp9"') !== ''; })();
  function wanted() {
    const w = window.innerWidth, h = window.innerHeight;
    const phone = Math.min(screen.width, screen.height) <= 500 || w <= 640;
    if (phone) return h > w ? 'portrait' : '720';
    return w >= 1920 ? '1440' : '1080';
  }
  // Of the renditions this video offers (data-sizes), the wanted one, or else the largest that is not bigger than it.
  function rendition(v) {
    const have = (v.dataset.sizes || '').split(',').filter(Boolean);
    if (!have.length) return '';
    const want = wanted();
    if (have.includes(want)) return want;
    const cap = want === 'portrait' ? 720 : +want;
    const wide = have.filter((r) => r !== 'portrait').map(Number).sort((x, y) => x - y);
    if (!wide.length) return have[0];
    const fit = wide.filter((r) => r <= cap);
    return String(fit.length ? fit[fit.length - 1] : wide[0]);
  }
  /* Footage waits until the first view has painted (the posters are already on screen), so the first moments
     of the connection go to the page itself. Videos asked for before that start as soon as it is released. */
  let footageOk = false;
  const waiting = new Set(), onFootage = [];
  function releaseFootage() {
    if (footageOk) return;
    footageOk = true;
    onFootage.splice(0).forEach((fn) => fn());
    waiting.forEach((v) => playVideo(v));
    waiting.clear();
  }
  function loadVideo(v, auto) {
    if (!v || !canVideo() || !footageOk) return null;
    if (!v.getAttribute('src')) {
      const r = rendition(v);
      if (!r) return null;
      v.preload = auto ? 'auto' : 'metadata';
      v.dataset.rendition = r;
      v.src = `${v.dataset.video}-${r}.${webm ? 'webm' : 'mp4'}?v=${v.dataset.v || 1}`;
    }
    return v;
  }
  function playVideo(v, auto = true) {
    if (!footageOk) { if (v && canVideo()) waiting.add(v); return; }
    if (!loadVideo(v, auto)) return;
    const p = v.play();
    if (p && p.catch) p.catch(() => {});
  }
  $$('video[data-video]').forEach((v) => v.addEventListener('playing', () => v.classList.add('is-playing')));
  // A phone turned on its side, or a window dragged across the desktop breakpoint: loaded videos switch rendition.
  let rdTimer = 0;
  addEventListener('resize', () => {
    clearTimeout(rdTimer);
    rdTimer = setTimeout(() => {
      $$('video[data-video][src]').forEach((v) => {
        if (v.dataset.rendition === rendition(v)) return;
        const wasPlaying = !v.paused;
        v.classList.remove('is-playing'); v.removeAttribute('src'); v.load();
        if (wasPlaying) playVideo(v);
      });
    }, 400);
  });

  /* Shared state (per tab) */
  const store = (() => {
    const KEY = 'ariaseif:v1';
    let s = { planning: '', city: '', startLabel: '', budget: '', materials: {} };
    try {
      const raw = sessionStorage.getItem(KEY);
      if (raw) s = Object.assign(s, JSON.parse(raw));
    } catch (e) { /* storage unavailable */ }
    const subs = new Set();
    return {
      get: () => s,
      set(patch, source) {
        s = Object.assign({}, s, patch);
        try { sessionStorage.setItem(KEY, JSON.stringify(s)); } catch (e) { /* ignore */ }
        subs.forEach((f) => f(s, source));
      },
      on: (f) => subs.add(f),
    };
  })();

  /* One rAF loop shared by everything that needs per-frame work */
  const ticker = (() => {
    const fns = new Set();
    let raf = 0;
    const loop = (t) => {
      fns.forEach((f) => f(t));
      raf = fns.size ? requestAnimationFrame(loop) : 0;
    };
    return {
      add(f) { fns.add(f); if (!raf) raf = requestAnimationFrame(loop); },
      remove(f) { fns.delete(f); },
    };
  })();

  /* Elements outside an open overlay become inert */
  function setInert(on, except) {
    ['#main', '.footer', '[data-nav]'].forEach((sel) => {
      const el = $(sel);
      if (!el || (except && except.includes(sel))) return;
      if (on) el.setAttribute('inert', ''); else el.removeAttribute('inert');
    });
  }

  /* ---------------------------------------------------------------- cursor */
  function initCursor() {
    const el = $('.cursor');
    if (!el) return;
    let x = -100, y = -100, tx = -100, ty = -100, shown = false, on = false;
    const hot = 'a, button, label, select, summary, [role="button"], .card-open, .thumb, .field';
    const hide = () => { shown = false; el.classList.remove('is-on', 'is-down'); };
    const tick = () => {
      x += (tx - x) * 0.38; y += (ty - y) * 0.38;
      el.style.transform = `translate3d(${x.toFixed(1)}px, ${y.toFixed(1)}px, 0)`;
    };
    // The custom cursor exists only while the primary pointer is a mouse. A touch screen, or a laptop
    // switched into a device emulator, gets the native behaviour back immediately.
    const enable = () => {
      if (on || !mqFine.matches || reduce()) return;
      on = true; document.documentElement.classList.add('has-cursor'); ticker.add(tick);
    };
    const disable = () => {
      if (!on) return;
      on = false; hide(); document.documentElement.classList.remove('has-cursor'); ticker.remove(tick);
    };
    addEventListener('pointermove', (e) => {
      if (!on) return;
      if (e.pointerType && e.pointerType !== 'mouse') { hide(); return; }
      tx = e.clientX; ty = e.clientY;
      if (!shown) { x = tx; y = ty; shown = true; el.classList.add('is-on'); }
      const t = e.target instanceof Element ? e.target : null;
      el.classList.toggle('is-text', !!(t && t.closest('input:not([type="checkbox"]):not([type="radio"]), textarea')));
      el.classList.toggle('is-hover', !!(t && t.closest(hot)));
    }, { passive: true });
    addEventListener('pointerdown', (e) => {
      if (!on) return;
      if (e.pointerType !== 'mouse') { hide(); return; }
      el.classList.add('is-down');
    }, { passive: true });
    addEventListener('pointerup', () => el.classList.remove('is-down'), { passive: true });
    document.documentElement.addEventListener('pointerleave', hide);
    mqFine.addEventListener('change', () => (mqFine.matches ? enable() : disable()));
    mqReduce.addEventListener('change', () => (reduce() ? disable() : enable()));
    enable();
  }

  /* ------------------------------------------------------------------- nav */
  function initNav() {
    const nav = $('[data-nav]');
    if (!nav) return;
    const sentinel = document.createElement('div');
    sentinel.setAttribute('aria-hidden', 'true');
    sentinel.style.cssText = 'position:absolute;left:0;top:30vh;width:1px;height:1px;pointer-events:none';
    document.body.prepend(sentinel);
    let past = false;
    const apply = () => nav.classList.toggle('is-solid', past || document.body.classList.contains('is-detail'));
    new IntersectionObserver(([en]) => { past = !en.isIntersecting && en.boundingClientRect.top < 0; apply(); }).observe(sentinel);
    nav.applySolid = apply;

    const drop = $('[data-drop]', nav);
    if (drop) {
      const btn = $('.nav-drop-btn', drop), panel = $('.nav-drop-panel', drop);
      const close = () => { btn.setAttribute('aria-expanded', 'false'); panel.hidden = true; };
      btn.addEventListener('click', () => {
        const open = btn.getAttribute('aria-expanded') !== 'true';
        btn.setAttribute('aria-expanded', String(open)); panel.hidden = !open;
      });
      panel.addEventListener('click', (e) => { if (e.target.closest('a')) close(); });
      document.addEventListener('click', (e) => { if (!drop.contains(e.target)) close(); });
      document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !panel.hidden) { close(); btn.focus(); } });
    }

    // Menu overlay
    const menu = $('[data-menu]'), openBtn = $('[data-menu-open]');
    if (menu && openBtn) {
      let lastFocus = null;
      const open = () => {
        lastFocus = document.activeElement;
        menu.hidden = false;
        document.body.classList.add('is-locked');
        setInert(true);
        openBtn.setAttribute('aria-expanded', 'true');
        requestAnimationFrame(() => menu.classList.add('is-open'));
        setTimeout(() => { const f = $('.menu-links a', menu); if (f) f.focus(); }, 60);
      };
      const close = (restore = true) => {
        menu.classList.remove('is-open');
        openBtn.setAttribute('aria-expanded', 'false');
        setInert(false);
        document.body.classList.remove('is-locked');
        setTimeout(() => { menu.hidden = true; }, reduce() ? 0 : 450);
        if (restore && lastFocus) lastFocus.focus({ preventScroll: true });
      };
      openBtn.addEventListener('click', open);
      $('[data-menu-close]', menu).addEventListener('click', () => close());
      $$('[data-menu-link]', menu).forEach((a) => a.addEventListener('click', () => close(false)));
      menu.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') close();
        if (e.key === 'Tab') trapTab(e, menu);
      });
    }
  }

  function trapTab(e, root) {
    const items = $$('a[href], button:not([disabled]), input, select, textarea, [tabindex]:not([tabindex="-1"])', root).filter((el) => el.offsetParent !== null);
    if (!items.length) return;
    const first = items[0], last = items[items.length - 1];
    if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
    else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
  }

  /* ------------------------------------------------------------------ hero */
  function initHero() {
    const hero = $('[data-hero]');
    if (!hero) return null;
    const slides = $$('[data-slide]', hero);
    const n = slides.length;
    const slidesEl = $('[data-slides]', hero);
    const thumbs = []; $$('[data-thumb]', hero).forEach((b) => { thumbs[+b.dataset.thumb] = b; });
    const rail = $('[data-rail]', hero);
    const ringIn = $('.ring-inner', hero), ringOut = $('.ring-outer', hero);
    const mist = $('[data-mist]', hero);
    const clouds = $('[data-clouds]', hero), cloudsTop = $('[data-clouds-top]', hero);
    const intent = $('[data-intent]', hero);
    const pauseBtn = $('[data-pause]', hero);

    let active = 0, busy = false, timer = 0, kbStart = performance.now(), kbFrom = 1.04;
    let visible = true, userPaused = false, holds = 0;
    let px = 0, py = 0, tpx = 0, tpy = 0;

    const videoOf = (i) => $('video', slides[i]);
    // The posters of the slides behind are fetched with the footage, after the first view has painted.
    const showPoster = (i) => {
      $$('[data-srcset]', slides[i]).forEach((el) => { el.srcset = el.dataset.srcset; el.removeAttribute('data-srcset'); });
      $$('img[data-src]', slides[i]).forEach((el) => { el.src = el.dataset.src; el.removeAttribute('data-src'); });
    };
    const playSlide = (i) => { showPoster(i); playVideo(videoOf(i)); };
    const pauseSlide = (i) => { const v = videoOf(i); waiting.delete(v); if (v && !v.paused) v.pause(); };
    onFootage.push(() => slides.forEach((_, i) => showPoster(i)));

    /* Rail layout: thumbnails run top to bottom in the companies' own order; the active one is the large one */
    function layout() {
      const vw = document.documentElement.clientWidth || window.innerWidth, vh = hero.clientHeight;
      const short = mqShort.matches, phone = !short && mqMobile.matches;
      // The page gutter, resolved from the nav's own padding so the rail lines up with the menu button.
      const navEl = $('[data-nav]');
      const gutter = (navEl && parseFloat(getComputedStyle(navEl).paddingRight)) || 16;
      let A, I, gap, cx, top0, minA, minI, ringA, ringB;
      if (phone) {
        // Phones: a slim rail flush with the right gutter, beside the title instead of under it.
        A = clamp(vw * 0.215, 62, 88); I = clamp(vw * 0.14, 44, 58); gap = clamp(vw * 0.026, 8, 12);
        cx = vw - gutter - A / 2;
        top0 = navH() + 12;
        minA = 54; minI = 40;
        ringA = 12; ringB = 28;
      } else if (short) {
        // Landscape phones: sized by the height that is left.
        A = clamp(vh * 0.23, 60, 96); I = clamp(vh * 0.14, 40, 56); gap = 6;
        cx = Math.min(vw * 0.855, vw - gutter - A / 2);
        top0 = navH() + 10;
        minA = 50; minI = 34;
        ringA = 14; ringB = 34;
      } else {
        A = clamp(Math.min(vw * 0.125, vh * 0.215), 108, 260);
        I = clamp(Math.min(vw * 0.074, vh * 0.125), 66, 156);
        gap = Math.max(12, vw * 0.011);
        cx = Math.min(vw * 0.87, vw - gutter - A / 2 - 22);
        top0 = navH() + vh * 0.06;
        minA = 84; minI = 52;
        ringA = 36; ringB = 76;
      }
      // No project bar in the hero any more: the rail may run down to just above the scroll cue.
      const limit = (intent ? intent.offsetTop : vh * (phone ? 0.84 : 0.88)) - 18 - top0;
      const total = A + (n - 1) * I + (n - 1) * gap;
      if (total > limit && limit > 0) {
        const f = limit / total;
        A = Math.max(minA, A * f); I = Math.max(minI, I * f); gap = Math.max(5, gap * f);
        if (phone) cx = vw - gutter - A / 2;
      }
      // The copy beside the rail stops short of it and of the outer ring (see .slide-sub on phones and in landscape).
      hero.style.setProperty('--rail-x', Math.round(cx - A / 2) + 'px');
      hero.style.setProperty('--ring-x', Math.round(cx - (A + ringB) / 2) + 'px');
      let y = top0;
      const rect = [];
      for (let s = 0; s < n; s++) {
        const size = s === active ? A : I;
        rect[s] = { x: cx - size / 2, y, size };
        y += size + gap;
      }
      rect.forEach((r, s) => {
        const b = thumbs[s];
        b.style.left = r.x + 'px'; b.style.top = r.y + 'px';
        b.style.width = r.size + 'px'; b.style.height = r.size + 'px';
      });
      const a = rect[active];
      const cy = a.y + a.size / 2;
      [[ringIn, a.size + ringA], [ringOut, a.size + ringB]].forEach(([el, d]) => {
        el.style.width = d + 'px'; el.style.height = d + 'px';
        el.style.transform = `translate3d(${cx - d / 2}px, ${cy - d / 2}px, 0)`;
      });
      // The cloud bank and the dark fade show only under the lowest line of copy on any slide, so the text and the button stay clear.
      let low = 0;
      slides.forEach((s) => {
        const copy = $('.slide-copy', s);
        if (copy) Array.from(copy.children).forEach((el) => { if (el.offsetHeight) low = Math.max(low, copy.offsetTop + el.offsetTop + el.offsetHeight); });
      });
      if (low) {
        // Offsets inside the two boxes (.clouds starts 28% down the hero, .hero-fade 54% down); see the masks in site.css.
        low += 8;
        hero.style.setProperty('--fog-cut', Math.round(clamp(low - vh * 0.28, 0, vh * 0.78 * 0.74)) + 'px');
        hero.style.setProperty('--fade-cut', Math.round(clamp(low - vh * 0.54, 0, vh * 0.46 * 0.7)) + 'px');
      }
      placeMenu();
    }

    function setThumbs(i) {
      thumbs.forEach((b, s) => {
        b.classList.toggle('is-active', s === i);
        b.setAttribute('aria-pressed', String(s === i));
      });
    }

    function autoplayOn() { return !userPaused && !reduce() && visible && holds === 0 && !document.hidden; }
    // The next slide's footage is fetched shortly before its turn, not as soon as the page opens.
    let warm = 0;
    function schedule() {
      clearTimeout(timer); clearTimeout(warm);
      if (!autoplayOn()) return;
      timer = setTimeout(() => go((active + 1) % n), 5200);
      warm = setTimeout(preloadNext, 3400);
    }
    function hold(on) { holds = Math.max(0, holds + (on ? 1 : -1)); schedule(); }

    function currentScale() { return kbFrom + clamp((performance.now() - kbStart) / 1000, 0, 12) * 0.0035; }

    function go(next) {
      if (busy || next === active || next < 0 || next >= n) return;
      closeMenu();
      busy = true;
      clearTimeout(timer); clearTimeout(warm);
      releaseFootage();
      const from = slides[active], to = slides[next];
      const fromMedia = $('[data-media]', from), toMedia = $('[data-media]', to);
      const fromScale = currentScale();
      const prev = active;
      playSlide(next);
      to.classList.add('is-in');
      from.classList.remove('is-active'); from.classList.add('is-out');
      to.removeAttribute('aria-hidden'); from.setAttribute('aria-hidden', 'true');
      active = next;
      setThumbs(next); layout();
      const D = reduce() ? 0 : 1250;
      const t0 = performance.now();
      const mistW = mist.offsetWidth;
      const frame = (now) => {
        const t = D ? clamp((now - t0) / D, 0, 1) : 1;
        const p = easeInOutCubic(t);
        const b = p * 135, a = b - 35, m = (a + b) / 2;
        const mask = `linear-gradient(to left, #000 ${a.toFixed(2)}%, rgba(0,0,0,.6) ${m.toFixed(2)}%, transparent ${b.toFixed(2)}%)`;
        to.style.webkitMaskImage = mask; to.style.maskImage = mask;
        toMedia.style.transform = `translate3d(${lerp(2, 0, p).toFixed(3)}%, 0, 0) scale(${lerp(1.12, 1.04, p).toFixed(4)})`;
        fromMedia.style.transform = `translate3d(${lerp(0, -2, p).toFixed(3)}%, 0, 0) scale(${lerp(fromScale, Math.max(1.09, fromScale + 0.03), p).toFixed(4)})`;
        const edge = window.innerWidth * (1 - m / 100);
        mist.style.transform = `translate3d(${(edge - mistW / 2).toFixed(1)}px, 0, 0)`;
        mist.style.opacity = (Math.sin(Math.PI * t) * 0.95).toFixed(3);
        if (t < 1) requestAnimationFrame(frame);
        else finish();
      };
      const finish = () => {
        to.style.webkitMaskImage = ''; to.style.maskImage = '';
        to.classList.remove('is-in'); to.classList.add('is-active');
        from.classList.remove('is-out');
        fromMedia.style.transform = '';
        mist.style.opacity = '0';
        pauseSlide(prev);
        kbStart = performance.now(); kbFrom = 1.04;
        busy = false;
        schedule();
      };
      requestAnimationFrame(frame);
    }

    function preloadNext() { if (!footageOk) return; const i = (active + 1) % n; showPoster(i); loadVideo(videoOf(i), false); }

    /* Explore menu: the button offers the company's page or its social accounts instead of leaving at once.
       The menus live in the hero, above the fog, and are placed from the button's own (untransformed) offsets. */
    const menus = []; $$('[data-explore]', hero).forEach((m) => { menus[+m.dataset.explore] = m; });
    const cue = $('[data-cue]', hero);
    const ctaOf = (i) => $('[data-explore-btn]', slides[i]);
    let openMenu = -1, openAt = 0;
    function placeMenu() {
      if (openMenu < 0) return;
      const m = menus[openMenu], list = $('.explore-social', m), shut = list.hidden;
      // Measured with the accounts showing, so the menu stays put when they open.
      m.style.maxHeight = ''; list.hidden = false;
      const mw = m.offsetWidth, mh = m.offsetHeight;
      list.hidden = shut;
      const heroBox = hero.getBoundingClientRect();
      // The lowest line the menu may reach: the foot of the hero or of the screen, whichever comes first.
      const floor = Math.min(hero.clientHeight, window.innerHeight - heroBox.top) - 12;
      const blocks = [cue, pauseBtn].filter((el) => el && !el.hidden && el.offsetWidth).map((el) => { const r = el.getBoundingClientRect(); return { l: r.left - heroBox.left - 8, r: r.right - heroBox.left + 8, t: r.top - heroBox.top - 8 }; });
      const clear = (x, y) => blocks.every((k) => x + mw < k.l || x > k.r || y + mh < k.t);
      const spot = (i) => { const b = ctaOf(i), c = b.offsetParent; return { x: c.offsetLeft + b.offsetLeft, y: c.offsetTop + b.offsetTop, w: b.offsetWidth, h: b.offsetHeight }; };
      const fitsUnder = (i) => { const s = spot(i); return s.h > 0 && s.y + s.h + 10 + mh <= floor && clear(s.x, s.y + s.h + 10); };
      const s = spot(openMenu);
      let x = s.x, y = s.y + s.h + 10;
      if (mqMobile.matches) {
        // Phones: always under the button; a short screen scrolls the menu rather than moving it.
        m.style.maxHeight = Math.max(160, floor - y) + 'px';
      } else if (!slides.every((_, i) => fitsUnder(i))) {
        // No room underneath on some slide: every slide opens beside the button, so the menu is always in the same place.
        x = Math.min(s.x + s.w + 10, hero.clientWidth - mw - 12);
        y = Math.min(s.y, floor - mh);
        blocks.forEach((k) => { if (!(x + mw < k.l || x > k.r)) y = Math.min(y, k.t - mh); });
        y = Math.max(y, navH() + 8);
      }
      m.style.left = Math.round(x) + 'px'; m.style.top = Math.round(y) + 'px';
    }
    function closeMenu(refocus) {
      if (openMenu < 0) return;
      const i = openMenu, m = menus[i], b = ctaOf(i);
      openMenu = -1;
      m.hidden = true; b.setAttribute('aria-expanded', 'false');
      $('[data-explore-social]', m).setAttribute('aria-expanded', 'false'); $('.explore-social', m).hidden = true;
      hold(false);
      if (refocus) b.focus({ preventScroll: true });
    }
    function showMenu(i, byKeys) {
      closeMenu();
      openMenu = i; openAt = window.scrollY;
      menus[i].hidden = false; ctaOf(i).setAttribute('aria-expanded', 'true');
      placeMenu();
      hold(true);
      if (byKeys) $('a', menus[i]).focus({ preventScroll: true });
    }
    slides.forEach((_, i) => {
      const b = ctaOf(i), m = menus[i];
      if (!b || !m) return;
      b.setAttribute('role', 'button'); b.setAttribute('aria-haspopup', 'true'); b.setAttribute('aria-expanded', 'false'); b.setAttribute('aria-controls', m.id);
      b.addEventListener('click', (e) => {
        if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || e.button) return; // a new tab or window still goes straight to the page
        e.preventDefault();
        if (openMenu === i) closeMenu(); else if (i === active && !busy) showMenu(i, e.detail === 0);
      });
      b.addEventListener('keydown', (e) => { if (e.key === ' ') { e.preventDefault(); b.click(); } });
      const more = $('[data-explore-social]', m), list = $('.explore-social', m);
      more.addEventListener('click', () => {
        const on = more.getAttribute('aria-expanded') !== 'true';
        more.setAttribute('aria-expanded', String(on)); list.hidden = !on;
        placeMenu();
      });
    });
    document.addEventListener('click', (e) => { if (openMenu >= 0 && !menus[openMenu].contains(e.target) && !ctaOf(openMenu).contains(e.target)) closeMenu(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && openMenu >= 0) closeMenu(true); });

    // Thumbnails
    thumbs.forEach((b, s) => {
      b.addEventListener('click', () => go(s));
      const ready = () => { showPoster(s); loadVideo(videoOf(s), false); };
      b.addEventListener('pointerenter', ready);
      b.addEventListener('focus', ready);
    });

    // Pause / play
    pauseBtn.addEventListener('click', () => {
      userPaused = !userPaused;
      pauseBtn.setAttribute('aria-pressed', String(userPaused));
      $('[data-pause-label]', pauseBtn).textContent = userPaused ? 'Play the slideshow' : 'Pause the slideshow';
      if (userPaused) pauseSlide(active); else if (visible) playSlide(active);
      schedule();
    });
    if (reduce()) { userPaused = true; pauseBtn.hidden = true; }

    // Visibility
    new IntersectionObserver(([en]) => {
      visible = en.isIntersecting;
      if (visible) { if (!userPaused) playSlide(active); ticker.add(perFrame); }
      else { pauseSlide(active); ticker.remove(perFrame); }
      schedule();
    }, { threshold: 0.02 }).observe(hero);
    document.addEventListener('visibilitychange', () => {
      if (document.hidden) pauseSlide(active); else if (visible && !userPaused) playSlide(active);
      schedule();
    });

    // Pointer parallax
    hero.addEventListener('pointermove', (e) => {
      if (e.pointerType !== 'mouse') return;
      tpx = (e.clientX / window.innerWidth - 0.5) * 2;
      tpy = (e.clientY / window.innerHeight - 0.5) * 2;
    }, { passive: true });
    hero.addEventListener('pointerleave', () => { tpx = 0; tpy = 0; });

    // Scroll choreography + Ken Burns
    let lastY = -1;
    function perFrame(now) {
      const sy = window.scrollY, vh = window.innerHeight;
      if (sy !== lastY) {
        lastY = sy;
        if (openMenu >= 0 && Math.abs(sy - openAt) > 40) closeMenu();
        if (!reduce()) {
          slidesEl.style.transform = `translate3d(0, ${(sy * 0.42).toFixed(1)}px, 0)`;
          clouds.style.transform = `translate3d(0, ${(-sy * 0.38).toFixed(1)}px, 0) scale(${(1 + 0.35 * sy / vh).toFixed(4)})`;
          cloudsTop.style.opacity = clamp(sy / (0.45 * vh), 0, 1).toFixed(3);
          cloudsTop.style.transform = `translate3d(0, ${(-sy * 0.3).toFixed(1)}px, 0) scaleY(-1)`;
          rail.style.transform = `translate3d(0, ${(sy * 0.2).toFixed(1)}px, 0)`;
          rail.style.opacity = clamp(1 - sy / (0.5 * vh), 0, 1).toFixed(3);
        }
      }
      if (!busy && !reduce()) {
        px += (tpx - px) * 0.05; py += (tpy - py) * 0.05;
        const s = currentScale();
        const m = $('[data-media]', slides[active]);
        m.style.transform = `translate3d(${(px * 0.6).toFixed(3)}%, ${(py * 0.5).toFixed(3)}%, 0) scale(${s.toFixed(4)})`;
      }
    }

    // Resize
    let rz = 0;
    const relayout = () => { cancelAnimationFrame(rz); rz = requestAnimationFrame(layout); };
    addEventListener('resize', relayout);
    addEventListener('orientationchange', relayout);
    mqShort.addEventListener('change', relayout);
    // Intro
    layout();
    thumbs.forEach((b, s) => { b.style.transitionDelay = `0s, 0s, 0s, 0s, ${0.35 + s * 0.14}s`; });
    const startIntro = () => {
      hero.classList.add('is-intro');
      setTimeout(() => {
        thumbs.forEach((b) => { b.style.transitionDelay = ''; });
      }, reduce() ? 0 : 900);
      if (!userPaused) playSlide(0);
      schedule();
    };
    setTimeout(startIntro, reduce() ? 0 : 250);
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(layout);

    return { hold, go };
  }

  /* ----------------------------------------------------------- intent bar */
  function initIntent(heroApi) {
    const bar = $('[data-intent]');
    if (!bar) return;
    const fields = {}; $$('[data-field]', bar).forEach((f) => { fields[f.dataset.field] = f; });
    const pops = {}; $$('[data-pop]', bar).forEach((p) => { pops[p.dataset.pop] = p; });
    const order = ['planning', 'city', 'start', 'budget'];
    let openKey = '';
    const planning = DATA.planning || {}, budgets = DATA.budget || {};

    function raise(key) { order.forEach((k) => fields[k].classList.toggle('is-raised', k === key)); }

    // Bottom sheets: on phones and in landscape the open popover moves to <body> (the bar's transform
    // would otherwise trap a fixed element), gains a title row with a close button, and sits above a scrim.
    let scrim = null;
    Object.values(pops).forEach((p) => {
      const head = document.createElement('div');
      head.className = 'pop-head';
      head.innerHTML = '<span class="pop-grip" aria-hidden="true"></span><p class="pop-title"></p><button class="pop-close" type="button" aria-label="Close"><svg class="i" aria-hidden="true" focusable="false"><use href="#i-x"/></svg></button>';
      $('.pop-title', head).textContent = p.getAttribute('aria-label') || '';
      $('.pop-close', head).addEventListener('click', () => close());
      p.prepend(head);
      p.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && openKey) { e.stopPropagation(); close(); }
        if (e.key === 'Tab' && p.classList.contains('is-sheet')) trapTab(e, p);
      });
    });
    function keyboardInset() {
      const vv = window.visualViewport;
      if (!vv) return;
      const kb = Math.max(0, Math.round(window.innerHeight - vv.height - vv.offsetTop));
      document.documentElement.style.setProperty('--kb', kb + 'px');
    }
    function sheetOn(p) {
      if (!scrim) {
        scrim = document.createElement('div');
        scrim.className = 'sheet-scrim';
        scrim.setAttribute('aria-hidden', 'true');
        scrim.addEventListener('click', () => close());
        document.body.appendChild(scrim);
      }
      document.body.appendChild(p);
      p.classList.add('is-sheet');
      p.setAttribute('aria-modal', 'true');
      document.body.classList.add('is-sheet-open');
      requestAnimationFrame(() => scrim.classList.add('is-on'));
      if (window.visualViewport) { visualViewport.addEventListener('resize', keyboardInset); visualViewport.addEventListener('scroll', keyboardInset); keyboardInset(); }
    }
    function sheetOff(p, chaining) {
      if (!p.classList.contains('is-sheet')) return;
      p.classList.remove('is-sheet');
      p.removeAttribute('aria-modal');
      bar.appendChild(p);
      if (chaining) return; // the next sheet opens at once: keep the scrim and the scroll lock
      document.body.classList.remove('is-sheet-open');
      if (scrim) scrim.classList.remove('is-on');
      if (window.visualViewport) { visualViewport.removeEventListener('resize', keyboardInset); visualViewport.removeEventListener('scroll', keyboardInset); }
      document.documentElement.style.removeProperty('--kb');
    }

    function render() {
      const s = store.get();
      const pl = planning[s.planning];
      setField('planning', pl ? pl.label : 'Your project', pl ? pl.company : 'Choose a service', !!pl);
      setField('city', s.city || 'City', s.city ? 'Property city' : 'Add a city', !!s.city);
      setField('start', s.startLabel || 'Start', s.startLabel ? 'Target start' : 'Add a month', !!s.startLabel);
      setField('budget', s.budget ? budgets[s.budget] : 'Budget', s.budget ? 'Estimated budget' : 'Add a range', !!s.budget);
      $$('.opt', pops.planning).forEach((o) => o.setAttribute('aria-pressed', String(o.dataset.value === s.planning)));
      $$('.opt', pops.budget).forEach((o) => o.setAttribute('aria-pressed', String(o.dataset.value === s.budget)));
      $$('.opt-city', pops.city).forEach((o) => o.setAttribute('aria-pressed', String(o.dataset.value === s.city)));
    }
    function setField(key, label, sub, has) {
      const f = fields[key];
      $('[data-label]', f).textContent = label;
      $('[data-sub]', f).textContent = sub;
      f.classList.toggle('has-value', has);
    }

    function open(key) {
      if (openKey === key) return;
      close(false, mqSheet.matches);
      const f = fields[key], p = pops[key];
      if (!f || !p) return;
      openKey = key;
      const sheet = mqSheet.matches;
      p.style.left = '';
      if (sheet) sheetOn(p);
      p.hidden = false;
      f.setAttribute('aria-expanded', 'true');
      raise(key);
      if (!sheet) {
        const max = bar.clientWidth - p.offsetWidth;
        p.style.left = clamp(f.offsetLeft, 0, Math.max(0, max)) + 'px';
      }
      if (key === 'start') buildCalendar();
      const pickFirst = () => { const first = $('[aria-pressed="true"]:not(.pop-close)', p) || $('.opt, .cal-month', p) || $('button', p); if (first) first.focus({ preventScroll: true }); };
      if (key === 'city') {
        const inp = $('[data-city-input]', p); inp.value = store.get().city || ''; filterCities('');
        // On touch the keyboard would cover the list; the input is one tap away instead.
        setTimeout(() => (mqFine.matches ? inp.focus() : pickFirst()), 30);
      } else setTimeout(pickFirst, 30);
      if (heroApi) heroApi.hold(true);
    }
    function close(restoreFocus = true, chaining = false) {
      if (!openKey) return;
      const f = fields[openKey], p = pops[openKey];
      p.hidden = true;
      sheetOff(p, chaining);
      f.setAttribute('aria-expanded', 'false');
      if (restoreFocus) f.focus({ preventScroll: true });
      openKey = '';
      if (heroApi) heroApi.hold(false);
    }
    function next(key) {
      const i = order.indexOf(key);
      const nk = order[i + 1];
      if (nk) open(nk); else { close(false); raise(''); $('[data-send]', bar).focus({ preventScroll: true }); }
    }

    order.forEach((k) => {
      fields[k].addEventListener('click', () => (openKey === k ? close() : open(k)));
      fields[k].addEventListener('mouseenter', () => { if (!openKey) raise(k); });
    });
    bar.addEventListener('mouseleave', () => { if (!openKey) raise(store.get().planning ? '' : 'planning'); });

    // Planning
    $$('.opt', pops.planning).forEach((o) => o.addEventListener('click', () => { store.set({ planning: o.dataset.value }, 'bar'); next('planning'); }));

    // City
    const cityInput = $('[data-city-input]', pops.city);
    const cityList = $('[data-city-list]', pops.city);
    const allCities = DATA.cities || [];
    function filterCities(q) {
      q = q.trim().toLowerCase();
      const items = (q ? allCities.filter((c) => c.toLowerCase().includes(q)) : allCities.slice(0, 12)).slice(0, 12);
      cityList.innerHTML = '';
      items.forEach((c) => {
        const li = document.createElement('li');
        const b = document.createElement('button');
        b.type = 'button'; b.className = 'opt opt-city'; b.dataset.value = c;
        b.setAttribute('aria-pressed', String(c === store.get().city));
        b.innerHTML = '<span class="opt-label"></span>';
        b.firstChild.textContent = c;
        b.addEventListener('click', () => { store.set({ city: c }, 'bar'); next('city'); });
        li.appendChild(b); cityList.appendChild(li);
      });
      if (q && !items.some((c) => c.toLowerCase() === q)) {
        const li = document.createElement('li');
        const b = document.createElement('button');
        b.type = 'button'; b.className = 'opt opt-city';
        b.innerHTML = '<span class="opt-label"></span><span class="opt-sub">Use this city</span>';
        b.firstChild.textContent = cityInput.value.trim();
        b.addEventListener('click', () => { store.set({ city: cityInput.value.trim() }, 'bar'); next('city'); });
        li.appendChild(b); cityList.prepend(li);
      }
    }
    cityInput.addEventListener('input', () => filterCities(cityInput.value));
    cityInput.addEventListener('keydown', (e) => {
      if (e.key === 'Enter') { e.preventDefault(); const v = cityInput.value.trim(); if (v) { store.set({ city: v }, 'bar'); next('city'); } }
    });

    // Start month: a rolling window of twelve months from the current one
    const now = new Date();
    const base = now.getFullYear() * 12 + now.getMonth();
    let offset = 0;
    const grid = $('[data-cal-grid]', pops.start), yearEl = $('[data-cal-year]', pops.start);
    const prevB = $('[data-cal-prev]', pops.start), nextB = $('[data-cal-next]', pops.start), flexB = $('[data-cal-flex]', pops.start);
    const monthAt = (k) => ({ y: Math.floor(k / 12), m: k % 12 });
    function buildCalendar() {
      const first = monthAt(base + offset), last = monthAt(base + offset + 11);
      yearEl.textContent = `${MONTHS[first.m]} ${first.y} to ${MONTHS[last.m]} ${last.y}`;
      prevB.disabled = offset <= 0;
      nextB.disabled = offset >= 24;
      grid.innerHTML = '';
      const sel = store.get().startLabel;
      for (let k = 0; k < 12; k++) {
        const { y, m } = monthAt(base + offset + k);
        const label = `${MONTHS[m]} ${y}`;
        const b = document.createElement('button');
        b.type = 'button'; b.className = 'cal-month';
        b.innerHTML = '<span class="cal-m"></span><span class="cal-y"></span>';
        b.firstChild.textContent = MONTHS[m];
        b.lastChild.textContent = String(y);
        b.setAttribute('aria-label', label);
        b.setAttribute('aria-pressed', String(sel === label));
        b.addEventListener('click', () => { store.set({ startLabel: label }, 'bar'); next('start'); });
        grid.appendChild(b);
      }
      flexB.setAttribute('aria-pressed', String(sel === 'Flexible'));
    }
    prevB.addEventListener('click', () => { offset = Math.max(0, offset - 12); buildCalendar(); });
    nextB.addEventListener('click', () => { offset = Math.min(24, offset + 12); buildCalendar(); });
    flexB.addEventListener('click', () => { store.set({ startLabel: 'Flexible' }, 'bar'); next('start'); });

    // Budget
    $$('.opt', pops.budget).forEach((o) => o.addEventListener('click', () => { store.set({ budget: o.dataset.value }, 'bar'); next('budget'); }));

    // Outside click / escape
    document.addEventListener('pointerdown', (e) => {
      if (!openKey) return;
      const p = pops[openKey];
      if (!bar.contains(e.target) && !p.contains(e.target) && !(scrim && scrim.contains(e.target))) close(false);
    });
    // Rotating or resizing with a popover open: close it rather than leave it in the wrong form.
    mqSheet.addEventListener('change', () => { if (openKey) close(false); });
    bar.addEventListener('keydown', (e) => { if (e.key === 'Escape' && openKey) { e.stopPropagation(); close(); } });

    // Send
    $('[data-send]', bar).addEventListener('click', () => {
      close(false);
      goToContact();
    });

    store.on(render);
    render();
  }

  function goToContact() {
    const target = $('#contact');
    // The form lives on one page; from anywhere else, go there (the bar's choices travel in session storage).
    if (!target) { if (DATA.contact) location.href = DATA.contact; return; }
    target.scrollIntoView({ behavior: reduce() ? 'auto' : 'smooth', block: 'start' });
    const name = $('#f-name');
    setTimeout(() => {
      const empty = $$('#f-name, #f-email, #f-planning').find((el) => !el.value);
      (empty || name).focus({ preventScroll: true });
    }, reduce() ? 0 : 900);
  }

  /* --------------------------------------------------------------- reveal */
  function initReveal() {
    const els = $$('[data-reveal]');
    if (!('IntersectionObserver' in window) || reduce()) { els.forEach((el) => el.classList.add('is-in')); return; }
    const io = new IntersectionObserver((entries) => {
      entries.forEach((en) => { if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); } });
    }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });
    els.forEach((el) => io.observe(el));
  }

  /* ------------------------------------------------------- lazy videos */
  function initLazyVideos() {
    const vids = $$('[data-lazy-video]');
    if (!vids.length) return;
    const io = new IntersectionObserver((entries) => {
      entries.forEach((en) => {
        const v = en.target;
        if (en.isIntersecting) {
          playVideo(v);
        } else { waiting.delete(v); if (!v.paused) v.pause(); }
      });
    }, { rootMargin: '200px 0px' });
    vids.forEach((v) => io.observe(v));
  }

  /* --------------------------------------------------- companies stack */
  function initCompanies() {
    const section = $('#companies');
    const items = $$('[data-company]');
    if (!section || !items.length) return;
    items.forEach((it) => {
      const shade = document.createElement('span');
      shade.className = 'chapter-dim';
      shade.setAttribute('aria-hidden', 'true');
      it.appendChild(shade);
      it._shade = shade;
      it._video = $('video', it);
    });

    const cur = new IntersectionObserver((entries) => {
      entries.forEach((en) => en.target.classList.toggle('is-current', en.isIntersecting));
    }, { threshold: 0.55 });
    items.forEach((it) => cur.observe(it));

    const frame = () => {
      if (!mqStack.matches || reduce()) return;
      const vh = window.innerHeight;
      const stickTop = navH() + vh * 0.03;
      for (let i = 0; i < items.length; i++) {
        const it = items[i];
        const nxt = items[i + 1];
        let p = 0;
        if (nxt) {
          const r = nxt.getBoundingClientRect().top;
          p = clamp(1 - (r - stickTop) / it.offsetHeight, 0, 1);
        }
        it.style.transform = p ? `scale(${(1 - 0.05 * p).toFixed(4)})` : '';
        it._shade.style.opacity = (0.6 * p).toFixed(3);
        // A chapter fully covered by the next one stops decoding its video.
        const v = it._video;
        if (v && v.getAttribute('src')) {
          if (p > 0.97 && !v.paused) v.pause();
          else if (p < 0.9 && v.paused && canVideo() && it.getBoundingClientRect().top < vh) { const pr = v.play(); if (pr && pr.catch) pr.catch(() => {}); }
        }
      }
    };
    new IntersectionObserver(([en]) => {
      if (en.isIntersecting) ticker.add(frame); else ticker.remove(frame);
    }).observe(section);
    mqStack.addEventListener('change', () => items.forEach((it) => { it.style.transform = ''; it._shade.style.opacity = '0'; }));
  }

  /* ----------------------------------------------------------- materials */
  function initMaterials() {
    const mats = {}; (DATA.materials || []).forEach((m) => { mats[m.key] = m; });
    const keys = Object.keys(mats);
    const detail = $('[data-detail]');
    const countEl = $('[data-request-count]');
    if (!detail) return; // the materials section is switched off

    function syncHearts() {
      const sel = store.get().materials || {};
      $$('[data-heart]').forEach((h) => {
        const on = !!sel[h.dataset.heart];
        h.setAttribute('aria-pressed', String(on));
        const name = (mats[h.dataset.heart] || {}).name || '';
        h.setAttribute('aria-label', on ? `Remove ${name} from your request` : `Add ${name} to your request`);
      });
      const dh = $('[data-d-heart]');
      if (dh && detail.dataset.key) {
        const on = !!sel[detail.dataset.key];
        dh.setAttribute('aria-pressed', String(on));
        dh.setAttribute('aria-label', on ? 'Remove from your request' : 'Add to your request');
      }
      const count = Object.keys(sel).length;
      if (countEl) { countEl.textContent = String(count); countEl.classList.toggle('has-items', count > 0); }
    }
    function toggle(key, btn) {
      const sel = Object.assign({}, store.get().materials || {});
      if (sel[key]) delete sel[key]; else sel[key] = 1;
      store.set({ materials: sel }, 'heart');
      if (btn && !reduce()) { btn.classList.remove('is-pop'); void btn.offsetWidth; btn.classList.add('is-pop'); }
    }
    document.addEventListener('click', (e) => {
      const h = e.target.closest('[data-heart]');
      if (h) { e.preventDefault(); toggle(h.dataset.heart, h); return; }
      const o = e.target.closest('[data-open]');
      if (o) { e.preventDefault(); openDetail(o.dataset.open, $('.card-img', o.closest('.card'))); }
    });
    store.on(syncHearts);
    syncHearts();

    if (!detail) return;
    const scrollBox = $('[data-detail-scroll]', detail);
    const main = $('[data-d-main]', detail);
    const lo = $('[data-d-lo]', detail), hi = $('[data-d-hi]', detail);
    const thumbsBox = $('[data-d-thumbs]', detail);
    const moreBox = $('[data-d-more]', detail);
    const qtyOut = $('[data-d-qty]', detail);
    const addBtn = $('[data-d-add]', detail), addLabel = $('[data-d-add-label]', detail);
    const cityIn = $('[data-d-city]', detail), startIn = $('[data-d-start]', detail);
    let qty = 1, lastFocus = null, isOpen = false;

    $$('[data-dstagger]', detail).forEach((el, i) => el.style.setProperty('--i', String(i)));

    function setMain(lowSrc, highSrc, alt) {
      hi.classList.remove('is-loaded');
      lo.src = lowSrc; lo.alt = alt || '';
      hi.alt = '';
      hi.onload = () => hi.classList.add('is-loaded');
      hi.src = highSrc;
      if (hi.complete && hi.naturalWidth) hi.classList.add('is-loaded');
    }

    function fill(key) {
      const m = mats[key];
      detail.dataset.key = key;
      $('[data-d-crumb]', detail).textContent = m.name;
      $('[data-d-name]', detail).textContent = m.name;
      $('[data-d-about-h]', detail).textContent = `About ${m.name.toLowerCase()}`;
      $('[data-d-about]', detail).textContent = m.about;
      $('[data-d-unit]', detail).textContent = m.unit;
      const sel = store.get().materials || {};
      qty = sel[key] || 1;
      qtyOut.textContent = String(qty);
      cityIn.value = store.get().city || '';
      startIn.value = store.get().startLabel || '';
      updateAdd();
      // Gallery: the material itself plus two related views
      thumbsBox.innerHTML = '';
      const views = [{ thumb: m.card, large: m.large, alt: m.alt }].concat(m.gallery.slice(0, 2).map((g) => ({ thumb: g.thumb, large: g.large, alt: '' })));
      views.forEach((v, i) => {
        const b = document.createElement('button');
        b.type = 'button'; b.className = 'd-thumb';
        b.setAttribute('aria-pressed', String(i === 0));
        b.setAttribute('aria-label', i === 0 ? `Show ${m.name}` : `Show related view ${i}`);
        const img = document.createElement('img'); img.src = v.thumb; img.alt = ''; img.loading = 'lazy';
        b.appendChild(img);
        b.addEventListener('click', () => {
          $$('.d-thumb', thumbsBox).forEach((t) => t.setAttribute('aria-pressed', String(t === b)));
          setMain(v.thumb, v.large, v.alt);
        });
        thumbsBox.appendChild(b);
      });
      // Includes
      const inc = $('[data-d-includes]', detail);
      inc.innerHTML = '';
      m.includes.forEach(([icon, label]) => {
        const li = document.createElement('li');
        li.innerHTML = `<svg class="i" aria-hidden="true" focusable="false"><use href="#i-${icon}"/></svg><span></span>`;
        li.lastChild.textContent = label;
        inc.appendChild(li);
      });
      // More materials: the next four in order
      moreBox.innerHTML = '';
      const start = keys.indexOf(key);
      for (let k = 1; k <= 4; k++) {
        const mk = keys[(start + k) % keys.length];
        moreBox.appendChild(cardFor(mk));
      }
      syncHearts();
    }

    function cardFor(key) {
      const m = mats[key];
      const li = document.createElement('li');
      li.className = 'card'; li.dataset.card = key;
      li.innerHTML = `<button class="card-open" type="button" data-open="${key}" aria-haspopup="dialog">
          <img class="card-img" alt="" loading="lazy" width="700" height="924">
          <span class="card-shade" aria-hidden="true"></span>
          <span class="card-text"><span class="card-name"></span><span class="card-short"></span></span>
        </button>
        <button class="heart" type="button" data-heart="${key}" aria-pressed="false"><svg class="i i-heart" aria-hidden="true" focusable="false"><use href="#i-heart"/></svg><svg class="i i-heart-fill" aria-hidden="true" focusable="false"><use href="#i-heart-fill"/></svg></button>`;
      const img = $('.card-img', li); img.src = m.card; img.alt = m.alt;
      $('.card-name', li).textContent = m.name;
      $('.card-short', li).textContent = m.short;
      return li;
    }

    function updateAdd() {
      const sel = store.get().materials || {};
      const key = detail.dataset.key;
      const added = sel[key] && sel[key] === qty;
      addBtn.classList.toggle('is-added', !!added);
      addLabel.textContent = added ? 'Added to request' : (sel[key] ? 'Update request' : 'Add to request');
    }
    $('[data-d-minus]', detail).addEventListener('click', () => { qty = Math.max(1, qty - 1); qtyOut.textContent = String(qty); updateAdd(); });
    $('[data-d-plus]', detail).addEventListener('click', () => { qty = Math.min(99, qty + 1); qtyOut.textContent = String(qty); updateAdd(); });
    addBtn.addEventListener('click', () => {
      const sel = Object.assign({}, store.get().materials || {});
      sel[detail.dataset.key] = qty;
      const patch = { materials: sel };
      if (cityIn.value.trim()) patch.city = cityIn.value.trim();
      if (startIn.value.trim()) patch.startLabel = startIn.value.trim();
      store.set(patch, 'detail');
      updateAdd();
    });
    $('[data-d-heart]', detail).addEventListener('click', (e) => { e.stopPropagation(); toggle(detail.dataset.key, e.currentTarget); });
    store.on(() => { if (isOpen) updateAdd(); });

    function fly(a, src, done) {
      if (!a || !a.width || reduce()) { done(); return; }
      const b = main.getBoundingClientRect();
      const f = document.createElement('div');
      f.className = 'flight';
      const img = new Image(); img.alt = ''; img.src = src; f.appendChild(img);
      Object.assign(f.style, { left: a.left + 'px', top: a.top + 'px', width: a.width + 'px', height: a.height + 'px', borderRadius: '12px' });
      document.body.appendChild(f);
      const t0 = performance.now(), D = 900;
      const step = (now) => {
        const t = clamp((now - t0) / D, 0, 1), p = easeInOutCubic(t);
        f.style.left = lerp(a.left, b.left, p) + 'px';
        f.style.top = lerp(a.top, b.top, p) + 'px';
        f.style.width = lerp(a.width, b.width, p) + 'px';
        f.style.height = lerp(a.height, b.height, p) + 'px';
        f.style.borderRadius = lerp(12, 10, p) + 'px';
        if (t < 1) requestAnimationFrame(step);
        else { done(); requestAnimationFrame(() => f.remove()); }
      };
      requestAnimationFrame(step);
    }

    function openDetail(key, fromImg) {
      if (!mats[key]) return;
      const m = mats[key];
      // Measure the source card before the detail is refilled or scrolled.
      const fromRect = fromImg ? fromImg.getBoundingClientRect() : null;
      const fromSrc = fromImg ? (fromImg.currentSrc || fromImg.src) : m.card;
      if (!isOpen) lastFocus = document.activeElement;
      const already = isOpen;
      fill(key);
      main.classList.add('is-hidden');
      lo.removeAttribute('src'); hi.removeAttribute('src'); hi.classList.remove('is-loaded');
      if (!already) {
        detail.hidden = false;
        document.body.classList.add('is-locked', 'is-detail');
        setInert(true, ['[data-nav]']);
        const nav = $('[data-nav]'); if (nav && nav.applySolid) nav.applySolid();
      }
      scrollBox.scrollTop = 0;
      isOpen = true;
      requestAnimationFrame(() => {
        detail.classList.add('is-open');
        fly(fromRect, fromSrc, () => {
          setMain(m.card, m.large, m.alt);
          main.classList.remove('is-hidden');
        });
      });
      setTimeout(() => { const h = $('[data-d-name]', detail); h.setAttribute('tabindex', '-1'); h.focus({ preventScroll: true }); }, reduce() ? 0 : 400);
    }

    function closeDetail(toTop) {
      if (!isOpen) return;
      isOpen = false;
      detail.classList.remove('is-open');
      document.body.classList.remove('is-detail');
      setInert(false);
      const nav = $('[data-nav]'); if (nav && nav.applySolid) nav.applySolid();
      setTimeout(() => {
        detail.hidden = true;
        document.body.classList.remove('is-locked');
        if (toTop) window.scrollTo({ top: 0, behavior: 'auto' });
        else if (lastFocus && document.contains(lastFocus)) lastFocus.focus({ preventScroll: true });
      }, reduce() ? 0 : 550);
    }

    $$('[data-detail-close]', detail).forEach((b) => b.addEventListener('click', (e) => { e.preventDefault(); closeDetail(false); }));
    $('[data-detail-home]', detail).addEventListener('click', (e) => { e.preventDefault(); closeDetail(true); });
    detail.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeDetail(false); });
    // Nav links while the detail is open: close it first, then follow the link.
    $$('[data-nav] a[href^="#"]').forEach((a) => a.addEventListener('click', (e) => {
      if (!isOpen) return;
      e.preventDefault();
      const href = a.getAttribute('href');
      closeDetail(href === '#top');
      if (href !== '#top') setTimeout(() => { const t = $(href); if (t) t.scrollIntoView({ behavior: 'auto' }); }, reduce() ? 0 : 560);
    }));
    window.__ariaDetail = { open: openDetail, close: closeDetail };
  }

  /* -------------------------------------------------------------- record */
  function initRecord() {
    // Figures count up once, as they come into view: "$1.34M" runs 0 to 1.34 with its own prefix, decimals and suffix.
    const els = $$('[data-count]');
    if (!els.length || reduce() || !('IntersectionObserver' in window)) return;
    const run = (el) => {
      const m = el.textContent.trim().match(/^([^0-9]*)([0-9]+(?:\.[0-9]+)?)(.*)$/);
      if (!m) return;
      const [, pre, num, post] = m;
      const end = parseFloat(num), dec = (num.split('.')[1] || '').length;
      el.style.minWidth = el.offsetWidth + 'px';
      const t0 = performance.now(), D = 1300;
      const step = (now) => {
        const t = clamp((now - t0) / D, 0, 1);
        el.textContent = pre + (end * (1 - Math.pow(1 - t, 3))).toFixed(dec) + post;
        if (t < 1) requestAnimationFrame(step); else { el.textContent = pre + num + post; el.style.minWidth = ''; }
      };
      requestAnimationFrame(step);
    };
    const io = new IntersectionObserver((entries) => {
      entries.forEach((en) => { if (en.isIntersecting) { io.unobserve(en.target); run(en.target); } });
    }, { threshold: 0.6 });
    els.forEach((el) => io.observe(el));
  }

  /* ---------------------------------------------------------------- form */
  function initForm() {
    const form = $('[data-form]');
    if (!form) return;
    const f = {
      name: $('#f-name'), email: $('#f-email'), phone: $('#f-phone'), planning: $('#f-planning'),
      city: $('#f-city'), start: $('#f-start'), budget: $('#f-budget'), message: $('#f-message'),
    };
    const matsBox = $('[data-form-materials]', form), chips = $('[data-chips]', form), matsInput = $('[data-materials-input]', form);
    const status = $('[data-status]', form), submit = $('[data-submit]', form);
    const mats = {}; (DATA.materials || []).forEach((m) => { mats[m.key] = m; });
    const dirty = new Set();
    Object.entries(f).forEach(([k, el]) => el.addEventListener('input', () => dirty.add(k)));
    const hint = $('[data-route-hint]', form);
    const routeHint = () => {
      const o = (DATA.planning || {})[f.planning.value];
      hint.innerHTML = '';
      if (!o) return;
      hint.append('Handled by ');
      const b = document.createElement('b'); b.textContent = o.company; hint.append(b);
    };
    f.planning.addEventListener('change', routeHint);
    if (status.textContent.trim()) status.classList.add(/received|sent/.test(status.textContent) ? 'is-ok' : 'is-err');

    function prefill(s, source) {
      const put = (k, v) => { if (v !== undefined && v !== null && (!dirty.has(k) || source === 'bar' || source === 'preset' || source === 'detail')) f[k].value = v; };
      if (s.planning) put('planning', s.planning);
      if (s.city) put('city', s.city);
      if (s.startLabel) put('start', s.startLabel);
      if (s.budget) put('budget', s.budget);
      const sel = s.materials || {};
      const list = Object.keys(sel).filter((k) => mats[k]);
      matsBox.hidden = list.length === 0;
      chips.innerHTML = '';
      list.forEach((k) => {
        const li = document.createElement('li');
        li.className = 'chip';
        li.innerHTML = '<span></span><b></b><button type="button"><svg class="i" aria-hidden="true" focusable="false"><use href="#i-x"/></svg><span class="sr-only"></span></button>';
        li.firstChild.textContent = mats[k].name;
        li.children[1].textContent = '×' + sel[k];
        $('.sr-only', li).textContent = `Remove ${mats[k].name}`;
        $('button', li).addEventListener('click', () => {
          const next = Object.assign({}, store.get().materials); delete next[k];
          store.set({ materials: next }, 'form');
        });
        chips.appendChild(li);
      });
      matsInput.value = JSON.stringify(list.map((k) => ({ key: k, qty: sel[k] })));
      if (list.length && !f.planning.value) f.planning.value = 'materials';
      routeHint();
    }
    store.on(prefill);
    prefill(store.get(), 'init');

    const rules = {
      name: (v) => v.trim().length >= 2,
      email: (v) => /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v.trim()),
      planning: (v) => !!v,
    };
    function check(k) {
      const ok = rules[k](f[k].value);
      f[k].setAttribute('aria-invalid', String(!ok));
      const err = $('#e-' + k); if (err) err.hidden = ok;
      return ok;
    }
    Object.keys(rules).forEach((k) => {
      f[k].addEventListener('blur', () => { if (f[k].value) check(k); });
      f[k].addEventListener('input', () => { if (f[k].getAttribute('aria-invalid') === 'true') check(k); });
    });

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const bad = Object.keys(rules).filter((k) => !check(k));
      if (bad.length) { f[bad[0]].focus(); setStatus('Check the highlighted fields and try again.', 'err'); return; }
      if (!window.fetch) { form.submit(); return; }
      submit.classList.add('is-busy'); submit.setAttribute('aria-busy', 'true');
      setStatus('Sending your request…', '');
      try {
        const res = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' } });
        const data = await res.json().catch(() => ({}));
        if (data.token) form.elements.token.value = data.token;
        if (res.ok && data.ok) {
          setStatus(data.message || 'Thank you. Your request has been received.', 'ok');
          form.reset(); dirty.clear();
          store.set({ planning: '', city: '', startLabel: '', budget: '', materials: {} }, 'sent');
        } else {
          if (data.errors) Object.keys(data.errors).forEach((k) => { if (f[k]) { f[k].setAttribute('aria-invalid', 'true'); const err = $('#e-' + k); if (err) { err.textContent = data.errors[k]; err.hidden = false; } } });
          setStatus(data.message || 'Something went wrong sending your request. Please try again in a moment.', 'err');
        }
      } catch (err) {
        setStatus('The connection dropped before your request was sent. Check your connection and try again.', 'err');
      } finally {
        submit.classList.remove('is-busy'); submit.removeAttribute('aria-busy');
      }
    });
    function setStatus(text, kind) {
      status.textContent = text;
      status.classList.toggle('is-ok', kind === 'ok');
      status.classList.toggle('is-err', kind === 'err');
    }
  }

  /* -------------------------------------------------------------- anchors */
  function initAnchors() {
    $$('[data-home]').forEach((a) => a.addEventListener('click', (e) => {
      if (document.body.classList.contains('is-detail')) return; // handled by the detail view
      e.preventDefault();
      window.scrollTo({ top: 0, behavior: reduce() ? 'auto' : 'smooth' });
    }));
    $$('a[href$="#contact"]').forEach((a) => a.addEventListener('click', (e) => {
      if (document.body.classList.contains('is-detail') || !$('#contact')) return; // another page: follow the link
      e.preventDefault();
      goToContact();
    }));
  }

  /* ------------------------------------------------------------------ map */
  function initMap() {
    // The map is Google's own embed; nothing is requested from Google until the visitor asks for it.
    $$('[data-map]').forEach((box) => {
      const btn = $('[data-map-load]', box);
      if (!btn) return;
      btn.addEventListener('click', () => {
        const f = document.createElement('iframe');
        f.src = box.dataset.map;
        f.title = box.dataset.mapTitle || 'Map';
        f.loading = 'lazy';
        f.referrerPolicy = 'no-referrer-when-downgrade';
        f.setAttribute('allowfullscreen', '');
        box.classList.add('is-loaded');
        box.replaceChildren(f);
        f.focus({ preventScroll: true });
      });
    });
  }

  /* A link from another company's page names its service in the address (?plan=finance): choose it in the form. */
  function presetPlan() {
    let plan = '';
    try { plan = new URLSearchParams(location.search).get('plan') || ''; } catch (e) { /* old browser: the server already selected it */ }
    if (plan && (DATA.planning || {})[plan]) store.set({ planning: plan }, 'preset');
  }

  /* ----------------------------------------------------------- group card */
  /* The metal card on the homepage. The page is a plain section until this adds .is-live; from then on the card,
     the picture ring, the plinth and the closing copy follow the scroll position through the pinned stage. */
  function initGroupCard() {
    const sec = $('[data-gcard]');
    if (!sec) return;
    const stage = $('.gcard-stage', sec), card = $('.gcard-card', sec), ring = $('.gcard-ring', sec);
    const copy = $('.gcard-copy', sec), plinth = $('.gcard-plinth', sec), sheens = $$('.gcard-sheen', sec);
    const driven = [card, ring, copy, plinth].concat(sheens);
    const mqTall = matchMedia('(min-height: 561px)');
    const can3d = !!(window.CSS && CSS.supports && CSS.supports('transform-style', 'preserve-3d'));
    const span = (v, a, b) => clamp((v - a) / (b - a), 0, 1);
    const lean = { x: 0, y: 0, tx: 0, ty: 0 };
    let live = false, H = 0, ch = 0, track = 1, copyTop = 0, p = 0, ringO = '';

    const measure = () => { H = stage.offsetHeight; ch = card.offsetHeight; copyTop = copy.offsetTop; track = Math.max(1, sec.offsetHeight - H); };
    const setLive = () => {
      const on = can3d && mqTall.matches && !reduce() && !saveData;
      if (on !== live) {
        live = on;
        sec.classList.toggle('is-live', on);
        if (!on) { driven.forEach((el) => { el.style.transform = ''; el.style.opacity = ''; el.style.pointerEvents = ''; }); ring.style.removeProperty('--o'); ringO = ''; }
      }
      if (live) measure();
    };

    const frame = (now) => {
      if (!live) return;
      p = clamp(-sec.getBoundingClientRect().top / track, 0, 1);
      lean.x = lerp(lean.x, lean.tx, 0.07); lean.y = lerp(lean.y, lean.ty, 0.07);

      // The card: front, half a turn to the back, a hold there, half a turn home; lifted off the plinth on the way.
      const rise = easeInOutCubic(span(p, 0.08, 0.44));
      const settle = easeInOutCubic(span(p, 0.78, 0.96));
      const mid = Math.sin(Math.PI * span(p, 0.12, 0.84));
      const rotY = lerp(-16, -10, span(p, 0, 0.12)) + easeInOutCubic(span(p, 0.12, 0.42)) * 188
        + span(p, 0.42, 0.56) * 10 + easeInOutCubic(span(p, 0.56, 0.84)) * 164 + lean.x;
      const rotX = 3 - mid * 12 + lean.y;
      // Phones: the card rides higher and the ring runs under it, then slips behind it when the copy comes in.
      const phone = mqMobile.matches;
      // It ends just above the closing copy, wherever that sits on this screen, and never under the navigation.
      const midY = H * (phone ? 0.37 : 0.45);
      const endY = clamp(copyTop - H * 0.05 - ch * 0.45, navH() + ch * 0.45 + 14, midY);
      const y = -rise * (H * 0.64 - ch / 2 - midY) - settle * (midY - endY);
      const scale = 1 + rise * 0.1 - settle * 0.1;
      card.style.transform = `translate3d(0,${y.toFixed(1)}px,0) rotateZ(${(mid * -7).toFixed(2)}deg) rotateX(${rotX.toFixed(2)}deg) rotateY(${rotY.toFixed(2)}deg) scale(${scale.toFixed(4)})`;
      const turn = rotY / 180 + 0.25;
      const sheenX = lerp(-130, 190, turn - Math.floor(turn));
      sheens.forEach((s) => { s.style.transform = `translateX(${sheenX.toFixed(1)}%)`; });

      // The ring fades in as the card leaves the plinth and keeps turning, slowly, even when the page is still.
      const ringIn = span(p, 0.06, 0.3);
      // (Opacity goes to the tiles through --o: on the ring itself it would flatten the 3D.)
      const o = (ringIn * (0.8 - 0.25 * settle)).toFixed(2);
      if (o !== ringO) { ringO = o; ring.style.setProperty('--o', o); }
      ring.style.transform = `translate3d(0,${((1 - easeInOutCubic(ringIn)) * H * 0.1 - settle * (H * (phone ? 0.63 : 0.44) - endY)).toFixed(1)}px,0) rotateY(${(p * 150 + now * 0.0012 - 12).toFixed(2)}deg)`;

      const gone = span(p, 0.12, 0.34);
      plinth.style.opacity = (1 - gone).toFixed(3);
      plinth.style.transform = `translate(-50%,${(gone * 46).toFixed(1)}px)`;

      const told = span(p, 0.84, 0.96);
      copy.style.opacity = told.toFixed(3);
      copy.style.transform = `translate3d(0,${((1 - told) * 28).toFixed(1)}px,0)`;
      copy.style.pointerEvents = told > 0.6 ? '' : 'none';
    };

    setLive();
    mqReduce.addEventListener('change', setLive);
    mqTall.addEventListener('change', setLive);
    let rz = 0;
    addEventListener('resize', () => { clearTimeout(rz); rz = setTimeout(setLive, 150); });

    new IntersectionObserver(([en]) => {
      if (en.isIntersecting) ticker.add(frame); else ticker.remove(frame);
    }).observe(sec);
    // The ring's pictures are lazy; once the section is about a screen away they are asked for all at once,
    // so none pops in while it turns.
    const near = new IntersectionObserver(([en]) => {
      if (!en.isIntersecting) return;
      near.disconnect();
      $$('img', ring).forEach((img) => { img.loading = 'eager'; });
    }, { rootMargin: '120% 0px' });
    near.observe(sec);

    // On a mouse the card leans a little toward the pointer.
    if (mqFine.matches) {
      stage.addEventListener('pointermove', (e) => {
        lean.tx = (e.clientX / window.innerWidth - 0.5) * 12;
        lean.ty = -(e.clientY / window.innerHeight - 0.5) * 7;
      });
      stage.addEventListener('pointerleave', () => { lean.tx = 0; lean.ty = 0; });
    }
    // The links only show at the end of the turn: a keyboard user who tabs onto one is taken there.
    copy.addEventListener('focusin', () => {
      if (live && p < 0.96) window.scrollTo(0, sec.getBoundingClientRect().top + window.scrollY + track);
    });
  }

  /* ----------------------------------------------------------------- boot */
  presetPlan();
  initCursor();
  initNav();
  const heroApi = initHero();
  initIntent(heroApi);
  initReveal();
  initLazyVideos();
  initCompanies();
  initMaterials();
  initRecord();
  initForm();
  initAnchors();
  initMap();
  initGroupCard();

  // Release the footage once the page has loaded and had a moment to paint; never later than six seconds in.
  const afterLoad = () => setTimeout(releaseFootage, 400);
  if (document.readyState === 'complete') afterLoad(); else addEventListener('load', afterLoad, { once: true });
  setTimeout(releaseFootage, 6000);
})();
