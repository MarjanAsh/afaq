// node card.js : behaviour checks for the group card section on the homepage
const { chromium } = require('playwright');
const base = process.env.BASE || 'http://127.0.0.1:8080';
let pass = 0, fail = 0;
const ok = (name, cond, extra) => { if (cond) pass++; else fail++; console.log((cond ? 'PASS ' : 'FAIL ') + name + (extra !== undefined ? '  ' + JSON.stringify(extra) : '')); };
const SIZES = [[375, 812], [390, 664], [768, 1024], [1024, 768], [1280, 720], [1440, 900], [1920, 1080], [2560, 1440]];

async function open(browser, w, h, opts = {}) {
  const mobile = w < 700;
  const ctx = await browser.newContext(Object.assign({ viewport: { width: w, height: h }, isMobile: mobile, hasTouch: mobile }, opts));
  const page = await ctx.newPage();
  const errs = [];
  page.on('console', (m) => { if (m.type() === 'error') errs.push(m.text()); });
  page.on('pageerror', (e) => errs.push(String(e)));
  await page.goto(base + '/');
  await page.waitForTimeout(900);
  return { ctx, page, errs };
}
const goto = (page, p) => page.evaluate(async (pp) => {
  const s = document.querySelector('[data-gcard]');
  window.scrollTo(0, s.getBoundingClientRect().top + scrollY + (s.offsetHeight - innerHeight) * pp);
  await new Promise((r) => setTimeout(r, 700));
}, p);
const state = (page) => page.evaluate(() => {
  const s = document.querySelector('[data-gcard]');
  const card = s.querySelector('.gcard-card'), copy = s.querySelector('.gcard-copy'), nav = document.querySelector('[data-nav]');
  const m = /rotateY\(([-\d.]+)deg\)/.exec(card.style.transform || '');
  const cr = card.getBoundingClientRect(), tr = s.querySelector('.gcard-title').getBoundingClientRect();
  const imgs = [...s.querySelectorAll('.gcard-tile img')];
  const links = [...s.querySelectorAll('.gcard-links a')].map((a) => { const r = a.getBoundingClientRect(); const el = document.elementFromPoint(r.left + r.width / 2, r.top + r.height / 2); return { href: a.getAttribute('href'), hit: !!el && a.contains(el) }; });
  return { live: s.classList.contains('is-live'), rotY: m ? +m[1] : null, cardTop: Math.round(cr.top), cardBottom: Math.round(cr.bottom), titleTop: Math.round(tr.top), navBottom: Math.round(nav.getBoundingClientRect().bottom),
    copyOpacity: +getComputedStyle(copy).opacity, tiles: imgs.length, loaded: imgs.filter((i) => i.complete && i.naturalWidth > 0).length, lazy: imgs.filter((i) => i.loading === 'lazy').length, links,
    prev: s.previousElementSibling && s.previousElementSibling.id, next: s.nextElementSibling && s.nextElementSibling.id, over: document.documentElement.scrollWidth - innerWidth, vh: innerHeight,
    copyBottom: Math.round(copy.getBoundingClientRect().bottom) };
});

