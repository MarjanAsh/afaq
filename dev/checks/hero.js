// node hero.js : the homepage hero holds its footage until the page has loaded, and still behaves when used early
const { chromium } = require('playwright');
const base = process.env.BASE || 'http://127.0.0.1:8080';
let pass = 0, fail = 0;
const ok = (name, cond, extra) => { if (cond) pass++; else fail++; console.log((cond ? 'PASS ' : 'FAIL ') + name + (extra !== undefined ? '  ' + JSON.stringify(extra) : '')); };

async function open(browser, w, h, opts = {}) {
  const mobile = w < 700;
  const ctx = await browser.newContext(Object.assign({ viewport: { width: w, height: h }, isMobile: mobile, hasTouch: mobile }, opts));
  const page = await ctx.newPage();
  const log = { media: [], loadAt: 0, errs: [] };
  const t0 = Date.now();
  page.on('request', (r) => {
    const u = r.url();
    if (/\/assets\/videos\//.test(u)) log.media.push([Date.now() - t0, u.split('/').pop().split('?')[0]]);
  });
  page.on('load', () => { log.loadAt = Date.now() - t0; });
  page.on('console', (m) => { if (m.type() === 'error') log.errs.push(m.text()); });
  page.on('pageerror', (e) => log.errs.push(String(e)));
  return { ctx, page, log };
}
const slideState = (page) => page.evaluate(() => [...document.querySelectorAll('[data-slide]')].map((s) => {
  const img = s.querySelector('img'), v = s.querySelector('video');
  return { active: s.classList.contains('is-active'), poster: !!img.currentSrc && img.naturalWidth > 0, pending: !!s.querySelector('[data-src], [data-srcset]'), video: !!v.getAttribute('src'), playing: v.classList.contains('is-playing') };
}));

(async () => {
  const browser = await chromium.launch();

  for (const [w, h] of [[1440, 900], [390, 780]]) {
    const { ctx, page, log } = await open(browser, w, h);
    await page.goto(base + '/', { waitUntil: 'commit' });
    await page.waitForTimeout(300);
    const early = await slideState(page);
    ok(`${w}: first poster is in the page from the start; the slides behind have not asked for theirs`, early[0].poster !== undefined && !early[0].pending && early.slice(1).every((s) => s.pending), early.map((s) => s.pending));
    await page.waitForTimeout(2700);
    const s = await slideState(page);
    ok(`${w}: no footage is requested before the page has loaded`, log.loadAt > 0 && log.media.length > 0 && log.media[0][0] >= log.loadAt, [log.loadAt, log.media[0]]);
    ok(`${w}: first slide's video is playing and every poster has arrived`, s[0].active && s[0].video && s[0].playing && s.every((x) => x.poster && !x.pending), s);
    ok(`${w}: only the first slide's video has been fetched three seconds in`, s.filter((x) => x.video).length === 1 && new Set(log.media.map((m) => m[1])).size === 1, log.media.map((m) => m[1]));
    await page.waitForTimeout(4200);
    const later = await slideState(page);
    ok(`${w}: the slideshow moves on and the second slide's video plays`, later[1].active && later[1].video && later[1].playing, later);
    ok(`${w}: no console errors`, log.errs.length === 0, log.errs);
    await ctx.close();
  }

  { // a thumbnail pressed before the footage has been released
    const { ctx, page, log } = await open(browser, 1440, 900);
    await page.route(/\/assets\/(fonts|images\/fx)\//, async (route) => { await new Promise((r) => setTimeout(r, 2500)); route.continue(); });
    await page.goto(base + '/', { waitUntil: 'commit' });
    await page.waitForSelector('[data-thumb="2"]');
    await page.waitForTimeout(700);
    const loaded = await page.evaluate(() => document.readyState);
    await page.click('[data-thumb="2"]');
    await page.waitForTimeout(2600);
    const s = await slideState(page);
    ok('early press: the page had not finished loading when the thumbnail was pressed', loaded !== 'complete', loaded);
    ok('early press: the chosen slide shows its poster and starts its video', s[2].active && s[2].poster && s[2].video, s[2]);
    ok('early press: no console errors', log.errs.length === 0, log.errs);
    await ctx.close();
  }

  for (const [label, opts] of [['reduced motion', { reducedMotion: 'reduce' }]]) {
    const { ctx, page, log } = await open(browser, 1440, 900, opts);
    await page.goto(base + '/');
    await page.waitForTimeout(2500);
    const s = await slideState(page);
    ok(`${label}: no footage at all, first poster shown`, log.media.length === 0 && s[0].poster && !s[0].video, [log.media.length, s[0]]);
    await ctx.close();
  }

  await browser.close();
  console.log(`\n${pass} passed, ${fail} failed`);
  process.exit(fail ? 1 : 0);
})();