(async () => {
  const browser = await chromium.launch();

  { // order, lazy pictures, the turn
    const { ctx, page, errs } = await open(browser, 1440, 900);
    let s = await state(page);
    ok('section sits between Realized outcomes and The vision', s.prev === 'record' && s.next === 'vision', [s.prev, s.next]);
    ok('12 ring pictures, none loaded while the reader is at the top of the page', s.tiles === 12 && s.loaded === 0 && s.lazy === 12, [s.tiles, s.loaded, s.lazy]);
    await goto(page, 0);
    await page.waitForTimeout(1500);
    s = await state(page);
    ok('stage is live on desktop', s.live);
    ok('all ring pictures loaded once the section is reached', s.loaded === 12, s.loaded);
    ok('start: front faces the reader', s.rotY !== null && Math.abs(s.rotY) < 30, s.rotY);
    ok('start: closing copy hidden and not clickable', s.copyOpacity === 0 && s.links.every((l) => !l.hit), s.copyOpacity);
    await goto(page, 0.49);
    s = await state(page);
    ok('middle: back (four companies) faces the reader', Math.abs(s.rotY - 180) < 25, s.rotY);
    await goto(page, 1);
    s = await state(page);
    ok('end: front faces the reader again', Math.abs(s.rotY - 352) < 16, s.rotY);
    ok('end: copy shown, four links clickable', s.copyOpacity === 1 && s.links.length === 4 && s.links.every((l) => l.hit), s.links);
    for (const l of s.links) { const r = await page.request.get(base + '/' + l.href.replace(/^\.\//, '')); ok('link answers 200: ' + l.href, r.status() === 200, r.status()); }
    await page.click('.gcard-links a >> nth=1');
    await page.waitForLoadState('load');
    ok('a company link opens that company page', /american-alliance-construction/.test(page.url()), page.url());
    ok('no console errors (desktop)', errs.length === 0, errs);
    await ctx.close();
  }

  { // keyboard: focusing a link takes the reader to the end of the turn
    const { ctx, page } = await open(browser, 1440, 900);
    await goto(page, 0.1);
    await page.evaluate(() => document.querySelector('.gcard-links a').focus({ preventScroll: true }));
    await page.waitForTimeout(900);
    const s = await state(page);
    ok('keyboard focus on a link reveals the copy', s.copyOpacity === 1 && s.links[0].hit, s.copyOpacity);
    await ctx.close();
  }

  for (const [w, h] of SIZES) { // layout at the end on every size
    const { ctx, page, errs } = await open(browser, w, h);
    await goto(page, 0);
    const a = await state(page);
    await goto(page, 0.49);
    const m = await state(page);
    await goto(page, 1);
    const s = await state(page);
    ok(`${w}x${h}: live, no overflow, no errors`, s.live && s.over <= 0 && a.over <= 0 && m.over <= 0 && errs.length === 0, [s.live, s.over, errs]);
    ok(`${w}x${h}: card ends below the navigation and above the heading; copy inside the screen`, s.cardTop >= s.navBottom && s.cardBottom <= s.titleTop + 2 && s.copyBottom <= s.vh, [s.navBottom, s.cardTop, s.cardBottom, s.titleTop, s.copyBottom, s.vh]);
    ok(`${w}x${h}: links clickable at the end`, s.links.every((l) => l.hit));
    await ctx.close();
  }

  for (const [label, w, h, opts] of [['reduced motion', 1440, 900, { reducedMotion: 'reduce' }], ['no JavaScript', 375, 812, { javaScriptEnabled: false }], ['phone on its side', 844, 390, {}]]) {
    const { ctx, page, errs } = await open(browser, w, h, opts);
    const r = await page.evaluate(() => {
      const s = document.querySelector('[data-gcard]');
      const vis = (el) => { const b = el.getBoundingClientRect(); const c = getComputedStyle(el); return b.width > 0 && b.height > 0 && c.visibility !== 'hidden' && +c.opacity > 0.9; };
      return { live: s.classList.contains('is-live'), front: vis(s.querySelector('.gcard-front')), back: vis(s.querySelector('.gcard-back')), title: vis(s.querySelector('.gcard-title')), links: [...s.querySelectorAll('.gcard-links a')].every(vis), height: s.offsetHeight, vh: innerHeight, over: document.documentElement.scrollWidth - innerWidth };
    });
    ok(`${label}: plain section, both faces, heading and links readable`, !r.live && r.front && r.back && r.title && r.links && r.over <= 0 && errs.length === 0, r);
    await ctx.close();
  }

  await browser.close();
  console.log(`\n${pass} passed, ${fail} failed`);
  process.exit(fail ? 1 : 0);
})();
